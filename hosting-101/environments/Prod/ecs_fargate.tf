# -----------------------------------------------------------------------------
# CloudWatch Log Group
# -----------------------------------------------------------------------------
resource "aws_cloudwatch_log_group" "wordpress" {
  name              = "/ecs/${var.project_name}-${var.environment}-wordpress"
  retention_in_days = 14
  tags              = local.tags
}

# -----------------------------------------------------------------------------
# ECS Task Execution IAM Role (Image pull + CloudWatch Logs + Secrets Manager)
# -----------------------------------------------------------------------------
data "aws_iam_policy_document" "ecs_task_assume" {
  statement {
    effect  = "Allow"
    actions = ["sts:AssumeRole"]

    principals {
      type        = "Service"
      identifiers = ["ecs-tasks.amazonaws.com"]
    }
  }
}

resource "aws_iam_role" "ecs_task_execution" {
  name               = "${var.project_name}-${var.environment}-ecs-exec-role"
  assume_role_policy = data.aws_iam_policy_document.ecs_task_assume.json
  tags               = local.tags
}

resource "aws_iam_role_policy_attachment" "ecs_task_execution" {
  role       = aws_iam_role.ecs_task_execution.name
  policy_arn = "arn:aws:iam::aws:policy/service-role/AmazonECSTaskExecutionRolePolicy"
}

resource "aws_iam_role_policy" "ecs_secrets_access" {
  name = "${var.project_name}-${var.environment}-ecs-secrets-access"
  role = aws_iam_role.ecs_task_execution.id

  policy = jsonencode({
    Version = "2012-10-17"
    Statement = [
      {
        Effect   = "Allow"
        Action   = ["secretsmanager:GetSecretValue"]
        Resource = [module.rds.db_instance_master_user_secret_arn]
      }
    ]
  })
}

# -----------------------------------------------------------------------------
# ECS Task Definition
# -----------------------------------------------------------------------------
resource "aws_ecs_task_definition" "wordpress" {
  family                   = "${var.project_name}-${var.environment}-wordpress"
  requires_compatibilities = ["FARGATE"]
  network_mode             = "awsvpc"
  cpu                      = "512"
  memory                   = "1024"
  execution_role_arn       = aws_iam_role.ecs_task_execution.arn

  volume {
    name = "wp-content"

    efs_volume_configuration {
      file_system_id     = module.efs.id
      transit_encryption = "ENABLED"

      authorization_config {
        access_point_id = module.efs.access_points["wordpress"].id
      }
    }
  }

  container_definitions = jsonencode([
    {
      name      = "wordpress"
      image     = "${aws_ecr_repository.wordpress.repository_url}:latest"
      essential = true

      portMappings = [
        {
          containerPort = 8080
          hostPort      = 8080
          protocol      = "tcp"
        }
      ]

      mountPoints = [
        {
          sourceVolume  = "wp-content"
          containerPath = "/var/www/html/wp-content/uploads"
          readOnly      = false
        }
      ]

      environment = [
        { name = "DB_HOST", value = "${module.rds.db_instance_address}:3306" },
        { name = "DB_NAME", value = "wordpress" },
        { name = "DB_USER", value = "wpadmin" },
        { name = "DB_SSL", value = "true" },
        { name = "DB_SSL_CA", value = "/etc/ssl/certs/rds-global-bundle.pem" },
        { name = "WP_HOME", value = "https://app.hosting-101.site" },
        { name = "WP_SITEURL", value = "https://app.hosting-101.site" },
        { name = "WP_ENV", value = "production" },
        { name = "WP_CACHE", value = "true" },
        { name = "MEMCACHED_HOST", value = aws_elasticache_cluster.memcached.configuration_endpoint },
        { name = "MEMCACHED_PORT", value = "11211" }
      ]

      secrets = [
        {
          name      = "DB_PASSWORD"
          valueFrom = "${module.rds.db_instance_master_user_secret_arn}:password::"
        }
      ]

      logConfiguration = {
        logDriver = "awslogs"
        options = {
          "awslogs-group"         = aws_cloudwatch_log_group.wordpress.name
          "awslogs-region"        = "us-east-1"
          "awslogs-stream-prefix" = "ecs"
        }
      }
    }
  ])

  tags = local.tags
}

# -----------------------------------------------------------------------------
# ECS Cluster & Service
# -----------------------------------------------------------------------------
resource "aws_ecs_cluster" "this" {
  name = "${var.project_name}-${var.environment}-cluster"

  setting {
    name  = "containerInsights"
    value = "enabled"
  }

  tags = local.tags
}

resource "aws_ecs_service" "wordpress" {
  name                              = "${var.project_name}-${var.environment}-wordpress"
  cluster                           = aws_ecs_cluster.this.id
  task_definition                   = aws_ecs_task_definition.wordpress.arn
  desired_count                     = 1
  launch_type                       = "FARGATE"
  platform_version                  = "LATEST"
  health_check_grace_period_seconds = 120

  lifecycle {
    ignore_changes = [desired_count]
  }

  network_configuration {
    subnets          = module.vpc.private_subnets
    security_groups  = [module.ecs_sg.security_group_id]
    assign_public_ip = false
  }

  load_balancer {
    target_group_arn = module.alb.target_groups["wordpress"].arn
    container_name   = "wordpress"
    container_port   = 8080
  }

  tags = local.tags
}

resource "aws_appautoscaling_target" "ecs" {
  max_capacity = 6
  min_capacity = 2
  # Kendi cluster kaynağının .name değerini kullan (veya doğrudan "limoncloud-hosting-101-prod-cluster")
  resource_id        = "service/${aws_ecs_cluster.main.name}/${aws_ecs_service.wordpress.name}"
  scalable_dimension = "ecs:service:DesiredCount"
  service_namespace  = "ecs"

  depends_on = [aws_ecs_service.wordpress]
}

resource "aws_appautoscaling_policy" "ecs_cpu" {
  name               = lower("${var.project_name}-${var.environment}-ecs-cpu-scaling")
  policy_type        = "TargetTrackingScaling"
  resource_id        = aws_appautoscaling_target.ecs.resource_id
  scalable_dimension = aws_appautoscaling_target.ecs.scalable_dimension
  service_namespace  = aws_appautoscaling_target.ecs.service_namespace

  target_tracking_scaling_policy_configuration {
    target_value       = 50 # Dev testinde daha hızlı tetiklenmesi için 50; Prod'da genellikle 60–70 kullanılır
    scale_out_cooldown = 60
    scale_in_cooldown  = 300

    predefined_metric_specification {
      predefined_metric_type = "ECSServiceAverageCPUUtilization"
    }
  }
}
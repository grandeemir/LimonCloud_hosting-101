# -----------------------------------------------------------------------------
# CloudWatch Log Group
# -----------------------------------------------------------------------------
resource "aws_cloudwatch_log_group" "wordpress" {
  name              = "/ecs/${var.project_name}-${var.environment}-wordpress"
  retention_in_days = 14
  tags              = local.tags
}

# -----------------------------------------------------------------------------
# ECS Task Execution IAM Role (Image pull + CloudWatch Logs)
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

# -----------------------------------------------------------------------------
# ECS Task Definition (module.ecs dışında jsonencode ile -> for_each hatası yok)
# -----------------------------------------------------------------------------
resource "aws_ecs_task_definition" "wordpress" {
  family                   = "${var.project_name}-${var.environment}-wordpress"
  requires_compatibilities = ["FARGATE"]
  network_mode             = "awsvpc"
  cpu                      = "1024" # Dev maliyeti için istersen "512" / "1024" yapabilirsin
  memory                   = "2048"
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
      image     = "wordpress:php8.1-apache"
      essential = true

      portMappings = [
        {
          containerPort = 80
          hostPort      = 80
          protocol      = "tcp"
        }
      ]

      mountPoints = [
        {
          sourceVolume  = "wp-content"
          containerPath = "/var/www/html/wp-content"
          readOnly      = false
        }
      ]

      environment = [
        { name = "WORDPRESS_DB_HOST", value = module.rds.db_instance_endpoint },
        { name = "WORDPRESS_DB_NAME", value = "wordpress" },
        { name = "MEMCACHED_HOST", value = aws_elasticache_cluster.memcached.configuration_endpoint }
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
module "ecs" {
  source = "../../modules/ecs_fargate"

  project_name = var.project_name
  environment  = var.environment
  aws_region   = "us-east-1"
  tags         = local.common_tags

  ecr_repository_url        = module.ecr.repository_url
  private_subnet_ids        = module.vpc.private_subnets
  ecs_security_group_id     = module.ecs_sg.security_group_id
  alb_target_group_arn      = module.alb.target_groups["wordpress"].arn
  efs_file_system_id        = module.efs.id
  efs_access_point_id       = module.efs.access_points["wordpress"].id
  db_host                   = module.rds.db_instance_address
  db_master_user_secret_arn = module.rds.db_instance_master_user_secret_arn
  memcached_host            = aws_elasticache_cluster.memcached.configuration_endpoint # memcached'i de modüle aldıysan module.memcached.endpoint

  site_url         = "https://hosting-101.site"
  wp_env           = "production"
  desired_count    = 2
  min_capacity     = 2
  max_capacity     = 6
  cpu_target_value = 65
  cpu              = "512"
  memory           = "1024"
}

module "ecr" {
  source       = "../../modules/ecr"
  project_name = var.project_name
  environment  = var.environment
  tags         = local.common_tags
  force_delete = true # Prod'da false yapabilirsin
}
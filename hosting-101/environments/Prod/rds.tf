module "rds" {
  source  = "terraform-aws-modules/rds/aws"
  version = "~> 6.0"

  identifier = "${var.project_name}-mariadb"

  engine               = "mariadb"
  engine_version       = "10.11"
  family               = "mariadb10.11"
  major_engine_version = "10.11"
  instance_class       = "db.t3.micro"

  allocated_storage     = 50
  max_allocated_storage = 100
  storage_encrypted     = true

  db_name  = "wordpress"
  username = "wpadmin"
  port     = 3306

  # Şifreyi otomatik olarak AWS Secrets Manager'da oluşturur ve yönetir
  manage_master_user_password = true

  multi_az               = false
  skip_final_snapshot    = true
  db_subnet_group_name   = module.vpc.database_subnet_group_name
  vpc_security_group_ids = [module.rds_sg.security_group_id]

  backup_retention_period = 30
  backup_window           = "03:00-04:00"
  maintenance_window      = "Sun:04:00-Sun:05:00"
  deletion_protection     = false
}
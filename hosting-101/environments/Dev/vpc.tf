module "vpc" {
  source  = "terraform-aws-modules/vpc/aws"
  version = "~> 5.0"

  name = "${var.project_name}-${var.environment}-vpc"
  cidr = "10.0.0.0/20"

  azs              = ["us-east-1a", "us-east-1b"]
  public_subnets   = ["10.0.1.0/24", "10.0.2.0/24"]     # ALB ve NAT Gateway
  private_subnets  = ["10.0.11.0/24", "10.0.12.0/24"]   # ECS Fargate ve EFS
  database_subnets = ["10.0.13.0/24", "10.0.14.0/24"]   # RDS MariaDB ve ElastiCache

  # RDS için DB Subnet Group otomatik oluşur
  create_database_subnet_group = true

  # Private subnet'teki ECS task'larının internete (ECR, Secrets Manager vb.) çıkması için
  enable_nat_gateway     = true
  single_nat_gateway     = var.environment == "dev" ? true : false # Dev'de maliyet kıs, Prod'da her AZ'ye 1 NAT
  one_nat_gateway_per_az = var.environment == "prod" ? true : false

  # EFS ve RDS endpoint çözünürlüğü için zorunlu
  enable_dns_hostnames = true
  enable_dns_support   = true

  tags = var.tags

}
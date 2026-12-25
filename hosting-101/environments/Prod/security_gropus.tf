module "alb_sg" {
  source  = "terraform-aws-modules/security-group/aws"
  version = "~> 5.0"

  name   = "${var.project_name}-alb-sg"
  vpc_id = module.vpc.vpc_id
  ingress_with_cidr_blocks = [
    { from_port = 80, to_port = 80, protocol = "tcp", cidr_blocks = "0.0.0.0/0" },
    { from_port = 443, to_port = 443, protocol = "tcp", cidr_blocks = "0.0.0.0/0" }
  ]
  egress_rules = ["all-all"]
}

module "ecs_sg" {
  source  = "terraform-aws-modules/security-group/aws"
  version = "~> 5.0"

  name   = "${var.project_name}-ecs-sg"
  vpc_id = module.vpc.vpc_id
  computed_ingress_with_source_security_group_id = [
    { from_port = 8080, to_port = 8080, protocol = "tcp", source_security_group_id = module.alb_sg.security_group_id }
  ]
  number_of_computed_ingress_with_source_security_group_id = 1
  egress_rules                                             = ["all-all"]
}

module "rds_sg" {
  source  = "terraform-aws-modules/security-group/aws"
  version = "~> 5.0"

  name   = "${var.project_name}-rds-sg"
  vpc_id = module.vpc.vpc_id
  computed_ingress_with_source_security_group_id = [
    { from_port = 3306, to_port = 3306, protocol = "tcp", source_security_group_id = module.ecs_sg.security_group_id }
  ]
  number_of_computed_ingress_with_source_security_group_id = 1
}

module "efs_sg" {
  source  = "terraform-aws-modules/security-group/aws"
  version = "~> 5.0"

  name   = "${var.project_name}-efs-sg"
  vpc_id = module.vpc.vpc_id
  computed_ingress_with_source_security_group_id = [
    { from_port = 2049, to_port = 2049, protocol = "tcp", source_security_group_id = module.ecs_sg.security_group_id }
  ]
  number_of_computed_ingress_with_source_security_group_id = 1
}
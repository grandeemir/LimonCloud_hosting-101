module "memcached_sg" {
  source  = "terraform-aws-modules/security-group/aws"
  version = "~> 5.0"

  name   = "${var.project_name}-memcached-sg"
  vpc_id = module.vpc.vpc_id

  computed_ingress_with_source_security_group_id = [
    {
      from_port                = 11211
      to_port                  = 11211
      protocol                 = "tcp"
      source_security_group_id = module.ecs_sg.security_group_id
    }
  ]
  number_of_computed_ingress_with_source_security_group_id = 1
}

resource "aws_elasticache_subnet_group" "memcached" {
  name       = "${var.project_name}-memcached-subnets"
  subnet_ids = module.vpc.database_subnets
}

resource "aws_elasticache_cluster" "memcached" {
  cluster_id           = "${var.project_name}-memcached"
  engine               = "memcached"
  node_type            = "cache.t4g.medium" # Dev/test için cache.t3.micro yapabilirsin
  num_cache_nodes      = 2
  parameter_group_name = "default.memcached1.6"
  port                 = 11211

  subnet_group_name  = aws_elasticache_subnet_group.memcached.name
  security_group_ids = [module.memcached_sg.security_group_id]

  az_mode = "cross-az" # Node'ları farklı AZ'lere dağıtarak yüksek erişilebilirlik sağlar
}
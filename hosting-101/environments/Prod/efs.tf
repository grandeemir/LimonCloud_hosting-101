module "efs" {
  source  = "terraform-aws-modules/efs/aws"
  version = "~> 1.6"

  name                  = "${var.project_name}-efs"
  encrypted             = true
  create_security_group = false

  mount_targets = {
    for idx, subnet_id in module.vpc.private_subnets :
    "az-${idx}" => {
      subnet_id       = subnet_id
      security_groups = [module.efs_sg.security_group_id]
    }
  }

  access_points = {
    wordpress = {
      posix_user = { gid = 33, uid = 33 } # www-data
      root_directory = {
        path          = "/wp-content"
        creation_info = { owner_gid = 33, owner_uid = 33, permissions = "755" }
      }
    }
  }
}

module "ecs_fargate" {
  source = "../../modules/ecs_fargate"

  project_name = var.project_name
  environment  = var.environment
  tags         = var.tags

}
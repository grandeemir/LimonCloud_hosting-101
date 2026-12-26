module "alb" {
  source  = "terraform-aws-modules/alb/aws"
  version = "~> 9.0"

  name                       = "${var.project_name}-alb"
  load_balancer_type         = "application"
  vpc_id                     = module.vpc.vpc_id
  subnets                    = module.vpc.public_subnets
  create_security_group      = false
  security_groups            = [module.alb_sg.security_group_id]
  enable_deletion_protection = false

  listeners = {
    http-https-redirect = {
      port     = 80
      protocol = "HTTP"
      redirect = {
        port        = "443"
        protocol    = "HTTPS"
        status_code = "HTTP_301"
      }
    }
    https = {
      port            = 443
      protocol        = "HTTPS"
      certificate_arn = module.acm.acm_certificate_arn

      fixed_response = {
        content_type = "text/plain"
        message_body = "Access denied"
        status_code  = "403"
      }

      rules = {
        allow-cloudfront = {
          priority = 10
          actions = [{
            type             = "forward"
            target_group_key = "wordpress"
          }]
          conditions = [{
            http_header = {
              http_header_name = "X-Origin-Verify"
              values           = [var.origin_verify_header_value]
            }
          }]
        }
      }
    }
  }

  target_groups = {
    wordpress = {
      name_prefix       = "wp-"
      protocol          = "HTTP"
      port              = 8080
      target_type       = "ip"
      create_attachment = false
      health_check = {
        path    = "/wp-login.php"
        matcher = "200-399"
      }
    }
  }
}
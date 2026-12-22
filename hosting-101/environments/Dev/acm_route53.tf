module "acm" {
  source  = "terraform-aws-modules/acm/aws"
  version = "~> 5.0"

  domain_name               = "dev.hosting-101.site"
  subject_alternative_names = ["*.hosting-101.com"]
  zone_id                   = var.route53_zone_id
  validation_method         = "DNS"
}

module "acm_us_east_1" {
  source  = "terraform-aws-modules/acm/aws"
  version = "~> 5.0"

  providers = {
    aws = aws.us_east_1
  }

  domain_name               = "dev.hosting-101.site"
  subject_alternative_names = ["*.hosting-101.site"]
  zone_id                   = var.route53_zone_id
  validation_method         = "DNS"
}

module "records" {
  source  = "terraform-aws-modules/route53/aws//modules/records"
  version = "~> 4.0"

  zone_id = var.route53_zone_id

  records = [
    {
      name = ""
      type = "A"
      alias = {
        name    = module.cloudfront.cloudfront_distribution_domain_name
        zone_id = module.cloudfront.cloudfront_distribution_hosted_zone_id
      }
    },
    {
      name = "www"
      type = "A"
      alias = {
        name    = module.cloudfront.cloudfront_distribution_domain_name
        zone_id = module.cloudfront.cloudfront_distribution_hosted_zone_id
      }
    }
  ]
}
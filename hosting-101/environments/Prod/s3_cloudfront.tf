resource "random_id" "s3_bucket_suffix" {
  byte_length = 4
}

module "waf" {
  source       = "../../modules/waf"
  environment  = var.environment
  project_name = var.project_name
  tags         = local.common_tags
  rate_limit   = 2000 # 5 dakikada IP başına maksimum istek sayısı
}

module "media_s3" {
  source  = "terraform-aws-modules/s3-bucket/aws"
  version = "~> 4.0"

  bucket = "${var.project_name}-media-assets-${random_id.s3_bucket_suffix.hex}"

  block_public_acls       = true
  block_public_policy     = true
  ignore_public_acls      = true
  restrict_public_buckets = true
  force_destroy           = true

  versioning = { enabled = true }
}

module "cloudfront" {
  source  = "terraform-aws-modules/cloudfront/aws"
  version = "~> 3.4"

  aliases         = ["hosting-101.site", "www.hosting-101.site"]
  enabled         = true
  is_ipv6_enabled = false
  price_class     = "PriceClass_100"
  web_acl_id      = module.waf.web_acl_arn # WAFv2 arn

  create_origin_access_control = true
  origin_access_control = {
    s3_oac = {
      description      = "CloudFront OAC for S3 Media"
      origin_type      = "s3"
      signing_behavior = "always"
      signing_protocol = "sigv4"
    }
  }

  origin = {
    alb = {
      domain_name = module.alb.dns_name
      custom_origin_config = {
        http_port              = 80
        https_port             = 443
        origin_protocol_policy = "https-only"
        origin_ssl_protocols   = ["TLSv1.2"]
      }
      custom_header = [{
        name  = "X-Origin-Verify"
        value = var.origin_verify_header_value
      }]
    }
    s3_media = {
      domain_name           = module.media_s3.s3_bucket_bucket_regional_domain_name
      origin_access_control = "s3_oac"
    }
  }

  default_cache_behavior = {
    target_origin_id         = "alb"
    viewer_protocol_policy   = "redirect-to-https"
    allowed_methods          = ["GET", "HEAD", "OPTIONS", "PUT", "POST", "PATCH", "DELETE"]
    cached_methods           = ["GET", "HEAD"]
    use_forwarded_values     = false
    cache_policy_id          = "4135ea2d-6df8-44a3-9df3-4b5a84be39ad" # CachingDisabled (dinamik WP)
    origin_request_policy_id = "216adef6-5c7f-47e4-b989-5492eafa07d3" # AllViewer
  }

  ordered_cache_behavior = [
    {
      path_pattern           = "/wp-content/uploads/*"
      target_origin_id       = "s3_media"
      viewer_protocol_policy = "redirect-to-https"
      allowed_methods        = ["GET", "HEAD"]
      cached_methods         = ["GET", "HEAD"]
      use_forwarded_values   = false
      cache_policy_id        = "658327ea-f89d-4fab-a63d-7e88639e58f6" # CachingOptimized
    }
  ]

  viewer_certificate = {
    acm_certificate_arn      = module.acm.acm_certificate_arn
    ssl_support_method       = "sni-only"
    minimum_protocol_version = "TLSv1.2_2021"
  }
}

data "aws_iam_policy_document" "media_s3_oac" {
  statement {
    sid       = "AllowCloudFrontServicePrincipalReadOnly"
    effect    = "Allow"
    actions   = ["s3:GetObject"]
    resources = ["${module.media_s3.s3_bucket_arn}/*"]

    principals {
      type        = "Service"
      identifiers = ["cloudfront.amazonaws.com"]
    }

    condition {
      test     = "StringEquals"
      variable = "AWS:SourceArn"
      values   = [module.cloudfront.cloudfront_distribution_arn]
    }
  }
}

resource "aws_s3_bucket_policy" "media_s3_oac" {
  bucket = module.media_s3.s3_bucket_id
  policy = data.aws_iam_policy_document.media_s3_oac.json
}

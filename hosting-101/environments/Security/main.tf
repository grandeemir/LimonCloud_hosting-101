data "aws_caller_identity" "current" {}
data "aws_region" "current" {}

resource "random_id" "config_bucket_suffix" {
  byte_length = 4
}

module "security_monitoring" {
  source            = "../../modules/security-monitoring"
  enable_cloudtrail = var.enable_cloudtrail

  name                             = "org-security"
  config_s3_bucket_name            = var.config_s3_bucket_name
  cloudtrail_s3_bucket_name        = var.cloudtrail_s3_bucket_name
  cloudtrail_name                  = var.cloudtrail_name
  cloudtrail_s3_key_prefix         = var.cloudtrail_s3_key_prefix
  cloudtrail_is_organization_trail = var.cloudtrail_is_organization_trail
  cloudtrail_is_multi_region_trail = var.cloudtrail_is_multi_region_trail
  cloudtrail_kms_key_arn           = var.cloudtrail_kms_key_arn
  # Security (delegated admin) hesabında organizasyon genelini otomatik açmak için:
  guardduty_auto_enable_organization_members = "ALL"
  security_hub_auto_enable_organization      = true
  config_s3_key_prefix                       = null
  dev_account_id                             = var.dev_account_id
  dev_account_email                          = var.dev_account_email
  log_archive_account_id                     = var.log_archive_account_id
  log_archive_account_email                  = var.log_archive_account_email
  prod_account_id                            = var.prod_account_id
  prod_account_email                         = var.prod_account_email
  management_account_id                      = var.management_account_id
  management_account_email                   = var.management_account_email

  tags = local.tags
}

module "security_alerting" {
  source = "../../modules/security-alerting"

  name            = "org"
  email_endpoints = var.email_endpoints

  tags = local.tags
}
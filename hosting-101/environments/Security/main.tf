resource "random_id" "config_bucket_suffix" {
  byte_length = 4
}

module "security_monitoring" {
  source = "../../modules/security-monitoring"

  name                  = "org-security"
  config_s3_bucket_name = var.config_s3_bucket_name

  # Security (delegated admin) hesabında organizasyon genelini otomatik açmak için:
  guardduty_auto_enable_organization_members = "ALL"
  security_hub_auto_enable_organization      = true
  config_s3_key_prefix                          = null

  tags = local.tags
}

module "security_alerting" {
  source = "../../modules/security-alerting"

  name            = "org"
  email_endpoints = ["emircanozkara10@gmail.com"]

  tags = local.tags
}
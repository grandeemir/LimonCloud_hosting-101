locals {
  common_tags = {
    project     = var.project_name
    Environment = "security"
    ManagedBy   = "terraform"
    Owner       = "grandeemir"
    Component   = "security-monitoring"
  }
}

locals {
  tags = merge(local.common_tags, var.tags)
}

locals {
  config_bucket_name  = "limoncloud-hosting-101-log-monitoring-config-cc4a59c6"
  config_3_key_prefix = null # 1. adımda Prefix null değilse tırnak içinde onu yaz
}

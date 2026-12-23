locals {
  common_tags = {
    Environment = "Log"
    Project     = "LimonCloud-hosting-101"
  }
}

locals {
  tags = merge(local.common_tags, {
    Name = "${var.project_name}-log-monitoring"
  })
}

locals {
  config_bucket_name = "${var.project_name}-log-monitoring-config-${random_id.config_bucket_suffix.hex}"
}

locals {
  cloudtrail_bucket_name = "${var.project_name}-log-monitoring-cloudtrail-${random_id.cloudtrail_bucket_suffix.hex}"
}
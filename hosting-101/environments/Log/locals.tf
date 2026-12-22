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
  # Config logu gönderecek tüm kaynak hesap ID'leri (merkezi log/security hesabı dahil)
  config_source_account_ids = [
    "503601774334",
    "342073903537",
    "464587537924",
  ]
}

locals {
  tags = {
    Project     = "hosting-101"
    Environment = "prod"
    ManagedBy   = "Terraform"
  }
}

locals {
  common_tags = merge(var.tags, {
    Project     = var.project_name
    Environment = var.environment
    ManagedBy   = "Terraform"
  })
}
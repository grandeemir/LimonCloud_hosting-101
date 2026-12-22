locals {
    tags = merge(var.tags, {
        Project     = var.project_name
        Environment = var.environment
        ManagedBy   = "Terraform"
    })
}
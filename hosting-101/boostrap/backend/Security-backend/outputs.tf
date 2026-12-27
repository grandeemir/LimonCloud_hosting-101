output "backend_bucket_name" {
  description = "Name of the S3 bucket storing Terraform remote state and native S3 lockfiles."
  value       = aws_s3_bucket.terraform_state.id
}

output "backend_bucket_arn" {
  description = "ARN of the S3 bucket storing Terraform remote state."
  value       = aws_s3_bucket.terraform_state.arn
}

output "aws_region" {
  description = "AWS region where the Terraform remote state bucket is hosted."
  value       = var.aws_region
}

output "security_backend_config" {
  description = "Partial S3 backend configuration values for the security environment (use with terraform init -backend-config)."
  value = {
    bucket       = aws_s3_bucket.terraform_state.id
    key          = "tfstate/environment/security/terraform.tfstate"
    region       = var.aws_region
    encrypt      = true
    use_lockfile = true
  }
}


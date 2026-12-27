variable "aws_region" {
  description = "AWS region where the Terraform remote state S3 bucket will be created."
  type        = string
  default     = "us-east-1"

  validation {
    condition     = can(regex("^[a-z]{2}-[a-z]+-[0-9]+$", var.aws_region))
    error_message = "aws_region must be a valid AWS region identifier (for example, us-east-1)."
  }
}

variable "aws_profile" {
  description = "AWS CLI profile to use for authentication."
  type        = string
  default     = "prod"
}

variable "project_name" {
  description = "Short project identifier used for naming and tagging resources."
  type        = string
  default     = "limoncloud-hosting-101-dev"
}

variable "noncurrent_version_ia_transition_days" {
  description = "Number of days after which noncurrent Terraform state versions transition to STANDARD_IA storage."
  type        = number
  default     = 30

  validation {
    condition     = var.noncurrent_version_ia_transition_days >= 30
    error_message = "STANDARD_IA transition requires at least 30 days."
  }
}

variable "noncurrent_version_glacier_transition_days" {
  description = "Number of days after which noncurrent Terraform state versions transition to GLACIER_IR storage."
  type        = number
  default     = 90

  validation {
    condition     = var.noncurrent_version_glacier_transition_days > var.noncurrent_version_ia_transition_days
    error_message = "noncurrent_version_glacier_transition_days must be greater than noncurrent_version_ia_transition_days."
  }
}

variable "noncurrent_version_expiration_days" {
  description = "Number of days after which noncurrent Terraform state versions become eligible for expiration (subject to newer_noncurrent_versions_to_retain)."
  type        = number
  default     = 365

  validation {
    condition     = var.noncurrent_version_expiration_days >= 180 && var.noncurrent_version_expiration_days > var.noncurrent_version_glacier_transition_days
    error_message = "noncurrent_version_expiration_days must be at least 180 days and greater than noncurrent_version_glacier_transition_days."
  }
}

variable "newer_noncurrent_versions_to_retain" {
  description = "Minimum number of most recent noncurrent state versions to always retain before older versions can expire."
  type        = number
  default     = 30

  validation {
    condition     = var.newer_noncurrent_versions_to_retain >= 30
    error_message = "newer_noncurrent_versions_to_retain must be at least 30 to preserve rollback history."
  }
}

variable "abort_incomplete_multipart_upload_days" {
  description = "Number of days after which incomplete multipart uploads are aborted."
  type        = number
  default     = 7

  validation {
    condition     = var.abort_incomplete_multipart_upload_days >= 1 && var.abort_incomplete_multipart_upload_days <= 30
    error_message = "abort_incomplete_multipart_upload_days must be between 1 and 30."
  }
}

variable "additional_tags" {
  description = "Additional custom tags to merge onto all created resources."
  type        = map(string)
  default     = {}
}

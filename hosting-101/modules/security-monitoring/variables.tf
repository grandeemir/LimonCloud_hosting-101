variable "name" {
  description = "Name prefix for IAM roles and AWS Config resources."
  type        = string
}

################################################################################
# GuardDuty
################################################################################

variable "enable_guardduty" {
  description = "Enable AWS GuardDuty threat detection."
  type        = bool
  default     = true
}

variable "guardduty_finding_frequency" {
  description = "Frequency of updated finding notifications: FIFTEEN_MINUTES, ONE_HOUR or SIX_HOURS."
  type        = string
  default     = "FIFTEEN_MINUTES"

  validation {
    condition     = contains(["FIFTEEN_MINUTES", "ONE_HOUR", "SIX_HOURS"], var.guardduty_finding_frequency)
    error_message = "guardduty_finding_frequency must be FIFTEEN_MINUTES, ONE_HOUR or SIX_HOURS."
  }
}

variable "guardduty_auto_enable_organization_members" {
  description = "Auto-enable GuardDuty for organization members (run in the delegated admin Security account): ALL, NEW or NONE."
  type        = string
  default     = "ALL"

  validation {
    condition     = var.guardduty_auto_enable_organization_members == null || contains(["ALL", "NEW", "NONE"], var.guardduty_auto_enable_organization_members)
    error_message = "Must be ALL, NEW, NONE or null."
  }
}

################################################################################
# Security Hub
################################################################################

variable "enable_security_hub" {
  description = "Enable AWS Security Hub."
  type        = bool
  default     = true
}

variable "enable_cis_standard" {
  description = "Subscribe to the CIS AWS Foundations Benchmark v1.4.0 standard."
  type        = bool
  default     = true
}

variable "enable_fsbp_standard" {
  description = "Subscribe to the AWS Foundational Security Best Practices standard."
  type        = bool
  default     = true
}

variable "security_hub_auto_enable_organization" {
  description = "Auto-enable Security Hub for all organization accounts (run in the delegated admin Security account)."
  type        = bool
  default     = true
}

################################################################################
# AWS Config
################################################################################

variable "enable_config" {
  description = "Enable AWS Config compliance recorder and delivery channel."
  type        = bool
  default     = true
}

variable "config_s3_bucket_name" {
  description = "S3 bucket name for AWS Config snapshots and history (required when enable_config is true)."
  type        = string
}

variable "config_s3_key_prefix" {
  description = "Optional S3 key prefix for AWS Config delivery."
  type        = string
}

variable "config_include_global_resources" {
  description = "Record global resources such as IAM (enable in one primary region only to avoid duplicate costs)."
  type        = bool
  default     = true
}

variable "tags" {
  description = "Tags applied to all resources."
  type        = map(string)
  default     = {}
}

variable "enable_cloudtrail" {
  description = "Enable AWS CloudTrail for organization-wide logging."
  type        = bool
}

variable "cloudtrail_s3_key_prefix" {
  description = "S3 bucket name for AWS CloudTrail logs (required when enable_cloudtrail is true)."
  type        = string
}

variable "cloudtrail_s3_bucket_name" {
  description = "S3 bucket name for AWS CloudTrail logs (required when enable_cloudtrail is true)."
  type        = string
}

variable "cloudtrail_is_organization_trail" {
  description = "Indicates if the CloudTrail is an organization trail (required when enable_cloudtrail is true)."
  type        = bool
}

variable "cloudtrail_is_multi_region_trail" {
  description = "Indicates if the CloudTrail is a multi-region trail (required when enable_cloudtrail is true)."
  type        = bool
}

variable "cloudtrail_name" {
  description = "Name of the CloudTrail (required when enable_cloudtrail is true)."
  type        = string
}

variable "cloudtrail_kms_key_arn" {
  description = "KMS key ARN for encrypting CloudTrail logs (optional)."
  type        = string
  default     = null
}

variable "dev_account_id" {
  description = "AWS account ID for the Dev account."
  type        = string
}

variable "dev_account_email" {
  description = "Email address for the Dev account."
  type        = string
}

variable "log_archive_account_id" {
  description = "AWS account ID for the Log Archive account."
  type        = string
}

variable "log_archive_account_email" {
  description = "Email address for the Log Archive account."
  type        = string
}

variable "prod_account_id" {
  description = "AWS account ID for the Prod account."
  type        = string
}

variable "prod_account_email" {
  description = "Email address for the Prod account."
  type        = string
}

variable "management_account_id" {
  description = "AWS account ID for the Management account."
  type        = string
}

variable "management_account_email" {
  description = "Email address for the Management account."
  type        = string
}
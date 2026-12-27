variable "aws_region" {
  type = string
}

variable "aws_profile" {
  description = "AWS CLI profile to use for authentication."
  type        = string
}

variable "project_name" {
  description = "Short project identifier used for naming and tagging resources."
  type        = string
}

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

}

variable "guardduty_finding_frequency" {
  description = "Frequency of updated finding notifications: FIFTEEN_MINUTES, ONE_HOUR or SIX_HOURS."
  type        = string

  validation {
    condition     = contains(["FIFTEEN_MINUTES", "ONE_HOUR", "SIX_HOURS"], var.guardduty_finding_frequency)
    error_message = "guardduty_finding_frequency must be FIFTEEN_MINUTES, ONE_HOUR or SIX_HOURS."
  }
}

variable "guardduty_auto_enable_organization_members" {
  description = "Auto-enable GuardDuty for organization members (run in the delegated admin Security account): ALL, NEW or NONE."
  type        = string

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
}

variable "enable_cis_standard" {
  description = "Subscribe to the CIS AWS Foundations Benchmark v1.4.0 standard."
  type        = bool
}

variable "enable_fsbp_standard" {
  description = "Subscribe to the AWS Foundational Security Best Practices standard."
  type        = bool
}

variable "security_hub_auto_enable_organization" {
  description = "Auto-enable Security Hub for all organization accounts (run in the delegated admin Security account)."
  type        = bool
}

################################################################################
# AWS Config
################################################################################

variable "enable_config" {
  description = "Enable AWS Config compliance recorder and delivery channel."
  type        = bool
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
}

variable "tags" {
  description = "Tags applied to all resources."
  type        = map(string)
  default     = {}
}

variable "dev_account_id" {
  description = "AWS account ID for the dev account."
  type        = string
}

variable "log_archive_account_id" {
  description = "AWS account ID for the log archive account."
  type        = string
}

variable "prod_account_id" {
  description = "AWS account ID for the prod account."
  type        = string
}

variable "management_account_id" {
  description = "AWS account ID for the management account."
  type        = string
}

variable "email_endpoints" {
  description = "List of email addresses to receive security alerts."
  type        = list(string)
}

variable "dev_account_email" {
  description = "Email address for the dev account."
  type        = string
}

variable "log_archive_account_email" {
  description = "Email address for the log archive account."
  type        = string
}

variable "prod_account_email" {
  description = "Email address for the prod account."
  type        = string
}

variable "management_account_email" {
  description = "Email address for the management account."
  type        = string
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

variable "cloudtrail_name" {
  description = "Name of the CloudTrail trail (required when enable_cloudtrail is true)."
  type        = string
}

variable "cloudtrail_kms_key_arn" {
  description = "The ARN of the KMS key used to encrypt the CloudTrail logs (required when enable_cloudtrail is true)."
  type        = string
}

variable "cloudtrail_is_multi_region_trail" {
  description = "Indicates if the CloudTrail is a multi-region trail (required when enable_cloudtrail is true)."
  type        = bool
}

variable "managament_account_region" {
  description = "AWS region for the management account."
  type        = string
}

variable "managament_account_profile" {
  description = "AWS CLI profile for the management account."
  type        = string
}

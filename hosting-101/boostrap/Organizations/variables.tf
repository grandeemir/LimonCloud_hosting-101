variable "create_organization" {
  description = "Create the organization. Set false to manage OUs/accounts in an existing organization."
  type        = bool
  default     = true
}

variable "feature_set" {
  description = "ALL or CONSOLIDATED_BILLING."
  type        = string
  default     = "ALL"
}

variable "aws_service_access_principals" {
  description = "Service principals with trusted access to the organization."
  type        = list(string)
  default = [
    "cloudtrail.amazonaws.com",
    "config.amazonaws.com",
    "config-multiaccountsetup.amazonaws.com",
    "guardduty.amazonaws.com",
    "securityhub.amazonaws.com",
    "malware-protection.guardduty.amazonaws.com",
    "backup.amazonaws.com",
    "sso.amazonaws.com",
  ]
}

variable "enabled_policy_types" {
  description = "Policy types to enable (e.g. SERVICE_CONTROL_POLICY, TAG_POLICY, BACKUP_POLICY)."
  type        = list(string)
  default     = ["SERVICE_CONTROL_POLICY"]
}

variable "organizational_units" {
  description = "Names of the top-level OUs to create under the root."
  type        = list(string)
  default     = []
}

variable "accounts" {
  description = "Member accounts keyed by account name. ou must match an entry in organizational_units."
  type = map(object({
    email             = string
    ou                = string
    close_on_deletion = optional(bool, false)
    tags              = optional(map(string), {})
  }))
  default = {}
}

variable "service_control_policies" {
  description = "SCPs keyed by name. targets are OU names, account names or \"root\"."
  type = map(object({
    description = optional(string, "")
    content     = string
    targets     = list(string)
  }))
  default = {}
}

variable "delegated_administrators" {
  description = "Delegated administrators: account (account name from var.accounts or 12-digit ID) and service principal."
  type = list(object({
    account           = string
    service_principal = string
  }))
  default = []
}

variable "tags" {
  description = "Tags applied to all resources."
  type        = map(string)
  default     = {}
}

variable "region" {
  description = "AWS region for the provider."
  type        = string
}

variable "profile" {
  description = "AWS CLI profile for the provider."
  type        = string
}
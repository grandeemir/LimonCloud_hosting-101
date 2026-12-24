variable "project_name" {
  type        = string
  default     = "limoncloud-hosting-101"
}
variable "aws_profile" {
  type = string
}

variable "aws_region" {
  type = string
}

variable "noncurrent_version_glacier_transition_days" {
  type = number
  default = 90
}

variable "additional_tags" {
  type = map(string)
  default = {}
}

variable "cloudtrail_source_account_id" {
  type = string
}

variable "ou_ids" {
  type = string
}

variable "config_source_account_ids" {
  type = list(string)
}

variable "management_account_id" {
  type = string
}

variable "security_account_id" {
  type = string
}
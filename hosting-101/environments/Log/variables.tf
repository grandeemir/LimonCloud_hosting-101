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
}

variable "additional_tags" {
  type = map(string)
  default = {}
}
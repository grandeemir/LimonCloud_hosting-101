variable "tags" {
  description = "Tags applied to all resources."
  type        = map(string)
  default     = {}
}

variable "project_name" {
  description = "Project name for tagging."
  type        = string
}

variable "aws_profile" {
  description = "AWS profile to use for this environment."
  type        = string
}

variable "aws_region" {
  description = "AWS region to use for this environment."
  type        = string
}

variable "environment" {
  description = "Environment name for tagging."
  type        = string
}

variable "route53_zone_id" {
  description = "Route 53 Hosted Zone ID for hosting-101.com"
  type        = string
}

variable "origin_verify_header_value" {
  description = "Secret header value to restrict ALB access to CloudFront only"
  type        = string
  sensitive   = true
}

variable "domain_name" {
  description = "Domain name for the ACM certificate."
  type        = string
  default     = "dev.hosting-101.site"
}

variable "subject_alternative_names" {
  description = "Subject alternative names for the ACM certificate."
  type        = string
  default     = ["*.hosting-101.site"]
}
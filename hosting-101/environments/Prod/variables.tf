variable "project_name" {
  default = "hosting-101"
  type    = string
}

variable "environment" {
  type    = string
  default = "prod"
}

variable "region" {
  type    = string
  default = "us-east-1"
}

variable "domain_name" {
  type = string
}

variable "route53_zone_id" {
  type = string
}

variable "origin_verify_header_value" {
  type = string
}

variable "tags" {
  type = map(string)
  default = {
    Project     = "hosting-101"
    Environment = "prod"
    ManagedBy   = "Terraform"
  }
}

variable "aws_region" {
  type    = string
  default = "us-east-1"
}

variable "aws_profile" {
  type    = string
}

variable "aws_management_region" {
  type    = string
  default = "us-east-1"
}

variable "aws_management_profile" {
  type    = string
}
variable "project_name" {
  type = string
}

variable "environment" {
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

variable "rate_limit" {
  description = "5 dakikada IP başına maksimum istek sayısı"
  type        = number
  default     = 2000
}
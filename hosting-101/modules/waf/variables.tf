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
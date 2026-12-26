terraform {
  required_version = ">= 1.5.0"

  required_providers {
    aws = {
      source  = "hashicorp/aws"
      version = ">= 5.70"
    }
  }
  backend "s3" {
    bucket         = "my-terraform-state-f841ce30"
    key            = "organizations/terraform.tfstate"
    region         = "us-east-1"
    use_lockfile     = true
    encrypt         = true
}
}
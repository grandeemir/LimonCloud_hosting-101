terraform {
  required_version = "~> 1.17.0, < 2.0.0"

  required_providers {
    aws = {
      source  = "hashicorp/aws"
      version = "~> 5.0"
    }
  }

  backend "s3" {
    bucket         = "hosting-101-terraform-state-3ef90e3f"
    key            = "hosting-101/environments/Dev/terraform.tfstate"
    region         = "us-east-1"
    use_lockfile   = true
    encrypt        = true
    profile        = "dev"
}
}
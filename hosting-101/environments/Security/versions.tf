terraform {
  required_version = "~> 1.17.0, < 2.0.0"
  
  required_providers {
    aws = {
      source  = "hashicorp/aws"
      version = "~> 6.0"
    }
  }
  backend "s3" {
    bucket         = "limoncloud-hosting-101-security-terraform-state-5cc55d62"
    key            = "tfstate/environment/security/terraform.tfstate"
    region         = "us-east-1"
    profile        = "security"
    encrypt        = true
    use_lockfile   = true
  }
}
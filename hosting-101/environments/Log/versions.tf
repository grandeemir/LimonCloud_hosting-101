terraform {
  required_version = "~> 1.17.0, < 2.0.0"

  required_providers {
    aws = {
        source  = "hashicorp/aws"
        version = "~> 6.0"
    }
  }
  backend "s3" {
    bucket         = "limoncloud-hosting-101-log-terraform-state-fc8e15cf"
    key            = "tfstate/environment/log/terraform.tfstate"
    region         = "us-east-1"
    profile        = "log"
    encrypt        = true
    use_lockfile   = true
  }
}
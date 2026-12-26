terraform {
  required_version = "~> 1.17.0, < 2.0.0 "

  required_providers {
    aws = {
        source  = "hashicorp/aws"
        version = "~> 6.0"
    }
  }
  backend "s3" {
    bucket         = "limoncloud-hosting-101-prod-terraform-state-e137c97b"
    key            = "hosting-101/prod/terraform.tfstate"
    region         = "us-east-1"
    profile        = "prod"
    encrypt        = true
    use_lockfile     = true
}
}
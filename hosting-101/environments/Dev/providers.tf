provider "aws" {
  alias   = "us_east_1"
  region  = var.aws_region
  profile = var.aws_profile
}
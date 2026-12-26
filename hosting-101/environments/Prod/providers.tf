provider "aws" {
  region  = var.aws_region
  profile = var.aws_profile
}

provider "aws" {
  alias   = "management"
  region  = var.aws_management_region
  profile = var.aws_management_profile
}

provider "aws" {
  alias   = "us_east_1"
  region  = "us-east-1"
  profile = "prod" # hangi ortamda çalışıyorsan onun profili
}
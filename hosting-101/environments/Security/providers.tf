provider "aws" {
  region  = var.aws_region
  profile = var.aws_profile
  default_tags {
    tags = local.common_tags
  }
}

provider "aws" {
  alias   = "management"
  region  = var.managament_account_region
  profile = var.managament_account_profile
  default_tags {
    tags = local.common_tags
  }
}

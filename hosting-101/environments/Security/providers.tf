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

provider "aws" {
  alias   = "mgmt_cfg"
  region  = "us-east-1"
  profile = "default"
}

provider "aws" {
  alias   = "log_cfg"
  region  = "us-east-1"
  profile = "default"
  assume_role {
    role_arn = "arn:aws:iam::${var.log_archive_account_id}:role/OrganizationAccountAccessRole"
  }
}

provider "aws" {
  alias   = "prod_cfg"
  region  = "us-east-1"
  profile = "default"
  assume_role {
    role_arn = "arn:aws:iam::${var.prod_account_id}:role/OrganizationAccountAccessRole"
  }
}

provider "aws" {
  alias   = "dev_cfg"
  region  = "us-east-1"
  profile = "default"
  assume_role {
    role_arn = "arn:aws:iam::${var.dev_account_id}:role/OrganizationAccountAccessRole"
  }
}
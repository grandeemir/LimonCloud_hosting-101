data "aws_caller_identity" "current" {}
data "aws_region" "current" {}
data "aws_partition" "current" {}

locals {
  region    = data.aws_region.current.id
  partition = data.aws_partition.current.partition
}

################################################################################
# GuardDuty
################################################################################

resource "aws_guardduty_detector" "this" {
  count = var.enable_guardduty ? 1 : 0

  enable                       = true
  finding_publishing_frequency = var.guardduty_finding_frequency
  tags                         = var.tags
}

resource "aws_guardduty_organization_configuration" "this" {
  count = var.enable_guardduty && var.guardduty_auto_enable_organization_members != null ? 1 : 0

  detector_id                      = aws_guardduty_detector.this[0].id
  auto_enable_organization_members = var.guardduty_auto_enable_organization_members
}

################################################################################
# Security Hub
################################################################################

resource "aws_securityhub_account" "this" {
  count = var.enable_security_hub ? 1 : 0

  enable_default_standards  = false
  control_finding_generator = "SECURITY_CONTROL"
  auto_enable_controls      = true
}

resource "aws_securityhub_standards_subscription" "cis" {
  count = var.enable_security_hub && var.enable_cis_standard ? 1 : 0

  standards_arn = "arn:${local.partition}:securityhub:${local.region}::standards/cis-aws-foundations-benchmark/v/1.4.0"

  depends_on = [aws_securityhub_account.this]
}

resource "aws_securityhub_standards_subscription" "fsbp" {
  count = var.enable_security_hub && var.enable_fsbp_standard ? 1 : 0

  standards_arn = "arn:${local.partition}:securityhub:${local.region}::standards/aws-foundational-security-best-practices/v/1.0.0"

  depends_on = [aws_securityhub_account.this]
}

resource "aws_securityhub_organization_configuration" "this" {
  count = var.enable_security_hub && var.security_hub_auto_enable_organization ? 1 : 0

  auto_enable           = true
  auto_enable_standards = "DEFAULT"

  depends_on = [aws_securityhub_account.this]
}

################################################################################
# AWS Config
################################################################################

data "aws_iam_policy_document" "config_assume" {
  statement {
    actions = ["sts:AssumeRole"]

    principals {
      type        = "Service"
      identifiers = ["config.amazonaws.com"]
    }
  }
}

resource "aws_iam_role" "config" {
  count = var.enable_config ? 1 : 0

  name               = "${var.name}-aws-config"
  assume_role_policy = data.aws_iam_policy_document.config_assume.json
  tags               = var.tags
}

resource "aws_iam_role_policy_attachment" "config" {
  count = var.enable_config ? 1 : 0

  role       = aws_iam_role.config[0].name
  policy_arn = "arn:${local.partition}:iam::aws:policy/service-role/AWS_ConfigRole"
}

data "aws_iam_policy_document" "config_s3" {
  count = var.enable_config ? 1 : 0

  statement {
    actions = ["s3:PutObject"]
    resources = [
      var.config_s3_key_prefix == null || var.config_s3_key_prefix == ""
      ? "arn:${local.partition}:s3:::${var.config_s3_bucket_name}/AWSLogs/*"
      : "arn:${local.partition}:s3:::${var.config_s3_bucket_name}/${var.config_s3_key_prefix}/*"
    ]

    condition {
      test     = "StringEquals"
      variable = "s3:x-amz-acl"
      values   = ["bucket-owner-full-control"]
    }
  }

  statement {
    actions   = ["s3:GetBucketAcl"]
    resources = ["arn:${local.partition}:s3:::${var.config_s3_bucket_name}"]
  }
}

resource "aws_iam_role_policy" "config_s3" {
  count = var.enable_config ? 1 : 0

  name   = "s3-delivery"
  role   = aws_iam_role.config[0].id
  policy = data.aws_iam_policy_document.config_s3[0].json
}

resource "aws_config_configuration_recorder" "this" {
  count = var.enable_config ? 1 : 0

  name     = "${var.name}-recorder"
  role_arn = "arn:aws:iam::${data.aws_caller_identity.current.account_id}:role/aws-service-role/config.amazonaws.com/AWSServiceRoleForConfig"

  recording_group {
    all_supported                 = true
    include_global_resource_types = var.config_include_global_resources
  }

  lifecycle {
    precondition {
      condition     = var.config_s3_bucket_name != null
      error_message = "config_s3_bucket_name is required when enable_config is true."
    }
  }
}

resource "aws_config_delivery_channel" "this" {
  count = var.enable_config ? 1 : 0

  name           = "${var.name}-delivery"
  s3_bucket_name = var.config_s3_bucket_name
  s3_key_prefix  = var.config_s3_key_prefix

  snapshot_delivery_properties {
    delivery_frequency = "TwentyFour_Hours"
  }

  depends_on = [aws_config_configuration_recorder.this]
}

resource "aws_config_configuration_recorder_status" "this" {
  count = var.enable_config ? 1 : 0

  name       = aws_config_configuration_recorder.this[0].name
  is_enabled = true

  depends_on = [aws_config_delivery_channel.this]
}

################################################################################
# CloudTrail
################################################################################  

resource "aws_cloudtrail" "organization" {
  count          = var.enable_cloudtrail ? 1 : 0
  name           = var.cloudtrail_name
  s3_bucket_name = var.cloudtrail_s3_bucket_name
  s3_key_prefix  = var.cloudtrail_s3_key_prefix

  is_organization_trail         = true
  is_multi_region_trail         = true
  include_global_service_events = true
  enable_log_file_validation    = true
  enable_logging                = true

  # Bucket SSE-S3 (AES256) kullandığı için varsayılan olarak null
  kms_key_id = var.cloudtrail_kms_key_arn

  # Yalnızca Management Events (ilk organizasyon trail'i için ücretsiz katman)
  event_selector {
    read_write_type           = "All"
    include_management_events = true
  }

  tags = merge(var.tags, {
    Name = var.cloudtrail_name
  })
}


resource "aws_securityhub_member" "dev" {
  account_id = var.dev_account_id
  email      = var.dev_account_email
  invite     = false
}

resource "aws_securityhub_member" "log_archive" {
  account_id = var.log_archive_account_id
  email      = var.log_archive_account_email
  invite     = false
}

resource "aws_securityhub_member" "prod" {
  account_id = var.prod_account_id
  email      = var.prod_account_email
  invite     = false
}

resource "aws_securityhub_member" "management" {
  account_id = var.management_account_id
  email      = var.management_account_email
  invite     = false
}

resource "aws_ssm_service_setting" "block_public_sharing" {
  setting_id    = "arn:aws:ssm:${data.aws_region.current.id}:${data.aws_caller_identity.current.account_id}:servicesetting/ssm/documents/console/public-sharing-permission"
  setting_value = "Disable"
}


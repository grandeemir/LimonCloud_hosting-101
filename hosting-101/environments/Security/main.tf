resource "random_id" "config_bucket_suffix" {
  byte_length = 4
}

module "security_monitoring" {
  source = "../../modules/security-monitoring"

  name                  = "org-security"
  config_s3_bucket_name = var.config_s3_bucket_name
  cloudtrail_s3_bucket_name = var.cloudtrail_s3_bucket_name
  cloudtrail_s3_key_prefix = var.cloudtrail_s3_key_prefix

  # Security (delegated admin) hesabında organizasyon genelini otomatik açmak için:
  guardduty_auto_enable_organization_members = "ALL"
  security_hub_auto_enable_organization      = true
  config_s3_key_prefix                          = null

  tags = local.tags
}

module "security_alerting" {
  source = "../../modules/security-alerting"

  name            = "org"
  email_endpoints = var.email_endpoints

  tags = local.tags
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

data "aws_caller_identity" "current" {}

resource "aws_iam_role" "config_recorder" {
  name = "org-aws-config-recorder-role"

  assume_role_policy = jsonencode({
    Version = "2012-10-17"
    Statement = [{
      Effect    = "Allow"
      Principal = { Service = "config.amazonaws.com" }
      Action    = "sts:AssumeRole"
    }]
  })
}

resource "aws_iam_role_policy_attachment" "config_recorder" {
  role       = aws_iam_role.config_recorder.name
  policy_arn = "arn:aws:iam::aws:policy/service-role/AWS_ConfigRole"
}

resource "aws_iam_role_policy" "config_s3_delivery" {
  name = "org-aws-config-s3-delivery"
  role = aws_iam_role.config_recorder.id

  policy = jsonencode({
    Version = "2012-10-17"
    Statement = [
      {
        Effect   = "Allow"
        Action   = ["s3:PutObject"]
        Resource = "arn:aws:s3:::limoncloud-hosting-101-log-monitoring-config-cc4a59c6/AWSLogs/${data.aws_caller_identity.current.account_id}/Config/*"
      },
      {
        Effect   = "Allow"
        Action   = ["s3:GetBucketAcl", "s3:ListBucket", "s3:GetBucketLocation"]
        Resource = "arn:aws:s3:::limoncloud-hosting-101-log-monitoring-config-cc4a59c6"
      }
    ]
  })
}

resource "aws_config_configuration_recorder" "this" {
  name     = "org-config-recorder"
  role_arn = aws_iam_role.config_recorder.arn

  recording_group {
    all_supported                 = true
    include_global_resource_types = true # Yalnızca tek bölgede (us-east-1) true bırak
  }
}

resource "aws_config_delivery_channel" "this" {
  name           = "org-config-delivery"
  s3_bucket_name = "limoncloud-hosting-101-log-monitoring-config-cc4a59c6"
  # Bucket policy'de prefix olmadığı için s3_key_prefix ekleme

  depends_on = [aws_config_configuration_recorder.this]
}

resource "aws_config_configuration_recorder_status" "this" {
  name       = aws_config_configuration_recorder.this.name
  is_enabled = true

  depends_on = [aws_config_delivery_channel.this]
}
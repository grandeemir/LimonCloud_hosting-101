resource "aws_config_configuration_recorder" "mgmt" {
  provider = aws.mgmt_cfg
  name     = "org-security-recorder"
  role_arn = "arn:aws:iam::${var.management_account_id}:role/aws-service-role/config.amazonaws.com/AWSServiceRoleForConfig"

  recording_group {
    all_supported                 = true
    include_global_resource_types = true
  }
}

resource "aws_config_delivery_channel" "mgmt" {
  provider       = aws.mgmt_cfg
  name           = "org-security-delivery"
  s3_bucket_name = var.config_s3_bucket_name
  s3_key_prefix  = var.config_s3_key_prefix
  depends_on     = [aws_config_configuration_recorder.mgmt]
}

resource "aws_config_configuration_recorder_status" "mgmt" {
  provider   = aws.mgmt_cfg
  name       = aws_config_configuration_recorder.mgmt.name
  is_enabled = true
  depends_on = [aws_config_delivery_channel.mgmt]
}

# --- 2. Log Archive ---

resource "aws_config_configuration_recorder" "log_archive" {
  provider = aws.log_cfg
  name     = "org-security-recorder"
  role_arn = "arn:aws:iam::${var.log_archive_account_id}:role/aws-service-role/config.amazonaws.com/AWSServiceRoleForConfig"

  recording_group {
    all_supported                 = true
    include_global_resource_types = true
  }
}

resource "aws_config_delivery_channel" "log_archive" {
  provider       = aws.log_cfg
  name           = "org-security-delivery"
  s3_bucket_name = var.config_s3_bucket_name
  s3_key_prefix  = var.config_s3_key_prefix
  depends_on     = [aws_config_configuration_recorder.log_archive]
}

resource "aws_config_configuration_recorder_status" "log_archive" {
  provider   = aws.log_cfg
  name       = aws_config_configuration_recorder.log_archive.name
  is_enabled = true
  depends_on = [aws_config_delivery_channel.log_archive]
}

# --- 3. PROD ---

resource "aws_config_configuration_recorder" "prod" {
  provider = aws.prod_cfg
  name     = "org-security-recorder"
  role_arn = "arn:aws:iam::${var.prod_account_id}:role/aws-service-role/config.amazonaws.com/AWSServiceRoleForConfig"

  recording_group {
    all_supported                 = true
    include_global_resource_types = true
  }
}

resource "aws_config_delivery_channel" "prod" {
  provider       = aws.prod_cfg
  name           = "org-security-delivery"
  s3_bucket_name = var.config_s3_bucket_name
  s3_key_prefix  = var.config_s3_key_prefix
  depends_on     = [aws_config_configuration_recorder.prod]
}

resource "aws_config_configuration_recorder_status" "prod" {
  provider   = aws.prod_cfg
  name       = aws_config_configuration_recorder.prod.name
  is_enabled = true
  depends_on = [aws_config_delivery_channel.prod]
}

# --- 4. DEV ---

resource "aws_config_configuration_recorder" "dev" {
  provider = aws.dev_cfg
  name     = "org-security-recorder"
  role_arn = "arn:aws:iam::${var.dev_account_id}:role/aws-service-role/config.amazonaws.com/AWSServiceRoleForConfig"

  recording_group {
    all_supported                 = true
    include_global_resource_types = true
  }
}

resource "aws_config_delivery_channel" "dev" {
  provider       = aws.dev_cfg
  name           = "org-security-delivery"
  s3_bucket_name = var.config_s3_bucket_name
  s3_key_prefix  = var.config_s3_key_prefix
  depends_on     = [aws_config_configuration_recorder.dev]
}

resource "aws_config_configuration_recorder_status" "dev" {
  provider   = aws.dev_cfg
  name       = aws_config_configuration_recorder.dev.name
  is_enabled = true
  depends_on = [aws_config_delivery_channel.dev]
}
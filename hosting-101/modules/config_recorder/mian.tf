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
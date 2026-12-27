resource "aws_cloudtrail" "organization" {
  provider = aws.management

  name                          = var.cloudtrail_name
  s3_bucket_name                = var.cloudtrail_s3_bucket_name
  is_organization_trail         = true
  is_multi_region_trail         = true
  include_global_service_events = true
  enable_log_file_validation    = true
  enable_logging                = true
  cloud_watch_logs_group_arn    = "${aws_cloudwatch_log_group.cloudtrail.arn}:*"
  cloud_watch_logs_role_arn     = aws_iam_role.cloudtrail_cw.arn

  event_selector {
    read_write_type           = "All"
    include_management_events = true
  }
}

resource "aws_cloudwatch_log_group" "cloudtrail" {
  provider          = aws.mgmt_cfg # aws_cloudtrail.organization ile aynı alias olmalı
  name              = "/aws/cloudtrail/limoncloud-hosting-101"
  retention_in_days = 90
}

resource "aws_iam_role" "cloudtrail_cw" {
  provider = aws.mgmt_cfg
  name     = "cloudtrail-cloudwatch-logs-role"

  assume_role_policy = jsonencode({
    Version = "2012-10-17"
    Statement = [
      {
        Effect    = "Allow"
        Principal = { Service = "cloudtrail.amazonaws.com" }
        Action    = "sts:AssumeRole"
      }
    ]
  })
}

resource "aws_iam_role_policy" "cloudtrail_cw" {
  provider = aws.mgmt_cfg
  name     = "cloudtrail-cloudwatch-logs-policy"
  role     = aws_iam_role.cloudtrail_cw.id

  policy = jsonencode({
    Version = "2012-10-17"
    Statement = [
      {
        Effect = "Allow"
        Action = [
          "logs:CreateLogStream",
          "logs:PutLogEvents"
        ]
        Resource = "${aws_cloudwatch_log_group.cloudtrail.arn}:log-stream:*"
      }
    ]
  })
}
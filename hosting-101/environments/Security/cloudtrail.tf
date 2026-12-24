resource "aws_cloudtrail" "organization" {
  provider = aws.management

  name                          = var.cloudtrail_name
  s3_bucket_name                = var.cloudtrail_s3_bucket_name
  is_organization_trail         = true
  is_multi_region_trail         = true
  include_global_service_events = true
  enable_log_file_validation    = true
  enable_logging                = true

  event_selector {
    read_write_type           = "All"
    include_management_events = true
  }
}
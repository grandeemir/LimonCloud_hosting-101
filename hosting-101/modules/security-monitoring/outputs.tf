output "guardduty_detector_id" {
  description = "ID of the GuardDuty detector (null if disabled)."
  value       = try(aws_guardduty_detector.this[0].id, null)
}

output "security_hub_arn" {
  description = "ARN of the Security Hub account (null if disabled)."
  value       = try(aws_securityhub_account.this[0].arn, null)
}

output "config_recorder_name" {
  description = "Name of the AWS Config recorder (null if disabled)."
  value       = try(aws_config_configuration_recorder.this[0].name, null)
}

output "cloudtrail_arn" {
  description = "Oluşturulan Organization CloudTrail ARN'i"
  value       = try(aws_cloudtrail.organization[0].arn, null)
}

output "cloudtrail_home_region" {
  description = "CloudTrail ana bölgesi"
  value       = try(aws_cloudtrail.organization[0].home_region, null)
}
output "sns_topic_arn" {
  description = "ARN of the security alerts SNS topic (pass to cloudtrail alarm_sns_topic_arn)."
  value       = aws_sns_topic.this.arn
}

output "event_rule_arn" {
  description = "ARN of the EventBridge rule filtering Security Hub findings."
  value       = aws_cloudwatch_event_rule.security_hub.arn
}

output "events_log_group_name" {
  description = "CloudWatch log group receiving filtered security events (null if disabled)."
  value       = try(aws_cloudwatch_log_group.events[0].name, null)
}

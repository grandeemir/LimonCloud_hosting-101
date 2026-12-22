variable "name" {
  description = "Name prefix for SNS topic, EventBridge rules, log group and Slack forwarder."
  type        = string
}

variable "kms_key_arn" {
  description = "KMS key ARN for SNS topic encryption (null uses alias/aws/sns)."
  type        = string
  default     = null
}

variable "email_endpoints" {
  description = "Email addresses to subscribe to the security alerts SNS topic."
  type        = list(string)
  default     = []
}

variable "slack_webhook_url" {
  description = "Optional Slack Incoming Webhook URL. When set, a lightweight Lambda forwards SNS alerts to Slack."
  type        = string
  default     = null
  sensitive   = true
}

variable "finding_severities" {
  description = "Security Hub finding severities routed by EventBridge to SNS and CloudWatch."
  type        = list(string)
  default     = ["HIGH", "CRITICAL"]
}

variable "enable_cloudwatch_event_logs" {
  description = "Also send filtered Security Hub events from EventBridge to a CloudWatch log group."
  type        = bool
  default     = true
}

variable "log_retention_days" {
  description = "Retention in days for the filtered security events log group."
  type        = number
  default     = 90
}

variable "tags" {
  description = "Tags applied to all resources."
  type        = map(string)
  default     = {}
}

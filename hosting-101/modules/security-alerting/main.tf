data "aws_caller_identity" "current" {}
data "aws_partition" "current" {}

################################################################################
# SNS topic & subscriptions
################################################################################

resource "aws_sns_topic" "this" {
  name              = "${var.name}-security-alerts"
  kms_master_key_id = coalesce(var.kms_key_arn, "alias/aws/sns")
  tags              = var.tags
}

data "aws_iam_policy_document" "sns" {
  statement {
    sid       = "AllowEventBridgeAndCloudWatch"
    actions   = ["sns:Publish"]
    resources = [aws_sns_topic.this.arn]

    principals {
      type        = "Service"
      identifiers = ["events.amazonaws.com", "cloudwatch.amazonaws.com"]
    }

    condition {
      test     = "StringEquals"
      variable = "aws:SourceAccount"
      values   = [data.aws_caller_identity.current.account_id]
    }
  }
}

resource "aws_sns_topic_policy" "this" {
  arn    = aws_sns_topic.this.arn
  policy = data.aws_iam_policy_document.sns.json
}

resource "aws_sns_topic_subscription" "email" {
  for_each = toset(var.email_endpoints)

  topic_arn = aws_sns_topic.this.arn
  protocol  = "email"
  endpoint  = each.value
}

################################################################################
# EventBridge: Security Hub findings (High/Critical) -> SNS & CloudWatch
################################################################################

resource "aws_cloudwatch_event_rule" "security_hub" {
  name        = "${var.name}-security-hub-findings"
  description = "Route active Security Hub findings matching configured severities"

  event_pattern = jsonencode({
    source      = ["aws.securityhub"]
    detail-type = ["Security Hub Findings - Imported"]
    detail = {
      findings = {
        Severity = {
          Label = var.finding_severities
        }
        Workflow = {
          Status = ["NEW"]
        }
        RecordState = ["ACTIVE"]
      }
    }
  })

  tags = var.tags
}

resource "aws_cloudwatch_event_target" "sns" {
  rule      = aws_cloudwatch_event_rule.security_hub.name
  target_id = "sns"
  arn       = aws_sns_topic.this.arn
}

resource "aws_cloudwatch_log_group" "events" {
  count = var.enable_cloudwatch_event_logs ? 1 : 0

  name              = "/aws/events/${var.name}-security-events"
  retention_in_days = var.log_retention_days
  tags              = var.tags
}

data "aws_iam_policy_document" "events_log_policy" {
  count = var.enable_cloudwatch_event_logs ? 1 : 0

  statement {
    actions   = ["logs:CreateLogStream", "logs:PutLogEvents"]
    resources = ["${aws_cloudwatch_log_group.events[0].arn}:*"]

    principals {
      type        = "Service"
      identifiers = ["events.amazonaws.com", "delivery.logs.amazonaws.com"]
    }
  }
}

resource "aws_cloudwatch_log_resource_policy" "events" {
  count = var.enable_cloudwatch_event_logs ? 1 : 0

  policy_name     = "${var.name}-security-events"
  policy_document = data.aws_iam_policy_document.events_log_policy[0].json
}

resource "aws_cloudwatch_event_target" "cloudwatch" {
  count = var.enable_cloudwatch_event_logs ? 1 : 0

  rule      = aws_cloudwatch_event_rule.security_hub.name
  target_id = "cloudwatch-logs"
  arn       = aws_cloudwatch_log_group.events[0].arn

  depends_on = [aws_cloudwatch_log_resource_policy.events]
}

################################################################################
# Optional Slack forwarder (SNS -> Lambda -> Slack Webhook)
################################################################################

locals {
  enable_slack = var.slack_webhook_url != null
}

data "archive_file" "slack" {
  count = local.enable_slack ? 1 : 0

  type        = "zip"
  output_path = "${path.module}/.slack_forwarder.zip"

  source {
    filename = "index.py"
    content  = <<-EOF
      import json
      import os
      import urllib.request

      def handler(event, context):
          webhook_url = os.environ["SLACK_WEBHOOK_URL"]
          for record in event.get("Records", []):
              sns = record.get("Sns", {})
              subject = sns.get("Subject") or "AWS Security Alert"
              message = sns.get("Message", "")
              try:
                  parsed = json.loads(message)
                  if "AlarmName" in parsed:
                      text = f"*{parsed['AlarmName']}* ({parsed.get('NewStateValue')})\n{parsed.get('NewStateReason', '')}"
                  elif "detail" in parsed and "findings" in parsed["detail"]:
                      f = parsed["detail"]["findings"][0]
                      sev = f.get("Severity", {}).get("Label", "UNKNOWN")
                      text = f"*[{sev}] {f.get('Title', 'Security Hub Finding')}*\nAccount: `{f.get('AwsAccountId')}` | Region: `{f.get('Region')}`\n{f.get('Description', '')}"
                  else:
                      text = f"*{subject}*\n```{json.dumps(parsed, indent=2)[:2500]}```"
              except Exception:
                  text = f"*{subject}*\n{message[:2500]}"

              req = urllib.request.Request(
                  webhook_url,
                  data=json.dumps({"text": text}).encode("utf-8"),
                  headers={"Content-Type": "application/json"},
              )
              urllib.request.urlopen(req, timeout=10)
    EOF
  }
}

data "aws_iam_policy_document" "lambda_assume" {
  statement {
    actions = ["sts:AssumeRole"]

    principals {
      type        = "Service"
      identifiers = ["lambda.amazonaws.com"]
    }
  }
}

resource "aws_iam_role" "slack" {
  count = local.enable_slack ? 1 : 0

  name               = "${var.name}-slack-forwarder"
  assume_role_policy = data.aws_iam_policy_document.lambda_assume.json
  tags               = var.tags
}

resource "aws_iam_role_policy_attachment" "slack_logs" {
  count = local.enable_slack ? 1 : 0

  role       = aws_iam_role.slack[0].name
  policy_arn = "arn:${data.aws_partition.current.partition}:iam::aws:policy/service-role/AWSLambdaBasicExecutionRole"
}

resource "aws_lambda_function" "slack" {
  count = local.enable_slack ? 1 : 0

  function_name    = "${var.name}-slack-forwarder"
  role             = aws_iam_role.slack[0].arn
  handler          = "index.handler"
  runtime          = "python3.12"
  filename         = data.archive_file.slack[0].output_path
  source_code_hash = data.archive_file.slack[0].output_base64sha256
  timeout          = 15

  environment {
    variables = {
      SLACK_WEBHOOK_URL = var.slack_webhook_url
    }
  }

  tags = var.tags
}

resource "aws_lambda_permission" "sns_slack" {
  count = local.enable_slack ? 1 : 0

  statement_id  = "AllowSNSInvoke"
  action        = "lambda:InvokeFunction"
  function_name = aws_lambda_function.slack[0].function_name
  principal     = "sns.amazonaws.com"
  source_arn    = aws_sns_topic.this.arn
}

resource "aws_sns_topic_subscription" "slack" {
  count = local.enable_slack ? 1 : 0

  topic_arn = aws_sns_topic.this.arn
  protocol  = "lambda"
  endpoint  = aws_lambda_function.slack[0].arn

  depends_on = [aws_lambda_permission.sns_slack]
}

output "organization_id" {
  description = "ID of the organization."
  value       = local.organization_id
}

output "organization_arn" {
  description = "ARN of the organization."
  value       = local.organization_arn
}

output "root_id" {
  description = "ID of the organization root."
  value       = local.root_id
}

output "organizational_unit_ids" {
  description = "Map of OU name => ID."
  value       = { for k, v in aws_organizations_organizational_unit.this : k => v.id }
}

output "account_ids" {
  description = "Map of account name => account ID."
  value       = { for k, v in aws_organizations_account.this : k => v.id }
}

resource "aws_organizations_organization" "this" {
  count = var.create_organization ? 1 : 0

  feature_set                   = var.feature_set
  aws_service_access_principals = var.aws_service_access_principals
  enabled_policy_types          = var.enabled_policy_types
}

data "aws_organizations_organization" "this" {
  count = var.create_organization ? 0 : 1
}

locals {
  organization_id  = var.create_organization ? aws_organizations_organization.this[0].id : data.aws_organizations_organization.this[0].id
  organization_arn = var.create_organization ? aws_organizations_organization.this[0].arn : data.aws_organizations_organization.this[0].arn
  root_id          = var.create_organization ? aws_organizations_organization.this[0].roots[0].id : data.aws_organizations_organization.this[0].roots[0].id

  # Resolve SCP targets ("root", OU name or account name) to IDs.
  target_ids = merge(
    { root = local.root_id },
    { for k, v in aws_organizations_organizational_unit.this : k => v.id },
    { for k, v in aws_organizations_account.this : k => v.id },
  )

  policy_attachments = merge([
    for policy, cfg in var.service_control_policies : {
      for target in cfg.targets : "${policy}/${target}" => { policy = policy, target = target }
    }
  ]...)
}

################################################################################
# OUs & accounts
################################################################################

resource "aws_organizations_organizational_unit" "this" {
  for_each = toset(var.organizational_units)

  name      = each.key
  parent_id = local.root_id
  tags      = var.tags
}

resource "aws_organizations_account" "this" {
  for_each = var.accounts

  name                       = each.key
  email                      = each.value.email
  parent_id                  = aws_organizations_organizational_unit.this[each.value.ou].id
  role_name                  = "OrganizationAccountAccessRole"
  iam_user_access_to_billing = "ALLOW"
  close_on_deletion          = each.value.close_on_deletion
  tags                       = merge(var.tags, each.value.tags)

  lifecycle {
    # These cannot be read back from the API after creation.
    ignore_changes = [role_name, iam_user_access_to_billing]
  }
}

################################################################################
# Service control policies
################################################################################

resource "aws_organizations_policy" "this" {
  for_each = var.service_control_policies

  name        = each.key
  description = each.value.description
  type        = "SERVICE_CONTROL_POLICY"
  content     = each.value.content
  tags        = var.tags

  depends_on = [aws_organizations_organization.this]
}

resource "aws_organizations_policy_attachment" "this" {
  for_each = local.policy_attachments

  policy_id = aws_organizations_policy.this[each.value.policy].id
  target_id = local.target_ids[each.value.target]
}

################################################################################
# Delegated administrators
################################################################################

resource "aws_organizations_delegated_administrator" "this" {
  for_each = { for d in var.delegated_administrators : "${d.account}/${d.service_principal}" => d }

  account_id        = try(aws_organizations_account.this[each.value.account].id, each.value.account)
  service_principal = each.value.service_principal

  depends_on = [aws_organizations_organization.this]
}

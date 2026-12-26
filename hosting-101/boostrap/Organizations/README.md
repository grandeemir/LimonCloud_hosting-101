# organizations

AWS Organizations: organizasyon (veya mevcut olanı kullanma), root altında OU'lar, üye hesaplar, SCP'ler (root / OU / hesap hedefli) ve delegated administrator kayıtları. **Management hesabında** çalıştırılır.

## Kullanım

```hcl
data "aws_iam_policy_document" "deny_leave_org" {
  statement {
    effect    = "Deny"
    actions   = ["organizations:LeaveOrganization"]
    resources = ["*"]
  }
}

data "aws_iam_policy_document" "protect_security_services" {
  statement {
    effect = "Deny"
    actions = [
      "cloudtrail:StopLogging", "cloudtrail:DeleteTrail",
      "guardduty:DeleteDetector", "guardduty:DisassociateFromMasterAccount",
      "config:StopConfigurationRecorder", "config:DeleteConfigurationRecorder",
      "securityhub:DisableSecurityHub",
    ]
    resources = ["*"]
  }
}

module "organization" {
  source = "../modules/organizations"

  organizational_units = ["Management", "Security", "Workloads"]

  accounts = {
    security    = { email = "aws-security@hosting-101.com", ou = "Security" }
    log-archive = { email = "aws-logs@hosting-101.com", ou = "Security" }
    prod        = { email = "aws-prod@hosting-101.com", ou = "Workloads" }
    dev         = { email = "aws-dev@hosting-101.com", ou = "Workloads" }
  }

  service_control_policies = {
    deny-leave-org = {
      content = data.aws_iam_policy_document.deny_leave_org.json
      targets = ["root"]
    }
    protect-security-services = {
      content = data.aws_iam_policy_document.protect_security_services.json
      targets = ["Workloads"]
    }
  }

  delegated_administrators = [
    { account = "security", service_principal = "config.amazonaws.com" },
    { account = "security", service_principal = "cloudtrail.amazonaws.com" },
  ]
}
```

## Notlar

- Management hesabı organizasyonu oluşturan hesaptır; modül tarafından oluşturulmaz. `Management` OU'su boş kalabilir veya hesap konsoldan taşınabilir.
- GuardDuty ve Security Hub delegated admin ataması kendi kaynaklarıyla yapılır (management hesabında):
  ```hcl
  resource "aws_guardduty_organization_admin_account" "this" {
    admin_account_id = module.organization.account_ids["security"]
  }
  resource "aws_securityhub_organization_admin_account" "this" {
    admin_account_id = module.organization.account_ids["security"]
  }
  ```
- `close_on_deletion = false` iken hesap Terraform'dan silindiğinde sadece organizasyondan çıkarılır.

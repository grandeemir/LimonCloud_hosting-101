# security-monitoring

GuardDuty (tehdit tespiti), Security Hub (CIS AWS Foundations Benchmark v1.4 + AWS Foundational Security Best Practices) ve AWS Config (uyumluluk kaydı). Her servis ayrı bayrakla açılıp kapatılabilir; Security hesabında organizasyon geneli otomatik etkinleştirme desteklenir.

## Kullanım

```hcl
module "security_monitoring" {
  source = "../modules/security-monitoring"

  name                  = "org-security"
  config_s3_bucket_name = "org-log-archive"

  # Security (delegated admin) hesabında organizasyon genelini otomatik açmak için:
  guardduty_auto_enable_organization_members = "ALL"
  security_hub_auto_enable_organization      = true

  tags = local.tags
}
```

## Notlar

- GuardDuty ve AWS Config bulguları AWS tarafından Security Hub'a otomatik olarak aktarılır (ek entegrasyon kaynağı gerekmez).
- Güvenlik bulgularından alarm/bildirim üretmek için `security-alerting` modülünü kullanın.
- `config_include_global_resources = true` sadece birincil bölgede açık olmalıdır.

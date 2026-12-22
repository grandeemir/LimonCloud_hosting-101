# security-alerting

Güvenlik bildirim hattı: EventBridge (Security Hub `HIGH`/`CRITICAL` aktif bulguları) → CloudWatch Log Group + şifreli SNS topic → E-mail ve opsiyonel Slack (hafif Python Lambda ile).

## Kullanım 

```hcl
module "security_alerting" {
  source = "../modules/security-alerting"

  name              = "org"
  email_endpoints   = ["secops@hosting-101.com"]
  slack_webhook_url = var.slack_webhook_url

  tags = local.tags
}
```

## Notlar

- `sns_topic_arn` çıktısını `cloudtrail` modülünün `alarm_sns_topic_arn` girdisine vererek CloudWatch kritik API alarmlarını da aynı kanala (E-mail + Slack) bağlayabilirsiniz.
- E-mail abonelikleri oluşturulduktan sonra AWS'nin gönderdiği onay bağlantısının tıklanması gerekir.
- `.slack_forwarder.zip` çalışma dizininde geçici olarak üretilir; `.gitignore`'a `*.zip` eklenmesi önerilir.

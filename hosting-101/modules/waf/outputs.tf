output "web_acl_arn" {
  description = "CloudFront web_acl_id parametresine verilecek WAFv2 ARN'si"
  value       = aws_wafv2_web_acl.cloudfront.arn
}

output "web_acl_id" {
  description = "WAFv2 Web ACL ID"
  value       = aws_wafv2_web_acl.cloudfront.id
}

output "web_acl_name" {
  description = "WAFv2 Web ACL adı"
  value       = aws_wafv2_web_acl.cloudfront.name
}
moved {
  from = aws_securityhub_member.dev
  to   = module.security_monitoring.aws_securityhub_member.dev
}

moved {
  from = aws_securityhub_member.log_archive
  to   = module.security_monitoring.aws_securityhub_member.log_archive
}

moved {
  from = aws_securityhub_member.management
  to   = module.security_monitoring.aws_securityhub_member.management
}

moved {
  from = aws_securityhub_member.prod
  to   = module.security_monitoring.aws_securityhub_member.prod
}
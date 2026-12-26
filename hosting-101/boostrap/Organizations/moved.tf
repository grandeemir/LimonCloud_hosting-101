# OUs
moved {
  from = aws_organizations_organizational_unit.this["management"]
  to   = aws_organizations_organizational_unit.this["Management"]
}

moved {
  from = aws_organizations_organizational_unit.this["security"]
  to   = aws_organizations_organizational_unit.this["Security"]
}

moved {
  from = aws_organizations_organizational_unit.this["workloads"]
  to   = aws_organizations_organizational_unit.this["Workloads"]
}

# Accounts
moved {
  from = aws_organizations_account.this["dev"]
  to   = aws_organizations_account.this["DEV Account"]
}

moved {
  from = aws_organizations_account.this["log_archive"]
  to   = aws_organizations_account.this["Log Archive Account"]
}

moved {
  from = aws_organizations_account.this["prod"]
  to   = aws_organizations_account.this["PROD Account"]
}

moved {
  from = aws_organizations_account.this["security"]
  to   = aws_organizations_account.this["Security Account"]
}
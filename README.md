# LimonCloud_hosting-101
[Architecture](assets/hosting-101.com-Architecture.drawio.pdf) [Organizations](assets/hosting-101.com-Organizations.drawio.pdf) [Security Architecture](<assets/hosting-101.com-Security Architecture.drawio.pdf>)


# hosting-101 — Multi-Account AWS Infrastructure

Modular Terraform project provisioning a production-ready, multi-account AWS architecture with centralized security, logging, and high-availability workloads.

## Architecture Overview

- **AWS Organizations (5 Accounts):** Management, Security, Log Archive, PROD, and DEV organized into dedicated OUs (`Management`, `Security`, `Workloads`).
- **Workload Stack (PROD / DEV):** ECS Fargate, Multi-AZ RDS MariaDB, ElastiCache Memcached, EFS, ALB, CloudFront with OAC, and AWS WAFv2.
- **Security & Compliance:** Delegated Security Hub (CIS & FSBP standards), GuardDuty, multi-account AWS Config (`AWSServiceRoleForConfig`), SSM public-sharing block, and EventBridge → SNS alerting.
- **Centralized Logging:** Organization-wide CloudTrail and cross-account AWS Config snapshots delivered to a dedicated Log Archive S3 bucket.

## Repository Structure

```text
├── boostrap/
│   ├── backend/          # Remote S3 state backend setup
│   └── organizations/    # AWS Organizations, OUs & member accounts
├── environments/
│   ├── Management/       # Org-level policies & delegations
│   ├── Log/              # Centralized CloudTrail & Config S3 buckets
│   ├── Security/         # Security Hub, GuardDuty, Config & alerting
│   ├── Prod/             # Production workload stack
│   └── Dev/              # Development workload stack
└── modules/              # Reusable local Terraform modules
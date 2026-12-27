<div align="center">

# hosting-101 — Multi-Account AWS Infrastructure
**Production-ready, modular Terraform architecture built on AWS Organizations with centralized security, logging, and high-availability workloads.**

[![Terraform](https://img.shields.io/badge/Terraform-1.9+-7B42BC?style=for-the-badge&logo=terraform&logoColor=white)](https://www.terraform.io/)
[![AWS](https://img.shields.io/badge/AWS-Multi--Account-FF9900?style=for-the-badge&logo=amazonwebservices&logoColor=white)](https://aws.amazon.com/)
[![Security Hub](https://img.shields.io/badge/AWS_Security_Hub-CIS_%7C_FSBP-DD344C?style=for-the-badge&logo=amazonaws&logoColor=white)](https://aws.amazon.com/security-hub/)
[![ECS Fargate](https://img.shields.io/badge/ECS_Fargate-Serverless_Compute-FF9900?style=for-the-badge&logo=amazonecs&logoColor=white)](https://aws.amazon.com/fargate/)
[![Status](https://img.shields.io/badge/Status-Production_Ready-2EA44F?style=for-the-badge)]()
[![Terraform Security Scan](https://github.com/<grandeemir>/<LimonCloud_hosting-101>/actions/workflows/terraform-security.yml/badge.svg)](https://github.com/grandeemir/LimonCloud_hosting-101/actions/workflows/terraform-security.yml)

</div>

---

## Architecture Overview

### Workload Architecture
<p align="center">
  <img src="./assets/hosting-101.com-Architecture.drawio.svg" alt="Workload Architecture" width="900"/>
</p>

### Security Architecture
<p align="center">
  <img src="./assets/hosting-101.com-Security%20Architecture.drawio%20(1).svg" alt="Security Architecture" width="900"/>
</p>

### Organizations Architecture
<p align="center">
  <img src="./assets/hosting-101.com-Organizations.drawio.svg" alt="Organizations Architecture" width="900"/>
</p>


This project implements a multi-account AWS landing zone and workload infrastructure using modular Infrastructure as Code (IaC). Security, logging, and workload layers are isolated into dedicated accounts to minimize blast radius and enforce centralized governance.

<!-- Optional: Add your architecture diagram here -->
<!-- ![Architecture Diagram](./docs/architecture.png) -->

### Account & OU Structure

| Account | Organizational Unit | Responsibility |
| :--- | :--- | :--- |
| **Management** | `Management` | AWS Organizations, OUs, Organization CloudTrail, billing & root governance |
| **Security** | `Security` | Delegated Admin for Security Hub & GuardDuty, cross-account Config, EventBridge → SNS alerting |
| **Log Archive** | `Security` | Immutable centralized S3 buckets for CloudTrail and AWS Config snapshots |
| **PROD** | `Workloads` | High-availability production application stack |
| **DEV** | `Workloads` | Isolated development and testing workload stack |

---

## Core Components

### Workload Stack (`PROD` / `DEV`)
* **Edge & Content Delivery:** Amazon CloudFront with Origin Access Control (OAC) and AWS WAFv2.
* **Compute & Load Balancing:** Amazon ECS on AWS Fargate behind an Application Load Balancer (ALB).
* **Data & Storage:** Multi-AZ Amazon RDS (MariaDB), Amazon ElastiCache (Memcached), and Amazon EFS.

### Security, Compliance & Monitoring (`Security` / `Log Archive`)
* **Threat Detection & Posture:** Amazon GuardDuty (org-wide) and AWS Security Hub with **CIS AWS Foundations Benchmark v1.4.0** and **AWS Foundational Security Best Practices (FSBP)** enabled.
* **Configuration & Audit:** Multi-account AWS Config using `AWSServiceRoleForConfig` across all 5 accounts, plus Organization-wide CloudTrail streaming to both S3 (Log Archive) and CloudWatch Logs.
* **Hardening & Alerting:** SSM Block Public Sharing enforced, with EventBridge rules routing Security Hub findings to SNS email notifications and CloudWatch Logs.

---

## Repository Structure

```text
hosting-101/
├── boostrap/
│   ├── backend/          # Remote S3 state backend & locking setup
│   └── organizations/    # AWS Organizations, OUs & member accounts
├── environments/
│   ├── Management/       # Org-level policies & delegations
│   ├── Log/              # Centralized CloudTrail & Config S3 buckets
│   ├── Security/         # Security Hub, GuardDuty, multi-account Config & alerting
│   ├── Prod/             # Production workload stack
│   └── Dev/              # Development workload stack
└── modules/              # Reusable local Terraform modules
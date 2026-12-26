
output "ecr_repository_url" {
  description = "WordPress ECR repository URL"
  value       = aws_ecr_repository.wordpress.repository_url
}
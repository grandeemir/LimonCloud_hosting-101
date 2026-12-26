

output "repository_url" {
  description = "Docker push ve ECS Task Definition image alanı için ECR URL'si"
  value       = aws_ecr_repository.wordpress.repository_url
}

output "repository_arn" {
  description = "IAM politikalarında (ECS Execution Role / CI-CD) kullanılacak ECR ARN'si"
  value       = aws_ecr_repository.wordpress.arn
}

output "repository_name" {
  description = "ECR repository adı"
  value       = aws_ecr_repository.wordpress.name
}

output "registry_id" {
  description = "ECR registry (AWS hesap) ID'si"
  value       = aws_ecr_repository.wordpress.registry_id
}
output "cluster_id" {
  description = "ECS Cluster ID"
  value       = aws_ecs_cluster.this.id
}

output "cluster_name" {
  description = "ECS Cluster adı (CLI force-new-deployment vb. için)"
  value       = aws_ecs_cluster.this.name
}

output "cluster_arn" {
  description = "ECS Cluster ARN"
  value       = aws_ecs_cluster.this.arn
}

output "service_name" {
  description = "ECS Service adı"
  value       = aws_ecs_service.wordpress.name
}

output "task_definition_arn" {
  description = "ECS Task Definition ARN"
  value       = aws_ecs_task_definition.wordpress.arn
}

output "task_execution_role_arn" {
  description = "ECS Task Execution IAM Role ARN"
  value       = aws_iam_role.ecs_task_execution.arn
}

output "log_group_name" {
  description = "CloudWatch Log Group adı"
  value       = aws_cloudwatch_log_group.wordpress.name
}
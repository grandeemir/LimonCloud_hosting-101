# -----------------------------------------------------------------------------
# ECR Repository (WordPress Custom Image)
# -----------------------------------------------------------------------------
resource "aws_ecr_repository" "wordpress" {
  name                 = lower("${var.project_name}-${var.environment}-wordpress")
  image_tag_mutability = "MUTABLE"
  force_delete         = var.force_delete # Prod'da false yapabilirsin

  image_scanning_configuration {
    scan_on_push = true
  }

  encryption_configuration {
    encryption_type = "AES256"
  }

  tags = var.tags
}

# Eski imajların birikip maliyet oluşturmaması için son 5 imajı tut
resource "aws_ecr_lifecycle_policy" "wordpress" {
  repository = aws_ecr_repository.wordpress.name

  policy = jsonencode({
    rules = [
      {
        rulePriority = 1
        description  = "Keep last 5 images"
        selection = {
          tagStatus   = "any"
          countType   = "imageCountMoreThan"
          countNumber = 5
        }
        action = {
          type = "expire"
        }
      }
    ]
  })
}

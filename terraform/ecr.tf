resource "aws_ecr_repository" "application" {
  name                 = "it-hub-ma-${var.environment}"
  image_tag_mutability = "IMMUTABLE"

  # Environnement de démonstration : terraform destroy supprime aussi les images.
  force_delete = true

  image_scanning_configuration {
    scan_on_push = true
  }
}

resource "aws_ecr_lifecycle_policy" "application" {
  repository = aws_ecr_repository.application.name
  policy = jsonencode({
    rules = [{
      rulePriority = 1
      description  = "Conserver les dix dernières images"
      selection = {
        tagStatus   = "any"
        countType   = "imageCountMoreThan"
        countNumber = 10
      }
      action = { type = "expire" }
    }]
  })
}

resource "aws_ecr_repository" "application" {
  name = "it-hub-ma-${var.environment}"
}

output "application_repository_url" {
  value = aws_ecr_repository.application.repository_url
}

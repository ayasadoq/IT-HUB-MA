output "cluster_name" {
  value = module.eks.cluster_name
}

output "vpc_id" {
  value = module.vpc.vpc_id
}

output "region" {
  value = var.aws_region
}

output "application_repository_url" {
  value = aws_ecr_repository.application.repository_url
}

output "jenkins_iam_user" {
  description = "Utilisateur IAM dont la clé d'accès est à enregistrer dans Jenkins."
  value       = aws_iam_user.jenkins.name
}

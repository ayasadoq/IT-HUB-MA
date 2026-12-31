# Identité dédiée au pipeline. La clé d'accès est créée hors de Terraform
# pour ne pas apparaître dans le fichier d'état.
resource "aws_iam_user" "jenkins" {
  name = "${local.name}-jenkins"
}

resource "aws_iam_user_policy" "jenkins" {
  name = "publish-and-deploy"
  user = aws_iam_user.jenkins.name
  policy = jsonencode({
    Version = "2012-10-17"
    Statement = [
      {
        Sid    = "RegistryLogin"
        Effect = "Allow"
        Action = "ecr:GetAuthorizationToken"
        # Cette action n'accepte pas de ressource précise.
        Resource = "*"
      },
      {
        Sid    = "PublishImage"
        Effect = "Allow"
        Action = [
          "ecr:BatchCheckLayerAvailability",
          "ecr:BatchGetImage",
          "ecr:CompleteLayerUpload",
          "ecr:DescribeImages",
          "ecr:DescribeRepositories",
          "ecr:GetDownloadUrlForLayer",
          "ecr:InitiateLayerUpload",
          "ecr:PutImage",
          "ecr:UploadLayerPart",
        ]
        Resource = aws_ecr_repository.application.arn
      },
      {
        Sid      = "ReadCluster"
        Effect   = "Allow"
        Action   = "eks:DescribeCluster"
        Resource = module.eks.cluster_arn
      },
    ]
  })
}

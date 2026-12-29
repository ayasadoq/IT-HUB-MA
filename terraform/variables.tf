variable "aws_region" {
  type    = string
  default = "eu-north-1"
}

variable "environment" {
  type    = string
  default = "dev"
}

variable "eks_public_access_cidrs" {
  description = "CIDR autorisés pour l'accès public à l'API EKS. Une liste vide conserve un accès privé uniquement."
  type        = list(string)
  default     = []
}

variable "application_namespace" {
  description = "Namespace Kubernetes que Jenkins peut mettre à jour."
  type        = string
  default     = "it-hub-eks"
}

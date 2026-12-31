locals {
  name = "it-hub-ma-${var.environment}"
}

data "aws_availability_zones" "available" {
  state = "available"
}

module "vpc" {
  source  = "terraform-aws-modules/vpc/aws"
  version = "6.0.0"

  name = local.name
  cidr = "10.40.0.0/16"
  azs  = slice(data.aws_availability_zones.available.names, 0, 2)

  public_subnets  = ["10.40.0.0/24", "10.40.1.0/24"]
  private_subnets = ["10.40.10.0/24", "10.40.11.0/24"]

  enable_nat_gateway   = true
  single_nat_gateway   = true
  enable_dns_support   = true
  enable_dns_hostnames = true

  public_subnet_tags = {
    "kubernetes.io/role/elb" = "1"
  }
  private_subnet_tags = {
    "kubernetes.io/role/internal-elb" = "1"
  }
}

module "eks" {
  source  = "terraform-aws-modules/eks/aws"
  version = "21.5.0"

  kubernetes_version                       = "1.35"
  name                                     = local.name
  endpoint_private_access                  = true
  endpoint_public_access                   = length(var.eks_public_access_cidrs) > 0
  endpoint_public_access_cidrs             = var.eks_public_access_cidrs
  enable_cluster_creator_admin_permissions = true

  # Jenkins peut seulement modifier le namespace de l'application.
  access_entries = {
    jenkins = {
      principal_arn = aws_iam_user.jenkins.arn
      policy_associations = {
        edit = {
          policy_arn = "arn:aws:eks::aws:cluster-access-policy/AmazonEKSEditPolicy"
          access_scope = {
            type       = "namespace"
            namespaces = [var.application_namespace]
          }
        }
      }
    }
  }

  vpc_id     = module.vpc.vpc_id
  subnet_ids = module.vpc.private_subnets

  # Le module ouvre les ports 1025 à 65535 entre les nœuds, mais pas le port 80 du site.
  # Sans cette règle, un pod web est injoignable depuis l'autre nœud.
  node_security_group_additional_rules = {
    ingress_self_web = {
      description = "Pods web entre les noeuds"
      protocol    = "tcp"
      from_port   = 80
      to_port     = 80
      type        = "ingress"
      self        = true
    }
  }

  addons = {
    vpc-cni                = { before_compute = true }
    kube-proxy             = {}
    coredns                = {}
    eks-pod-identity-agent = {}
    aws-ebs-csi-driver = {
      pod_identity_association = [{
        role_arn        = aws_iam_role.ebs_csi.arn
        service_account = "ebs-csi-controller-sa"
      }]
    }
  }

  eks_managed_node_groups = {
    web = {
      # Version fixée : une mise à jour remplacerait le nœud et déplacerait MySQL.
      use_latest_ami_release_version = false
      ami_release_version            = "1.35.12-20261220"

      kubernetes_version = "1.35"
      instance_types     = ["c7i-flex.large"]
      min_size           = 1
      max_size           = 2
      # Utilisé à la création seulement : le module ignore ensuite ce réglage.
      # Pour le changer sur un cluster existant : aws eks update-nodegroup-config.
      desired_size = 2
    }
  }
}

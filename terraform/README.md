# Infrastructure AWS IT-HUB

Cette configuration crée un VPC et un cluster EKS pour le projet pédagogique. Elle prévoit deux zones de disponibilité, des sous-réseaux publics et privés, une passerelle NAT et un groupe de nœuds gérés.

## Vérification locale

Depuis ce dossier, exécuter `terraform init`, `terraform fmt -check` puis `terraform validate`. `terraform plan` nécessite une session AWS autorisée et permet de consulter les changements prévus.

L’API EKS est privée par défaut. Pour autoriser un accès public limité, définir `eks_public_access_cidrs` dans un fichier `terraform.tfvars` avec l’adresse IP publique autorisée au format CIDR, par exemple une adresse IPv4 suivie de `/32`. Le fichier est ignoré par Git.

EKS, les machines EC2, la passerelle NAT et le trafic peuvent entraîner des frais. Vérifier le budget et les crédits avant tout `terraform apply`. Terraform crée l’infrastructure et le pilote EBS ; Jenkins déploie ensuite l’application et MySQL avec `k8s/overlays/eks`. La supervision n’est pas déployée sur EKS.

Avant `terraform destroy`, supprimer le namespace `it-hub-eks` (la base est effacée), attendre la suppression du volume EBS et révoquer la clé d’accès de Jenkins. Le dépôt ECR est supprimé avec ses images.

| Fichier | Contenu |
| --- | --- |
| `main.tf` | Réseau, cluster, accès de Jenkins au namespace |
| `ebs-csi.tf` | Rôle du pilote de volumes |
| `ecr.tf` | Dépôt d’images, analyse et rétention |
| `jenkins.tf` | Utilisateur IAM du pipeline |

Ne pas versionner les fichiers d’état, les plans ou les identifiants AWS. L’état local doit être protégé. Pour une équipe, prévoir ensuite un backend distant sécurisé.

# Démonstration AWS IT-HUB-MA

## Budget indicatif

Région eu-north-1, un nœud c7i-flex.large, un NAT et un cluster EKS en support standard. Les tarifs et les durées réelles peuvent varier.

| Poste | Tarif indicatif | 6 heures |
| --- | ---: | ---: |
| EKS | 0,10 $/h | 0,60 $ |
| EC2 c7i-flex.large Linux | à relever dans le calculateur AWS | à calculer |
| NAT Gateway | 0,046 $/h | 0,28 $ |
| Sous-total hors EC2 | | 0,88 $ |

Ajouter EBS, IPv4, trafic NAT, transfert, registre, journaux et éventuels services supplémentaires. Prévoir une marge et consulter le calculateur AWS avant création. Le budget cible de 25 $ ne constitue pas un plafond automatique.

Sources https://aws.amazon.com/eks/pricing/ et https://aws.amazon.com/vpc/pricing/ . Les tarifs régionaux EC2 et NAT sont des estimations de listes publiques.

## Préparation

1. Vérifier le budget, puis l’adresse IP publique autorisée dans `terraform/terraform.tfvars`.
2. Examiner puis appliquer le plan Terraform :

```powershell
cd terraform
terraform init
terraform validate
terraform plan -out=eks.tfplan
terraform apply eks.tfplan
cd ..
```

3. Préparer le namespace :

```powershell
aws eks update-kubeconfig --name it-hub-ma-dev --region eu-north-1
./ci/bootstrap-namespace.ps1 -Context (kubectl config current-context) -Namespace it-hub-eks
```

4. Créer une clé d’accès pour l’utilisateur IAM `it-hub-ma-dev-jenkins` dans la console AWS. L’enregistrer dans Jenkins comme identifiant « Username with password », avec l’ID `aws-it-hub`. Ne jamais l’écrire dans un fichier du projet.

## Déploiement par le pipeline

Dans Jenkins, choisir « Build with Parameters », puis activer `DEPLOY_EKS` et `RUN_RESILIENCE_TESTS`. Le pipeline teste l’image, la publie dans ECR, la déploie sur EKS, puis vérifie la reprise du web et la persistance de MySQL.

Accès à l’application :

```powershell
kubectl port-forward service/web 8088:80 -n it-hub-eks
```

Ouvrir ensuite <http://localhost:8088>.

## Déploiement manuel de secours

Depuis Git Bash, avec une session AWS ouverte et une image locale déjà construite :

```bash
export IMAGE_TAG=<tag>
sh ci/publish-ecr.sh
OVERLAY=eks sh ci/with-eks.sh sh ci/deploy-kubernetes.sh
```

## État

Le 26/12/2026, l’image a été publiée dans ECR et l’application déployée avec MySQL (pods Running, volume gp3 lié). Le 29/12/2026, le build Jenkins #27 a livré la version `27-a99447b` sur EKS. Un compte et un billet de test ont été conservés après la suppression du pod MySQL. La supervision sur EKS n’est pas déployée.

## Fin de la démonstration

1. Révoquer la clé d’accès de Jenkins dans la console AWS. Sans cela, Terraform ne peut pas supprimer l’utilisateur.
2. Supprimer le namespace `it-hub-eks` : la base est effacée. Attendre la disparition du volume EBS.
3. Vérifier puis lancer la destruction avec `terraform plan -destroy` et `terraform destroy`. Les images ECR sont supprimées aussi.
4. Contrôler la disparition des ressources et surveiller la facturation.

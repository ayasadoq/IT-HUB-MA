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

Le plan Terraform crée le réseau, EKS, un groupe de nœuds et un dépôt d’images. Le rendu Kubernetes se trouve dans `deploy/eks`. L’image `example.invalid/it-hub-ma:demo` est un emplacement à remplacer par l’image publiée dans le dépôt créé. Le namespace `it-hub-eks`, les paramètres de base et la ConfigMap `mysql-init` doivent être préparés avant déploiement.

Le stockage persistant EKS nécessite un pilote de volumes fonctionnel et une classe de stockage adaptée. Le 26/12/2026, l’image a été publiée dans ECR et l’application déployée avec MySQL (pods Running, volume gp3 lié). La persistance après suppression du pod MySQL et la supervision sur EKS restent à valider.

## Démonstration

1. Vérifier le budget, la région et la durée autorisée avant toute création.
2. Refaire un plan Terraform et examiner toutes les actions.
3. Après autorisation explicite, créer l’infrastructure, publier l’image et préparer le cluster.
4. Vérifier les pods, les sondes HTTP et la persistance MySQL.
5. Sauvegarder les résultats de la démonstration, puis supprimer les ressources créées avec Terraform après vérification du plan de destruction.
6. Vérifier la disparition des ressources et surveiller la facturation. Les ressources créées hors Terraform peuvent rester facturées.

# Démonstration AWS IT-HUB-MA

## Budget indicatif

Région eu-north-1, un nœud t3.medium, un NAT et un cluster EKS en support standard. Les tarifs et les durées réelles peuvent varier.

| Poste | Tarif indicatif | 6 heures |
| --- | ---: | ---: |
| EKS | 0,10 $/h | 0,60 $ |
| EC2 t3.medium Linux | 0,0432 $/h | 0,26 $ |
| NAT Gateway | 0,046 $/h | 0,28 $ |
| Sous-total | | 1,14 $ |

Ajouter EBS, IPv4, trafic NAT, transfert, registre, journaux et éventuels services supplémentaires. Prévoir une marge et consulter le calculateur AWS avant création. Le budget cible de 25 $ ne constitue pas un plafond automatique.

Sources https://aws.amazon.com/eks/pricing/ et https://aws.amazon.com/vpc/pricing/ . Les tarifs régionaux EC2 et NAT sont des estimations de listes publiques.

## Préparation

Le plan Terraform crée le réseau, EKS, un groupe de nœuds et un dépôt d’images. Le rendu Kubernetes se trouve dans `deploy/eks`. L’image `example.invalid/it-hub-ma:demo` est un emplacement à remplacer par l’image publiée dans le dépôt créé. Le namespace `it-hub-eks`, les paramètres de base et la ConfigMap `mysql-init` doivent être préparés avant déploiement.

Le stockage persistant EKS nécessite un pilote de volumes fonctionnel et une classe de stockage adaptée. Le déploiement applicatif, le monitoring et la publication d’image restent à valider sur le cluster réel.

## Démonstration

1. Vérifier le budget, la région et la durée autorisée avant toute création.
2. Refaire un plan Terraform et examiner toutes les actions.
3. Après autorisation explicite, créer l’infrastructure, publier l’image et préparer le cluster.
4. Vérifier les pods, les sondes HTTP et la persistance MySQL.
5. Sauvegarder les résultats de la démonstration, puis supprimer les ressources créées avec Terraform après vérification du plan de destruction.
6. Vérifier la disparition des ressources et surveiller la facturation. Les ressources créées hors Terraform peuvent rester facturées.

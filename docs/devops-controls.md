# Contrôles DevOps

## Sécurité

Avant la construction, Trivy recherche des secrets dans le code (bloquant) et contrôle la configuration Docker, Kubernetes et Terraform (rapport). Après la construction, il produit un inventaire SBOM et un rapport HIGH/CRITICAL puis bloque le pipeline pour les vulnérabilités CRITICAL disposant d’un correctif. Les vulnérabilités sans correctif restent visibles dans le rapport. L’image utilise une mise à jour des paquets Debian pendant sa construction. Jenkins transmet la date du jour à la construction (`SECURITY_UPDATES`) : la couche des mises à jour est donc refaite au moins une fois par jour, au lieu de venir du cache Docker.

## Sauvegardes et disponibilité

Le pipeline applique un CronJob MySQL quotidien à 02 h UTC selon le fuseau du contrôleur, avec un PVC dédié et une rétention locale de sept jours. Vérifier les jobs avec `kubectl get jobs,cronjobs,pvc -n it-hub`. Le stockage local reste dépendant du nœud et doit être protégé. Prévoir une copie chiffrée hors du cluster et tester régulièrement la restauration.

Le web demande deux répliques et utilise les sondes HTTP. Docker Desktop reste un environnement à nœud unique. Sur EKS, deux nœuds peuvent accueillir chacun un pod web, dans deux zones. MySQL reste mono-instance : son disque EBS est lié à une seule zone.

## Objectif de disponibilité

La règle Prometheus enregistre le ratio de répliques web disponibles sur les répliques demandées et alerte si sa moyenne sur une heure passe sous 99 % pendant cinq minutes. Cet indicateur mesure la disponibilité des répliques. La mesure des erreurs HTTP nécessite une instrumentation supplémentaire.

## Staging et test de panne

Le paramètre Jenkins `ENABLE_STAGING` est désactivé par défaut. Avant de l’activer, préparer un fichier d’environnement propre à staging, puis lancer `./ci/bootstrap-namespace.ps1 -Context docker-desktop -Namespace it-hub-staging -EnvFile <fichier>`. Vérifier les ressources et quotas disponibles. Le PVC MySQL de staging est distinct de celui de production.

Avec le paramètre activé, Jenkins déploie et vérifie staging avant de poursuivre vers le Deployment local principal. Le test de reprise supprime un seul pod web de staging après confirmation de deux répliques prêtes et attend le retour de deux pods prêts. Les manifestes restent à valider sur un cluster de staging provisionné. Sans activation, la livraison directe locale reste possible.

## Tests de reprise après déploiement

`RUN_RESILIENCE_TESTS` supprime un pod web et attend le retour de deux répliques. Il supprime ensuite `db-0`, vérifie qu’un nouveau pod est créé et compare le nombre d’événements, d’utilisateurs et d’inscriptions. L’application est indisponible pendant le redémarrage de MySQL.

## Points acceptés

Trivy signale aussi l’absence de système de fichiers en lecture seule et l’exécution en root des images Apache et MySQL. Ces points restent dans le rapport et ne bloquent pas la livraison.

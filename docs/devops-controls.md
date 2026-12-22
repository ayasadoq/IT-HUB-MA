# Contrôles DevOps

## Sécurité

Trivy produit un rapport HIGH/CRITICAL puis bloque le pipeline pour les vulnérabilités CRITICAL disposant d’un correctif. Les vulnérabilités sans correctif restent visibles dans le rapport. L’image utilise une mise à jour des paquets Debian pendant sa construction. Le cache Docker peut conserver une couche ancienne. Reconstruire périodiquement avec `--no-cache` et réévaluer les résultats.

## Sauvegardes et disponibilité

Le pipeline applique un CronJob MySQL quotidien à 02 h UTC selon le fuseau du contrôleur, avec un PVC dédié et une rétention locale de sept jours. Vérifier les jobs avec `kubectl get jobs,cronjobs,pvc -n it-hub`. Le stockage local reste dépendant du nœud et doit être protégé. Prévoir une copie chiffrée hors du cluster et tester régulièrement la restauration.

Le web demande deux répliques et utilise les sondes HTTP. Docker Desktop reste un environnement à nœud unique. MySQL reste mono-instance.

## Objectif de disponibilité

La règle Prometheus enregistre le ratio de répliques web disponibles sur les répliques demandées et alerte si sa moyenne sur une heure passe sous 99 % pendant cinq minutes. Cet indicateur mesure la disponibilité des répliques. La mesure des erreurs HTTP nécessite une instrumentation supplémentaire.

## Staging et test de panne

Le paramètre Jenkins `ENABLE_STAGING` est désactivé par défaut. Avant de l’activer, créer le namespace `it-hub-staging`, provisionner un Secret `it-hub-secrets` avec des identifiants propres à staging et créer la ConfigMap `mysql-init` avec les scripts SQL d’initialisation. Vérifier les ressources et quotas disponibles. Le PVC MySQL de staging est distinct de celui de production.

Avec le paramètre activé, Jenkins déploie et vérifie staging avant de poursuivre vers le Deployment local principal. Le test de reprise supprime un seul pod web de staging après confirmation de deux répliques prêtes et attend le retour de deux pods prêts. Les manifestes restent à valider sur un cluster de staging provisionné. Sans activation, la livraison directe locale reste possible.

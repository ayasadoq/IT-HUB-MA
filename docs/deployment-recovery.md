# Déploiement et reprise du web

Le pipeline exécute `ci/test-deploy-kubernetes.sh` avant le déploiement. Ce test simule les commandes Kubernetes et vérifie les chemins de succès et d’échec du contrôle HTTP.

`ci/deploy-kubernetes.sh` enregistre le modèle de pod actuel, met à jour l’image et les sondes, applique les règles Prometheus et attend le rollout. Il vérifie ensuite les réponses HTTP de vie et de disponibilité. En cas d’échec, il restaure le modèle précédent et attend son rollout. Le build Jenkins reste en échec pour signaler l’incident.

La restauration concerne le Deployment web. Les règles Prometheus déjà appliquées et les données MySQL restent en place. Une interruption brutale de Jenkins ou une perte d’accès au cluster peut nécessiter une intervention manuelle.

Le test automatisé utilise un kubectl simulé. La reprise réelle après panne doit encore être démontrée sur un environnement de test avant de garantir son fonctionnement en production.

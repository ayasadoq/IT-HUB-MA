# Déploiement et reprise du web

Le pipeline exécute `ci/test-deploy-kubernetes.sh` avant le déploiement. Ce test simule les commandes Kubernetes et vérifie le succès, l’échec avec retour arrière et le premier déploiement.

`ci/deploy-kubernetes.sh` reçoit la variante à déployer (`local`, `staging` ou `eks`). Il enregistre le modèle de pod actuel, applique les manifestes avec l’image du build, puis attend MySQL et le web. Il vérifie ensuite les réponses HTTP dans le pod et à travers le Service. En cas d’échec, il restaure le modèle précédent et attend son rollout. Le build Jenkins reste en échec pour signaler l’incident.

La restauration concerne le Deployment web. Les règles Prometheus déjà appliquées et les données MySQL restent en place. Une interruption brutale de Jenkins ou une perte d’accès au cluster peut nécessiter une intervention manuelle.

Le test automatisé utilise un kubectl simulé. La reprise réelle après panne doit encore être démontrée sur un environnement de test avant de garantir son fonctionnement en production.

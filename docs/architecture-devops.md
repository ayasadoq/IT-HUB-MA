# Architecture et exploitation IT-HUB-MA

## Flux de livraison

```text
GitHub (branche surveillée)
  → Jenkins (polling SCM)
      → scripts, manifestes, secrets et configuration
      → SonarQube / Quality Gate
      → construction Docker, contrôle Apache et PHP
      → Trivy (blocage des CVE critiques corrigeables) et SBOM
      → Playwright dans un réseau et une base temporaires
      → staging (facultatif)
      → Kubernetes local
      → Amazon ECR puis Amazon EKS (facultatif)
```

Le pipeline interrompt le déploiement si une étape bloquante échoue. La même image validée sert au cluster local et à EKS. Elle est publiée dans ECR seulement si `DEPLOY_EKS` est activé.

`ci/with-eks.sh` crée un accès au cluster avec un jeton temporaire. L’identité IAM de Jenkins peut publier dans un seul dépôt ECR et modifier un seul namespace.

## Supervision et notifications

```text
Kubernetes → kube-state-metrics / kubelet → Prometheus → Grafana
                                               ↓
                                      règles Prometheus
                                               ↓
                                        Alertmanager → Gmail
```

La règle Grafana de redémarrage suit le circuit de notification Grafana. Les règles de `monitoring/local` suivent le circuit Prometheus vers Alertmanager. Alertmanager filtre les notifications du projet par namespace et label `project`.

Pour configurer l’email Alertmanager sur le cluster local, le Secret `monitoring/grafana-smtp` doit déjà contenir `user` et `password`. Depuis PowerShell, exécuter `./ci/configure-alertmanager.ps1` pour valider, puis `./ci/configure-alertmanager.ps1 -Apply` pour appliquer. Le script copie le mot de passe dans un Secret du namespace `it-hub` et configure le destinataire Gmail. Aucun mot de passe n’est écrit dans Git.

## Santé et reprise

`k8s/base/web.yaml` définit une sonde de vie HTTP et une sonde de disponibilité qui exécute `SELECT 1`. Le déploiement conserve une réplique disponible pendant le remplacement si le cluster dispose des ressources nécessaires. Les limites CPU et mémoire sont un point de départ à mesurer.

MySQL reste mono-instance. Le PVC préserve les données lors du remplacement du pod. Une panne du nœud local reste une limite. Une sauvegarde et une restauration testées seraient nécessaires pour une exploitation durable.

## Démonstration

1. Montrer un build Jenkins réussi et son commit.
2. Vérifier `kubectl rollout status deployment/web -n it-hub` et les pods.
3. Consulter `/health/live.php` et `/health/ready.php` sur le service web.
4. Montrer les métriques Grafana et les règles dans Prometheus.
5. Vérifier le routage et la réception d’une notification de test dans Alertmanager.
6. Présenter les limites locales, le rapport Trivy et les décisions de traitement.

# Architecture et exploitation IT-HUB-MA

## Flux de livraison

```text
GitHub (branche surveillée)
  → Jenkins (polling SCM)
      → SonarQube / Quality Gate
      → construction Docker et contrôle PHP
      → Trivy (rapport informatif)
      → Playwright dans un réseau et une base temporaires
      → mise à jour de l’image et rollout Kubernetes
          → Deployment web PHP/Apache
          → Service db → StatefulSet MySQL → PVC
```

Le pipeline interrompt le déploiement si une étape bloquante échoue. Les images restent locales à Docker Desktop. La publication dans un registre et le déploiement AWS sont des travaux séparés.

## Supervision et notifications

```text
Kubernetes → kube-state-metrics / kubelet → Prometheus → Grafana
                                               ↓
                                      règles Prometheus
                                               ↓
                                        Alertmanager → Gmail
```

La règle Grafana de redémarrage suit le circuit de notification Grafana. Les règles `k8s/monitoring-rules.yaml` suivent le circuit Prometheus vers Alertmanager. Alertmanager filtre les notifications du projet par namespace et label `project`.

Pour configurer l’email Alertmanager sur le cluster local, le Secret `monitoring/grafana-smtp` doit déjà contenir `user` et `password`. Depuis PowerShell, exécuter `./ci/configure-alertmanager.ps1` pour valider, puis `./ci/configure-alertmanager.ps1 -Apply` pour appliquer. Le script copie le mot de passe dans un Secret du namespace `it-hub` et configure le destinataire Gmail. Aucun mot de passe n’est écrit dans Git.

## Santé et reprise

Le patch `k8s/web-probes-patch.yaml` ajoute une sonde de vie HTTP et une sonde de disponibilité qui exécute `SELECT 1`. Le pipeline l’applique après la mise à jour de l’image. Le déploiement conserve une réplique disponible pendant le remplacement si le cluster dispose des ressources nécessaires. Les limites CPU et mémoire sont un point de départ à mesurer.

MySQL reste mono-instance. Le PVC préserve les données lors du remplacement du pod. Une panne du nœud local reste une limite. Une sauvegarde et une restauration testées seraient nécessaires pour une exploitation durable.

## Démonstration

1. Montrer un build Jenkins réussi et son commit.
2. Vérifier `kubectl rollout status deployment/web -n it-hub` et les pods.
3. Consulter `/health/live.php` et `/health/ready.php` sur le service web.
4. Montrer les métriques Grafana et les règles dans Prometheus.
5. Vérifier le routage et la réception d’une notification de test dans Alertmanager.
6. Présenter les limites locales, le rapport Trivy et les décisions de traitement.

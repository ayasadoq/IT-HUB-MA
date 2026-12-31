# Architecture IT-HUB-MA

![Architecture DevOps](../diagrams/architecture-it-hub-ma.svg)

## Lecture du schéma

1. Jenkins surveille la branche GitHub. SonarQube contrôle la qualité, Docker construit l’image et PHP est vérifié. Trivy bloque les CVE critiques corrigeables. Playwright teste l’application sur un réseau et une base temporaires.
2. Après les contrôles bloquants, Jenkins applique la variante Kustomize de l’environnement. Le Service web expose l’application. Le web accède à MySQL via le Service interne db.
3. MySQL fonctionne dans un StatefulSet avec un PVC. Les paramètres et secrets sont injectés par ConfigMap et Secret. La sonde de disponibilité vérifie une requête SQL.
4. Prometheus collecte les métriques et évalue les règles du projet. Grafana les affiche. Alertmanager route les alertes vers SMTP. Les alertes Grafana disposent aussi de leur propre circuit.
5. Le script de reprise crée un dump et le restaure dans un pod temporaire. Il compare les noms des tables et leurs nombres de lignes.

## Décisions et limites

| Choix | Intérêt | Limite |
| --- | --- | --- |
| Kubernetes local | Déploiements et sondes reproductibles | Un seul environnement Docker Desktop |
| MySQL avec PVC | Données conservées au remplacement du pod | Une seule instance, pas de réplication |
| Quality Gate et E2E | Contrôles avant déploiement | Les CVE sans correctif restent un risque accepté |
| Image unique `<build>-<commit>` | La même image est testée puis déployée partout | Le registre ECR dépend du compte AWS |
| Sauvegarde testée | Procédure de reprise vérifiée | Archive locale sensible, comparaison des comptes uniquement |

Terraform crée l’infrastructure AWS. Sur demande, Jenkins publie l’image dans ECR et déploie la variante `eks`. La supervision n’est pas déployée sur EKS.

## Sources

Le schéma vectoriel se trouve dans `diagrams/architecture-it-hub-ma.svg`. Le générateur Python et la version Mermaid sont également dans `diagrams/`. La procédure de reprise se trouve dans [mysql-recovery.md](mysql-recovery.md).

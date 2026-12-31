# IT Hub Marocain 🇲🇦

Plateforme web qui centralise les événements tech au Maroc, avec une chaîne DevOps : Docker, Jenkins, Kubernetes, supervision et déploiement de démonstration sur AWS.

## Fonctionnalités

- **Visiteurs :** catalogue d’événements, recherche, filtres par catégorie, page de détail.
- **Membres :** inscription, connexion, favoris, inscription aux événements, billets.
- **Administrateurs :** statistiques, gestion des événements, catégories et inscriptions, export CSV.

## Technologies

| Domaine | Outils |
| --- | --- |
| Application | PHP 8.3 (PDO), MySQL 8.0, Bootstrap 5, JavaScript, Chart.js |
| Conteneurs | Docker, Docker Compose |
| CI/CD | Jenkins, SonarQube, Trivy, Playwright |
| Orchestration | Kubernetes, Kustomize |
| Supervision | Prometheus, Grafana, Alertmanager |
| Cloud | Terraform, AWS EKS et ECR |

## Démarrage rapide

Prérequis : Docker avec Docker Compose.

```bash
cp .env.example .env    # remplacer toutes les valeurs change_me
docker compose up -d --build
docker compose ps
```

Application : <http://localhost:8080>. Administration : `/admin/login.php`, avec `ADMIN_USERNAME` et `ADMIN_PASSWORD` du fichier `.env`.

`docker compose down` arrête les services et conserve les données. L’option `-v` les supprime.

## Tests

Avec les services démarrés (Node.js requis) :

```bash
npm ci
npx playwright install chromium
npm run test:e2e
```

Six tests couvrent le compte utilisateur, l’inscription à un événement, la gestion par l’administrateur, le jeton CSRF, les en-têtes de sécurité et l’accès à l’administration.

## Pipeline CI/CD

Jenkins surveille le dépôt environ toutes les deux minutes.

```mermaid
flowchart LR
    A[GitHub] --> B[Scripts, manifestes, secrets] --> C[SonarQube]
    C --> D[Build Docker] --> E[Apache et PHP] --> F[Trivy + SBOM] --> G[Playwright]
    G --> H{Staging ?}
    H -- oui --> I[Staging + reprise] --> J[Kubernetes local]
    H -- non --> J
    J --> K{AWS ?}
    K -- oui --> L[Amazon ECR] --> M[Amazon EKS] --> N[Tests de reprise]
```

| Étape | Rôle | Bloquante |
| --- | --- | --- |
| Scripts et manifestes | Syntaxe, rendu Kustomize, simulation du rollback | Oui |
| Secrets | Recherche de secrets dans le code | Oui |
| Configuration | Analyse de Docker, Kubernetes et Terraform | Non, rapport |
| SonarQube | Quality Gate | Oui |
| Trivy | CVE de l’image et inventaire SBOM | Oui, si CVE critique corrigeable |
| Playwright | Tests dans un réseau et une base temporaires | Oui |
| Déploiement | Rollout, contrôles HTTP, retour arrière automatique | Oui |

Chaque image porte un tag unique `<build>-<commit>`. Les rapports (Trivy, SBOM, Playwright, manifestes) sont archivés dans Jenkins.

| Paramètre Jenkins | Défaut | Effet |
| --- | --- | --- |
| `ENABLE_STAGING` | non | Déploie d’abord dans `it-hub-staging` |
| `DEPLOY_LOCAL` | oui | Déploie sur Docker Desktop |
| `DEPLOY_EKS` | non | Publie dans ECR et déploie sur EKS |
| `RUN_RESILIENCE_TESTS` | non | Supprime un pod web puis `db-0` et vérifie la reprise |

L’image Jenkins (Docker CLI et `kubectl` inclus) se construit depuis le dépôt :

```bash
docker build -t it-hub-jenkins ./jenkins-local
```

## Kubernetes

Les manifestes communs sont dans `k8s/base`. Chaque environnement ne contient que ses différences.

| Variante | Namespace | Différences |
| --- | --- | --- |
| `k8s/overlays/local` | `it-hub` | NodePort `30080`, sauvegarde quotidienne |
| `k8s/overlays/staging` | `it-hub-staging` | Aucune |
| `k8s/overlays/eks` | `it-hub-eks` | Sous-dossier du volume EBS |

Préparer un namespace (Secret créé depuis `.env`, scripts SQL et StorageClass sur EKS) :

```powershell
./ci/bootstrap-namespace.ps1 -Context docker-desktop -Namespace it-hub
```

- Web : deux répliques, mise à jour progressive, une réplique toujours disponible.
- Base : StatefulSet MySQL avec volume persistant.
- Sessions : `sessionAffinity: ClientIP` garde chaque visiteur sur le même pod, car les sessions PHP sont locales à chaque pod.
- Santé : `/health/live.php` (serveur) et `/health/ready.php` (base de données).

## Supervision et sauvegarde

- Alertes : web ou base indisponible, redémarrage de conteneur, disponibilité des répliques sous 99 %.
- Dashboard Grafana à importer : `monitoring/grafana/it-hub-ma-dashboard.json`
- Notifications par e-mail : `./ci/configure-alertmanager.ps1 -Apply`
- Sauvegarde MySQL chaque jour à 02 h UTC, conservée 7 jours.
- Test de restauration : `./ci/test-mysql-recovery.ps1`

Les CRD de Prometheus Operator doivent être installés sur le cluster local.

## AWS

Terraform crée le VPC, le cluster EKS, le dépôt ECR et une identité IAM réservée à Jenkins. Le 29/12/2026, le build Jenkins #27 a publié l’image `27-a99447b` dans ECR et l’a déployée sur EKS. La reprise d’un pod web a été vérifiée par le pipeline. Un compte et un billet créés sur EKS ont été retrouvés après la suppression du pod MySQL.

La procédure complète est dans [docs/aws-demo-plan.md](docs/aws-demo-plan.md).

> ⚠️ `terraform apply` crée des ressources payantes. Vérifier le budget avant.

## Structure

```text
admin/ auth/ api/     Pages et points d’entrée PHP
config/ includes/     Configuration et gabarits
ci/                   Scripts du pipeline
k8s/                  Manifestes Kubernetes (base et environnements)
monitoring/           Règles Prometheus et dashboard Grafana
terraform/            Infrastructure AWS
tests/e2e/            Tests Playwright
docs/ diagrams/       Documentation et schémas
```

## Améliorations prévues

- [x] Exclure les fichiers DevOps de l’image web (`.dockerignore`)
- [x] Ajouter une protection CSRF
- [x] Appliquer les manifestes Kubernetes depuis le pipeline
- [x] Publier dans ECR et déployer sur EKS depuis Jenkins
- [x] Archiver les rapports de sécurité et le SBOM
- [x] Valider sur AWS le pilote de volumes EBS et la persistance MySQL
- [ ] Ajouter un accès web sur EKS (Ingress)
- [ ] Partager les sessions PHP entre les pods (Redis, par exemple)
- [x] Fixer la version de Trivy
- [x] Versionner la construction de l’image Jenkins
- [ ] Externaliser et chiffrer les sauvegardes
- [x] Supprimer les fichiers dupliqués dans `terraform/`

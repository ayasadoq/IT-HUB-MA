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

Trois parcours sont couverts : compte utilisateur, inscription à un événement et gestion par l’administrateur.

## Pipeline CI/CD

Jenkins surveille le dépôt environ toutes les deux minutes.

```mermaid
flowchart LR
    A[GitHub] --> B[SonarQube] --> C[Build Docker] --> D[Lint PHP] --> E[Trivy]
    E --> F[Playwright] --> G[Test du rollback] --> H{Staging activé ?}
    H -- oui --> I[Staging] --> J[Kubernetes]
    H -- non --> J
```

Le pipeline s’arrête si le Quality Gate, le lint, les tests ou le déploiement échouent, ou si Trivy trouve une CVE critique corrigeable.

L’image Jenkins (Docker CLI et `kubectl` inclus) se construit depuis le dépôt :

```bash
docker build -t it-hub-jenkins ./jenkins-local
```

## Kubernetes local

Prérequis : un cluster Docker Desktop, les CRD de Prometheus Operator, le namespace `it-hub`, le Secret `it-hub-secrets` et la ConfigMap `mysql-init`.

- Web : Deployment à 2 répliques après application du patch, exposé sur le NodePort `30080`.
- Base : StatefulSet MySQL avec volume persistant.
- Sessions : `sessionAffinity: ClientIP` garde chaque visiteur sur le même pod, car les sessions PHP sont locales à chaque pod.
- Santé : `/health/live.php` (serveur) et `/health/ready.php` (base de données).
- En cas d’échec d’un déploiement, `ci/deploy-kubernetes.sh` restaure la version précédente du web.

## Supervision et sauvegarde

- Alertes : web ou base indisponible, redémarrage de conteneur, disponibilité des répliques sous 99 %.
- Notifications par e-mail : `./ci/configure-alertmanager.ps1 -Apply`
- Sauvegarde MySQL chaque jour à 02 h UTC, conservée 7 jours.
- Test de restauration : `./ci/test-mysql-recovery.ps1`

## AWS

Le dossier `terraform/` crée un VPC, un cluster EKS et un dépôt ECR. Les manifestes sont dans `deploy/eks/`. L’application et MySQL ont été déployés dans le namespace `it-hub-eks` le 26/12/2026 : pods Running et volume gp3 lié. La persistance après suppression du pod MySQL reste à valider.

```bash
cd terraform
terraform init
terraform validate
terraform plan    # session AWS requise
```

Après création du namespace, du Secret `it-hub-secrets` et de la ConfigMap `mysql-init` :

```powershell
./deploy/eks/render.ps1 -Image "<depot-ecr>:<tag>"
kubectl config current-context    # doit être le cluster EKS
kubectl apply -f deploy/eks/rendered.local.yaml
kubectl port-forward service/web 8088:80 -n it-hub-eks
```

`rendered.local.yaml` contient le numéro de compte AWS et n’est pas versionné.

> ⚠️ `terraform apply` crée des ressources payantes. Vérifier le budget avant.

## Structure

```text
admin/ auth/ api/     Pages et points d’entrée PHP
config/ includes/     Configuration et gabarits
ci/                   Scripts du pipeline
k8s/  deploy/         Manifestes Kubernetes
terraform/            Infrastructure AWS
tests/e2e/            Tests Playwright
docs/ diagrams/       Documentation et schémas
```

## Améliorations prévues

- [x] Exclure `Jenkinsfile` et `deploy/` de l’image web (`.dockerignore`)
- [x] Ajouter une protection CSRF
- [x] Appliquer `k8s/app.yaml` depuis le pipeline
- [ ] Valider sur AWS le pilote de volumes EBS (configuré)
- [ ] Ajouter un accès web sur EKS (Ingress)
- [ ] Partager les sessions PHP entre les pods (Redis, par exemple)
- [x] Fixer la version de Trivy
- [x] Versionner la construction de l’image Jenkins
- [ ] Externaliser et chiffrer les sauvegardes
- [x] Supprimer les fichiers dupliqués dans `terraform/`

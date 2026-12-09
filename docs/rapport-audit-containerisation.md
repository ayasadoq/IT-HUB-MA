# Rapport d'audit fonctionnel et de containerisation

**Projet :** IT Hub Marocain
**Date :** 9 décembre 2026
**Périmètre :** état initial, corrections apportées, exécution locale avec Docker et validations
**Verdict :** l'application est exploitable pour une démonstration locale avec Docker après corrections. Ce résultat ne vaut pas validation pour une mise en production.

## 1. Résumé

L'application PHP/MySQL n'était pas entièrement fonctionnelle dans son état initial. L'accueil et plusieurs parcours fonctionnaient, mais les événements fournis étaient expirés, le filtre transmis dans l'URL ne s'appliquait pas, les ressources du dashboard étaient introuvables, l'édition d'événements n'était pas disponible et un code de billet invalide affichait un faux billet. L'authentification administrateur reposait également sur des identifiants faibles codés en dur.

Après les corrections et l'ajout de Docker Compose, les services `web` et `db` démarrent et passent leurs healthchecks. Les trois parcours E2E Playwright couvrent la création de compte, les événements/favoris/inscriptions/billets et la gestion administrateur. Les données restent présentes après un arrêt et un redémarrage sans suppression du volume.

**Conclusion pratique :** la pile locale est prête à être relue et démontrée. Elle n'a pas fait l'objet d'un audit de sécurité complet, de tests de charge ou d'une validation d'exploitation en production.

## 2. Méthode et environnement

1. Établissement d'une baseline de l'application originale dans un environnement isolé PHP/MySQL, avant modification des fichiers de l'application.
2. Vérification des pages et des principaux parcours utilisateurs et administrateur.
3. Corrections fonctionnelles et ajout de la configuration Docker.
4. Construction et démarrage de l'application avec Docker Compose.
5. Exécution de tests navigateur Playwright et vérifications techniques.
6. Vérification de la persistance du volume MySQL après arrêt et redémarrage.

Environnement de validation final : Windows, Docker Compose, PHP **8.3.37** dans le conteneur Web, image **MySQL 8.0**, Node.js/npm et Chromium via Playwright. La baseline et la configuration Docker ont été exercées sous PHP 8.3; une compatibilité avec toutes les versions PHP 7+ n'a pas été vérifiée.

## 3. Baseline : application originale

| Fonctionnalité | Résultat observé avant correction |
|---|---|
| Accueil | Répondait en HTTP 200. |
| Événements | 21 événements et 8 catégories étaient présents, mais aucun événement à venir : les dates d'exemple étaient en 2024–2025. Le filtre par bouton fonctionnait, mais `?category=...` n'était pas appliqué au chargement. |
| Détails | L'ouverture d'un événement fonctionnait. |
| Inscription | La création de compte fonctionnait. |
| Authentification | La connexion et la déconnexion utilisateur fonctionnaient. L'authentification utilisateur ne reconnaissait pas `admin/admin123`. |
| Dashboard | Les inscriptions étaient accessibles, mais des ressources CSS/JavaScript du dashboard retournaient 404. |
| Favoris | L'ajout et le retrait d'un favori fonctionnaient. |
| Administration | `/admin/login.php` acceptait `admin/admin123`, codé en dur; l'authentification admin était incohérente avec l'authentification utilisateur. |
| Gestion d'événements | La création et la suppression fonctionnaient. Le lien d'édition était inactif et la modification n'était pas disponible. |
| Billets | Un code inconnu affichait un billet fictif au lieu de signaler son absence. |
| Base de données | La connexion était configurée avec `localhost` dans le code, ce qui ne convient pas à une communication entre conteneurs. Les données d'exemple comprenaient 6 inscriptions. |

Cette baseline est distincte des résultats obtenus après correction : ces défauts initiaux ne doivent pas être interprétés comme des échecs de la version Docker actuelle.

## 4. Changements réalisés

### Fonctionnement de l'application

- La connexion PDO lit maintenant `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` et `DB_PASSWORD` depuis l'environnement.
- Une erreur PDO est journalisée côté serveur et renvoie désormais un message générique avec HTTP 500, sans exposer le détail de connexion dans la réponse.
- Les catégories fournies dans l'URL sont appliquées dès le chargement de la page.
- Les chemins CSS/JavaScript partagés ont été corrigés pour les pages dans les sous-dossiers.
- L'administration utilise `ADMIN_USERNAME` et `ADMIN_PASSWORD` provenant de l'environnement au lieu d'identifiants codés en dur.
- La gestion des événements permet maintenant de créer, modifier et supprimer. Les entrées sont validées, notamment la capacité positive.
- L'inscription à un événement est transactionnelle, vérifie la capacité et génère un code de billet non prévisible.
- Un code billet inconnu renvoie HTTP 404 au lieu d'un billet fictif.
- Les événements de démonstration sont datés relativement à l'initialisation de la base afin d'être à venir lors d'un nouvel environnement.
- Les comptes de démonstration aux mots de passe faibles ont été retirés des données d'exemple.

### Containerisation et tests

- Ajout de `Dockerfile` avec PHP 8.3 + Apache et l'extension `pdo_mysql`.
- Ajout de `docker-compose.yml` avec services Web et MySQL 8.0, réseau privé, healthchecks et volume persistant `mysql_data`.
- Les scripts d'initialisation SQL sont montés dans cet ordre : `schema.sql`, `schema_users.sql`, puis `sample_events.sql`.
- Ajout de `.env.example`, `.gitignore` et `.dockerignore`. Le fichier local `.env` est ignoré par Git; aucun de ses secrets n'est reproduit dans ce rapport.
- Ajout de tests E2E Playwright et de leur nettoyage des données de test.
- Mise à jour du README avec les étapes de démarrage, d'arrêt, de persistance et les commandes PowerShell.

## 5. Configuration Docker

| Élément | Configuration |
|---|---|
| Web | Image basée sur `php:8.3-apache`; `pdo_mysql` installé; port hôte par défaut `8080` vers le port 80 du conteneur. |
| Base | `mysql:8.0`; port 3306 accessible sur le réseau Docker privé, non publié sur l'hôte. |
| Réseau | `app-network`, réseau bridge privé entre Web et DB. |
| Persistance | Volume nommé `mysql_data` monté sur `/var/lib/mysql`. |
| Initialisation | Trois scripts SQL montés en lecture seule et exécutés dans l'ordre au premier démarrage d'un volume vide. |
| Santé | Le Web vérifie l'écoute HTTP; MySQL vérifie `mysqladmin ping`; le Web attend que la DB soit saine. |
| Secrets | Configuration via `.env` local, ignoré par Git; `.env.example` ne contient que des valeurs fictives à remplacer. |

MySQL n'exécute pas de nouveau les scripts d'initialisation lorsque le volume contient déjà une base. `schema_users.sql` contient une modification de schéma non idempotente; son exécution initiale est ordonnée et validée. Un redémarrage ordinaire ne la rejoue pas. Supprimer le volume réinitialise les données et rejoue les scripts.

## 6. Vérifications et résultats finaux

### Vérifications techniques

| Vérification | Résultat |
|---|---|
| `docker compose config --quiet` | Réussi, code retour 0. |
| `docker compose build` | Réussi. |
| `docker compose ps` | Services `web` et `db` démarrés et `healthy`. |
| Version PHP dans Web | 8.3.37. |
| Extensions | `PDO` et `pdo_mysql` présentes. |
| Lint PHP | Tous les fichiers PHP vérifiés sous PHP 8.3; aucune erreur de syntaxe, code retour 0. |
| Accueil et CSS | L'accueil répond HTTP 200; la feuille CSS principale répond HTTP 200; aucune alerte PHP visible lors du contrôle navigateur. |
| Base initialisée | 21 événements, 8 catégories et 6 inscriptions après nettoyage des données E2E. |
| `git diff --check` | Réussi, code retour 0. |
| Protection de `.env` | `git check-ignore` confirme que `.env` est ignoré. |

### Tests navigateur

Commande exécutée avec les services Docker démarrés : `npm.cmd run test:e2e`.

| Fichier de test | Parcours vérifié | Résultat |
|---|---|---|
| `tests/e2e/account-dashboard.spec.js` | Création de compte, dashboard, ressources CSS, déconnexion, accès protégé et rejet d'un mauvais mot de passe. | Réussi |
| `tests/e2e/event-registration.spec.js` | Filtre initial par URL, recherche, favoris ajout/retrait, inscription, billet réel, dashboard et rejet d'un code billet invalide. | Réussi |
| `tests/e2e/admin-event-management.spec.js` | Connexion administrateur et cycle création/modification/suppression d'un événement. | Réussi |

**Résultat global : 3 tests réussis, 0 échec, code retour 0.** Les tests nettoient ensuite les comptes, inscriptions et événements qu'ils ont créés.

### Persistance

Un événement temporaire a été créé, puis les services ont été arrêtés et redémarrés avec `docker compose down` et `docker compose up -d`, sans option `-v`. L'événement était toujours présent après redémarrage. Il a ensuite été supprimé. Ce test confirme la persistance de la base dans `mysql_data`; il ne constitue pas un test de sauvegarde/restauration.

## 7. Démarrage et commandes utiles

Depuis la racine du dépôt, sous PowerShell :

```powershell
Copy-Item .env.example .env
# Remplacer les valeurs fictives dans .env avant le démarrage
docker compose config --quiet
docker compose build
docker compose up -d
docker compose ps
```

Ouvrir ensuite `http://localhost:8080`. L'identifiant administrateur et son mot de passe sont ceux définis localement dans `.env`; ils ne sont pas inclus dans ce document.

Pour les tests navigateur :

```powershell
npm.cmd ci
npx.cmd playwright install chromium
npm.cmd run test:e2e
```

Arrêt normal, en conservant les données :

```powershell
docker compose down
```

**Attention :** `docker compose down -v` supprime le volume et les données de démonstration.

## 8. Limites et points restant à valider

- **Pas de revue de sécurité exhaustive.** Les tests exécutés sont fonctionnels; ils ne remplacent pas un audit de sécurité ou un scan de vulnérabilités.
- **Pas de charge/concurrence testée.** Le contrôle de capacité est implémenté dans une transaction, mais n'a pas été éprouvé sous charge concurrente.
- **Paiement non intégré.** Les événements ont des prix affichés, mais aucun parcours de paiement réel n'a été validé.
- **Dépendances externes de présentation.** Certaines bibliothèques, polices ou ressources visuelles chargées depuis des CDN nécessitent une connexion réseau du navigateur.
- **Données démo dépendantes de la date.** Les dates sont calculées au moment où un volume neuf est initialisé; avec le temps, certains événements persistants peuvent devenir passés.
- **Sauvegardes non configurées.** La persistance Docker protège des arrêts ordinaires, mais ne remplace ni sauvegarde ni stratégie de restauration.
- **Production non validée.** Avant tout déploiement public, il reste à décider et mettre en place domaine/TLS, gestion et rotation des secrets, sauvegardes, politique de données, journaux/supervision et stratégie de mises à jour.
- **Avertissement Apache non bloquant.** Les logs peuvent afficher l'avertissement de nom de domaine pleinement qualifié (`AH00558`); le serveur reste sain et les requêtes testées fonctionnent.

## 9. Décisions / intervention utilisateur

À relire avant la démonstration :

1. Confirmer que les événements et les dates de démonstration conviennent.
2. Vérifier que les secrets du fichier `.env` local sont forts et propres à cet environnement; les renouveler avant tout déploiement ou partage. Ne jamais publier ce fichier.
3. Vérifier que les services peuvent rester actifs sur le port local 8080, ou modifier `APP_PORT`.
4. Décider si la prochaine étape est une revue de sécurité, un durcissement production, des sauvegardes ou une autre phase de projet.

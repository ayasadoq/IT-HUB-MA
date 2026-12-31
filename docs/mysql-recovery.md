# Sauvegarde et restauration MySQL

Depuis PowerShell 7, à la racine du projet, avec le contexte Kubernetes local sélectionné

```powershell
./ci/test-mysql-recovery.ps1
```

Le script crée un dump transactionnel dans `~/it-hub-ma-backups`, restaure les données dans un pod MySQL temporaire et compare les noms de tables et leurs nombres de lignes. Le pod et son secret sont supprimés à la fin. La base du projet reste intacte.

Le dump contient des données sensibles. Conserver ce dossier dans un emplacement protégé et chiffré, hors Git. Les comptes de lignes peuvent varier si l’application écrit pendant le test. Une comparaison des contenus et un exercice de restauration complet restent nécessaires pour une garantie plus forte.

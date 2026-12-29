# Prépare un namespace avant le premier déploiement : Secret, scripts SQL et, sur EKS, StorageClass.
# Les ressources déjà présentes sont conservées. Aucune valeur secrète n'est affichée.
# Exemple : ./ci/bootstrap-namespace.ps1 -Context docker-desktop -Namespace it-hub-staging
param(
    [Parameter(Mandatory = $true)][string]$Context,
    [Parameter(Mandatory = $true)][ValidateSet('it-hub', 'it-hub-staging', 'it-hub-eks')][string]$Namespace,
    [string]$EnvFile = (Join-Path (Split-Path $PSScriptRoot -Parent) '.env')
)
$ErrorActionPreference = 'Stop'
$root = Split-Path $PSScriptRoot -Parent

function Invoke-Kubectl {
    & kubectl --context $Context @args
    if ($LASTEXITCODE -ne 0) { throw "kubectl a échoué : $($args[0]) $($args[1])" }
}
function Test-Resource([string]$Kind, [string]$Name) {
    $found = & kubectl --context $Context get $Kind $Name -n $Namespace --ignore-not-found -o name
    if ($LASTEXITCODE -ne 0) { throw 'Cluster inaccessible.' }
    return [bool]$found
}

if (($Namespace -eq 'it-hub-eks') -ne ($Context -like 'arn:aws:eks:*')) {
    throw "Le contexte $Context ne correspond pas au namespace $Namespace."
}

if (-not (Test-Resource 'namespace' $Namespace)) {
    Invoke-Kubectl create namespace $Namespace
}

if ($Namespace -eq 'it-hub-eks') {
    Invoke-Kubectl apply -f (Join-Path $root 'k8s/cluster/eks-storageclass.yaml')
}

if (-not (Test-Resource 'configmap' 'mysql-init')) {
    Invoke-Kubectl create configmap mysql-init -n $Namespace `
        "--from-file=01-schema.sql=$(Join-Path $root 'schema.sql')" `
        "--from-file=02-schema-users.sql=$(Join-Path $root 'schema_users.sql')" `
        "--from-file=03-sample-events.sql=$(Join-Path $root 'sample_events.sql')"
}

if (-not (Test-Resource 'secret' 'it-hub-secrets')) {
    $keys = 'DB_USER', 'DB_PASSWORD', 'MYSQL_ROOT_PASSWORD', 'ADMIN_USERNAME', 'ADMIN_PASSWORD'
    $lines = @(Get-Content -LiteralPath $EnvFile | Where-Object { ($_ -split '=', 2)[0] -in $keys })
    if ($lines.Count -ne $keys.Count) { throw 'Le fichier .env doit définir les cinq identifiants.' }
    if ($lines -match '=(change_me.*)?$') { throw 'Remplacer les valeurs change_me dans .env.' }
    $temporary = [IO.Path]::GetTempFileName()
    try {
        [IO.File]::WriteAllLines($temporary, [string[]]$lines)
        Invoke-Kubectl create secret generic it-hub-secrets -n $Namespace "--from-env-file=$temporary"
    } finally {
        Remove-Item -LiteralPath $temporary -Force
    }
}

Write-Output "Namespace prêt : $Namespace"

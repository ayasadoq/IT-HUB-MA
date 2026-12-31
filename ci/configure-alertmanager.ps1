param([switch]$Apply)
$ErrorActionPreference = 'Stop'

# Reuse the local Grafana SMTP credentials without printing or committing them.
$sourceJson = kubectl get secret grafana-smtp -n monitoring -o json
if ($LASTEXITCODE -ne 0) { throw 'Cannot read grafana-smtp.' }
$source = $sourceJson | ConvertFrom-Json
$email = [Text.Encoding]::UTF8.GetString([Convert]::FromBase64String($source.data.user))
if (-not $email -or -not $source.data.password) { throw 'SMTP credentials are incomplete.' }

$secret = @{
    apiVersion = 'v1'; kind = 'Secret'; type = 'Opaque'
    metadata = @{ name = 'it-hub-smtp'; namespace = 'it-hub' }
    data = @{ password = $source.data.password }
}
$config = @{
    apiVersion = 'monitoring.coreos.com/v1alpha1'; kind = 'AlertmanagerConfig'
    metadata = @{ name = 'it-hub-email'; namespace = 'it-hub' }
    spec = @{
        route = @{
            receiver = 'email'; groupBy = @('alertname', 'pod'); groupWait = '30s'
            groupInterval = '5m'; repeatInterval = '4h'
            matchers = @(@{ name = 'project'; matchType = '='; value = 'it-hub-ma' })
        }
        receivers = @(@{
            name = 'email'
            emailConfigs = @(@{
                to = $email; from = $email; smarthost = 'smtp.gmail.com:587'
                authUsername = $email; requireTLS = $true; sendResolved = $true
                authPassword = @{ name = 'it-hub-smtp'; key = 'password' }
            })
        })
    }
}
foreach ($resource in @($secret, $config)) {
    $json = $resource | ConvertTo-Json -Depth 15 -Compress
    if ($Apply) {
        $json | kubectl apply --server-side --field-manager=it-hub-monitoring -f -
    } else {
        $json | kubectl apply --server-side --dry-run=server --field-manager=it-hub-monitoring -f - -o name
    }
    if ($LASTEXITCODE -ne 0) { throw 'Kubernetes rejected the resource.' }
}
Remove-Variable source, sourceJson, secret, config, json, email

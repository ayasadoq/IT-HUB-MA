param(
    [Parameter(Mandatory = $true)]
    [string]$Image,
    [string]$Output = (Join-Path $PSScriptRoot 'rendered.local.yaml')
)

$ErrorActionPreference = 'Stop'
if ($Image -notmatch '^[a-zA-Z0-9][a-zA-Z0-9./_-]*:[a-zA-Z0-9_][a-zA-Z0-9_.-]*$') {
    throw 'Provide an image repository and tag.'
}
$manifest = kubectl kustomize $PSScriptRoot
if ($LASTEXITCODE -ne 0) { throw 'Kustomize failed.' }
$text = $manifest -join "`n"
$placeholder = 'example.invalid/it-hub-ma:demo'
if (-not $text.Contains($placeholder)) { throw 'Image placeholder not found.' }
$rendered = $text.Replace($placeholder, $Image)
[System.IO.File]::WriteAllText($Output, $rendered + [Environment]::NewLine, (New-Object System.Text.UTF8Encoding($false)))
Write-Output "Manifest rendered: $Output"

param(
    [string]$Namespace = 'it-hub',
    [string]$SourcePod = 'db-0',
    [string]$BackupDirectory = (Join-Path $env:USERPROFILE 'it-hub-ma-backups')
)

$ErrorActionPreference = 'Stop'
$id = [Guid]::NewGuid().ToString('N').Substring(0, 12)
$pod = "mysql-restore-$id"
$secret = "mysql-restore-$id"
$secretCreated = $false
$podCreated = $false
$database = (kubectl exec -n $Namespace $SourcePod -- printenv MYSQL_DATABASE).Trim()
if ($LASTEXITCODE -ne 0 -or $database -notmatch '^[a-zA-Z0-9_]+$') { throw 'Invalid database name.' }
New-Item -ItemType Directory -Force -Path $BackupDirectory | Out-Null
$backup = Join-Path $BackupDirectory "${database}-$(Get-Date -Format yyyyMMdd-HHmmss)-$id.sql"

function New-KubectlProcess([string[]]$Arguments) {
    $info = [Diagnostics.ProcessStartInfo]::new('kubectl')
    $info.UseShellExecute = $false
    $info.RedirectStandardInput = $true
    $info.RedirectStandardOutput = $true
    $info.RedirectStandardError = $true
    foreach ($argument in $Arguments) { $info.ArgumentList.Add($argument) }
    $process = [Diagnostics.Process]::new()
    $process.StartInfo = $info
    $null = $process.Start()
    return $process
}

function Invoke-DatabaseQuery([string]$Target, [string]$Sql) {
    $command = 'export MYSQL_PWD="$MYSQL_ROOT_PASSWORD"; exec mysql -uroot -N -B "$MYSQL_DATABASE" -e "$1"'
    $process = New-KubectlProcess @('exec','-n',$Namespace,$Target,'--','sh','-c',$command,'query',$Sql)
    $process.StandardInput.Close()
    $errorTask = $process.StandardError.ReadToEndAsync()
    $output = $process.StandardOutput.ReadToEnd()
    $process.WaitForExit()
    $errorText = $errorTask.GetAwaiter().GetResult()
    if ($process.ExitCode -ne 0) { throw "MySQL query failed: $errorText" }
    return $output.Trim()
}

try {
    $dumpCommand = 'export MYSQL_PWD="$MYSQL_ROOT_PASSWORD"; exec mysqldump -uroot --single-transaction --no-tablespaces --set-gtid-purged=OFF --routines --events --triggers "$MYSQL_DATABASE"'
    $process = New-KubectlProcess @('exec','-n',$Namespace,$SourcePod,'--','sh','-c',$dumpCommand)
    $process.StandardInput.Close()
    $errorTask = $process.StandardError.ReadToEndAsync()
    $stream = [IO.File]::Create($backup)
    try { $process.StandardOutput.BaseStream.CopyTo($stream) } finally { $stream.Dispose() }
    $process.WaitForExit()
    $errorText = $errorTask.GetAwaiter().GetResult()
    if ($process.ExitCode -ne 0 -or (Get-Item $backup).Length -eq 0) { throw "Dump failed: $errorText" }

    $password = [Convert]::ToBase64String([Security.Cryptography.RandomNumberGenerator]::GetBytes(32))
    $secretObject = @{apiVersion='v1'; kind='Secret'; metadata=@{name=$secret; namespace=$Namespace}; stringData=@{password=$password}}
    ($secretObject | ConvertTo-Json -Depth 10 -Compress) | kubectl create -f - | Out-Null
    if ($LASTEXITCODE -ne 0) { throw 'Cannot create temporary secret.' }
    $secretCreated = $true
    $podObject = @{
        apiVersion='v1'; kind='Pod'; metadata=@{name=$pod; namespace=$Namespace}
        spec=@{restartPolicy='Never'; containers=@(@{
            name='mysql'; image='mysql:8.0'; imagePullPolicy='IfNotPresent'
            env=@(@{name='MYSQL_DATABASE'; value=$database}, @{name='MYSQL_ROOT_PASSWORD'; valueFrom=@{secretKeyRef=@{name=$secret; key='password'}}})
        })}
    }
    ($podObject | ConvertTo-Json -Depth 15 -Compress) | kubectl create -f - | Out-Null
    if ($LASTEXITCODE -ne 0) { throw 'Cannot create temporary pod.' }
    $podCreated = $true
    $ready = $false
    for ($i = 0; $i -lt 90; $i++) {
        kubectl exec -n $Namespace $pod -- sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysqladmin -h 127.0.0.1 -uroot ping --silent' 2>$null | Out-Null
        if ($LASTEXITCODE -eq 0) { $ready = $true; break }
        Start-Sleep -Seconds 2
    }
    if (-not $ready) { throw 'Temporary MySQL did not become ready.' }
    $restoreCommand = 'export MYSQL_PWD="$MYSQL_ROOT_PASSWORD"; exec mysql -uroot "$MYSQL_DATABASE"'
    $process = New-KubectlProcess @('exec','-i','-n',$Namespace,$pod,'--','sh','-c',$restoreCommand)
    $errorTask = $process.StandardError.ReadToEndAsync()
    $outputTask = $process.StandardOutput.ReadToEndAsync()
    $stream = [IO.File]::OpenRead($backup)
    try { $stream.CopyTo($process.StandardInput.BaseStream) } finally { $stream.Dispose(); $process.StandardInput.Close() }
    $process.WaitForExit()
    $errorText = $errorTask.GetAwaiter().GetResult()
    if ($process.ExitCode -ne 0) { throw "Restore failed: $errorText" }
    $tablesSql = 'SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_TYPE=''BASE TABLE'' ORDER BY TABLE_NAME'
    $sourceTables = Invoke-DatabaseQuery $SourcePod $tablesSql
    $restoredTables = Invoke-DatabaseQuery $pod $tablesSql
    if (-not $sourceTables -or $sourceTables -ne $restoredTables) { throw 'Restored table list differs from source.' }
    $tables = $sourceTables -split "`n"
    $differences = @()
    foreach ($table in $tables) {
        $table = $table.Trim()
        if ($table -notmatch '^[a-zA-Z0-9_]+$') { throw 'Unsupported table name.' }
        $sql = 'SELECT COUNT(*) FROM `' + $table + '`'
        if ((Invoke-DatabaseQuery $SourcePod $sql) -ne (Invoke-DatabaseQuery $pod $sql)) { $differences += $table }
    }
    "Backup: $backup"
    "Restored tables: $($tables.Count)"
    if ($differences.Count) { throw "Row counts differ (source may have changed): $($differences -join ', ')" }
    'Recovery test passed. Table names and row counts match.'
} finally {
    if ($podCreated) { kubectl delete pod $pod -n $Namespace --wait=false | Out-Null }
    if ($secretCreated) { kubectl delete secret $secret -n $Namespace | Out-Null }
    Remove-Variable password,secretObject -ErrorAction SilentlyContinue
}

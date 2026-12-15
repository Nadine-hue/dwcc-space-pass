[CmdletBinding()]
param(
    [Parameter()]
    [ValidateRange(1, 65535)]
    [int] $Port = 8000
)

$ErrorActionPreference = 'Stop'
$ProjectRoot = $PSScriptRoot

foreach ($requiredPath in @('artisan', 'vendor/autoload.php', '.env', 'public/build/manifest.json')) {
    $resolvedPath = Join-Path $ProjectRoot $requiredPath
    if (-not (Test-Path -LiteralPath $resolvedPath -PathType Leaf)) {
        throw "Required file is missing: $requiredPath. Run this launcher from a prepared project checkout; it does not install dependencies or build assets."
    }
}

$phpCommand = Get-Command php -CommandType Application -ErrorAction SilentlyContinue
if (-not $phpCommand) {
    throw 'PHP was not found on PATH. Start a Laragon terminal or add the approved PHP executable to PATH, then retry.'
}

$listeners = @(Get-NetTCPConnection -State Listen -LocalPort $Port -ErrorAction SilentlyContinue)
if ($listeners.Count -gt 0) {
    $owners = foreach ($listener in $listeners | Select-Object -Unique -Property OwningProcess) {
        $process = Get-Process -Id $listener.OwningProcess -ErrorAction SilentlyContinue
        if ($process) { "PID $($process.Id) ($($process.ProcessName))" } else { "PID $($listener.OwningProcess)" }
    }
    throw "Port $Port is already in use by $($owners -join ', '). No process was stopped or reused. Choose an explicitly free port, for example: .\start.ps1 -Port 8002"
}

$envOverrides = @{
    APP_URL       = "http://127.0.0.1:$Port"
    SESSION_COOKIE = "dwcc-space-pass-session-$Port"
    AUTH_GUARD    = "web_dwcc_$Port"
}
$previousEnvironment = @{}
foreach ($name in $envOverrides.Keys) {
    $previousEnvironment[$name] = [Environment]::GetEnvironmentVariable($name, 'Process')
    [Environment]::SetEnvironmentVariable($name, $envOverrides[$name], 'Process')
}

try {
    Push-Location $ProjectRoot
    try {
        & $phpCommand.Source artisan config:clear
        if ($LASTEXITCODE -ne 0) {
            throw "Laravel config:clear failed with exit code $LASTEXITCODE."
        }

        Write-Host "Starting DWCC Space Pass from $ProjectRoot on http://127.0.0.1:$Port"
        Write-Host 'Laravel will report when the server is ready. Press Ctrl+C to stop it.'
        & $phpCommand.Source artisan serve --host=127.0.0.1 "--port=$Port" --tries=1
        if ($LASTEXITCODE -ne 0) {
            throw "Laravel server exited with code $LASTEXITCODE. The launcher did not select another port."
        }
    }
    finally {
        Pop-Location
    }
}
finally {
    foreach ($name in $envOverrides.Keys) {
        [Environment]::SetEnvironmentVariable($name, $previousEnvironment[$name], 'Process')
    }
}

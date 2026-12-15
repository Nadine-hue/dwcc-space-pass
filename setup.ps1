[CmdletBinding()]
param(
    [Parameter()]
    [switch] $InstallDependencies,

    [Parameter()]
    [switch] $Initialize
)

$ErrorActionPreference = 'Stop'
$ProjectRoot = $PSScriptRoot
Push-Location $ProjectRoot

function Stop-Setup([string] $Message) {
    throw $Message
}

function Invoke-Checked([string] $Executable, [string[]] $Arguments) {
    & $Executable @Arguments
    if ($LASTEXITCODE -ne 0) {
        Stop-Setup "$Executable exited with code $LASTEXITCODE. Review the message above and correct the stated prerequisite before retrying."
    }
}

function Read-DotEnvFile([string] $Path) {
    $values = @{}
    foreach ($line in [System.IO.File]::ReadAllLines($Path)) {
        if ($line -match '^\s*([A-Z][A-Z0-9_]*)\s*=\s*(.*?)\s*$') {
            $name = $Matches[1]
            $value = $Matches[2]
            if ($value.Length -ge 2 -and (($value[0] -eq '"' -and $value[$value.Length - 1] -eq '"') -or ($value[0] -eq "'" -and $value[$value.Length - 1] -eq "'"))) {
                $value = $value.Substring(1, $value.Length - 2)
            }
            $values[$name] = $value
        }
    }

    return $values
}

try {
    foreach ($requiredFile in @('artisan', 'composer.json', 'composer.lock', 'package.json', 'package-lock.json', '.gitignore')) {
        if (-not (Test-Path -LiteralPath (Join-Path $ProjectRoot $requiredFile) -PathType Leaf)) {
            Stop-Setup "This does not look like the DWCC Space Pass project root; missing $requiredFile. Run setup.ps1 from the integration checkout."
        }
    }

    $php = Get-Command php -CommandType Application -ErrorAction SilentlyContinue
    $composer = Get-Command composer -CommandType Application -ErrorAction SilentlyContinue
    $node = Get-Command node -CommandType Application -ErrorAction SilentlyContinue
    $npm = Get-Command npm.cmd -CommandType Application -ErrorAction SilentlyContinue
    foreach ($item in @(@{ Name = 'PHP'; Command = $php }, @{ Name = 'Composer'; Command = $composer }, @{ Name = 'Node.js'; Command = $node }, @{ Name = 'npm.cmd'; Command = $npm })) {
        if (-not $item.Command) {
            Stop-Setup "$($item.Name) was not found on PATH. Install the supported local tools, reopen PowerShell, and rerun setup.ps1."
        }
    }

    & $php.Source -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);'
    if ($LASTEXITCODE -ne 0) {
        Stop-Setup 'PHP 8.3 or later is required. Select a supported Laragon PHP version and reopen PowerShell.'
    }

    $composerVersion = (& cmd.exe /d /c 'composer --version 2>&1' | Out-String)
    if ($LASTEXITCODE -ne 0 -or $composerVersion -notmatch 'Composer version 2\.') {
        Stop-Setup 'Composer 2 is required. Install or select Composer 2, then reopen PowerShell.'
    }

    $nodeVersionText = (& cmd.exe /d /c 'node --version').Trim().TrimStart('v')
    $nodeVersion = [version]::Parse($nodeVersionText)
    $supportedNode = ($nodeVersion.Major -eq 20 -and $nodeVersion -ge [version]'20.19.0') -or ($nodeVersion.Major -ge 22 -and ($nodeVersion.Major -gt 22 -or $nodeVersion -ge [version]'22.12.0'))
    if (-not $supportedNode) {
        Stop-Setup 'Use Node.js 20.19+ or 22.12+. Install a supported Node.js release, reopen PowerShell, and retry.'
    }

    $envPath = Join-Path $ProjectRoot '.env'
    $createdEnvironment = $false
    if (-not (Test-Path -LiteralPath $envPath -PathType Leaf)) {
        Copy-Item -LiteralPath (Join-Path $ProjectRoot '.env.example') -Destination $envPath
        $createdEnvironment = $true
        Write-Host 'Created the ignored local .env from .env.example. Existing .env files are never overwritten.'
    }

    & git check-ignore --quiet .env
    if ($LASTEXITCODE -ne 0) {
        Stop-Setup 'The local .env is not ignored by Git. Stop and correct repository ignore rules before storing local credentials.'
    }

    if ($InstallDependencies) {
        Invoke-Checked 'cmd.exe' @('/d', '/c', 'composer', 'install')
        Invoke-Checked 'cmd.exe' @('/d', '/c', 'npm.cmd', 'ci')
        Invoke-Checked 'cmd.exe' @('/d', '/c', 'npm.cmd', 'run', 'build')
    } else {
        if (-not (Test-Path -LiteralPath (Join-Path $ProjectRoot 'vendor/autoload.php') -PathType Leaf)) {
            Stop-Setup 'Composer dependencies are missing. Run .\setup.ps1 -InstallDependencies, then rerun setup.ps1.'
        }
        if (-not (Test-Path -LiteralPath (Join-Path $ProjectRoot 'public/build/manifest.json') -PathType Leaf)) {
            Stop-Setup 'Frontend assets are missing. Run .\setup.ps1 -InstallDependencies, then rerun setup.ps1.'
        }
    }

    $environment = Read-DotEnvFile $envPath
    if (-not $environment['APP_KEY']) {
        Invoke-Checked $php.Source @('artisan', 'key:generate')
        $environment = Read-DotEnvFile $envPath
    }

    if ($createdEnvironment) {
        Write-Host 'Next: ask your local MySQL administrator to provision the dedicated, empty dwcc_space_pass_fresh schema and dwcc_baseline account. Configure only your ignored .env as described in docs/development/SHARED_BASELINE_SETUP.md, then rerun setup.ps1.'
        return
    }

    $configurationIssues = [System.Collections.Generic.List[string]]::new()
    foreach ($expected in @{
        APP_ENV = 'local'
        DB_CONNECTION = 'mysql'
        DB_HOST = '127.0.0.1'
        DB_DATABASE = 'dwcc_space_pass_fresh'
        MAIL_MAILER = 'log'
        MAIL_LOG_CHANNEL = 'demo_mail_capture'
    }.GetEnumerator()) {
        if ($environment[$expected.Key] -cne $expected.Value) {
            $configurationIssues.Add("Set $($expected.Key)=$($expected.Value) in the ignored .env.")
        }
    }

    $port = 0
    if (-not [int]::TryParse([string] $environment['DB_PORT'], [ref] $port) -or $port -lt 1 -or $port -gt 65535) {
        $configurationIssues.Add('Set DB_PORT to the port of your authorized local MySQL instance.')
    }

    if ($Initialize) {
        if ($environment['DB_USERNAME'] -cne 'dwcc_baseline') {
            $configurationIssues.Add('Initialization requires DB_USERNAME=dwcc_baseline. Do not use the application runtime account for schema initialization.')
        }
        if (-not $environment['DB_PASSWORD'] -or $environment['DB_PASSWORD'] -match '^(REPLACE_|YOUR_|<.*>)') {
            $configurationIssues.Add('Set DB_PASSWORD to the private credential provisioned for the local dwcc_baseline initializer; do not paste it into chat or a command.')
        }
    } else {
        if ($environment['DB_USERNAME'] -notin @('dwcc_baseline', 'dwcc_runtime')) {
            $configurationIssues.Add('For the shared demo, use dwcc_runtime for an existing installation or dwcc_baseline only before first initialization.')
        }
        if (-not $environment['DB_PASSWORD'] -or $environment['DB_PASSWORD'] -match '^(REPLACE_|YOUR_|<.*>)') {
            $configurationIssues.Add('Set DB_PASSWORD in the ignored .env to the private local database credential; do not paste it into chat or a command.')
        }
    }

    $applicationUri = $null
    $validApplicationUrl = [uri]::TryCreate([string] $environment['APP_URL'], [System.UriKind]::Absolute, [ref] $applicationUri) -and
        $applicationUri.Scheme -ceq 'http' -and $applicationUri.Host -ceq '127.0.0.1' -and
        $applicationUri.Port -ge 1 -and $applicationUri.Port -le 65535 -and
        $applicationUri.AbsolutePath -in @('/', '') -and -not $applicationUri.UserInfo -and
        -not $applicationUri.Query -and -not $applicationUri.Fragment
    if (-not $validApplicationUrl) {
        $configurationIssues.Add('Set APP_URL to a local loopback origin such as http://127.0.0.1:8002.')
    }

    foreach ($forbidden in @('DB_URL', 'DB_SOCKET', 'MYSQL_ATTR_SSL_CA', 'MAIL_URL')) {
        if ($environment[$forbidden]) {
            $configurationIssues.Add("Leave $forbidden unset for the guarded local baseline connection.")
        }
        if ([Environment]::GetEnvironmentVariable($forbidden, 'Process')) {
            $configurationIssues.Add("Remove the inherited $forbidden terminal override before retrying.")
        }
    }

    foreach ($name in @('APP_ENV', 'APP_KEY', 'DB_CONNECTION', 'DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD', 'APP_URL', 'MAIL_MAILER', 'MAIL_LOG_CHANNEL')) {
        $inherited = [Environment]::GetEnvironmentVariable($name, 'Process')
        if ($inherited -and $inherited -cne [string] $environment[$name]) {
            $configurationIssues.Add("Remove the inherited $name terminal override so Laravel uses the ignored .env value.")
        }
    }

    if ($configurationIssues.Count -gt 0) {
        Write-Host 'Local configuration is not ready. Correct these fields in your ignored .env or terminal, then rerun setup.ps1:'
        foreach ($issue in $configurationIssues) { Write-Host " - $issue" }
        Stop-Setup 'Local baseline configuration is incomplete.'
    }

    if (-not $Initialize) {
        Write-Host 'Local tools, locked dependencies, ignored .env, and local runtime settings are ready.'
        Write-Host 'No database was contacted or changed. Existing installations can proceed to start.ps1 without initializing. Use .\setup.ps1 -Initialize only for a newly provisioned, owner-authorized local baseline target.'
        return
    }

    $ownerAuthorization = Read-Host 'Confirm the project/database owner authorized this new local schema and account. Type YES to continue'
    if ($ownerAuthorization -cne 'YES') {
        Write-Host 'Stopped. No database connection or write was attempted.'
        return
    }

    $serverUuid = (Read-Host 'Enter the server UUID read from your own local MySQL administrator session').Trim().ToLowerInvariant()
    if ($serverUuid -notmatch '\A[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}\z') {
        Stop-Setup 'The MySQL server UUID is invalid. Read @@server_uuid from your local MySQL administrator and retry.'
    }

    $authorizationNames = @('DWCC_SHARED_BASELINE_TARGET', 'DWCC_SHARED_BASELINE_SERVER_UUID', 'DWCC_INSTITUTIONAL_DEMO')
    $previousAuthorization = @{}
    foreach ($name in $authorizationNames) {
        $previousAuthorization[$name] = [Environment]::GetEnvironmentVariable($name, 'Process')
    }

    try {
        $env:DWCC_SHARED_BASELINE_TARGET = 'dwcc_space_pass_fresh'
        $env:DWCC_SHARED_BASELINE_SERVER_UUID = $serverUuid
        $env:DWCC_INSTITUTIONAL_DEMO = '1'

        Invoke-Checked $php.Source @('artisan', 'config:clear')
        Write-Host 'Running the existing read-only MySQL/schema/account/UUID/grant preflight.'
        Invoke-Checked $php.Source @('artisan', 'spacepass:baseline', '--check')

        $confirmation = Read-Host 'This may apply checked-in forward migrations and create the 31 demo accounts/resources. Type INITIALIZE dwcc_space_pass_fresh to continue'
        if ($confirmation -cne 'INITIALIZE dwcc_space_pass_fresh') {
            Write-Host 'Stopped after read-only preflight. No migrations or seeders were run.'
            return
        }

        Invoke-Checked $php.Source @('artisan', 'spacepass:baseline:init', '--confirm-target=dwcc_space_pass_fresh')
        Write-Host 'Initialization completed through the guarded Laravel command. Configure a schema-scoped CRUD-only dwcc_runtime account in .env before starting the web application.'
    } finally {
        foreach ($name in $authorizationNames) {
            [Environment]::SetEnvironmentVariable($name, $previousAuthorization[$name], 'Process')
        }
    }
} finally {
    Pop-Location
}

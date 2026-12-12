param(
    [ValidateSet('install', 'serve', 'routes')][string]$Task = 'serve',
    [string]$PhpPath = '',
    [int]$Port = 8091
)
$ErrorActionPreference = 'Stop'
$projectPath = Split-Path -Parent $PSScriptRoot
if (-not $PhpPath) {
    $phpCommand = Get-Command php -ErrorAction SilentlyContinue
    if ($phpCommand) { $PhpPath = $phpCommand.Source }
    else {
        foreach ($candidate in @('D:\Tools\XAMPP\php\php.exe', 'C:\xampp\php\php.exe', 'D:\xampp\php\php.exe')) {
            if (Test-Path -LiteralPath $candidate) { $PhpPath = $candidate; break }
        }
    }
}
if (-not $PhpPath -or -not (Test-Path -LiteralPath $PhpPath)) { throw 'PHP tidak ditemukan. Gunakan -PhpPath sesuai lokasi executable PHP.' }
$PhpPath = (Resolve-Path -LiteralPath $PhpPath).Path
$runtimePath = Join-Path $projectPath 'writable/runtime'
foreach ($folder in @('runtime','cache','logs','session')) { New-Item -ItemType Directory -Force -Path (Join-Path $projectPath "writable/$folder") | Out-Null }
$extensionPath = (Join-Path (Split-Path -Parent $PhpPath) 'ext').Replace('\','/')
$localIni = Join-Path $runtimePath 'php.ini'
[IO.File]::WriteAllText($localIni, "[PHP]`nextension_dir=`"$extensionPath`"`nextension=intl`nextension=mbstring`nextension=openssl`nextension=curl`nextension=zip`ndate.timezone=Asia/Jakarta`n", [Text.UTF8Encoding]::new($false))
$priorPHPRC = $env:PHPRC; $priorPath = $env:PATH; $priorCache = $env:COMPOSER_CACHE_DIR
$env:PHPRC = $localIni
$env:PATH = (Split-Path -Parent $PhpPath) + [IO.Path]::PathSeparator + $env:PATH
$env:COMPOSER_CACHE_DIR = Join-Path $projectPath 'writable/composer-cache'
Push-Location -LiteralPath $projectPath
try {
    if ($Task -eq 'install') {
        $composerCommand = Get-Command composer -ErrorAction SilentlyContinue
        if ($composerCommand) { & $composerCommand.Source install --no-interaction --prefer-dist }
        elseif (Test-Path 'writable/tools/composer.phar') { & $PhpPath writable/tools/composer.phar install --no-interaction --prefer-dist }
        else { throw 'Pasang Composer 2 terlebih dahulu.' }
    } else {
        if (-not (Test-Path 'vendor/autoload.php')) { throw 'Jalankan composer install terlebih dahulu.' }
        if (-not (Test-Path '.env')) { Copy-Item -LiteralPath '.env.example' -Destination '.env' }
        if ($Task -eq 'serve') { & $PhpPath spark serve --host 127.0.0.1 --port $Port }
        else { & $PhpPath spark routes }
    }
    if ($LASTEXITCODE -ne 0) { throw "Perintah gagal: $LASTEXITCODE" }
} finally {
    Pop-Location
    $env:PHPRC = $priorPHPRC; $env:PATH = $priorPath; $env:COMPOSER_CACHE_DIR = $priorCache
}

param(
    [ValidateSet('install', 'setup', 'serve', 'routes', 'test', 'test-mysql')][string]$Task = 'serve',
    [string]$PhpPath = '',
    [int]$Port = 8092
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
if (-not $PhpPath -or -not (Test-Path -LiteralPath $PhpPath)) { throw 'PHP tidak ditemukan. Gunakan -PhpPath C:\path\php.exe.' }
$PhpPath = (Resolve-Path -LiteralPath $PhpPath).Path
$runtimePath = Join-Path $projectPath 'writable/runtime'
foreach ($folder in @('runtime', 'cache', 'logs', 'session', 'uploads')) {
    New-Item -ItemType Directory -Force -Path (Join-Path $projectPath "writable/$folder") | Out-Null
}
$extensionPath = (Join-Path (Split-Path -Parent $PhpPath) 'ext').Replace('\', '/')
$localIni = Join-Path $runtimePath 'php.ini'
$iniText = "[PHP]`nextension_dir=`"$extensionPath`"`nextension=intl`nextension=mbstring`nextension=sqlite3`nextension=mysqli`nextension=openssl`nextension=curl`nextension=fileinfo`nextension=zip`ndate.timezone=Asia/Jakarta`n"
[IO.File]::WriteAllText($localIni, $iniText, [Text.UTF8Encoding]::new($false))
$priorPHPRC = $env:PHPRC
$priorPath = $env:PATH
$priorComposerCache = $env:COMPOSER_CACHE_DIR
$env:PHPRC = $localIni
$env:PATH = (Split-Path -Parent $PhpPath) + [IO.Path]::PathSeparator + $env:PATH
$env:COMPOSER_CACHE_DIR = Join-Path $projectPath 'writable/composer-cache'
Push-Location -LiteralPath $projectPath
try {
    if ($Task -eq 'install') {
        $composerCommand = Get-Command composer -ErrorAction SilentlyContinue
        if ($composerCommand) { & $composerCommand.Source install --no-interaction --prefer-dist }
        elseif (Test-Path -LiteralPath 'writable/tools/composer.phar') { & $PhpPath writable/tools/composer.phar install --no-interaction --prefer-dist }
        else { throw 'Pasang Composer 2 terlebih dahulu dari https://getcomposer.org/download/.' }
    } else {
        if (-not (Test-Path 'vendor/autoload.php')) { throw 'Jalankan composer install atau scripts\dev.cmd install dahulu.' }
        if (-not (Test-Path '.env')) { Copy-Item -LiteralPath '.env.example' -Destination '.env' }
        switch ($Task) {
            'setup' {
                & $PhpPath spark migrate
                if ($LASTEXITCODE -ne 0) { throw 'Migrasi gagal.' }
                & $PhpPath spark db:seed DemoUserSeeder
                if ($LASTEXITCODE -ne 0) { throw 'Seeder pengguna gagal.' }
                & $PhpPath spark db:seed EmployeeSeeder
            }
            'serve' { & $PhpPath spark serve --host 127.0.0.1 --port $Port }
            'routes' { & $PhpPath spark routes }
            'test' { python tests/smoke.py --php $PhpPath --ini $localIni }
            'test-mysql' { & $PhpPath tests/mysql.php }
        }
    }
    if ($LASTEXITCODE -ne 0) { throw "Perintah gagal: $LASTEXITCODE" }
} finally {
    Pop-Location
    $env:PHPRC = $priorPHPRC
    $env:PATH = $priorPath
    $env:COMPOSER_CACHE_DIR = $priorComposerCache
}

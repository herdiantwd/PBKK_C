param(
    [ValidateSet('serve', 'migrate', 'seed', 'test', 'test-mysql', 'expire', 'race')]
    [string]$Task = 'serve',
    [string]$PhpPath = '',
    [int]$Port = 8080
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
New-Item -ItemType Directory -Force -Path $runtimePath | Out-Null
$loadedIni = (& $PhpPath -r 'echo php_ini_loaded_file();').Trim()
if (-not $loadedIni -or -not (Test-Path -LiteralPath $loadedIni)) { throw 'php.ini tidak ditemukan. Aktifkan konfigurasi PHP terlebih dahulu.' }
$localIni = Join-Path $runtimePath 'php.ini'
$iniText = Get-Content -Raw -LiteralPath $loadedIni
$extensionPath = Join-Path (Split-Path -Parent $PhpPath) 'ext'
$iniText = [regex]::Replace($iniText, '(?m)^\s*extension_dir\s*=.*$', 'extension_dir="' + $extensionPath.Replace('\','/') + '"')
foreach ($extensionName in @('intl', 'mbstring', 'mysqli', 'gd', 'zip', 'sqlite3')) {
    if ($iniText -notmatch ('(?m)^\s*extension\s*=\s*(php_)?' + $extensionName + '(\.dll)?\s*$')) {
        $iniText = [regex]::Replace($iniText, '(?m)^\s*;\s*extension\s*=\s*' + $extensionName + '\s*$', 'extension=' + $extensionName)
    }
}
$uploadTempPath = Join-Path $runtimePath 'uploads'
$systemTempPath = Join-Path $runtimePath 'tmp'
New-Item -ItemType Directory -Force -Path $uploadTempPath,$systemTempPath | Out-Null
$iniText += "`r`n[PHP]`r`nupload_tmp_dir=`"$($uploadTempPath.Replace('\','/'))`"`r`nsys_temp_dir=`"$($systemTempPath.Replace('\','/'))`"`r`n"
[IO.File]::WriteAllText($localIni, $iniText, [Text.UTF8Encoding]::new($false))
$priorPHPRC = $env:PHPRC
$env:PHPRC = $localIni
Push-Location -LiteralPath $projectPath
try {
    if (-not (Test-Path 'vendor/autoload.php')) { throw 'Jalankan composer install terlebih dahulu. Lihat docs/SETUP.md.' }
    switch ($Task) {
        'serve' { & $PhpPath spark serve --host 127.0.0.1 --port $Port }
        'migrate' { & $PhpPath spark migrate }
        'seed' { & $PhpPath spark db:seed DemoSeeder }
        'test' { & $PhpPath vendor/phpunit/phpunit/phpunit --configuration phpunit.dist.xml --no-coverage }
        'test-mysql' { & $PhpPath vendor/phpunit/phpunit/phpunit --configuration phpunit.mysql.xml --no-coverage }
        'expire' { & $PhpPath spark bookings:expire }
        'race' { & $PhpPath tests/ConcurrencyProbe.php }
    }
    if ($LASTEXITCODE -ne 0) { throw "Perintah PHP gagal dengan kode $LASTEXITCODE." }
} finally { Pop-Location; $env:PHPRC = $priorPHPRC }

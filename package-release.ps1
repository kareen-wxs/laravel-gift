<#
PowerShell helper to prepare a release zip for the project.
Usage: run in the project root (PowerShell):
    .\package-release.ps1

What it does:
- Runs `composer install --no-dev` to prepare vendor (optional, recommended).
- If Node.js + package.json present, runs `npm ci --production` and `npm run build` (optional).
- Copies repository (excluding .git, node_modules, tests, logs) to a `release` folder.
- Creates `laravel-gift-release.zip` from the `release` folder.
#>

$ProjectRoot = Split-Path -Parent $MyInvocation.MyCommand.Definition
Set-Location $ProjectRoot

function Run-Command($cmd, $args) {
    Write-Host "Running: $cmd $args"
    $proc = Start-Process -FilePath $cmd -ArgumentList $args -NoNewWindow -Wait -PassThru -RedirectStandardOutput stdout.txt -RedirectStandardError stderr.txt
    if ($proc.ExitCode -ne 0) {
        Write-Host "Command failed (exit $($proc.ExitCode)). See stderr.txt"
        Get-Content stderr.txt -Raw
        throw "Command failed: $cmd"
    }
}

try {
    Write-Host "Preparing release in $ProjectRoot" -ForegroundColor Cyan

    # Composer install (no-dev)
    if (Test-Path "$ProjectRoot\composer.json") {
        Write-Host "Installing PHP dependencies (composer install --no-dev)" -ForegroundColor Green
        Run-Command "composer" "install --no-dev --prefer-dist --optimize-autoloader -n"
    } else {
        Write-Host "composer.json not found, skipping composer install" -ForegroundColor Yellow
    }

    # If package.json exists, try building frontend
    if (Test-Path "$ProjectRoot\package.json") {
        if (Get-Command node -ErrorAction SilentlyContinue) {
            Write-Host "Node detected. Installing production node modules and building assets" -ForegroundColor Green
            Run-Command "npm" "ci --production"
            # Try to run build; if fails, continue but warn
            try {
                Run-Command "npm" "run build"
            } catch {
                Write-Host "npm run build failed; continuing without built assets" -ForegroundColor Yellow
            }
        } else {
            Write-Host "Node.js not found; skipping frontend build" -ForegroundColor Yellow
        }
    }

    $ReleaseDir = Join-Path $ProjectRoot "release"
    if (Test-Path $ReleaseDir) {
        Write-Host "Removing existing release folder" -ForegroundColor Yellow
        Remove-Item $ReleaseDir -Recurse -Force
    }

    New-Item -ItemType Directory -Path $ReleaseDir | Out-Null

    Write-Host "Copying files to release folder (excluding .git, node_modules, tests, storage logs)" -ForegroundColor Green

    # Use robocopy to copy everything except excluded directories
    $excludes = @('.git','node_modules','tests','.github','.vscode','storage\logs','storage\framework\testing')
    $excludeParams = $excludes -join ' '

    # robocopy Source Dest [files] /E /XD <dirs>
    $robocopyCmd = "robocopy `"$ProjectRoot`" `"$ReleaseDir`" *.* /E /COPY:DAT /R:2 /W:1 /XD $($excludes -join ' ')"
    Write-Host $robocopyCmd
    cmd /c $robocopyCmd | Out-Null

    # Remove extraneous robocopy files if any
    $robocopyLog = Join-Path $ReleaseDir "robocopy.log"
    if (Test-Path $robocopyLog) { Remove-Item $robocopyLog -Force }

    # Create zip
    $ZipPath = Join-Path $ProjectRoot "laravel-gift-release.zip"
    if (Test-Path $ZipPath) { Remove-Item $ZipPath -Force }
    Write-Host "Creating zip: $ZipPath" -ForegroundColor Green
    Compress-Archive -Path (Join-Path $ReleaseDir '*') -DestinationPath $ZipPath -Force

    Write-Host "Release archive created: $ZipPath" -ForegroundColor Cyan
    Write-Host "Release folder: $ReleaseDir" -ForegroundColor Cyan
    Write-Host "Done." -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
    exit 1
}

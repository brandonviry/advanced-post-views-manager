#Requires -Version 5.1
<#
.SYNOPSIS
    Vérifie l'état et l'intégrité du projet

.DESCRIPTION
    Analyse le projet et génère un rapport sur:
    - Structure des fichiers
    - Dépendances
    - Configuration
    - Build status

.EXAMPLE
    .\check-project.ps1

.NOTES
    Auteur: Viry Brandon
    Version: 1.0.0
#>

[CmdletBinding()]
param()

Write-Host @"

╔═══════════════════════════════════════════════════════════╗
║                                                           ║
║     Project Check - Advanced Post Views Manager          ║
║                                                           ║
╚═══════════════════════════════════════════════════════════╝

"@ -ForegroundColor Cyan

$PluginDir = Split-Path -Parent $PSScriptRoot
Push-Location $PluginDir

function Test-FileExists {
    param([string]$Path, [string]$Description)

    if (Test-Path $Path) {
        Write-Host "  ✅ $Description" -ForegroundColor Green
        return $true
    } else {
        Write-Host "  ❌ $Description" -ForegroundColor Red
        return $false
    }
}

function Get-FileCount {
    param([string]$Path, [string]$Filter)
    return (Get-ChildItem -Path $Path -Filter $Filter -Recurse -ErrorAction SilentlyContinue | Measure-Object).Count
}

# ========================================
# 1. Fichiers essentiels
# ========================================
Write-Host "`n[1] Fichiers essentiels" -ForegroundColor Cyan
Write-Host "═══════════════════════════════════════════════════════════" -ForegroundColor Gray

$essential = @(
    @{ Path = "advanced-post-views-manager.php"; Desc = "Fichier principal du plugin" },
    @{ Path = "LICENSE.txt"; Desc = "Licence GPL v2" },
    @{ Path = "README.md"; Desc = "Documentation principale" },
    @{ Path = ".gitignore"; Desc = "Configuration Git" }
)

$essentialOk = 0
foreach ($item in $essential) {
    if (Test-FileExists $item.Path $item.Desc) { $essentialOk++ }
}

Write-Host "`n  Total: $essentialOk/$($essential.Count) fichiers essentiels présents" -ForegroundColor Yellow

# ========================================
# 2. Structure des dossiers
# ========================================
Write-Host "`n[2] Structure des dossiers" -ForegroundColor Cyan
Write-Host "═══════════════════════════════════════════════════════════" -ForegroundColor Gray

$folders = @(
    @{ Path = "admin"; Desc = "Interface administration" },
    @{ Path = "includes"; Desc = "Core du plugin" },
    @{ Path = "public"; Desc = "Frontend public" },
    @{ Path = "scripts"; Desc = "Scripts de build" },
    @{ Path = "docs"; Desc = "Documentation" },
    @{ Path = "admin\assets\react\design-builder"; Desc = "Application React" }
)

$foldersOk = 0
foreach ($folder in $folders) {
    if (Test-FileExists $folder.Path $folder.Desc) { $foldersOk++ }
}

Write-Host "`n  Total: $foldersOk/$($folders.Count) dossiers présents" -ForegroundColor Yellow

# ========================================
# 3. Fichiers PHP
# ========================================
Write-Host "`n[3] Fichiers PHP" -ForegroundColor Cyan
Write-Host "═══════════════════════════════════════════════════════════" -ForegroundColor Gray

$phpAdmin = Get-FileCount "admin" "*.php"
$phpIncludes = Get-FileCount "includes" "*.php"
$phpPublic = Get-FileCount "public" "*.php"
$phpTotal = $phpAdmin + $phpIncludes + $phpPublic

Write-Host "  • Admin: $phpAdmin fichiers" -ForegroundColor Yellow
Write-Host "  • Includes: $phpIncludes fichiers" -ForegroundColor Yellow
Write-Host "  • Public: $phpPublic fichiers" -ForegroundColor Yellow
Write-Host "  • Total: $phpTotal fichiers PHP" -ForegroundColor Green

# ========================================
# 4. Assets
# ========================================
Write-Host "`n[4] Assets (CSS, JS)" -ForegroundColor Cyan
Write-Host "═══════════════════════════════════════════════════════════" -ForegroundColor Gray

$cssFiles = Get-FileCount "." "*.css"
$jsFiles = Get-FileCount "." "*.js"

Write-Host "  • CSS: $cssFiles fichiers" -ForegroundColor Yellow
Write-Host "  • JS: $jsFiles fichiers" -ForegroundColor Yellow

# ========================================
# 5. React / Build
# ========================================
Write-Host "`n[5] React Application" -ForegroundColor Cyan
Write-Host "═══════════════════════════════════════════════════════════" -ForegroundColor Gray

$reactDir = "admin\assets\react\design-builder"

if (Test-Path "$reactDir\package.json") {
    Write-Host "  ✅ package.json présent" -ForegroundColor Green

    $packageJson = Get-Content "$reactDir\package.json" | ConvertFrom-Json
    Write-Host "  • Nom: $($packageJson.name)" -ForegroundColor Yellow
    Write-Host "  • Version: $($packageJson.version)" -ForegroundColor Yellow
} else {
    Write-Host "  ❌ package.json manquant" -ForegroundColor Red
}

if (Test-Path "$reactDir\node_modules") {
    Write-Host "  ✅ node_modules présent" -ForegroundColor Green
} else {
    Write-Host "  ⚠️  node_modules manquant (npm install requis)" -ForegroundColor Yellow
}

if (Test-Path "$reactDir\build\index.js") {
    $buildSize = (Get-Item "$reactDir\build\index.js").Length / 1KB
    Write-Host "  ✅ Build React présent ($([math]::Round($buildSize, 2)) KB)" -ForegroundColor Green
} else {
    Write-Host "  ⚠️  Build React manquant (npm run build requis)" -ForegroundColor Yellow
}

# ========================================
# 6. Documentation
# ========================================
Write-Host "`n[6] Documentation" -ForegroundColor Cyan
Write-Host "═══════════════════════════════════════════════════════════" -ForegroundColor Gray

$docs = @(
    "README.md",
    "CHANGELOG.md",
    "HOW-TO-USE.md",
    "docs\dev-context.md",
    "docs\FEATURES.md",
    "docs\BUG-REPORT-CSS-NOT-APPLYING.md"
)

$docsOk = 0
foreach ($doc in $docs) {
    if (Test-Path $doc) {
        $docsOk++
        Write-Host "  ✅ $doc" -ForegroundColor Green
    } else {
        Write-Host "  ❌ $doc" -ForegroundColor Red
    }
}

Write-Host "`n  Total: $docsOk/$($docs.Count) documents présents" -ForegroundColor Yellow

# ========================================
# 7. Git
# ========================================
Write-Host "`n[7] Git Repository" -ForegroundColor Cyan
Write-Host "═══════════════════════════════════════════════════════════" -ForegroundColor Gray

if (Test-Path ".git") {
    Write-Host "  ✅ Dépôt Git initialisé" -ForegroundColor Green

    try {
        $gitBranch = git branch --show-current 2>$null
        Write-Host "  • Branche: $gitBranch" -ForegroundColor Yellow

        $gitCommits = git rev-list --count HEAD 2>$null
        Write-Host "  • Commits: $gitCommits" -ForegroundColor Yellow

        $gitRemote = git remote get-url origin 2>$null
        if ($gitRemote) {
            Write-Host "  • Remote: $gitRemote" -ForegroundColor Yellow
        } else {
            Write-Host "  ⚠️  Aucun remote configuré" -ForegroundColor Yellow
        }
    } catch {
        Write-Host "  ⚠️  Erreur lors de la lecture des infos Git" -ForegroundColor Yellow
    }
} else {
    Write-Host "  ⚠️  Git non initialisé (lancez .\scripts\init-git.ps1)" -ForegroundColor Yellow
}

# ========================================
# 8. Environnement
# ========================================
Write-Host "`n[8] Environnement" -ForegroundColor Cyan
Write-Host "═══════════════════════════════════════════════════════════" -ForegroundColor Gray

try {
    $nodeVersion = node --version 2>$null
    Write-Host "  ✅ Node.js: $nodeVersion" -ForegroundColor Green
} catch {
    Write-Host "  ❌ Node.js non installé" -ForegroundColor Red
}

try {
    $npmVersion = npm --version 2>$null
    Write-Host "  ✅ npm: $npmVersion" -ForegroundColor Green
} catch {
    Write-Host "  ❌ npm non installé" -ForegroundColor Red
}

try {
    $gitVersion = git --version 2>$null
    Write-Host "  ✅ Git: $gitVersion" -ForegroundColor Green
} catch {
    Write-Host "  ❌ Git non installé" -ForegroundColor Red
}

Write-Host "  • PowerShell: $($PSVersionTable.PSVersion)" -ForegroundColor Yellow

# ========================================
# 9. Résumé
# ========================================
Write-Host "`n[9] Résumé du Projet" -ForegroundColor Cyan
Write-Host "═══════════════════════════════════════════════════════════" -ForegroundColor Gray

$projectSize = (Get-ChildItem -Recurse -File | Measure-Object -Property Length -Sum).Sum / 1MB

Write-Host "  • Plugin: Advanced Post Views Manager" -ForegroundColor Yellow
Write-Host "  • Version: 0.6.0" -ForegroundColor Yellow
Write-Host "  • Auteur: Viry Brandon" -ForegroundColor Yellow
Write-Host "  • Licence: GPL v2" -ForegroundColor Yellow
Write-Host "  • Taille totale: $([math]::Round($projectSize, 2)) MB" -ForegroundColor Yellow
Write-Host "  • Fichiers PHP: $phpTotal" -ForegroundColor Yellow
Write-Host "  • Phase: 4 - 85% complété" -ForegroundColor Yellow
Write-Host "  • Bug critique: BUG-006 (en investigation)" -ForegroundColor Red

# ========================================
# 10. Recommandations
# ========================================
Write-Host "`n[10] Recommandations" -ForegroundColor Cyan
Write-Host "═══════════════════════════════════════════════════════════" -ForegroundColor Gray

$recommendations = @()

if (-not (Test-Path "$reactDir\build\index.js")) {
    $recommendations += "  🔧 Lancer un build React: .\scripts\dev-build.ps1"
}

if (-not (Test-Path ".git")) {
    $recommendations += "  🔧 Initialiser Git: .\scripts\init-git.ps1"
}

if (-not (Test-Path "$reactDir\node_modules")) {
    $recommendations += "  🔧 Installer les dépendances: cd $reactDir && npm install"
}

if ($recommendations.Count -eq 0) {
    Write-Host "  ✅ Aucune action requise - Le projet est prêt!" -ForegroundColor Green
} else {
    foreach ($rec in $recommendations) {
        Write-Host $rec -ForegroundColor Yellow
    }
}

# ========================================
# Footer
# ========================================
Write-Host "`n╔═══════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║              Vérification terminée ✅                      ║" -ForegroundColor Cyan
Write-Host "╚═══════════════════════════════════════════════════════════╝`n" -ForegroundColor Cyan

Pop-Location

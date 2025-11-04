#Requires -Version 5.1
<#
.SYNOPSIS
    Script de build et packaging pour Advanced Post Views Manager

.DESCRIPTION
    Ce script automatise le processus de build du plugin WordPress:
    - Build des assets React avec npm
    - Nettoyage des fichiers de développement
    - Création d'une archive ZIP prête pour distribution
    - Génération d'un rapport de build

.PARAMETER Clean
    Nettoie les fichiers de build précédents avant de commencer

.PARAMETER SkipBuild
    Ignore l'étape de build React (utilise les fichiers build existants)

.PARAMETER OutputDir
    Répertoire de sortie pour l'archive ZIP (par défaut: ../releases)

.EXAMPLE
    .\build-plugin.ps1
    Build complet avec toutes les étapes

.EXAMPLE
    .\build-plugin.ps1 -Clean
    Nettoie et rebuild tout

.EXAMPLE
    .\build-plugin.ps1 -SkipBuild -OutputDir "C:\releases"
    Package sans rebuild, sortie personnalisée

.NOTES
    Auteur: Viry Brandon
    Version: 1.0.0
    Date: 04/11/2025
#>

[CmdletBinding()]
param(
    [switch]$Clean,
    [switch]$SkipBuild,
    [string]$OutputDir = "..\releases"
)

# Configuration
$ErrorActionPreference = "Stop"
$PluginName = "advanced-post-views-manager"
$Version = "0.6.0"
$BuildDate = Get-Date -Format "yyyy-MM-dd HH:mm:ss"

# Couleurs pour l'output
function Write-Step {
    param([string]$Message)
    Write-Host "`n[STEP] $Message" -ForegroundColor Cyan
}

function Write-Success {
    param([string]$Message)
    Write-Host "[OK] $Message" -ForegroundColor Green
}

function Write-Info {
    param([string]$Message)
    Write-Host "[INFO] $Message" -ForegroundColor Yellow
}

function Write-Error-Custom {
    param([string]$Message)
    Write-Host "[ERROR] $Message" -ForegroundColor Red
}

# Banner
Write-Host @"

╔═══════════════════════════════════════════════════════════╗
║                                                           ║
║     Advanced Post Views Manager - Build Script           ║
║                                                           ║
║     Version: $Version                                    ║
║     Author: Viry Brandon                                  ║
║     Date: $BuildDate                       ║
║                                                           ║
╚═══════════════════════════════════════════════════════════╝

"@ -ForegroundColor Cyan

# 1. Vérification de l'environnement
Write-Step "Vérification de l'environnement"

$PluginDir = Split-Path -Parent $PSScriptRoot
if (-not (Test-Path "$PluginDir\$PluginName.php")) {
    Write-Error-Custom "Fichier principal du plugin non trouvé: $PluginName.php"
    exit 1
}
Write-Success "Répertoire du plugin trouvé: $PluginDir"

# Vérifier Node.js
try {
    $nodeVersion = node --version
    Write-Success "Node.js installé: $nodeVersion"
} catch {
    Write-Error-Custom "Node.js n'est pas installé ou n'est pas dans le PATH"
    exit 1
}

# Vérifier npm
try {
    $npmVersion = npm --version
    Write-Success "npm installé: $npmVersion"
} catch {
    Write-Error-Custom "npm n'est pas installé ou n'est pas dans le PATH"
    exit 1
}

# 2. Nettoyage (si demandé)
if ($Clean) {
    Write-Step "Nettoyage des builds précédents"

    $DirsToClean = @(
        "$PluginDir\admin\assets\react\design-builder\build",
        "$PluginDir\admin\assets\react\design-builder\node_modules"
    )

    foreach ($dir in $DirsToClean) {
        if (Test-Path $dir) {
            Write-Info "Suppression: $dir"
            Remove-Item -Path $dir -Recurse -Force
            Write-Success "Supprimé: $dir"
        }
    }
}

# 3. Build React
if (-not $SkipBuild) {
    Write-Step "Build des assets React"

    $ReactDir = "$PluginDir\admin\assets\react\design-builder"

    if (-not (Test-Path $ReactDir)) {
        Write-Error-Custom "Répertoire React non trouvé: $ReactDir"
        exit 1
    }

    Push-Location $ReactDir

    try {
        # Vérifier package.json
        if (-not (Test-Path "package.json")) {
            Write-Error-Custom "package.json non trouvé dans $ReactDir"
            exit 1
        }

        # Installer les dépendances si node_modules n'existe pas
        if (-not (Test-Path "node_modules")) {
            Write-Info "Installation des dépendances npm..."
            npm install
            Write-Success "Dépendances npm installées"
        } else {
            Write-Info "node_modules existe déjà, installation ignorée"
        }

        # Build
        Write-Info "Exécution de npm run build..."
        npm run build

        if (Test-Path "build\index.js") {
            Write-Success "Build React terminé avec succès"
        } else {
            Write-Error-Custom "Le fichier build\index.js n'a pas été généré"
            exit 1
        }

    } catch {
        Write-Error-Custom "Erreur durant le build React: $_"
        exit 1
    } finally {
        Pop-Location
    }
} else {
    Write-Info "Build React ignoré (paramètre -SkipBuild)"
}

# 4. Création du répertoire de sortie
Write-Step "Préparation du répertoire de sortie"

$OutputPath = Join-Path $PluginDir $OutputDir
if (-not (Test-Path $OutputPath)) {
    New-Item -Path $OutputPath -ItemType Directory -Force | Out-Null
    Write-Success "Répertoire créé: $OutputPath"
} else {
    Write-Info "Répertoire existe: $OutputPath"
}

# 5. Création du package temporaire
Write-Step "Création du package temporaire"

$TempDir = Join-Path $env:TEMP "apvm-build-$(Get-Date -Format 'yyyyMMddHHmmss')"
$TempPluginDir = Join-Path $TempDir $PluginName

New-Item -Path $TempPluginDir -ItemType Directory -Force | Out-Null
Write-Success "Répertoire temporaire créé: $TempPluginDir"

# 6. Copie des fichiers
Write-Step "Copie des fichiers du plugin"

# Liste des fichiers et dossiers à inclure
$ItemsToCopy = @(
    "admin",
    "includes",
    "public",
    "languages",
    "$PluginName.php",
    "LICENSE.txt",
    "README.md",
    "CHANGELOG.md",
    "HOW-TO-USE.md",
    "uninstall.php"
)

foreach ($item in $ItemsToCopy) {
    $source = Join-Path $PluginDir $item
    $destination = Join-Path $TempPluginDir $item

    if (Test-Path $source) {
        if ((Get-Item $source).PSIsContainer) {
            Copy-Item -Path $source -Destination $destination -Recurse -Force
        } else {
            Copy-Item -Path $source -Destination $destination -Force
        }
        Write-Success "Copié: $item"
    } else {
        Write-Info "Ignoré (non trouvé): $item"
    }
}

# 7. Nettoyage du package
Write-Step "Nettoyage des fichiers de développement"

# Fichiers et dossiers à exclure
$ExcludePatterns = @(
    "node_modules",
    "src",
    ".git",
    ".gitignore",
    ".DS_Store",
    "Thumbs.db",
    "*.log",
    "*.map",
    "package.json",
    "package-lock.json",
    "webpack.config.js",
    ".babelrc",
    ".eslintrc*",
    "composer.json",
    "composer.lock",
    "phpunit.xml",
    "tests",
    ".vscode",
    ".idea"
)

Write-Info "Suppression des fichiers de développement..."
$excludedCount = 0

Get-ChildItem -Path $TempPluginDir -Recurse -Force | ForEach-Object {
    $item = $_
    foreach ($pattern in $ExcludePatterns) {
        if ($item.Name -like $pattern) {
            Remove-Item -Path $item.FullName -Recurse -Force -ErrorAction SilentlyContinue
            $excludedCount++
            break
        }
    }
}

Write-Success "Nettoyage terminé ($excludedCount éléments supprimés)"

# 8. Création de l'archive ZIP
Write-Step "Création de l'archive ZIP"

$ZipFileName = "$PluginName-v$Version.zip"
$ZipPath = Join-Path $OutputPath $ZipFileName

if (Test-Path $ZipPath) {
    Write-Info "Suppression de l'archive existante: $ZipFileName"
    Remove-Item -Path $ZipPath -Force
}

try {
    # Utiliser Compress-Archive (PowerShell 5.1+)
    Compress-Archive -Path $TempPluginDir -DestinationPath $ZipPath -CompressionLevel Optimal

    $zipSize = (Get-Item $ZipPath).Length / 1MB
    Write-Success "Archive créée: $ZipFileName ($([math]::Round($zipSize, 2)) MB)"

} catch {
    Write-Error-Custom "Erreur lors de la création du ZIP: $_"
    exit 1
}

# 9. Génération du rapport
Write-Step "Génération du rapport de build"

$ReportPath = Join-Path $OutputPath "build-report-v$Version.txt"

$report = @"
╔═══════════════════════════════════════════════════════════╗
║        Advanced Post Views Manager - Build Report         ║
╚═══════════════════════════════════════════════════════════╝

Plugin: $PluginName
Version: $Version
Date de build: $BuildDate

ENVIRONNEMENT
─────────────────────────────────────────────────────────────
Node.js: $nodeVersion
npm: $npmVersion
PowerShell: $($PSVersionTable.PSVersion)

FICHIERS
─────────────────────────────────────────────────────────────
Archive: $ZipFileName
Taille: $([math]::Round($zipSize, 2)) MB
Chemin: $ZipPath

CONTENU DU PACKAGE
─────────────────────────────────────────────────────────────
$(Get-ChildItem -Path $TempPluginDir -Recurse -File | Select-Object -ExpandProperty FullName | ForEach-Object { $_.Replace($TempPluginDir, "") } | Out-String)

FICHIERS PHP
─────────────────────────────────────────────────────────────
Total: $(( Get-ChildItem -Path $TempPluginDir -Recurse -Filter "*.php" | Measure-Object).Count) fichiers

ASSETS
─────────────────────────────────────────────────────────────
CSS: $(( Get-ChildItem -Path $TempPluginDir -Recurse -Filter "*.css" | Measure-Object).Count) fichiers
JS: $(( Get-ChildItem -Path $TempPluginDir -Recurse -Filter "*.js" | Measure-Object).Count) fichiers

CHECKSUM
─────────────────────────────────────────────────────────────
MD5: $((Get-FileHash -Path $ZipPath -Algorithm MD5).Hash)
SHA256: $((Get-FileHash -Path $ZipPath -Algorithm SHA256).Hash)

STATUT
─────────────────────────────────────────────────────────────
✅ Build terminé avec succès
✅ Package prêt pour distribution

NOTES
─────────────────────────────────────────────────────────────
- Licence: GPL v2 or later
- Auteur: Viry Brandon
- Compatible WordPress: 5.8+
- Compatible PHP: 7.4+

INSTALLATION
─────────────────────────────────────────────────────────────
1. Téléverser le ZIP via WordPress admin (Extensions > Ajouter)
2. Ou extraire dans /wp-content/plugins/
3. Activer le plugin
4. Aller dans Post Views > Add New pour commencer

╔═══════════════════════════════════════════════════════════╗
║                    Fin du Rapport                         ║
╚═══════════════════════════════════════════════════════════╝
"@

$report | Out-File -FilePath $ReportPath -Encoding UTF8
Write-Success "Rapport généré: build-report-v$Version.txt"

# 10. Nettoyage du répertoire temporaire
Write-Step "Nettoyage"

Remove-Item -Path $TempDir -Recurse -Force
Write-Success "Répertoire temporaire supprimé"

# 11. Résumé final
Write-Host @"

╔═══════════════════════════════════════════════════════════╗
║                    BUILD TERMINÉ ✅                        ║
╚═══════════════════════════════════════════════════════════╝

📦 Archive: $ZipFileName
📁 Emplacement: $OutputPath
📊 Taille: $([math]::Round($zipSize, 2)) MB
📄 Rapport: build-report-v$Version.txt

PROCHAINES ÉTAPES:
─────────────────────────────────────────────────────────────
1. Tester l'installation du plugin:
   - Installer sur WordPress de test
   - Vérifier toutes les fonctionnalités
   - Tester avec différents thèmes

2. Vérifier la documentation:
   - README.md à jour
   - CHANGELOG.md complété
   - HOW-TO-USE.md testé

3. Préparer la distribution:
   - Pousser sur GitHub
   - Créer un tag de version
   - Rédiger les notes de version

4. Publication (optionnel):
   - Soumettre à wordpress.org
   - Créer une release GitHub

⚠️  BUG CONNU: BUG-006 CSS Design Builder (voir docs/)

"@ -ForegroundColor Green

Write-Host "`nBuild terminé avec succès! 🎉`n" -ForegroundColor Cyan

# Return du chemin du ZIP pour utilisation dans d'autres scripts
return $ZipPath

#Requires -Version 5.1
<#
.SYNOPSIS
    Script de build rapide pour le développement

.DESCRIPTION
    Build rapide des assets React pour le développement
    Sans création de package ZIP

.EXAMPLE
    .\dev-build.ps1

.NOTES
    Auteur: Viry Brandon
    Version: 1.0.0
#>

[CmdletBinding()]
param()

$ErrorActionPreference = "Stop"

Write-Host "`n=== Dev Build - Advanced Post Views Manager ===`n" -ForegroundColor Cyan

$PluginDir = Split-Path -Parent $PSScriptRoot
$ReactDir = "$PluginDir\admin\assets\react\design-builder"

# Vérifier que le répertoire existe
if (-not (Test-Path $ReactDir)) {
    Write-Host "[ERROR] Répertoire React non trouvé: $ReactDir" -ForegroundColor Red
    exit 1
}

Push-Location $ReactDir

try {
    Write-Host "[INFO] Répertoire: $ReactDir" -ForegroundColor Yellow

    # Installer les dépendances si nécessaire
    if (-not (Test-Path "node_modules")) {
        Write-Host "`n[STEP] Installation des dépendances npm..." -ForegroundColor Cyan
        npm install
        Write-Host "[OK] Dépendances installées`n" -ForegroundColor Green
    }

    # Build
    Write-Host "[STEP] Build React en cours..." -ForegroundColor Cyan
    npm run build

    if (Test-Path "build\index.js") {
        $buildSize = (Get-Item "build\index.js").Length / 1KB
        Write-Host "`n[SUCCESS] Build terminé! ✅" -ForegroundColor Green
        Write-Host "[INFO] Taille: $([math]::Round($buildSize, 2)) KB" -ForegroundColor Yellow
        Write-Host "[INFO] Fichier: build\index.js`n" -ForegroundColor Yellow
    } else {
        Write-Host "`n[ERROR] Le build a échoué" -ForegroundColor Red
        exit 1
    }

} catch {
    Write-Host "`n[ERROR] Erreur durant le build: $_" -ForegroundColor Red
    exit 1
} finally {
    Pop-Location
}

Write-Host "=== Dev Build Terminé ===`n" -ForegroundColor Cyan

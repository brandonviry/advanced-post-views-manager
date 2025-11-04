#Requires -Version 5.1
<#
.SYNOPSIS
    Script de nettoyage complet

.DESCRIPTION
    Nettoie tous les fichiers de build, cache et dépendances

.PARAMETER Deep
    Nettoyage profond (supprime aussi node_modules)

.EXAMPLE
    .\clean.ps1

.EXAMPLE
    .\clean.ps1 -Deep

.NOTES
    Auteur: Viry Brandon
    Version: 1.0.0
#>

[CmdletBinding()]
param(
    [switch]$Deep
)

Write-Host "`n=== Nettoyage - Advanced Post Views Manager ===`n" -ForegroundColor Cyan

$PluginDir = Split-Path -Parent $PSScriptRoot

# Répertoires à nettoyer
$DirsToClean = @(
    "$PluginDir\admin\assets\react\design-builder\build"
)

if ($Deep) {
    $DirsToClean += "$PluginDir\admin\assets\react\design-builder\node_modules"
    Write-Host "[INFO] Mode Deep: node_modules sera aussi supprimé`n" -ForegroundColor Yellow
}

$cleanedCount = 0

foreach ($dir in $DirsToClean) {
    if (Test-Path $dir) {
        $dirName = Split-Path -Leaf $dir
        Write-Host "[CLEAN] Suppression: $dirName" -ForegroundColor Cyan

        try {
            Remove-Item -Path $dir -Recurse -Force
            Write-Host "[OK] Supprimé: $dirName" -ForegroundColor Green
            $cleanedCount++
        } catch {
            Write-Host "[ERROR] Impossible de supprimer: $dirName - $_" -ForegroundColor Red
        }
    }
}

# Nettoyer les fichiers temporaires
Write-Host "`n[INFO] Nettoyage des fichiers temporaires..." -ForegroundColor Yellow

$TempPatterns = @("*.log", "*.tmp", ".DS_Store", "Thumbs.db")
$tempCount = 0

foreach ($pattern in $TempPatterns) {
    Get-ChildItem -Path $PluginDir -Filter $pattern -Recurse -ErrorAction SilentlyContinue | ForEach-Object {
        Remove-Item $_.FullName -Force -ErrorAction SilentlyContinue
        $tempCount++
    }
}

Write-Host "[OK] $tempCount fichiers temporaires supprimés" -ForegroundColor Green

Write-Host "`n[SUCCESS] Nettoyage terminé! ✅" -ForegroundColor Green
Write-Host "[INFO] $cleanedCount répertoires nettoyés`n" -ForegroundColor Yellow

Write-Host "=== Nettoyage Terminé ===`n" -ForegroundColor Cyan

# Scripts de Build - Advanced Post Views Manager

**Auteur**: Viry Brandon
**Version**: 1.0.0
**Date**: 04/11/2025

---

## 📋 Vue d'Ensemble

Ce dossier contient les scripts PowerShell pour automatiser le build, le packaging et le déploiement du plugin WordPress.

---

## 🚀 Scripts Disponibles

### 1. `build-plugin.ps1` - Build Complet de Production

**Description**: Script principal pour créer un package de distribution prêt à publier.

**Fonctionnalités**:
- ✅ Build des assets React avec npm
- ✅ Nettoyage des fichiers de développement
- ✅ Création d'une archive ZIP optimisée
- ✅ Génération d'un rapport de build détaillé
- ✅ Calcul des checksums (MD5, SHA256)

**Usage**:
```powershell
# Build standard
.\build-plugin.ps1

# Build avec nettoyage préalable
.\build-plugin.ps1 -Clean

# Build sans rebuild React
.\build-plugin.ps1 -SkipBuild

# Build avec répertoire de sortie personnalisé
.\build-plugin.ps1 -OutputDir "C:\releases"

# Build complet avec nettoyage
.\build-plugin.ps1 -Clean -OutputDir "C:\releases"
```

**Paramètres**:
- `-Clean`: Nettoie les builds précédents avant de commencer
- `-SkipBuild`: Ignore l'étape de build React
- `-OutputDir`: Répertoire de sortie pour le ZIP (défaut: `../releases`)

**Sortie**:
- Archive ZIP: `advanced-post-views-manager-v0.6.0.zip`
- Rapport: `build-report-v0.6.0.txt`
- Emplacement: `../releases/` (par défaut)

---

### 2. `dev-build.ps1` - Build Rapide de Développement

**Description**: Build rapide pour le développement quotidien.

**Fonctionnalités**:
- ✅ Build rapide des assets React
- ✅ Installation automatique des dépendances npm
- ✅ Pas de packaging ZIP
- ✅ Output minimal

**Usage**:
```powershell
.\dev-build.ps1
```

**Quand l'utiliser**:
- Après modification du code React
- Tests locaux rapides
- Développement itératif

---

### 3. `clean.ps1` - Nettoyage

**Description**: Nettoie les fichiers de build et cache.

**Fonctionnalités**:
- ✅ Supprime le dossier `build/`
- ✅ Supprime `node_modules/` (mode Deep)
- ✅ Nettoie les fichiers temporaires (.log, .tmp, etc.)

**Usage**:
```powershell
# Nettoyage standard
.\clean.ps1

# Nettoyage profond (avec node_modules)
.\clean.ps1 -Deep
```

**Paramètres**:
- `-Deep`: Supprime aussi `node_modules/` (nécessite `npm install` après)

---

## 📦 Workflow de Build Recommandé

### Pour le Développement

```powershell
# 1. Modifier le code React
# 2. Build rapide
.\scripts\dev-build.ps1

# 3. Tester dans WordPress
# 4. Répéter au besoin
```

### Pour une Release

```powershell
# 1. Nettoyer complètement
.\scripts\clean.ps1 -Deep

# 2. Build complet
.\scripts\build-plugin.ps1 -Clean

# 3. Vérifier le rapport de build
# 4. Tester l'archive ZIP sur WordPress de test

# 5. Si OK, pousser sur GitHub
git add .
git commit -m "Release v0.6.0"
git tag -a v0.6.0 -m "Version 0.6.0"
git push origin main --tags
```

---

## 🔧 Prérequis

### Logiciels Requis

1. **PowerShell 5.1+**
   ```powershell
   $PSVersionTable.PSVersion
   ```

2. **Node.js 14+**
   ```bash
   node --version
   ```

3. **npm 6+**
   ```bash
   npm --version
   ```

### Configuration

Avant le premier build:

```powershell
# 1. Aller dans le dossier React
cd admin\assets\react\design-builder

# 2. Installer les dépendances
npm install

# 3. Revenir à la racine
cd ..\..\..\..

# 4. Lancer le build
.\scripts\build-plugin.ps1
```

---

## 📁 Structure de Sortie

Après un build complet:

```
../releases/
├── advanced-post-views-manager-v0.6.0.zip    # Archive de distribution
└── build-report-v0.6.0.txt                   # Rapport détaillé
```

---

## 🎯 Contenu du Package ZIP

Le package ZIP contient:

```
advanced-post-views-manager/
├── admin/                    # Interface admin
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── react/
│   │       └── design-builder/
│   │           └── build/    # Build React (sans src/)
│   ├── views/
│   ├── class-apvm-admin.php
│   └── class-apvm-design-builder.php
├── includes/                 # Core plugin
│   ├── models/
│   ├── controllers/
│   ├── services/
│   ├── api/
│   └── class-apvm-core.php
├── public/                   # Frontend
│   ├── assets/
│   └── class-apvm-public.php
├── languages/                # Traductions
├── advanced-post-views-manager.php
├── LICENSE.txt
├── README.md
├── CHANGELOG.md
├── HOW-TO-USE.md
└── uninstall.php
```

**Fichiers exclus** (développement):
- ❌ `node_modules/`
- ❌ `src/` (code React source)
- ❌ `.git/`
- ❌ `package.json`, `package-lock.json`
- ❌ Fichiers de configuration (webpack, babel, eslint)
- ❌ Tests
- ❌ `.map` files

---

## 🐛 Résolution de Problèmes

### Erreur: "PowerShell execution policy"

```powershell
# Autoriser l'exécution de scripts (en admin)
Set-ExecutionPolicy RemoteSigned -Scope CurrentUser
```

### Erreur: "Node.js not found"

```bash
# Installer Node.js depuis https://nodejs.org/
# Ou via chocolatey
choco install nodejs
```

### Erreur: "npm run build failed"

```powershell
# 1. Nettoyer
.\scripts\clean.ps1 -Deep

# 2. Réinstaller
cd admin\assets\react\design-builder
npm install

# 3. Rebuild
cd ..\..\..\..
.\scripts\dev-build.ps1
```

### Archive ZIP corrompue

```powershell
# Utiliser -Clean pour forcer un rebuild complet
.\scripts\build-plugin.ps1 -Clean
```

---

## 📊 Rapport de Build

Le script `build-plugin.ps1` génère un rapport détaillé contenant:

- ✅ Informations sur l'environnement (Node, npm, PowerShell)
- ✅ Liste complète des fichiers inclus
- ✅ Statistiques (nombre de fichiers PHP, CSS, JS)
- ✅ Checksums MD5 et SHA256
- ✅ Taille du package
- ✅ Notes d'installation

---

## 🔒 Sécurité

- Les checksums MD5 et SHA256 sont calculés automatiquement
- Permet de vérifier l'intégrité du package
- Utile pour la distribution et l'upload sur wordpress.org

---

## 📝 Notes

- Les scripts utilisent PowerShell natif (pas de dépendances externes)
- Compatible Windows 10/11 et Windows Server
- Logs colorés pour meilleure lisibilité
- Gestion d'erreurs robuste

---

## 🤝 Support

Pour tout problème avec les scripts:

1. Vérifier les prérequis (PowerShell, Node.js, npm)
2. Consulter la section "Résolution de Problèmes"
3. Vérifier les logs d'erreur
4. Ouvrir une issue sur GitHub

---

## 📄 Licence

Ces scripts font partie du plugin Advanced Post Views Manager.
Licence: GPL v2 or later
Auteur: Viry Brandon

---

**Version**: 1.0.0
**Dernière Mise à Jour**: 04/11/2025

# Quick Start Guide - Advanced Post Views Manager

**Auteur**: Viry Brandon
**Version**: 0.6.0
**Date**: 04/11/2025

---

## 🚀 Démarrage Rapide (5 minutes)

### 1️⃣ Installation des dépendances

```powershell
# Dans le dossier du plugin
cd admin\assets\react\design-builder
npm install
cd ..\..\..\..
```

### 2️⃣ Build initial

```powershell
# Build rapide
.\scripts\dev-build.ps1
```

### 3️⃣ Vérification

```powershell
# Vérifier l'état du projet
.\scripts\check-project.ps1
```

✅ **Prêt à développer!**

---

## 📦 Build de Distribution

### Pour créer un package ZIP prêt à distribuer:

```powershell
# Build complet avec nettoyage
.\scripts\build-plugin.ps1 -Clean
```

**Sortie**: `../releases/advanced-post-views-manager-v0.6.0.zip`

---

## 🔧 Scripts Disponibles

| Script | Usage | Description |
|--------|-------|-------------|
| `dev-build.ps1` | Développement quotidien | Build rapide React |
| `build-plugin.ps1` | Release | Package ZIP complet |
| `clean.ps1` | Nettoyage | Supprime les builds |
| `check-project.ps1` | Vérification | État du projet |
| `init-git.ps1` | Git | Initialise le dépôt |

---

## 📝 Workflow de Développement

### Développement quotidien

```powershell
# 1. Modifier le code React dans src/
# 2. Rebuild
.\scripts\dev-build.ps1

# 3. Tester dans WordPress local
# 4. Répéter
```

### Avant un commit

```powershell
# 1. Vérifier le projet
.\scripts\check-project.ps1

# 2. Build complet
.\scripts\build-plugin.ps1 -Clean

# 3. Tester le package ZIP

# 4. Commit
git add .
git commit -m "feat: description des changements"
```

---

## 🐛 Bug Connu

⚠️ **BUG-006 CRITIQUE**: Le CSS du Design Builder ne s'applique pas sur le frontend.

**Statut**: En investigation active
**Documentation**: [docs/BUG-REPORT-CSS-NOT-APPLYING.md](docs/BUG-REPORT-CSS-NOT-APPLYING.md)

---

## 📚 Documentation Complète

- **README.md**: Documentation principale
- **HOW-TO-USE.md**: Guide d'utilisation détaillé
- **scripts/README.md**: Documentation des scripts
- **docs/**: Documentation technique complète

---

## 🆘 Aide Rapide

### Erreur "npm not found"

```powershell
# Installer Node.js depuis https://nodejs.org/
# Puis redémarrer PowerShell
```

### Erreur "script execution policy"

```powershell
# En administrateur
Set-ExecutionPolicy RemoteSigned -Scope CurrentUser
```

### Build React échoue

```powershell
# Nettoyer et réinstaller
.\scripts\clean.ps1 -Deep
cd admin\assets\react\design-builder
npm install
cd ..\..\..\..
.\scripts\dev-build.ps1
```

---

## 🎯 Structure Essentielle

```
advanced-post-views-manager/
├── admin/                    # Interface admin + React
├── includes/                 # Core PHP
├── public/                   # Frontend
├── scripts/                  # Scripts PowerShell
├── docs/                     # Documentation
├── advanced-post-views-manager.php
├── LICENSE.txt              # GPL v2
└── README.md
```

---

## ✅ Checklist Avant Release

- [ ] Build React sans erreurs
- [ ] Tests fonctionnels OK
- [ ] Documentation à jour
- [ ] CHANGELOG.md complété
- [ ] Version incrémentée
- [ ] Package ZIP testé
- [ ] Git commit + tag
- [ ] GitHub release créée

---

## 📞 Support

**Projet**: Advanced Post Views Manager
**Auteur**: Viry Brandon
**Licence**: GPL v2 or later
**WordPress**: 5.8+
**PHP**: 7.4+

---

**🚀 Bon développement!**

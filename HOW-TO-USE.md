# Comment Utiliser Advanced Post Views Manager

**Version** : 0.6.0
**Auteur** : Viry Brandon
**Date** : 04/11/2025
**Statut** : Phase 4 - 85% complété

## Guide d'Utilisation Rapide

---

## 1. Créer une Vue

1. Dans le Dashboard WordPress, aller dans **Post Views > Add New**
2. Remplir le formulaire :
   - **Nom** : Nom descriptif de votre vue (ex: "Articles Récents")
   - **Type** : Choisir entre Grid, List ou Table
   - **Description** : Description facultative
   - **Posts par page** : Nombre d'articles à afficher (défaut: 12)
   - **Trier par** : Date, titre, auteur, etc.
   - **Ordre** : Ascendant (ASC) ou Descendant (DESC)
3. Cliquer sur **Créer**
4. Copier l'ID de la vue (affiché après création)

---

## 2. Afficher une Vue

### Méthode 1 : Shortcode (Recommandé)

Dans n'importe quel post ou page, insérez le shortcode :

```
[apvm_view id="votre-id-de-vue"]
```

**Exemple de base** :
```
[apvm_view id="abc123def456"]
```

**Exemples avec attributs avancés** :

```
<!-- Afficher seulement 6 articles au lieu de la configuration par défaut -->
[apvm_view id="abc123" posts_per_page="6"]

<!-- Filtrer par catégorie "news" (slug) -->
[apvm_view id="abc123" category="news"]

<!-- Filtrer par catégorie ID 5 -->
[apvm_view id="abc123" category="5"]

<!-- Filtrer par tag "featured" -->
[apvm_view id="abc123" tag="featured"]

<!-- Filtrer par auteur (login) -->
[apvm_view id="abc123" author="john"]

<!-- Trier par titre en ordre croissant -->
[apvm_view id="abc123" orderby="title" order="ASC"]

<!-- Combiner plusieurs attributs -->
[apvm_view id="abc123" category="tech" posts_per_page="10" orderby="date" order="DESC"]
```

**Attributs disponibles** :
- `id` (requis) : ID de la vue
- `posts_per_page` : Nombre d'articles à afficher (override de la config)
- `category` : Filtrer par catégorie (slug ou ID)
- `tag` : Filtrer par tag (slug ou ID)
- `author` : Filtrer par auteur (login, slug ou ID)
- `orderby` : Critère de tri (date, title, modified, author, etc.)
- `order` : Ordre (ASC ou DESC)
- `show_filters` : Afficher les filtres (true/false, 1/0, yes/no) - Par défaut: `false`
- `show_pagination` : Afficher la pagination (true/false, 1/0, yes/no) - Par défaut: `true`
- `pagination_type` : Type de pagination (numbered, load_more, infinite) - Par défaut: `numbered`

**Exemples avec contrôle des filtres et pagination** :

```
<!-- Vue simple (sans filtres, avec pagination numérotée par défaut) -->
[apvm_view id="abc123"]

<!-- Avec filtres et pagination -->
[apvm_view id="abc123" show_filters="true"]

<!-- Sans pagination (ex: pour widgets) -->
[apvm_view id="sidebar-posts" posts_per_page="5" show_pagination="false"]

<!-- Configuration complète avec pagination numérotée -->
[apvm_view id="news" category="tech" show_filters="true" show_pagination="true" posts_per_page="12"]

<!-- Avec bouton "Load More" (v0.4.0+) -->
[apvm_view id="blog" pagination_type="load_more"]

<!-- Load More avec 6 articles par page -->
[apvm_view id="portfolio" pagination_type="load_more" posts_per_page="6"]

<!-- Load More avec filtres -->
[apvm_view id="archive" pagination_type="load_more" show_filters="true"]

<!-- Avec Infinite Scroll (v0.5.0+) -->
[apvm_view id="blog" pagination_type="infinite"]

<!-- Infinite Scroll avec 9 articles par chargement -->
[apvm_view id="portfolio" pagination_type="infinite" posts_per_page="9"]

<!-- Infinite Scroll avec filtres -->
[apvm_view id="news" pagination_type="infinite" show_filters="true"]
```

### Méthode 2 : Dans un Template PHP

Dans vos fichiers de thème (`page.php`, `single.php`, etc.) :

```php
<?php echo do_shortcode( '[apvm_view id="abc123def456"]' ); ?>
```

### Méthode 3 : Fonction PHP Directe

```php
<?php
if ( class_exists( 'APVM_Public' ) ) {
    $renderer = new APVM_Public( 'advanced-post-views-manager', APVM_VERSION );

    // Rendu simple
    echo $renderer->render_view( 'abc123def456' );

    // Avec overrides
    $overrides = array(
        'posts_per_page' => 6,
        'category'       => 'tech',
        'orderby'        => 'title',
        'order'          => 'ASC',
    );
    echo $renderer->render_view( 'abc123def456', $overrides );
}
?>
```

---

## 3. Types de Vues

### Grid (Grille)

Affiche les articles en grille de cartes.

**Idéal pour** :
- Portfolio
- Blog visuel
- Galerie d'articles

**Caractéristiques** :
- Images en haut
- 3-4 colonnes sur desktop
- 1 colonne sur mobile
- Effet hover avec zoom

### List (Liste)

Affiche les articles en liste horizontale.

**Idéal pour** :
- Blog classique
- Actualités
- Articles de magazine

**Caractéristiques** :
- Image à gauche, contenu à droite
- Icônes pour les métadonnées
- Plus d'espace pour les extraits
- Layout horizontal/vertical selon l'écran

### Table (Tableau)

Affiche les articles en tableau.

**Idéal pour** :
- Liste administrative
- Vue compacte
- Comparaison d'articles

**Caractéristiques** :
- Colonnes : Image, Titre, Auteur, Date, Catégorie
- Tri visuel
- Convertit en cards sur mobile
- Survol des lignes

---

## 4. Exemples d'Utilisation

### Blog avec Articles Récents en Grid

1. Créer une vue :
   - Nom : "Articles Récents"
   - Type : Grid
   - Posts par page : 9
   - Trier par : Date
   - Ordre : DESC

2. Dans votre page d'accueil :
```
[apvm_view id="abc123"]
```

### Portfolio en Grille

1. Créer une vue :
   - Nom : "Portfolio"
   - Type : Grid
   - Posts par page : 12
   - Trier par : Date
   - Ordre : DESC

2. Dans votre page Portfolio :
```
[apvm_view id="xyz789"]
```

### Liste d'Articles par Catégorie

1. Créer une vue :
   - Nom : "Actualités Tech"
   - Type : List
   - Posts par page : 10
   - Trier par : Date
   - Ordre : DESC

2. Dans une page de catégorie :
```
[apvm_view id="tech456"]
```

### Tableau de Tous les Articles

1. Créer une vue :
   - Nom : "Tous les Articles"
   - Type : Table
   - Posts par page : 20
   - Trier par : Titre
   - Ordre : ASC

2. Dans une page d'archive :
```
[apvm_view id="all789"]
```

---

## 5. Design Builder - Personnalisation Visuelle (v0.6.0)

⚠️ **Note Importante (BUG-006)** : Le Design Builder est entièrement fonctionnel dans l'interface d'administration avec preview en temps réel. Cependant, un bug critique empêche actuellement l'application du CSS sur le frontend WordPress. Ce problème est en cours d'investigation active.

### Accéder au Design Builder

1. Dans le Dashboard WordPress, aller dans **Post Views > Design Builder**
2. Vous verrez une interface React divisée en deux parties :
   - **Panneau de gauche** : 7 panneaux de contrôles de style
   - **Panneau de droite** : Prévisualisation en temps réel (iframe)

### Sections de Personnalisation

Le Design Builder offre 7 panneaux de personnalisation complets :

#### 1. Global Panel (Styles Globaux)
- **Container Width** : Largeur maximale du conteneur (ex: 1200px, 100%)
- **Grid Gap** : Espacement entre les cartes (ex: 20px, 1.5rem)
- **Background Color** : Couleur de fond du conteneur
- **Layout Selector** : Choix du layout (Grid, List, Table)

#### 2. Card Panel (Styles des Cartes)
- **Background Color** : Couleur de fond des cartes
- **Border Radius** : Coins arrondis (ex: 8px, 1rem)
- **Padding** : Espacement interne (ex: 20px, 1.5rem)
- **Border Color** : Couleur de la bordure
- **Border Width** : Épaisseur de la bordure (ex: 1px, 2px)
- **Box Shadow** : Ombre portée (ex: 0 2px 4px rgba(0,0,0,0.1))

#### 3. Image Panel (Styles des Images)
- **Border Radius** : Coins arrondis des images
- **Height** : Hauteur fixe des images (ex: 200px, auto)
- **Object Fit** : Comportement de l'image (Cover, Contain, Fill, None)
- **Hover Effect** : Effet au survol
  - **None** : Aucun effet
  - **Zoom** : Zoom à 105%
  - **Fade** : Opacité à 80%
  - **Grayscale** : Noir et blanc

#### 4. Title Panel (Styles du Titre)
- **Font Size** : Taille de police du titre (ex: 24px, 1.5rem)
- **Font Weight** : Poids de police (100-900)
- **Color** : Couleur du titre
- **Hover Color** : Couleur au survol
- **Line Height** : Hauteur de ligne
- **Margin Bottom** : Espacement en bas

#### 5. Excerpt Panel (Styles de l'Extrait)
- **Font Size** : Taille de police de l'extrait
- **Color** : Couleur du texte
- **Line Height** : Hauteur de ligne
- **Margin Bottom** : Espacement en bas

#### 6. Meta Panel (Styles des Métadonnées)
- **Font Size** : Taille des méta-données (auteur, date, catégories)
- **Text Color** : Couleur du texte des méta-données
- **Icon Color** : Couleur des icônes
- **Item Spacing** : Espacement entre les éléments de méta

#### 7. Button Panel (Styles des Boutons)
- **Background Color** : Couleur de fond du bouton
- **Hover Background Color** : Couleur au survol
- **Text Color** : Couleur du texte du bouton
- **Border Radius** : Coins arrondis
- **Padding** : Espacement interne (ex: 10px 20px)
- **Font Size** : Taille du texte du bouton

### Utilisation

1. **Modifier les styles** dans les 7 panneaux de gauche
2. **Voir les changements en temps réel** dans la prévisualisation iframe
3. **Cliquer sur "Save Changes"** pour sauvegarder
4. La configuration est stockée dans la base de données WordPress
5. Un fichier CSS dynamique est généré dans `/wp-content/uploads/apvm-styles/`

⚠️ **Note** : En raison du BUG-006, les styles ne s'appliquent actuellement pas sur le frontend malgré une génération CSS correcte. L'équipe travaille activement sur la résolution.

### Actions Disponibles

- **Save Changes** : Enregistrer la configuration actuelle et générer le CSS
- **Reset to Defaults** : Réinitialiser tous les panneaux aux valeurs par défaut

### Exemples de Personnalisation

#### Style Minimaliste
```
Global: containerWidth: 1000px, gap: 30px, background: #f9f9f9
Card: white background, no border, subtle shadow
Image: slight border radius, Cover fit, Fade hover
Typography: Clean sans-serif, gray colors
Button: Simple, flat colors
```

#### Style Moderne/Coloré
```
Global: containerWidth: 1200px, gap: 20px, gradient background
Card: Colored cards, rounded corners, strong shadows
Image: Rounded, Cover fit, Zoom hover
Typography: Bold titles, vibrant colors
Button: Rounded buttons, gradient colors
```

#### Style Magazine
```
Global: containerWidth: 1400px, gap: 15px
Card: White, sharp corners, thin borders
Image: No radius, tall height, no hover
Typography: Serif font, black/gray contrast
Button: Outlined buttons
```

---

## 6. Personnalisation (Pour Développeurs)

### Modifier la Requête

Utilisez le filtre `apvm_view_query_args` :

```php
add_filter( 'apvm_view_query_args', function( $args, $view, $overrides ) {
    // Exemple : Limiter à une catégorie spécifique
    if ( $view['id'] === 'specific-view-id' ) {
        $args['cat'] = 5; // ID de la catégorie
    }

    // Exemple : Exclure certains posts
    if ( isset( $overrides['exclude'] ) ) {
        $args['post__not_in'] = explode( ',', $overrides['exclude'] );
    }

    return $args;
}, 10, 3 );
```

### Modifier la Taille des Images

```php
add_filter( 'apvm_post_thumbnail_size', function( $size, $view ) {
    return 'large'; // ou 'thumbnail', 'medium', 'full'
}, 10, 2 );
```

### Templates Personnalisés (Futur)

Copiez les templates de `apvm/templates/` vers `votre-theme/apvm/templates/` et modifiez-les.

---

## 7. Dépannage

### La vue ne s'affiche pas

1. Vérifiez que l'ID de la vue est correct
2. Vérifiez que la vue existe (Post Views > All Views)
3. Vérifiez qu'il y a des posts publiés
4. Désactivez le cache si activé

### Le shortcode s'affiche tel quel

1. Vérifiez que le plugin est activé
2. Vérifiez la syntaxe du shortcode
3. Essayez en mode Texte (pas Visual) dans l'éditeur

### Les styles du Design Builder ne s'appliquent pas (BUG-006)

⚠️ **Bug Connu** : Le Design Builder v0.6.0 présente actuellement un bug critique où le CSS généré ne s'applique pas sur le frontend WordPress.

**Statut** : EN INVESTIGATION ACTIVE

**Symptômes** :
- ✅ Interface Design Builder fonctionne parfaitement
- ✅ Preview en temps réel fonctionne dans l'admin
- ✅ Configuration sauvegardée correctement
- ✅ Fichier CSS généré dans `/wp-content/uploads/apvm-styles/`
- ❌ CSS ne s'applique PAS sur les pages WordPress avec `[apvm_view]`

**Corrections tentées** (5) sans succès pour le moment

**Documentation complète** : Voir [docs/BUG-REPORT-CSS-NOT-APPLYING.md](../docs/BUG-REPORT-CSS-NOT-APPLYING.md)

### Autres problèmes de styles

1. Videz le cache du navigateur (Ctrl+F5)
2. Vérifiez qu'il n'y a pas de conflit CSS avec le thème
3. Inspectez avec les outils développeur du navigateur (F12)
4. Vérifiez que le fichier CSS est bien chargé dans le HTML

### Pas d'images

1. Vérifiez que les posts ont une image à la une
2. Vérifiez que la taille d'image existe (Régénérer les miniatures si besoin)

---

## 8. Astuces

### Combiner Plusieurs Vues

Vous pouvez utiliser plusieurs shortcodes sur la même page :

```
<h2>Articles Récents</h2>
[apvm_view id="recent123"]

<h2>Articles Populaires</h2>
[apvm_view id="popular456"]
```

### Dans les Widgets

Utilisez le widget "Texte" et activez l'option "Exécuter automatiquement les shortcodes".

### Responsive

Toutes les vues sont automatiquement responsive :
- Desktop : Layout complet
- Tablet : Layout adapté
- Mobile : Layout optimisé (1 colonne pour grid/list, cards pour table)

---

## 9. Support & Aide

### Documentation Technique Complète

Consultez les fichiers dans `/docs/` :

**Documentation Générale** :
- [README.md](README.md) - Documentation principale du plugin
- [CHANGELOG.md](CHANGELOG.md) - Historique des versions
- [docs/dev-context.md](../docs/dev-context.md) - Contexte de développement et roadmap
- [docs/FEATURES.md](../docs/FEATURES.md) - Liste complète des fonctionnalités
- [docs/archi.md](../docs/archi.md) - Architecture technique détaillée

**Documentation des Fonctionnalités** :
- [docs/features/FEATURE-01-views-manager.md](../docs/features/FEATURE-01-views-manager.md) - Gestionnaire de vues
- [docs/features/FEATURE-02-design-builder.md](../docs/features/FEATURE-02-design-builder.md) - Design Builder (v0.6.0)
- [docs/features/FEATURE-03-view-engines.md](../docs/features/FEATURE-03-view-engines.md) - Moteurs de rendu
- [docs/features/FEATURE-04-filtering-search.md](../docs/features/FEATURE-04-filtering-search.md) - Filtrage et recherche
- [docs/features/FEATURE-05-pagination.md](../docs/features/FEATURE-05-pagination.md) - Système de pagination (3 types)
- [docs/features/FEATURE-06-integration.md](../docs/features/FEATURE-06-integration.md) - Intégration WordPress
- [docs/features/FEATURE-07-customization.md](../docs/features/FEATURE-07-customization.md) - Personnalisation visuelle

**Bugs Connus** :
- [docs/BUG-REPORT-CSS-NOT-APPLYING.md](../docs/BUG-REPORT-CSS-NOT-APPLYING.md) - BUG-006 Critique (CSS Design Builder)

### Code Source

Les fichiers principaux :

**Backend** :
- `includes/class-apvm-core.php` - Orchestration du plugin
- `includes/models/class-apvm-view.php` - Modèle CRUD des vues
- `includes/services/class-apvm-style-generator.php` - Génération CSS (v0.6.0)
- `includes/api/class-apvm-design-builder-api.php` - REST API Design Builder
- `includes/controllers/class-apvm-ajax-controller.php` - Handlers AJAX

**Frontend** :
- `public/class-apvm-public.php` - Logique de rendu (Grid, List, Table)
- `public/assets/css/apvm-public.css` - Styles frontend
- `public/assets/js/apvm-public.js` - AJAX, filtres, pagination

**Admin** :
- `admin/class-apvm-admin.php` - Interface administration
- `admin/class-apvm-design-builder.php` - Design Builder controller
- `admin/assets/react/design-builder/` - Application React (15+ composants)

### Technologies Utilisées

- **Frontend** : React 18, @wordpress/components
- **Backend** : PHP 7.4+, WordPress 5.8+
- **Build** : @wordpress/scripts, Webpack
- **API** : WordPress REST API (4 endpoints)
- **Storage** : wp_options, /wp-content/uploads/

---

**Version** : 0.6.0
**Auteur** : Viry Brandon
**Dernière Mise à Jour** : 04/11/2025
**Statut** : Phase 4 - 85% complété (BUG-006 en investigation)

# Advanced Post Views Manager

**Version**: 0.6.0
**Author**: Viry Brandon
**Status**: Phase 4 - 85% Complete

A powerful WordPress plugin for managing and displaying posts with custom layouts, complete design control, and advanced filtering options. Built with React 18 and modern WordPress development practices.

## ✨ Features

### ✅ Completed Features

- **Multiple View Types**: Grid, List, and Table layouts with responsive design
- **🎨 Design Builder (v0.6.0)**: Complete visual customization interface with React 18
  - 7 customization panels (Global, Card, Image, Typography, Excerpt, Meta, Button)
  - Live preview with iframe
  - Real-time CSS generation
  - ⚠️ **Note**: Currently experiencing CSS application issues on frontend (BUG-006)
- **Advanced Filtering**: Filter by category, tags, author with AJAX
- **AJAX Search**: Real-time search functionality
- **Flexible Pagination**: 3 modes available
  - Numbered pagination with ellipses
  - Load More button with progress counter
  - Infinite Scroll with Intersection Observer
- **Shortcode Integration**: `[apvm_view]` with extensive attributes
- **Responsive Design**: Mobile-first approach for all layouts
- **View Management**: Complete CRUD operations with intuitive admin interface

### 🔜 Planned Features

- **Gutenberg Blocks**: Native block editor integration
- **Design Presets**: Pre-configured templates
- **Import/Export**: Configuration sharing

## Requirements

- WordPress 5.8 or higher
- PHP 7.4 or higher
- MySQL 5.6+ or MariaDB 10.1+

## Installation

1. Upload the `advanced-post-views-manager` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to 'Post Views' in the admin menu to create your first view

## 🚀 Quick Start

### Creating a View

1. Navigate to **Post Views > All Views** in your WordPress admin
2. Click **Add New View**
3. Configure your view:
   - Give it a name
   - Select type (Grid, List, or Table)
   - Set posts per page
4. Save your view and copy the shortcode

### Customizing Design

1. Go to **Post Views > Design Builder**
2. Customize in 7 panels:
   - **Global**: Container width, gap, background, layout
   - **Card**: Background, borders, padding, shadow
   - **Image**: Border radius, height, fit, hover effects
   - **Typography**: Title font size, weight, colors
   - **Excerpt**: Text styling
   - **Meta**: Author, date, category styling
   - **Button**: Read more button styling
3. See live preview in real-time
4. Click **Save Changes**

### Displaying a View

**Basic Shortcode:**
```
[apvm_view id="1"]
```

**With Advanced Options:**
```
[apvm_view id="1"
  show_filters="true"
  show_pagination="true"
  pagination_type="load_more"
  posts_per_page="12"
  category="tech"
  orderby="date"
  order="DESC"]
```

**Available Attributes:**
- `id` - View ID (required)
- `show_filters` - Display filters (true/false, default: false)
- `show_pagination` - Display pagination (true/false, default: true)
- `pagination_type` - Type: "numbered", "load_more", "infinite" (default: numbered)
- `posts_per_page` - Number of posts (default: 10)
- `category` - Filter by category slug
- `tag` - Filter by tag slug
- `author` - Filter by author username
- `orderby` - Order by: "date", "title", "modified" (default: date)
- `order` - Order: "ASC", "DESC" (default: DESC)

## 📊 Development Status

**Current Version**: 0.6.0
**Progression**: 65% Complete
**Last Updated**: 04/11/2025

| Phase | Status | Completion |
|-------|--------|------------|
| Phase 1: Foundations | ✅ Complete | 100% |
| Phase 2: Administration | ✅ Complete | 100% |
| Phase 3: Front-End | ✅ Complete | 100% |
| Phase 4: Advanced Features | 🔄 In Progress | 85% |
| Phase 5: Testing & Deploy | 📋 Planned | 0% |

### Recent Updates

#### v0.6.0 (04/11/2025) - Design Builder
- ✅ React 18 interface with 15+ components
- ✅ 7 customization panels
- ✅ Live preview with iframe
- ✅ REST API (4 endpoints)
- ✅ CSS generation service
- ⚠️ Known issue: CSS not applying on frontend (BUG-006)

#### v0.5.0 (03/11/2025) - Infinite Scroll
- ✅ Intersection Observer API
- ✅ Auto-loading on scroll
- ✅ Compatible with filters

#### v0.4.0 (03/11/2025) - Load More
- ✅ Progressive loading
- ✅ Progress counter
- ✅ Fade-in animations

#### v0.3.0 (02/11/2025) - Numbered Pagination
- ✅ AJAX-powered pagination
- ✅ Ellipses for long lists
- ✅ Smooth scroll

#### v0.2.0 (02/11/2025) - Filtering & Search
- ✅ AJAX filters (category, tag, author)
- ✅ Real-time search
- ✅ Combined filtering

#### v0.1.0-0.1.3 (01/11/2025) - Foundation
- ✅ Core architecture
- ✅ View management
- ✅ 3 layout types (Grid, List, Table)
- ✅ Shortcode system

## 📁 File Structure

```
advanced-post-views-manager/
├── admin/                                 # Admin interface
│   ├── assets/
│   │   ├── css/apvm-admin.css           # Admin styles
│   │   ├── js/apvm-admin.js             # Admin JavaScript
│   │   └── react/design-builder/         # React app (15+ components)
│   ├── views/                            # Admin page templates
│   ├── class-apvm-admin.php              # Admin controller
│   └── class-apvm-design-builder.php     # Design Builder controller
├── includes/                             # Core functionality
│   ├── models/
│   │   └── class-apvm-view.php          # View model (CRUD)
│   ├── controllers/
│   │   └── class-apvm-ajax-controller.php # AJAX handlers
│   ├── services/
│   │   └── class-apvm-style-generator.php # CSS generation
│   ├── api/
│   │   └── class-apvm-design-builder-api.php # REST API (4 endpoints)
│   ├── class-apvm-core.php               # Core orchestration
│   ├── class-apvm-loader.php             # Hooks manager
│   └── class-apvm-i18n.php               # Internationalization
├── public/                               # Front-end
│   ├── assets/
│   │   ├── css/apvm-public.css          # Public styles
│   │   └── js/apvm-public.js            # AJAX, pagination, filters
│   └── class-apvm-public.php             # Public controller (render methods)
├── docs/                                 # Documentation
│   ├── dev-context.md                   # Project context
│   ├── FEATURES.md                       # Features list
│   ├── BUG-REPORT-CSS-NOT-APPLYING.md   # Bug report
│   └── features/                         # Feature specs (7 files)
└── advanced-post-views-manager.php       # Main plugin file
```

## 🐛 Known Issues

### BUG-006: CSS Not Applying on Frontend (CRITICAL)
**Status**: Under Investigation
**Description**: Design Builder CSS doesn't apply to real WordPress pages
**Workaround**: None currently
**Documentation**: [BUG-REPORT-CSS-NOT-APPLYING.md](docs/BUG-REPORT-CSS-NOT-APPLYING.md)

## 📚 Documentation

Comprehensive documentation available in `/docs`:
- **[Development Context](docs/dev-context.md)** - Roadmap, phases, progress
- **[Features Documentation](docs/FEATURES.md)** - Complete feature list
- **[How to Use](HOW-TO-USE.md)** - Detailed usage guide
- **[Changelog](CHANGELOG.md)** - Version history
- **[Technical Architecture](docs/archi.md)** - System architecture
- **[Feature Specs](docs/features/)** - Individual feature documentation (FEATURE-XX.md)

## 🛠️ Tech Stack

- **Backend**: PHP 7.4+, WordPress 5.8+
- **Frontend**: React 18, @wordpress/components
- **Build**: @wordpress/scripts, webpack
- **API**: WordPress REST API
- **Storage**: wp_options, uploads directory
- **AJAX**: jQuery, WordPress AJAX

## 🔧 Development & Build Scripts

The plugin includes professional PowerShell scripts for development and distribution:

### Available Scripts

Located in `/scripts/` directory:

| Script | Purpose | Usage |
|--------|---------|-------|
| **`dev-build.ps1`** | Quick React build for development | `.\scripts\dev-build.ps1` |
| **`build-plugin.ps1`** | Complete production build + ZIP package | `.\scripts\build-plugin.ps1 -Clean` |
| **`clean.ps1`** | Clean build files and cache | `.\scripts\clean.ps1` |
| **`check-project.ps1`** | Verify project integrity | `.\scripts\check-project.ps1` |

### Quick Development Workflow

```powershell
# 1. Initial setup
cd admin/assets/react/design-builder
npm install
cd ../../../..

# 2. Quick build (during development)
.\scripts\dev-build.ps1

# 3. Create distribution package
.\scripts\build-plugin.ps1 -Clean
```

**Output**: `../releases/advanced-post-views-manager-v0.6.0.zip`

### Build Features

- ✅ Automatic React build with @wordpress/scripts
- ✅ Development file cleanup (node_modules, src/, etc.)
- ✅ Optimized ZIP archive creation
- ✅ Detailed build report with checksums (MD5, SHA256)
- ✅ Multiple build modes (Clean, SkipBuild, Custom output)

See [scripts/README.md](scripts/README.md) for detailed documentation.

## 🤝 Contributing

Contributions are welcome! This project follows WordPress coding standards.

## 📄 License

This plugin is licensed under the **GNU General Public License v2.0 or later**.

You are free to:
- ✅ Use this plugin for any purpose
- ✅ Modify the source code
- ✅ Distribute the original or modified versions
- ✅ Use it commercially

Under the conditions that:
- 📋 You must distribute the source code
- 📋 You must license derivative works under GPL v2
- 📋 You must preserve copyright notices

For full license terms, see [LICENSE.txt](LICENSE.txt) or visit https://www.gnu.org/licenses/gpl-2.0.html

## 👨‍💻 Author

**Viry Brandon**
- Version: 0.6.0
- Last Updated: 04/11/2025

## © Copyright

**Copyright (C) 2025 Viry Brandon**

This program is free software; you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation; either version 2 of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.

**All rights reserved.** The name "Advanced Post Views Manager" and associated branding are property of Viry Brandon.

---

**Current Status**: Phase 4 (85% complete) - Bug investigation in progress

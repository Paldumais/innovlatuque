# InnovLaTuque Theme v5.0.0 - Installation Guide

## WordPress Installation Instructions

### Method 1: Upload via WordPress Admin (Recommended)

1. **Download the theme file**: `innovlatuque-theme-v5.0.0.zip` (48 KB)

2. **Log in to your WordPress admin panel**
   - Navigate to `Appearance` > `Themes`

3. **Upload the theme**
   - Click the "Add New" button
   - Click "Upload Theme"
   - Choose the `innovlatuque-theme-v5.0.0.zip` file
   - Click "Install Now"

4. **Activate the theme**
   - Once installed, click "Activate"

### Method 2: Manual Installation via FTP

1. **Unzip the theme file** on your local computer

2. **Connect to your server via FTP**
   - Navigate to `/wp-content/themes/`

3. **Upload the unzipped folder**
   - Upload the entire `innovlatuque` folder

4. **Activate via WordPress admin**
   - Go to `Appearance` > `Themes`
   - Find "InnovLaTuque Thème" and click "Activate"

## Post-Installation Setup

### Required Actions

1. **Set up navigation menus**
   - Go to `Appearance` > `Menus`
   - Create a menu and assign it to "Menu Principal" location

2. **Configure widgets** (optional)
   - Go to `Appearance` > `Widgets`
   - Add widgets to footer areas (4 columns available)

3. **Set up the front page**
   - Go to `Settings` > `Reading`
   - Set "Your homepage displays" to "A static page"
   - Select your front page

### Theme Features

✅ **Fully modularized code structure** - 6 separate include files
✅ **No inline CSS/JS** - All assets properly enqueued
✅ **Security hardened** - All output properly escaped
✅ **Accessibility ready** - WCAG 2.1 compliant
✅ **Dark mode support** - Automatic with system preference detection
✅ **Custom Post Type** - "Organisation" for business directory
✅ **REST API endpoint** - Project submission functionality
✅ **Responsive design** - Mobile-first with Tailwind CSS
✅ **SEO ready** - Proper semantic HTML structure

### Custom Post Type: Organisation

The theme includes a custom post type for local businesses:
- Navigate to `Organisations` in the WordPress admin
- Add new organizations with title, description, and featured image
- Organizations will appear in the directory section on the front page

### REST API Endpoint

The theme includes a project submission endpoint:
- Endpoint: `/wp-json/innovlatuque/v1/submit-project`
- Method: POST
- Fields: name, email, project_name, description
- Sends email to site admin

## System Requirements

- **WordPress**: 5.8 or higher
- **PHP**: 7.4 or higher
- **Tested up to**: WordPress 6.5

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Theme Files Structure

```
innovlatuque/
├── assets/
│   ├── css/
│   │   ├── theme.css          # Main theme styles
│   │   └── editor-style.css   # Gutenberg editor styles
│   └── js/
│       ├── main.js            # Main JavaScript
│       ├── swiper-init.js     # Carousel initialization
│       ├── dark-mode.js       # Dark mode toggle
│       ├── modal.js           # Modal functionality
│       ├── aos-init.js        # Animation on scroll
│       ├── adventure-planner.js # Activity planner
│       └── translations.json  # Language translations
├── inc/
│   ├── theme-setup.php        # Theme configuration
│   ├── enqueue-scripts.php    # Asset loading
│   ├── widgets.php            # Widget areas
│   ├── template-functions.php # Helper functions
│   ├── cpt-organisation.php   # Custom post type
│   └── rest-api.php           # REST endpoints
├── template-parts/
│   ├── section-hero.php       # Hero section
│   ├── section-features.php   # Features section
│   ├── section-directory.php  # Business directory
│   ├── section-adventure-planner.php # Activity planner
│   ├── section-idea-generator.php # Idea generator
│   └── modal-project.php      # Project modal
├── 404.php                    # 404 error page
├── archive.php                # Archive template
├── comments.php               # Comments template
├── footer.php                 # Footer template
├── front-page.php             # Front page template
├── functions.php              # Main functions file
├── header.php                 # Header template
├── index.php                  # Blog index
├── page.php                   # Page template
├── search.php                 # Search results
├── single.php                 # Single post
└── style.css                  # Theme stylesheet (required)
```

## Support

For issues or questions about the theme:
- Visit: https://innovlatuque.ca/
- Author: Pierre-Alexandre (https://pxlbase.com/)

## License

GNU General Public License v2 or later
https://www.gnu.org/licenses/gpl-2.0.html

## Changelog

### Version 5.0.0 (2025-12-13)
- Major refactoring: externalized all inline CSS/JS
- Modularized functions.php into 6 separate files
- Added missing template parts (directory, adventure planner)
- Enhanced security with proper output escaping
- Improved accessibility with ARIA labels and skip links
- Added new templates (404, search, comments)
- Created custom post type for organizations
- Added REST API endpoint for project submissions

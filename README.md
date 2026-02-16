# Gaetan Masson Design

A custom WordPress portfolio theme by [Gaetan Masson](http://gaetanmasson.me).

## Description

Gaetan Masson Design is a personal portfolio theme built for showcasing creative work. It's based on [Underscores](https://underscores.me/) (the starter theme by Automattic) and provides a clean foundation with modern HTML5 templates and a minimal CSS starting point.

### Features

- Primary and secondary menu locations
- Custom logo support (flexible sizing)
- Featured images and post thumbnails
- Custom header implementation
- Template tags and helper functions to keep templates clean
- Mobile-friendly navigation with a toggled dropdown
- Sidebar layouts (content-left, content-right, no-sidebar)
- Jetpack Infinite Scroll support
- Customizer integration for theme options
- Translation-ready

## Requirements

- WordPress 4.5 or later
- PHP 7.0 or later

## Installation

1. Upload the theme folder to `wp-content/themes/`
2. Activate the theme in **Appearance → Themes**
3. Configure menus in **Appearance → Menus**

## Development

The theme uses vanilla CSS. Add or modify styles in `style.css`. WordPress requires a `style.css` in the theme root; main styles live there.

### Project Structure

```
├── assets/          # CSS, JS, images
├── inc/              # Template tags, customizer, Jetpack
├── layouts/          # Sidebar layout styles
├── template-parts/   # Reusable template components
└── languages/       # Translation files
```

## Credits

- Based on [Underscores](https://underscores.me/) by Automattic — [GPLv2 or later](https://www.gnu.org/licenses/gpl-2.0.html)
- [normalize.css](https://necolas.github.io/normalize.css/) by Nicolas Gallagher and Jonathan Neal — [MIT](https://opensource.org/licenses/MIT)

## License

GNU General Public License v2 or later. See [LICENSE](LICENSE).

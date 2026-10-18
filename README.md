# Hello Theme Child

Hello Theme Child is a child theme for [Hello Elementor](https://wordpress.org/themes/hello-elementor/). It extends the parent theme with a modular asset pipeline, a component system, debugging helpers, a development live reload, and a set of sensible global CSS/JS defaults for Elementor sites.

## Features

### Asset management

- **Child stylesheet**: `style.css` is enqueued after the parent theme's `hello-elementor-theme-style` (only depends on it when that stylesheet is loaded, so disabling Hello's theme style does not drop the child stylesheet), versioned with the theme version declared in its header.
- **Declarative CSS/JS registration**: styles and scripts are listed in arrays in [includes/setup/enqueue-assets.php](includes/setup/enqueue-assets.php). Each entry defines a handle, path, dependencies and (for scripts) whether to load in the footer. Handles are automatically prefixed with `htc-`. A style with `'enabled' => false` is skipped (used to load `01-elementor.css` only when Elementor is active).
- **External libraries**: a dedicated `$externals` array in the same file lets you load third-party scripts from a CDN, with the same handle/URL/dependency/footer options.
- **Automatic cache busting**: when `WP_DEBUG` is on, every asset is versioned with the current timestamp so changes are never served from cache.
- **Numbered file convention**: files are named with a numeric prefix (`00-main`, `10-homepage`) to keep load order explicit and predictable.

### Component system

Components are self-contained units with their own PHP, CSS and JS, stored in `components/<name>/`.

- Registered in one place: the `htc_register_components()` function in [includes/setup/components-loader.php](includes/setup/components-loader.php).
- For each registered component the loader automatically:
  - `require_once`s `components/<name>/<name>.php` on `after_setup_theme`;
  - enqueues `components/<name>/<name>.css` and `<name>.js` **only if they exist**, versioned with the file's modification time.
- Per-component options: `css_deps`, `js_deps` and `in_footer` (default `true`).
- A missing component PHP file does not break the site; it is written to the theme log instead.

### Parent theme tweaks

- **No "Install Elementor" banner** ([includes/setup/parent-theme-tweaks.php](includes/setup/parent-theme-tweaks.php)): Hello Elementor keeps asking to install Elementor on almost every admin screen, and the dismissal is saved per user. The child theme reports that notice as already dismissed for every user, without writing to the database, so you can use Hello without Elementor.

### Development tools

- **CSS live reload** ([includes/setup/dev-tools.php](includes/setup/dev-tools.php)): scans the theme recursively for `.css` files, polls them every 500 ms and hot-swaps any stylesheet that changed, with no page reload.
- Enabled **only when `WP_DEBUG` is `true`**, so it never runs in production.

### Helpers

Defined in [helpers/](helpers/) and loaded by [includes/setup/include-php.php](includes/setup/include-php.php):

| Function | Description |
| --- | --- |
| `htc_print_r($var)` | Prints a variable wrapped in `<pre>` for quick on-page debugging. |
| `htc_log($data, $label = '')` | Appends a timestamped, optionally labelled entry to `htc.log` in the theme folder. Arrays and objects are serialized with `print_r`. The log file is git-ignored. |
| `htc_add_svg_support` | Filter on `upload_mimes` that allows uploading SVG files to the media library. |

> **Note:** SVG uploads are not sanitized. Only allow trusted users to upload them, or add a sanitizer plugin.

### Page-specific includes

[includes/pages/](includes/pages/) is intended for per-page PHP logic. `10-homepage.php` and `assets/css/10-homepage.css` are ready, empty placeholders for homepage-specific code and styles. Add new files to the `$roots_includes` array in `include-php.php`.

### Global CSS defaults

Provided by [assets/css/00-main.css](assets/css/00-main.css):

- **Design tokens**: a `:root` block for the project's colors and fonts (in Elementor mode, map them to `--e-global-color-*`).
- **Fluid `rem` scaling**: set `--design-width` to the width of the desktop frame in the design (default `1920`). From 1025px up the root font size is `calc(100vw * 20 / var(--design-width))`, so 1rem = 20px at the design width and sizes in `rem` scale with the viewport. Up to 1024px (tablet and mobile) it is fixed at `20px`.
- **Readable small text**: text sizes up to 20px in the design get a floor, e.g. `font-size: max(0.8rem, 15px)` for a 16px text, so they stay readable on small laptops.
- **Homepage horizontal overflow** is prevented on `body.home`.
- **Cleaner interactions**: disables the tap highlight on mobile and hides the focus outline on mouse click, while keeping a visible outline for keyboard navigation (`:focus-visible`).

Provided by [assets/css/01-elementor.css](assets/css/01-elementor.css), loaded **only when Elementor is active**:

- **Hidden page title**: `h1.entry-title` is hidden, as pages are laid out with Elementor.
- **Elementor Text Editor widget**: removes the bottom margin from the last paragraph.

### Global JS

Provided by [assets/js/00-main.js](assets/js/00-main.js), in vanilla JS (no jQuery dependency):

- **Automatic current year**: any element with the class `current-year-footer` is filled with the current year, useful for footer copyright text.
- A commented snippet to remove the `#` from the URL after clicking a "scroll down" button (`.htc-scroll-down-button`).

### Safety and licensing

- Every PHP file exits when accessed directly (`ABSPATH` check).
- Distributed under GPL v3 or later.

## Requirements

- WordPress
- Parent theme: Hello Elementor

## Installation

1. Copy the child theme folder into `wp-content/themes/`.
2. Make sure the parent theme, Hello Elementor, is installed.
3. Activate **Hello Theme Child** from the WordPress admin panel.

## Project structure

```
hello-theme-child/
├── assets/
│   ├── css/            # Global styles (00-main.css, 01-elementor.css, 10-homepage.css)
│   └── js/             # Global scripts (00-main.js)
├── components/         # Reusable components (create it when you add the first one)
│   └── <name>/
│       ├── <name>.php
│       ├── <name>.css
│       └── <name>.js
├── helpers/            # debug.php, utility.php
├── includes/
│   ├── pages/          # Page-specific PHP (10-homepage.php)
│   └── setup/          # enqueue-assets, include-php, components-loader, parent-theme-tweaks, dev-tools
├── functions.php       # Main entry point
├── style.css           # Theme header + child stylesheet
└── screenshot.png
```

## Usage

### Add a global style or script

1. Create the file in `assets/css/` or `assets/js/`, e.g. `20-blog.css`.
2. Register it in the `$styles` or `$scripts` array in `includes/setup/enqueue-assets.php`:

```php
[
    'handle' => '20-blog',
    'path'   => '/assets/css/20-blog.css',
    'deps'   => [],
],
```

### Load an external library

Add an entry to `$externals` in `includes/setup/enqueue-assets.php`:

```php
[
    'handle'    => 'my-library',
    'url'       => 'https://cdn.jsdelivr.net/npm/my-library@1.0.0/dist/my-library.js',
    'deps'      => [],
    'in_footer' => false,
],
```

### Create a component

1. Create `components/my-component/` with `my-component.php` and, optionally, `my-component.css` and `my-component.js`.
2. Register it in `htc_register_components()` in `includes/setup/components-loader.php`:

```php
return [
    'my-component' => [
        'css_deps'  => [],
        'js_deps'   => [],
        'in_footer' => true,
    ],
];
```

### Add a PHP include

Create the file (in `helpers/` or `includes/pages/`) and add its path to `$roots_includes` in `includes/setup/include-php.php`.

### Debugging

```php
htc_print_r($some_array);            // dump on the page
htc_log($some_array, 'my-label');    // append to wp-content/themes/hello-theme-child/htc.log
```

## Development

Set `WP_DEBUG` to `true` in `wp-config.php` to enable CSS live reload and timestamp-based cache busting. Set it back to `false` in production. To disable only the live reload, remove the `require_once` of `dev-tools.php` in `functions.php`.

## License

This project is distributed under the GNU General Public License v3 or later.

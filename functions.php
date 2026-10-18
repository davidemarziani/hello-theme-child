<?php

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

define('HELLO_THEME_CHILD_VERSION', wp_get_theme(get_stylesheet())->get('Version'));

/**
 * Load child theme scripts & styles.
 *
 * @return void
 */
function htc_scripts_styles()
{
    // Depend on the parent theme.css only when it is loaded: if it is disabled
    // (Hello settings or the hello_elementor_enqueue_theme_style filter),
    // a missing dependency would silently drop the child stylesheet too.
    $deps = wp_style_is('hello-elementor-theme-style', 'enqueued') ? ['hello-elementor-theme-style'] : [];

    wp_enqueue_style(
        'htc-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        $deps,
        HELLO_THEME_CHILD_VERSION
    );
}
add_action('wp_enqueue_scripts', 'htc_scripts_styles', 20);

// ----------------------------------------------------------------------------------
// Loads and centralizes all frontend asset management (CSS/JS) for the child theme
// ----------------------------------------------------------------------------------
require_once get_stylesheet_directory() . '/includes/setup/enqueue-assets.php';

// ----------------------------------------------------------------------------------
// Includes and initializes supporting PHP files
// ----------------------------------------------------------------------------------
require_once get_stylesheet_directory() . '/includes/setup/include-php.php';

// ----------------------------------------------------------------------------------
// Loads all the custom components
// ----------------------------------------------------------------------------------
require_once get_stylesheet_directory() . '/includes/setup/components-loader.php';

// ----------------------------------------------------------------------------------
// Tweaks to the parent theme (e.g. hide the "Install Elementor" banner)
// ----------------------------------------------------------------------------------
require_once get_stylesheet_directory() . '/includes/setup/parent-theme-tweaks.php';

// ----------------------------------------------------------------------------------
// Development tools (e.g. CSS live reload)
// ----------------------------------------------------------------------------------
require_once get_stylesheet_directory() . '/includes/setup/dev-tools.php';


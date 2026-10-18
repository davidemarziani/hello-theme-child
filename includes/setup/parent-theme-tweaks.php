<?php

if (!defined('ABSPATH')) {
    exit;
}

/****************************************
 * HTC - Hide the Hello Elementor "Install Elementor" banner
 *
 * The parent theme shows a banner asking to install Elementor on almost every
 * admin screen, unless Elementor is active or the current user has dismissed it.
 * The dismissal is stored per user in the `_hello_elementor_install_notice`
 * user meta, so the banner comes back on every new site and for every new user.
 *
 * This filter makes WordPress report that meta as already set to 'true' for
 * every user, without writing anything to the database. Both the legacy admin
 * notice (Hello 2.x - 3.2, strict `'true' ===` check) and the newer conversion
 * banner (Hello 3.5, truthy check) read this same key.
 *
 * Do NOT disable the parent "admin-home" module through the
 * `hello-plus-theme/modules/admin-home/is-active` filter instead: the parent
 * theme calls that module on `init` and would throw a fatal error.
 */
function htc_hide_hello_install_elementor_notice($value, $object_id, $meta_key, $single)
{
    // Leave every other user meta untouched.
    if ('_hello_elementor_install_notice' !== $meta_key) {
        return $value;
    }

    // An array works for both get_user_meta($id, $key, true) and ($id, $key, false):
    // WordPress returns the first element when a single value is requested.
    return ['true'];
}
add_filter('get_user_metadata', 'htc_hide_hello_install_elementor_notice', 10, 4);

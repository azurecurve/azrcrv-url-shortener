<?php
/*
	setup
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\URLShortener;

/**
 * Setup registration activation hook, actions, filters and shortcodes.
 */

// Add actions.
add_action( 'admin_menu', __NAMESPACE__ . '\\create_admin_menu' );
add_action( 'plugins_loaded', __NAMESPACE__ . '\\load_languages' );
add_action( 'admin_init', __NAMESPACE__ . '\\register_admin_styles' );
add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\\enqueue_admin_styles' );
add_action( 'admin_init', __NAMESPACE__ . '\\register_admin_scripts' );
add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\\enqueue_admin_scripts' );
add_action( 'admin_post_' . PLUGIN_UNDERSCORE . '_save_options', __NAMESPACE__ . '\\save_options' );
add_action( 'admin_menu', __NAMESPACE__ . '\\add_sidebar_metabox' );
add_action( 'save_post', __NAMESPACE__ . '\\save_short_url' );
add_action( 'wp_head', __NAMESPACE__ . '\\add_links_to_site_header' );
add_action( 'template_redirect', __NAMESPACE__ . '\\redirect_incoming', 0 );
add_action( 'init', __NAMESPACE__ . '\\create_post_type' );

// Add filters.
add_filter( 'plugin_action_links', __NAMESPACE__ . '\\add_plugin_action_link', 10, 2 );
add_filter( 'get_shortlink', __NAMESPACE__ . '\\admin_get_custom_shortlink', 10, 3 );

$plugin_slug_for_um = plugin_basename( trim( PLUGIN_FILE ) );
add_filter( 'codepotent_update_manager_' . $plugin_slug_for_um . '_image_path', __NAMESPACE__ . '\\custom_image_path' );
add_filter( 'codepotent_update_manager_' . $plugin_slug_for_um . '_image_url', __NAMESPACE__ . '\\custom_image_url' );

// Add shortcodes.
add_shortcode( 'short-url', __NAMESPACE__ . '\\shortcode_shortlink' );

add_action( 'transition_post_status', __NAMESPACE__ . '\\generate_on_publish', 10, 3 );
add_action( 'admin_notices', __NAMESPACE__ . '\\short_url_notice' );

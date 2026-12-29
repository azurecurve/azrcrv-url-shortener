<?php
/*
	language functions
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\URLShortener;

/**
 * Load language files.
 *
 * @since 1.0.0
 */
function load_languages() {
	$plugin_rel_path = basename( dirname( __FILE__ ) ) . '../assets/languages';
	load_plugin_textdomain( 'url-shortener', false, $plugin_rel_path );
}

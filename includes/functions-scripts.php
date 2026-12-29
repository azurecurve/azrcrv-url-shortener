<?php
/*
	scripts functions
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\URLShortener;

/**
 * Register admin scripts.
 *
 * @since 2.0.0
 */
function register_admin_scripts() {
	wp_register_script( 'azrcrv-admin-standard-jquery', esc_url_raw( plugins_url( '../assets/jquery/admin-standard.js', __FILE__ ) ), array( 'jquery' ), '2.0.0', true );
}

/**
 * Enqueue admin scripts.
 *
 * @since 2.0.0
 */
function enqueue_admin_scripts() {

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ( isset( $_GET['page'] ) && ( $_GET['page'] === PLUGIN_HYPHEN || $_GET['page'] === 'azrcrv-plugin-menu' ) ) ) {
		wp_enqueue_script( 'azrcrv-admin-standard-jquery' );
	}
}

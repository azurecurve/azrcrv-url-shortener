<?php
/**
 * Uninstall URL Shortener plugin.
 *
 * Removes all plugin data from the database on uninstall.
 */

// Check that code was called from ClassicPress with uninstallation constant declared.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Delete options, post meta and any legacy site-specific clicks table.
 */
function azrcrv_urls_uninstall_single_site() {
	global $wpdb;

	// Remove plugin options.
	delete_option( 'azrcrv-urls' );

	// Remove all ShortURL and CustomShortURL post meta.
	$wpdb->delete( $wpdb->postmeta, array( 'meta_key' => '_ShortURL' ), array( '%s' ) );
	$wpdb->delete( $wpdb->postmeta, array( 'meta_key' => '_CustomShortURL' ), array( '%s' ) );

	// Drop any legacy site-specific clicks tracking table.
	$table_name = $wpdb->prefix . 'azrcrv_urls_clicks';
	$wpdb->query( "DROP TABLE IF EXISTS `{$table_name}`" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

// Remove from single site.
if ( ! is_multisite() ) {

	azrcrv_urls_uninstall_single_site();

} else {

	// Remove from every site in the network.
	global $wpdb;

	$site_ids         = $wpdb->get_col( "SELECT blog_id FROM {$wpdb->blogs}" );

	foreach ( $site_ids as $site_id ) {
		switch_to_blog( $site_id );
		azrcrv_urls_uninstall_single_site();
		restore_current_blog();
	}

	// Older releases created a shared network-level clicks table.
	$table_name = $wpdb->base_prefix . 'azrcrv_urls_clicks';
	$wpdb->query( "DROP TABLE IF EXISTS `{$table_name}`" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared

	// Remove network-level option if present.
	delete_site_option( 'azrcrv-urls' );
}

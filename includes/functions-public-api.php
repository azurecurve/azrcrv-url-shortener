<?php
/*
	Public API bridge functions.
	These are global-scope wrappers around the namespaced equivalents.
	They exist solely to preserve backward compatibility with theme files
	that call these functions directly.
	Do NOT add a namespace declaration to this file.
*/

/**
 * Prevent direct access.
 */
if ( ! defined( 'ABSPATH' ) ) {
	die();
}

/**
 * Return the short URL for the current or specified post.
 * This is the documented public API function. Theme files should call this.
 *
 * @since 1.0.0 (bridge wrapper introduced in 2.0.0)
 * @param int|null $post_id Optional. Post ID. Defaults to current post.
 * @return string Full short URL, or empty string if none.
 */
if ( ! function_exists( 'azrcrv_urls_get_custom_shortlink' ) ) {
	function azrcrv_urls_get_custom_shortlink( $post_id = null ) {
		return azurecurve\URLShortener\get_custom_shortlink( $post_id );
	}
}

/**
 * Return the short URL for the current or specified post.
 * Legacy alias retained for backward compatibility. Use azrcrv_urls_get_custom_shortlink() instead.
 *
 * @since 1.0.0 (bridge wrapper introduced in 2.0.0)
 * @deprecated Use azrcrv_urls_get_custom_shortlink() instead.
 * @param int|null $post_id Optional. Post ID. Defaults to current post.
 * @return string Full short URL, or empty string if none.
 */
if ( ! function_exists( 'azc_urls_get_custom_shortlink' ) ) {
	function azc_urls_get_custom_shortlink( $post_id = null ) {
		return azurecurve\URLShortener\get_custom_shortlink( $post_id );
	}
}

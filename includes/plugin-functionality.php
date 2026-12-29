<?php
/*
	plugin functionality
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\URLShortener;

/**
 * Add links to site header.
 *
 * @since 1.0.0
 */
function add_links_to_site_header() {
 if ( ! is_singular() || is_preview() ) { return; }
 $url = get_custom_shortlink( get_queried_object_id() );
 if ( $url !== '' ) {
  echo '<link rel="shorturl" type="text/html" href="' . esc_url( $url ) . '">' . "\n";
  echo '<link rel="shortlink" type="text/html" href="' . esc_url( $url ) . '">' . "\n";
 }
}

/**
 * Redirect incoming short URL to full permalink.
 *
 * @since 1.0.0 (bug fix 2.0.0)
 */
function redirect_incoming() {
 if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) { return; }
 $base = get_base_url();
 $options = get_option_with_defaults( PLUGIN_HYPHEN );
 $direct = $options['redirect_mode'] === 'direct';
 $host = normalise_host( 'http://' . ( $_SERVER['HTTP_HOST'] ?? '' ) );
 if ( $base === '' || $host === '' || ( $direct && $host !== normalise_host( $base ) ) ) { return; }
 $path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
 if ( ! is_string( $path ) || preg_match( '~^/(?:wp-admin|wp-json|wp-login\.php|wp-cron\.php|xmlrpc\.php)(?:/|$)~i', $path ) || isset( $_GET['rest_route'] ) ) { return; }
 // In forwarded mode, preserve existing content and normal query routes.
 if ( ! $direct && ( ! is_404() || ! empty( $_GET ) ) ) { return; }
 $code = rawurldecode( $path );
 $post_id = preg_match( '~^/([A-Za-z0-9_-]{1,128})/?$~D', $code, $matches ) ? identify_post_from_shortlink( $matches[1] ) : 0;
 if ( $post_id ) {
  $url = get_post_type( $post_id ) === 'short-url' ? external_destination( get_post_field( 'post_title', $post_id, 'raw' ) ) : get_permalink( $post_id );
  // Same-host destinations are valid in forwarded mode; avoid redirecting to the incoming path itself.
  if ( $url && normalise_host( $url ) !== normalise_host( $base ) && ( normalise_host( $url ) !== $host || untrailingslashit( rawurldecode( wp_parse_url( $url, PHP_URL_PATH ) ?: '/' ) ) !== untrailingslashit( rawurldecode( $path ) ) ) && wp_redirect( $url, 302 ) ) { exit; }
 }
 if ( $direct && wp_safe_redirect( home_url( '/' ), 302 ) ) { exit; }
}

function normalise_host( $url ) {
 $host = wp_parse_url( $url, PHP_URL_HOST );
 return is_string( $host ) ? strtolower( rtrim( $host, '.' ) ) : '';
}

function external_destination( $url ) {
 $url = trim( $url );
 if ( ! preg_match( '~^[a-z][a-z0-9+.-]*:~i', $url ) ) { $url = 'http://' . $url; }
 $parts = wp_parse_url( $url );
 if ( ! is_array( $parts ) || ! in_array( strtolower( $parts['scheme'] ?? '' ), array( 'http', 'https' ), true ) || empty( $parts['host'] ) || isset( $parts['user'] ) || isset( $parts['pass'] ) || ! filter_var( $url, FILTER_VALIDATE_URL ) ) { return ''; }
 return $url;
}

function eligible_post( $post_id ) {
 $post = get_post( $post_id );
 if ( ! $post || $post->post_status !== 'publish' || $post->post_type === 'attachment' ) { return false; }
 $type = get_post_type_object( $post->post_type );
 return $post->post_type === 'short-url' || ( $type && is_post_type_viewable( $type ) );
}

function code_available( $code, $post_id = 0 ) {
 global $wpdb;
 $count = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key IN ('_ShortURL','_CustomShortURL') AND meta_value = %s AND post_id <> %d", $code, $post_id ) );
 return $count !== null && (int) $count === 0;
}

// Serialise code allocation and custom-code changes across requests on this site.
function with_code_lock( $callback ) {
 global $wpdb;
 $name = 'azrcrv_urls_' . md5( DB_NAME . ':' . $wpdb->postmeta );
 if ( (int) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 3)', $name ) ) !== 1 ) { return ''; }
 try { return $callback(); } finally { $wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $name ) ); }
}

/**
 * Identify post from short URL.
 *
 * @since 1.0.0
 */
function identify_post_from_shortlink( $short_url ) {
 global $wpdb;
 $ids = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT pm.post_id FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key IN ('_ShortURL','_CustomShortURL') AND pm.meta_value = %s AND p.post_status = 'publish' ORDER BY pm.post_id", $short_url ) );
 $ids = array_values( array_filter( $ids, __NAMESPACE__ . '\\eligible_post' ) );
 return count( $ids ) === 1 ? (int) $ids[0] : 0;
}

/**
 * Add Short URL metabox to sidebar.
 *
 * @since 1.0.0
 */
function add_sidebar_metabox() {

	$options = get_option_with_defaults( PLUGIN_HYPHEN );

	$post_types = get_post_types( array( 'public' => true ) );
 $post_types['short-url'] = 'short-url';
 unset( $post_types['attachment'] );
	foreach ( $post_types as $post_type ) {
		add_meta_box( 'azrcrv-urls-box', esc_html__( 'Short URL', 'url-shortener' ), __NAMESPACE__ . '\\generate_sidebar_metabox', $post_type, 'side', $options['priority'] );
	}
}

/**
 * Generate Short URL sidebar metabox.
 *
 * @since 1.0.0 (security fixes 2.0.0)
 */
function generate_sidebar_metabox() {

	global $post;

	$post_id = $post->ID;

	$short_url        = get_shortlink( $post_id );
	$custom_short_url = get_shortlink_customshorturl( $post_id );
	$full_url         = $short_url !== '' ? esc_url( get_base_url() . $short_url ) : ''; 

	wp_nonce_field( basename( __FILE__ ), PLUGIN_HYPHEN . '-nonce' );
	?>

	<p class="azrcrv_urls_current_url">
		<?php esc_html_e( "This post's short url is", 'url-shortener' ); ?>:<br />
		<span class="azrcrv_urls_url_prefix">
			<?php if ( $full_url !== '' ) { ?><a href="<?php echo esc_url( $full_url ); ?>"><?php echo esc_html( $full_url ); ?></a><?php } else { esc_html_e( 'Available after publication when a short domain is configured.', 'url-shortener' ); } ?>

			<label for="custom-short-url"><?php esc_html_e( 'Custom Short URL', 'url-shortener' ); ?></label>
			<input id="custom-short-url" name="custom-short-url" type="text" value="<?php echo esc_attr( $custom_short_url ); ?>" />
		</span>
	</p>
	<?php
}

/**
 * Save Short URL post meta.
 *
 * @since 1.0.0
 */
function save_short_url( $post_id ) {
 if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) { return; }
 $nonce = $_POST[ PLUGIN_HYPHEN . '-nonce' ] ?? '';
 if ( ! is_string( $nonce ) || ! wp_verify_nonce( sanitize_key( $nonce ), basename( __FILE__ ) ) || ! isset( $_POST['custom-short-url'] ) || ! is_string( $_POST['custom-short-url'] ) ) { return; }
 $code = trim( wp_unslash( $_POST['custom-short-url'] ) );
 $result = with_code_lock( function() use ( $post_id, $code ) {
  if ( $code === '' ) { delete_post_meta( $post_id, '_CustomShortURL' ); return true; }
  if ( $code === get_shortlink_customshorturl( $post_id ) ) { return true; }
  if ( ! preg_match( '/^[A-Za-z0-9_-]{1,128}$/D', $code ) || ! code_available( $code, $post_id ) ) { return false; }
  return (bool) update_post_meta( $post_id, '_CustomShortURL', $code );
 } );
 if ( ! $result ) { add_filter( 'redirect_post_location', function( $location ) { return add_query_arg( 'azrcrv_urls_error', '1', $location ); } ); }
}

function short_url_notice() {
 if ( isset( $_GET['azrcrv_urls_error'] ) ) { echo '<div class="notice notice-error"><p>' . esc_html__( 'Custom short URL was not saved. It may be invalid, already in use, or temporarily unavailable.', 'url-shortener' ) . '</p></div>'; }
}

function generate_on_publish( $new_status, $old_status, $post ) {
 if ( $new_status === 'publish' && eligible_post( $post->ID ) && get_base_url() !== '' ) { make_save_short_url( $post->ID ); }
}

/**
 * Get base URL from plugin settings.
 *
 * @since 1.0.0
 */
function get_base_url() {
 $options = get_option_with_defaults( PLUGIN_HYPHEN );
 $domain = valid_short_domain( $options['domain'] );
 return $domain !== '' ? trailingslashit( $options['protocol'] . '://' . $domain ) : '';
}

/**
 * Get short URL code, generating and saving one if it does not yet exist.
 *
 * @since 1.0.0
 */
function get_shortlink( $post_id ) {
 if ( ! is_numeric( $post_id ) || ! eligible_post( (int) $post_id ) || get_base_url() === '' ) { return ''; }
 $custom = get_shortlink_customshorturl( $post_id );
 if ( $custom !== '' ) { return $custom; }
 $code = get_post_meta( $post_id, '_ShortURL', true );
 return $code !== '' ? $code : make_save_short_url( $post_id );
}

/**
 * Get the custom short URL for a post if one has been set.
 *
 * @since 1.0.0
 */
function get_shortlink_customshorturl( $post_id ) {
 return is_numeric( $post_id ) && $post_id > 0 ? (string) get_post_meta( $post_id, '_CustomShortURL', true ) : '';
}

/**
 * Generate a short URL code and save it to post meta.
 *
 * @since 1.0.0
 */
function make_save_short_url( $post_id ) {
 if ( ! eligible_post( $post_id ) ) { return ''; }
 return with_code_lock( function() use ( $post_id ) {
  wp_cache_delete( $post_id, 'post_meta' );
  $existing = get_post_meta( $post_id, '_ShortURL', true );
  if ( $existing !== '' ) { return $existing; }
  $code = generate_shortlink( 'post' );
  return $code !== '' && update_post_meta( $post_id, '_ShortURL', $code ) ? $code : '';
 } );
}

/**
 * Generate a unique short URL code.
 *
 * @since 1.0.0 (bug fix 2.0.0)
 *
 * @param string $short_type Type of entry: 'post' or 'page'.
 * @return string Generated short URL code.
 */
function generate_shortlink( $short_type ) {
 $options = get_option_with_defaults( PLUGIN_HYPHEN );
 $characters = ( $options['numeric_chars'] ? '0123456789' : '' ) . ( $options['lower_chars'] ? 'abcdefghijklmnopqrstuvwxyz' : '' ) . ( $options['upper_chars'] ? 'ABCDEFGHIJKLMNOPQRSTUVWXYZ' : '' );
 if ( $characters === '' ) { return ''; }
 for ( $attempt = 0; $attempt < 100; $attempt++ ) {
  $code = '';
  for ( $i = 0; $i < $options['length']; $i++ ) { $code .= $characters[random_int( 0, strlen( $characters ) - 1 )]; }
  if ( code_available( $code ) ) { return $code; }
 }
 return '';
}

/**
 * Get the full short URL permalink for a post.
 *
 * @since 1.0.0
 */
function get_short_url_permalink( $post_id ) {

	$short_url = get_shortlink( $post_id );

	if ( $short_url === '' || $short_url === false ) {
		return '';
	} else {
		return get_base_url() . $short_url;
	}
}

/**
 * Filter callback: return custom short URL in place of the WordPress shortlink.
 *
 * @since 1.0.0
 */
function admin_get_custom_shortlink( $link, $id, $context ) {
 if ( $context === 'query' ) { if ( ! is_singular() ) { return $link; } $id = get_queried_object_id(); }
 $url = get_custom_shortlink( $id ?: null );
 return $url !== '' ? $url : $link;
}

function shortcode_shortlink( $atts = array() ) {
 return esc_url( get_custom_shortlink() );
}

/**
 * Return the full custom short URL for the current or specified post.
 *
 * @since 1.0.0
 *
 * @param int|null $post_id Optional. Post ID. Defaults to current post.
 * @return string Full short URL, or empty string if none.
 */
function get_custom_shortlink( $post_id = null ) {

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['preview'] ) && $_GET['preview'] === 'true' ) {
		return '';
	}

	global $post;
	if ( ! isset( $post_id ) || $post_id === null ) {
		if ( isset( $post->ID ) ) {
			$post_id = $post->ID;
		} else {
			return '';
		}
	}

	$short_url = get_shortlink( $post_id );

	if ( $short_url === '' || $short_url === false ) {
		return '';
	} else {
		return get_base_url() . $short_url;
	}
}

/**
 * Create the short-url custom post type.
 *
 * @since 1.0.0
 */
function create_post_type() {
	register_post_type(
		'short-url',
		array(
			'labels'      => array(
				'name'               => esc_html__( 'Short URL', 'url-shortener' ),
				'singular_name'      => esc_html__( 'Short URL', 'url-shortener' ),
				'add_new'            => esc_html__( 'Add New', 'url-shortener' ),
				'add_new_item'       => esc_html__( 'Add New Short URL', 'url-shortener' ),
				'edit'               => esc_html__( 'Edit', 'url-shortener' ),
				'edit_item'          => esc_html__( 'Edit Short URL', 'url-shortener' ),
				'new_item'           => esc_html__( 'New Short URL', 'url-shortener' ),
				'view'               => esc_html__( 'View', 'url-shortener' ),
				'view_item'          => esc_html__( 'View Short URL', 'url-shortener' ),
				'search_items'       => esc_html__( 'Search Short URLs', 'url-shortener' ),
				'not_found'          => esc_html__( 'No Short URLs found', 'url-shortener' ),
				'not_found_in_trash' => esc_html__( 'No Short URLs found in Trash', 'url-shortener' ),
				'parent'             => esc_html__( 'Parent Short URL', 'url-shortener' ),
			),
			'public'              => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
            'show_ui' => true,
            'show_in_menu' => true,
			'menu_position' => 20,
			'supports'      => array( 'title', 'comments', 'trackbacks', 'revisions', 'editor' ),
			'taxonomies'    => array( '' ),
			'menu_icon'     => 'dashicons-admin-links',
		)
	);
}

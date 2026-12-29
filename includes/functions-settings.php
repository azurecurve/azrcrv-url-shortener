<?php
/*
	settings functions
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\URLShortener;

/**
 * Get options including defaults.
 *
 * @since 1.4.0 (refactored 2.0.0)
 */
function get_option_with_defaults( $option_name ) {

	$defaults = array(
		'lower_chars'   => 1,
		'upper_chars'   => 1,
		'numeric_chars' => 1,
		'length'        => 6,
		'protocol'      => 'https',
		'domain'        => '',
		'redirect_mode' => 'forwarded',
		'priority'      => 'default',
	);

	$options = get_option( $option_name, $defaults );

	$options = recursive_parse_args( is_array( $options ) ? $options : array(), $defaults );
 $options['length'] = filter_var( $options['length'], FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1, 'max_range' => 64 ) ) ) ?: 6;
 foreach ( array( 'lower_chars', 'upper_chars', 'numeric_chars' ) as $key ) { $options[$key] = (int) ( $options[$key] === 1 || $options[$key] === '1' ); }
 if ( ! $options['lower_chars'] && ! $options['upper_chars'] && ! $options['numeric_chars'] ) { $options['lower_chars'] = 1; }
 if ( ! in_array( $options['protocol'], array( 'http', 'https' ), true ) ) { $options['protocol'] = 'https'; }
 if ( ! in_array( $options['priority'], array( 'high', 'core', 'default', 'low' ), true ) ) { $options['priority'] = 'default'; }
 if ( ! in_array( $options['redirect_mode'], array( 'forwarded', 'direct' ), true ) ) { $options['redirect_mode'] = 'forwarded'; }
 $options['domain'] = is_string( $options['domain'] ) ? $options['domain'] : '';

	return $options;
}

/**
 * Recursively parse options to merge with defaults.
 *
 * @since 2.0.0
 */
function recursive_parse_args( $args, $defaults ) {
	$new_args = (array) $defaults;

	foreach ( $args as $key => $value ) {
		if ( is_array( $value ) && isset( $new_args[ $key ] ) ) {
			$new_args[ $key ] = recursive_parse_args( $value, $new_args[ $key ] );
		} else {
			$new_args[ $key ] = $value;
		}
	}

	return $new_args;
}

/**
 * Display Settings page.
 *
 * @since 1.0.0 (refactored 2.0.0)
 */
function display_options() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'url-shortener' ) );
	}

	// Retrieve plugin configuration options from database.
	$options = get_option_with_defaults( PLUGIN_HYPHEN );

	echo '<div id="' . esc_attr( PLUGIN_HYPHEN ) . '-general" class="wrap">';

		echo '<h1>';
			echo '<a href="' . esc_url_raw( DEVELOPER_RAW_LINK ) . esc_attr( PLUGIN_SHORT_SLUG ) . '/"><img src="' . esc_url_raw( plugins_url( '../assets/images/logo.svg', __FILE__ ) ) . '" style="padding-right: 6px; height: 20px; width: 20px;" alt="azurecurve" /></a>';
			echo esc_html( get_admin_page_title() );
		echo '</h1>';

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['settings-updated'] ) ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['url-error'] ) ) {
			echo '<div id="message" class="error">
				<p><strong>' . esc_html__( 'Settings were not saved. Check the domain, protocol, redirect mode, length, character set and sidebar priority.', 'url-shortener' ) . '</strong></p>
			</div>';
		} else {
			echo '<div class="notice notice-success is-dismissible">
				<p><strong>' . esc_html__( 'Settings have been saved.', 'url-shortener' ) . '</strong></p>
			</div>';
		}
	}

		require_once 'tab-settings.php';
		require_once 'tab-instructions.php';
		require_once 'tab-other-plugins.php';
		require_once 'tabs-output.php';
	?>

	</div>
	<?php
}

/**
 * Save settings.
 *
 * @since 1.0.0 (refactored 2.0.0)
 */
function valid_short_domain( $domain ) {
 if ( ! is_string( $domain ) ) { return ''; }
 $domain = strtolower( rtrim( trim( $domain ), '.' ) );
 if ( ! filter_var( $domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME ) || ! str_contains( $domain, '.' ) || in_array( $domain, array( normalise_host( home_url() ), normalise_host( site_url() ) ), true ) ) { return ''; }
 return $domain;
}

function save_options() {
 if ( ! current_user_can( 'manage_options' ) ) { wp_die( esc_html__( 'You do not have permissions to perform this action', 'url-shortener' ) ); }
 check_admin_referer( PLUGIN_HYPHEN, PLUGIN_HYPHEN . '-nonce' );
 $options = get_option_with_defaults( PLUGIN_HYPHEN );
 foreach ( array( 'lower_chars', 'upper_chars', 'numeric_chars' ) as $key ) { $options[$key] = isset( $_POST[$key] ) && $_POST[$key] === '1' ? 1 : 0; }
 foreach ( array( 'length', 'protocol', 'domain', 'priority', 'redirect_mode' ) as $key ) { $options[$key] = isset( $_POST[$key] ) && is_string( $_POST[$key] ) ? trim( wp_unslash( $_POST[$key] ) ) : null; }
 $length = filter_var( $options['length'], FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1, 'max_range' => 64 ) ) );
 $domain = valid_short_domain( $options['domain'] );
 $valid = in_array( $options['redirect_mode'], array( 'forwarded', 'direct' ), true ) && $length !== false && ( $options['domain'] === '' || $domain !== '' ) && in_array( $options['protocol'], array( 'http', 'https' ), true ) && in_array( $options['priority'], array( 'high', 'core', 'default', 'low' ), true ) && ( $options['lower_chars'] || $options['upper_chars'] || $options['numeric_chars'] );
 $args = array( 'page' => PLUGIN_HYPHEN, 'settings-updated' => '1' );
 if ( $valid ) { $options['length'] = $length; $options['domain'] = $domain; update_option( PLUGIN_HYPHEN, $options ); } else { $args['url-error'] = '1'; }
 wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
 exit;
}

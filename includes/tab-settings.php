<?php
/*
	settings tab on settings page
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\URLShortener;

/**
 * Settings tab.
 */

$tab_settings_label = PLUGIN_NAME . ' ' . esc_html__( 'Settings', 'url-shortener' );
$tab_settings       = '
<table class="form-table azrcrv-settings">

	<tr>
		<th scope="row" colspan="2">
			<label for="explanation">
				' . esc_html__( 'URL Shortener automatically generates a short URL for every post and page on your site.', 'url-shortener' ) . '
			</label>
		</th>
	</tr>

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading">' . esc_html__( 'Character Set', 'url-shortener' ) . '</h2>
		</th>
	</tr>

	<tr>
		<th scope="row">
			<label for="lower_chars">
				' . esc_html__( 'Use Lowercase Characters', 'url-shortener' ) . '
			</label>
		</th>
		<td>
			<input name="lower_chars" type="checkbox" id="lower_chars" value="1" ' . checked( '1', $options['lower_chars'], false ) . ' />
			<label for="lower_chars">
				<span class="description">
					' . esc_html__( 'Include lowercase letters (a-z) when generating short URLs.', 'url-shortener' ) . '
				</span>
			</label>
		</td>
	</tr>

	<tr>
		<th scope="row">
			<label for="upper_chars">
				' . esc_html__( 'Use Uppercase Characters', 'url-shortener' ) . '
			</label>
		</th>
		<td>
			<input name="upper_chars" type="checkbox" id="upper_chars" value="1" ' . checked( '1', $options['upper_chars'], false ) . ' />
			<label for="upper_chars">
				<span class="description">
					' . esc_html__( 'Include uppercase letters (A-Z) when generating short URLs.', 'url-shortener' ) . '
				</span>
			</label>
		</td>
	</tr>

	<tr>
		<th scope="row">
			<label for="numeric_chars">
				' . esc_html__( 'Use Numeric Characters', 'url-shortener' ) . '
			</label>
		</th>
		<td>
			<input name="numeric_chars" type="checkbox" id="numeric_chars" value="1" ' . checked( '1', $options['numeric_chars'], false ) . ' />
			<label for="numeric_chars">
				<span class="description">
					' . esc_html__( 'Include numbers (0-9) when generating short URLs.', 'url-shortener' ) . '
				</span>
			</label>
		</td>
	</tr>

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading">' . esc_html__( 'URL Configuration', 'url-shortener' ) . '</h2>
		</th>
	</tr>

	<tr>
		<th scope="row">
			<label for="length">
				' . esc_html__( 'Length', 'url-shortener' ) . '
			</label>
		</th>
		<td>
			<input type="number" min="1" max="64" name="length" id="length" value="' . esc_attr( $options['length'] ) . '" class="small-text" />
			<p class="description">' . esc_html__( 'Length of the generated short URL code (1–64).', 'url-shortener' ) . '</p>
		</td>
	</tr>

	<tr>
		<th scope="row">
			<label for="protocol">
				' . esc_html__( 'Protocol', 'url-shortener' ) . '
			</label>
		</th>
		<td>
			<input type="text" name="protocol" id="protocol" value="' . esc_attr( $options['protocol'] ) . '" class="small-text" />
			<p class="description">' . esc_html__( 'Protocol used for redirects (http or https).', 'url-shortener' ) . '</p>
		</td>
	</tr>

	<tr>
		<th scope="row">
			<label for="domain">
				' . esc_html__( 'Domain', 'url-shortener' ) . '
			</label>
		</th>
		<td>
			<input type="text" name="domain" id="domain" value="' . esc_attr( $options['domain'] ) . '" class="regular-text" />
			<p class="description">' . esc_html__( 'Domain used for short URL redirects (e.g. example.co.uk). Must differ from the site URL.', 'url-shortener' ) . '</p>
		</td>
	</tr>

	<tr>
		<th scope="row"><label for="redirect_mode">' . esc_html__( 'Short URL handling', 'url-shortener' ) . '</label></th>
		<td>
			<select name="redirect_mode" id="redirect_mode">
				<option value="forwarded" ' . selected( $options['redirect_mode'], 'forwarded', false ) . '>' . esc_html__( 'Forwarded domain (default)', 'url-shortener' ) . '</option>
				<option value="direct" ' . selected( $options['redirect_mode'], 'direct', false ) . '>' . esc_html__( 'Direct domain', 'url-shortener' ) . '</option>
			</select>
			<p class="description">' . esc_html__( 'Choose Forwarded domain when the short hostname redirects to the main site, preserving the path. Choose Direct domain when ClassicPress receives the original short hostname.', 'url-shortener' ) . '</p>
		</td>
	</tr>

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading">' . esc_html__( 'Admin Options', 'url-shortener' ) . '</h2>
		</th>
	</tr>

	<tr>
		<th scope="row">
			<label for="priority">
				' . esc_html__( 'Sidebar Priority', 'url-shortener' ) . '
			</label>
		</th>
		<td>
			<select name="priority" id="priority" style="width: 200px">
				<option value="high" ' . selected( $options['priority'], 'high', false ) . '>' . esc_html__( 'High', 'url-shortener' ) . '</option>
				<option value="core" ' . selected( $options['priority'], 'core', false ) . '>' . esc_html__( 'Core', 'url-shortener' ) . '</option>
				<option value="default" ' . selected( $options['priority'], 'default', false ) . '>' . esc_html__( 'Default', 'url-shortener' ) . '</option>
				<option value="low" ' . selected( $options['priority'], 'low', false ) . '>' . esc_html__( 'Low', 'url-shortener' ) . '</option>
			</select>
			<p class="description">' . esc_html__( 'Position of the Short URL metabox in the post editor sidebar.', 'url-shortener' ) . '</p>
		</td>
	</tr>

</table>';

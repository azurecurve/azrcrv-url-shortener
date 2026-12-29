<?php
/*
	instructions tab on settings page
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\URLShortener;

/**
 * Instructions tab.
 */
$tab_instructions_label = esc_html__( 'Instructions', 'url-shortener' );
$tab_instructions       = '
<table class="form-table azrcrv-settings">

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading">' . esc_html__( 'Shortcode Usage', 'url-shortener' ) . '</h2>
		</th>
	</tr>

	<tr>
		<td scope="row" colspan="2">
			<p>' . esc_html__( 'Use the following shortcode to output the short URL for the current post anywhere in your content:', 'url-shortener' ) . '</p>
			<pre><code>[short-url]</code></pre>
		</td>
	</tr>

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading">' . esc_html__( 'PHP Function Usage', 'url-shortener' ) . '</h2>
		</th>
	</tr>

	<tr>
		<td scope="row" colspan="2">
			<p>' . esc_html__( 'To output the short URL from a theme template file, use the following function:', 'url-shortener' ) . '</p>
<pre><code>&lt;?php
if ( function_exists( \'azrcrv_urls_get_custom_shortlink\' ) ) {
    printf(
        \' &lt;span class="short-link"&gt;%s&lt;/span&gt;\',
        \'&lt;a href="\' . esc_url( azrcrv_urls_get_custom_shortlink() ) . \'" title="Shortlink to \' . the_title_attribute( \'echo=0\' ) . \'" rel="bookmark"&gt;Shortlink&lt;/a&gt;\'
    );
}
?&gt;</code></pre>
			<p>' . esc_html__( 'The function accepts an optional post ID parameter. If omitted, the current post is used.', 'url-shortener' ) . '</p>
			<p><strong>' . esc_html__( 'Note:', 'url-shortener' ) . '</strong> ' . esc_html__( 'The legacy function azc_urls_get_custom_shortlink() is still available for backward compatibility but is deprecated. Please update theme files to use azrcrv_urls_get_custom_shortlink() instead.', 'url-shortener' ) . '</p>
		</td>
	</tr>

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading">' . esc_html__( 'Custom Post Type', 'url-shortener' ) . '</h2>
		</th>
	</tr>

	<tr>
		<td scope="row" colspan="2">
			<p>' . esc_html__( 'Configure a separate hostname using Forwarded domain or Direct domain as appropriate. In the Short URL admin menu, add an entry with the destination HTTP or HTTPS URL as its title and publish it.', 'url-shortener' ) . '</p>
		</td>
	</tr>

</table>';

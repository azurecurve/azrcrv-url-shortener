# [URL Shortener](https://development.azurecurve.co.uk/classicpress-plugins/url-shortener/)
![Plugin Banner](/assets/images/banner-1544x500.png)

Automatically shortens URLs for new posts.

# Description

Create your own fully integrated URL shortener for your posts, pages and custom post types.

Shortcode `[short-url]` or `function azrcrv_urls_get_custom_shortlink` can be called from themes or other plugins to retrieve the custom short URL.

Example shortcode usage:
```echo do_shortcode('[short-url]');```

Example function usage:
```
if (function_exists('azrcrv_urls_get_custom_shortlink')){
	printf(' <span class="short-link">%s</span>', '<a href="'.esc_url(azrcrv_urls_get_custom_shortlink()).'" title="Shortlink to '.the_title_attribute('echo=0').'" rel="bookmark">'.'Shortlink'.'</a>');
}
```

Settings page allows options for short URL generation to be configured. Configure a separate hostname, with TLS if using HTTPS. Select **Forwarded domain** (default) if the short hostname redirects to the main website while preserving the path; only unresolved single-code paths are handled, and unknown codes follow normal ClassicPress processing. Select **Direct domain** if the original hostname reaches ClassicPress; unknown codes on that hostname redirect to the main website. Leave the domain blank to disable short links. Choose at least one character set and a length of 1–64.

To create an external short URL, open Short URL in the admin menu, add an entry with the destination HTTP or HTTPS URL as its title and publish it. Custom codes may contain letters, numbers, hyphens and underscores; clear the custom field to revert to the generated code.

This plugin is multisite compatible; each site will need settings to be configured in the admin dashboard.

## Installation

* Download the latest release of the plugin from [GitHub](https://github.com/azurecurve/azrcrv-url-shortener/releases/latest/).
* Upload the entire zip file using the Plugins upload function in your ClassicPress admin panel.
* Activate the plugin.
* Configure relevant settings via the configuration page in the admin control panel (azurecurve menu).

## Frequently Asked Questions

### Can I translate this plugin?
Yes, the .pot file is in the plugins languages folder; if you do translate this plugin, please sent the .po and .mo files to translations@azurecurve.co.uk for inclusion in the next version (full credit will be given).

### Is this plugin compatible with both WordPress and ClassicPress?
This plugin is developed for ClassicPress, but will likely work on WordPress.

## Changelog

### [Version 2.0.0](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v2.0.0)

* Fix: remove obsolete administration menu callback.
* Update: Update Client from Update Manager 2.6.0.
* Fix: support forwarded and direct short hostname handling and restrict redirects to published eligible content; validate external destinations and use temporary redirects for editable mappings.
* Fix: check both metadata keys for collisions, serialise allocation, bound generation attempts and allow clearing custom codes.
* Update: validate settings, expose external URL administration, generate codes on publication and preserve core shortlink fallback.
* Update: remove unused avatar script and declare jQuery dependency.
* Fix: assignment operators used instead of comparison operators in generate_shortlink() meant character set settings (lowercase, uppercase, numeric) were always ignored; all three character sets were always included regardless of configuration.
* Fix: wp_redirect() replaced with wp_safe_redirect() in settings save handler to prevent open redirect vulnerability.
* Fix: short URL and custom short URL values in the sidebar metabox were output unescaped; both are now passed through esc_attr().
* Fix: short URL link in the sidebar metabox was output unescaped; href and display text are now passed through esc_url() and esc_html() respectively.
* Fix: shortlink href in <head> output unescaped; now passed through esc_url().
* Fix: manual HTTP/HTTPS protocol detection replaced with is_ssl().
* Fix: azrcrv_urls_load_css() and azrcrv_urls_load_jquery() were defined but never hooked; dead code removed and replaced with properly registered and enqueued styles and scripts, loaded only on the plugin settings page.
* Update: plugin refactored into azurecurve\URLShortener namespace; all global function names removed.
* Update: monolithic main file split into focused includes/ files matching the current azurecurve plugin pattern (setup, language, menu, plugin-images, styles, scripts, settings, plugin-functionality, tab files, tabs-output).
* Update: settings page redesigned with tabbed layout (Settings, Instructions, Other Plugins).
* Update: assets reorganised into assets/css/, assets/images/, assets/jquery/, and assets/languages/ directories; assets/pluginimages/ removed.
* Update: wp_parse_args() replaced with recursive equivalent to correctly handle nested option defaults.
* Update: removed unused click-tracking table creation and activation hook; existing legacy tracking tables are removed on uninstall, including on multisite.
* Update: uninstall.php removes all _ShortURL and _CustomShortURL post meta; multisite-aware.
* Update: Requires PHP raised to 8.2.
* New: includes/functions-public-api.php provides global bridge functions azrcrv_urls_get_custom_shortlink() (documented public API) and azc_urls_get_custom_shortlink() (deprecated legacy alias) for use in theme files; both delegate to the namespaced implementation.
* New: Instructions tab documents shortcode and PHP function usage, and notes that azc_urls_get_custom_shortlink() is deprecated.

### [Version 1.5.5](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.5.5)

* Update plugin header and readme for compatibility with ClassicPress Directory v2.
* Update Update Manager to version 2.5.0.

### [Version 1.5.4](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.5.4)

* Update readme file for compatibility with ClassicPress Directory.

### [Version 1.5.3](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.5.3)

* Update readme files.
* Update language template.
* Fix bug with azurecurve menu.

### [Version 1.5.2](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.5.2)

* Update azurecurve menu.
* Update readme files.

### [Version 1.5.1](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.5.1)

* Update azurecurve menu and logo.

### [Version 1.5.0](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.5.0)

* Update azurecurve menu.

### [Version 1.4.1](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.4.1)

* Fix version number bug.

### [Version 1.4.0](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.4.0)

* Fix plugin action link to use admin_url() function.
* Rewrite option handling so defaults not stored in database on plugin initialisation.
* Add plugin icon and banner.
* Update azurecurve plugin menu.

### [Version 1.3.0](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.3.0)

* Return custom short URL instead of standard short URL when one set.

### [Version 1.2.5](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.2.5)

* Fix bug with short URL retrieval.

### [Version 1.2.4](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.2.4)

* Fix bug with setting of default options.
* Fix bug with plugin menu.
* Update plugin menu css.

### [Version 1.2.3](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.2.3)

* Rewrite default option creation function to resolve several bugs.
* Upgrade azurecurve plugin to store available plugins in options.

### [Version 1.2.2](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.2.2)

* Update Update Manager class to v2.0.0.
* Update action link.
* Update azurecurve menu icon with compressed image.

### [Version 1.2.1](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.2.1)

* Fix bug with incorrect language load text domain.

### [Version 1.2.0](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.2.0)

* Add integration with Update Manager for automatic updates.
* Fix issue with display of azurecurve menu.
* Change settings page heading.
* Update admin panel icon.
* Add load_plugin_textdomain to handle translations.

### [Version 1.1.0](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.1.0)

* Update azurecurve menu for better loading of plugins.
* Fix bug with lookup of short url.

### [Version 1.0.1](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.0.1)

* Update azurecurve menu for easier maintenance.
* Move require of azurecurve menu below security check.

### [Version 1.0.0](https://github.com/azurecurve/azrcrv-url-shortener/releases/tag/v1.0.0)

* Initial release for ClassicPress forked from azurecurve URL Shortener WordPress Plugin.

## Other Notes

### About azurecurve

**azurecurve** was one of the first plugin developers to start developing for ClassicPress; all plugins are available from [azurecurve Development](https://development.azurecurve.co.uk/) and are integrated with the [Update Manager plugin](https://directory.classicpress.net/plugins/update-manager) for fully integrated, no hassle, updates.

The plugins available from **azurecurve** are:

* Add Open Graph Tags - [details](https://development.azurecurve.co.uk/classicpress-plugins/add-open-graph-tags/) / [download](https://github.com/azurecurve/azrcrv-add-open-graph-tags/releases/latest/)
* Add Twitter Cards - [details](https://development.azurecurve.co.uk/classicpress-plugins/add-twitter-cards/) / [download](https://github.com/azurecurve/azrcrv-add-twitter-cards/releases/latest/)
* Avatars - [details](https://development.azurecurve.co.uk/classicpress-plugins/avatars/) / [download](https://github.com/azurecurve/azrcrv-avatars/releases/latest/)
* BBCode - [details](https://development.azurecurve.co.uk/classicpress-plugins/bbcode/) / [download](https://github.com/azurecurve/azrcrv-bbcode/releases/latest/)
* Breadcrumbs - [details](https://development.azurecurve.co.uk/classicpress-plugins/breadcrumbs/) / [download](https://github.com/azurecurve/azrcrv-breadcrumbs/releases/latest/)
* Broken Links - [details](https://development.azurecurve.co.uk/classicpress-plugins/broken-links/) / [download](https://github.com/azurecurve/azrcrv-broken-links/releases/latest/)
* Call-out Boxes - [details](https://development.azurecurve.co.uk/classicpress-plugins/call-out-boxes/) / [download](https://github.com/azurecurve/azrcrv-call-out-boxes/releases/latest/)
* Chroma - [details](https://development.azurecurve.co.uk/classicpress-plugins/chroma/) / [download](https://github.com/azurecurve/azrcrv-chroma/releases/latest/)
* Code - [details](https://development.azurecurve.co.uk/classicpress-plugins/code/) / [download](https://github.com/azurecurve/azrcrv-code/releases/latest/)
* Comment Validator - [details](https://development.azurecurve.co.uk/classicpress-plugins/comment-validator/) / [download](https://github.com/azurecurve/azrcrv-comment-validator/releases/latest/)
* Conditional Links - [details](https://development.azurecurve.co.uk/classicpress-plugins/conditional-links/) / [download](https://github.com/azurecurve/azrcrv-conditional-links/releases/latest/)
* Contact Forms - [details](https://development.azurecurve.co.uk/classicpress-plugins/contact-forms/) / [download](https://github.com/azurecurve/azrcrv-contact-forms/releases/latest/)
* Disable FLoC - [details](https://development.azurecurve.co.uk/classicpress-plugins/disable-floc/) / [download](https://github.com/azurecurve/azrcrv-disable-floc/releases/latest/)
* Display After Post Content - [details](https://development.azurecurve.co.uk/classicpress-plugins/display-after-post-content/) / [download](https://github.com/azurecurve/azrcrv-display-after-post-content/releases/latest/)
* Estimated Read Time - [details](https://development.azurecurve.co.uk/classicpress-plugins/estimated-read-time/) / [download](https://github.com/azurecurve/azrcrv-estimated-read-time/releases/latest/)
* Events - [details](https://development.azurecurve.co.uk/classicpress-plugins/events/) / [download](https://github.com/azurecurve/azrcrv-events/releases/latest/)
* Feed to Post - [details](https://development.azurecurve.co.uk/classicpress-plugins/feed-to-post/) / [download](https://github.com/azurecurve/azrcrv-feed-to-post/releases/latest/)
* Filtered Categories - [details](https://development.azurecurve.co.uk/classicpress-plugins/filtered-categories/) / [download](https://github.com/azurecurve/azrcrv-filtered-categories/releases/latest/)
* Flags - [details](https://development.azurecurve.co.uk/classicpress-plugins/flags/) / [download](https://github.com/azurecurve/azrcrv-flags/releases/latest/)
* Floating Featured Image - [details](https://development.azurecurve.co.uk/classicpress-plugins/floating-featured-image/) / [download](https://github.com/azurecurve/azrcrv-floating-featured-image/releases/latest/)
* Get GitHub File - [details](https://development.azurecurve.co.uk/classicpress-plugins/get-github-file/) / [download](https://github.com/azurecurve/azrcrv-get-github-file/releases/latest/)
* Icons - [details](https://development.azurecurve.co.uk/classicpress-plugins/icons/) / [download](https://github.com/azurecurve/azrcrv-icons/releases/latest/)
* Image Optimiser - [details](https://development.azurecurve.co.uk/classicpress-plugins/image-optimiser/) / [download](https://github.com/azurecurve/azrcrv-image-optimiser/releases/latest/)
* Images - [details](https://development.azurecurve.co.uk/classicpress-plugins/images/) / [download](https://github.com/azurecurve/azrcrv-images/releases/latest/)
* Insult Generator - [details](https://development.azurecurve.co.uk/classicpress-plugins/insult-generator/) / [download](https://github.com/azurecurve/azrcrv-insult-generator/releases/latest/)
* Load Admin CSS - [details](https://development.azurecurve.co.uk/classicpress-plugins/load-admin-css/) / [download](https://github.com/azurecurve/azrcrv-load-admin-css/releases/latest/)
* Loop Injection - [details](https://development.azurecurve.co.uk/classicpress-plugins/loop-injection/) / [download](https://github.com/azurecurve/azrcrv-loop-injection/releases/latest/)
* Lorem Ipsum Generator - [details](https://development.azurecurve.co.uk/classicpress-plugins/lorem-ipsum-generator/) / [download](https://github.com/azurecurve/azrcrv-lorem-ipsum-generator/releases/latest/)
* Maintenance Mode - [details](https://development.azurecurve.co.uk/classicpress-plugins/maintenance-mode/) / [download](https://github.com/azurecurve/azrcrv-maintenance-mode/releases/latest/)
* Markdown - [details](https://development.azurecurve.co.uk/classicpress-plugins/markdown/) / [download](https://github.com/azurecurve/azrcrv-markdown/releases/latest/)
* Nearby - [details](https://development.azurecurve.co.uk/classicpress-plugins/nearby/) / [download](https://github.com/azurecurve/azrcrv-nearby/releases/latest/)
* Page Index - [details](https://development.azurecurve.co.uk/classicpress-plugins/page-index/) / [download](https://github.com/azurecurve/azrcrv-page-index/releases/latest/)
* Post Archive - [details](https://development.azurecurve.co.uk/classicpress-plugins/post-archive/) / [download](https://github.com/azurecurve/azrcrv-post-archive/releases/latest/)
* Quiz Engine - [details](https://development.azurecurve.co.uk/classicpress-plugins/quiz-engine/) / [download](https://github.com/azurecurve/azrcrv-quiz-engine/releases/latest/)
* Read GitHub File - [details](https://development.azurecurve.co.uk/classicpress-plugins/read-github-file/) / [download](https://github.com/azurecurve/azrcrv-read-github-file/releases/latest/)
* Redirect - [details](https://development.azurecurve.co.uk/classicpress-plugins/redirect/) / [download](https://github.com/azurecurve/azrcrv-redirect/releases/latest/)
* Remove Revisions - [details](https://development.azurecurve.co.uk/classicpress-plugins/remove-revisions/) / [download](https://github.com/azurecurve/azrcrv-remove-revisions/releases/latest/)
* RSS Feed - [details](https://development.azurecurve.co.uk/classicpress-plugins/rss-feed/) / [download](https://github.com/azurecurve/azrcrv-rss-feed/releases/latest/)
* RSS Suffix - [details](https://development.azurecurve.co.uk/classicpress-plugins/rss-suffix/) / [download](https://github.com/azurecurve/azrcrv-rss-suffix/releases/latest/)
* Series Index - [details](https://development.azurecurve.co.uk/classicpress-plugins/series-index/) / [download](https://github.com/azurecurve/azrcrv-series-index/releases/latest/)
* Shortcodes in Comments - [details](https://development.azurecurve.co.uk/classicpress-plugins/shortcodes-in-comments/) / [download](https://github.com/azurecurve/azrcrv-shortcodes-in-comments/releases/latest/)
* Shortcodes in Widgets - [details](https://development.azurecurve.co.uk/classicpress-plugins/shortcodes-in-widgets/) / [download](https://github.com/azurecurve/azrcrv-shortcodes-in-widgets/releases/latest/)
* SMTP - [details](https://development.azurecurve.co.uk/classicpress-plugins/smtp/) / [download](https://github.com/azurecurve/azrcrv-smtp/releases/latest/)
* Snippets - [details](https://development.azurecurve.co.uk/classicpress-plugins/snippets/) / [download](https://github.com/azurecurve/azrcrv-snippets/releases/latest/)
* String Inspector - [details](https://development.azurecurve.co.uk/classicpress-plugins/string-inspector/) / [download](https://github.com/azurecurve/azrcrv-string-inspector/releases/latest/)
* Strong Password Generator - [details](https://development.azurecurve.co.uk/classicpress-plugins/strong-password-generator/) / [download](https://github.com/azurecurve/azrcrv-strong-password-generator/releases/latest/)
* Tag Cloud - [details](https://development.azurecurve.co.uk/classicpress-plugins/tag-cloud/) / [download](https://github.com/azurecurve/azrcrv-tag-cloud/releases/latest/)
* Taxonomy Index - [details](https://development.azurecurve.co.uk/classicpress-plugins/taxonomy-index/) / [download](https://github.com/azurecurve/azrcrv-taxonomy-index/releases/latest/)
* Taxonomy Order - [details](https://development.azurecurve.co.uk/classicpress-plugins/taxonomy-order/) / [download](https://github.com/azurecurve/azrcrv-taxonomy-order/releases/latest/)
* Theme Switcher - [details](https://development.azurecurve.co.uk/classicpress-plugins/theme-switcher/) / [download](https://github.com/azurecurve/azrcrv-theme-switcher/releases/latest/)
* Timelines - [details](https://development.azurecurve.co.uk/classicpress-plugins/timelines) / [download](https://github.com/azurecurve/azrcrv-timelines/releases/latest/)
* Toggle Show/Hide - [details](https://development.azurecurve.co.uk/classicpress-plugins/toggle-showhide/) / [download](https://github.com/azurecurve/azrcrv-toggle-showhide/releases/latest/)
* Update Admin Menu - [details](https://development.azurecurve.co.uk/classicpress-plugins/update-admin-menu/) / [download](https://github.com/azurecurve/azrcrv-update-admin-menu/releases/latest/)
* URL Shortener - [details](https://development.azurecurve.co.uk/classicpress-plugins/url-shortener/) / [download](https://github.com/azurecurve/azrcrv-url-shortener/releases/latest/)
* Username Protection - [details](https://development.azurecurve.co.uk/classicpress-plugins/username-protection/) / [download](https://github.com/azurecurve/azrcrv-username-protection/releases/latest/)
* View Counter - [details](https://development.azurecurve.co.uk/classicpress-plugins/view-counter/) / [download](https://github.com/azurecurve/azrcrv-view-counter/releases/latest/)
* Widget Announcements - [details](https://development.azurecurve.co.uk/classicpress-plugins/widget-announcements/) / [download](https://github.com/azurecurve/azrcrv-widget-announcements/releases/latest/)

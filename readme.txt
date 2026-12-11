=== Disable Extras ===
Contributors: thalidzhokov
Tags: disable, performance, emoji, yoast, admin
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 1.4.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Disable extras in WordPress core, Yoast SEO, Redis Object Cache, EmbedPress, WPForms, and WP Mail SMTP.

== Description ==

Disable Extras turns off optional WordPress and plugin features from one settings screen. A checked option disables that feature. Defaults match what the site theme used to turn off.

**Groups**

* WordPress core — head tags, front-end scripts, heartbeat, dashboard, login, REST/XML-RPC, comments, feeds, updates, file editor, revisions, trash
* Yoast SEO — premium notices, tracking, schema blocks, admin menus, dashboard widgets
* Redis Object Cache — admin bar, banners, HTML comment, metrics, dashboard widget
* EmbedPress — CSS/JS outside single posts, gallery script
* WPForms — global assets, admin bar, dashboard widget, announcements, upsell menus
* WP Mail SMTP — dashboard widget, admin bar, announcements, flyout, upsell menus, delivery notices

A third-party group applies only when that plugin is active.

Options that map to a `wp-config.php` constant stay locked when that constant is already defined.

Settings require the `manage_options` capability.

Settings: **Settings → Disable Extras**.

English UI by default; Russian translation included (`ru_RU`).

== Installation ==

1. Upload the `disable-extras` folder to `/wp-content/plugins/`
2. Activate the plugin through the **Plugins** screen
3. Open **Settings → Disable Extras**

== Frequently Asked Questions ==

= Who can change plugin settings? =

Users with the `manage_options` capability (typically administrators).

= Does a checked option delete data? =

No. It stops the feature from running. Old comments, revisions, and similar rows stay in the database.

= What if wp-config.php already defines the constant? =

That option is locked. The constant wins, and the settings screen does not apply a second value.

== Changelog ==

= 1.4.0 =
* Switches for WordPress core, Yoast SEO, Redis Object Cache, EmbedPress, WPForms, and WP Mail SMTP
* Settings screen with per-option notes
* Russian translation

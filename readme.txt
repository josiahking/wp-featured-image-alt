=== Featured Image Alt Text ===
Contributors: Josiah Gerald 
Tags: featured image, alt text, accessibility, seo, gutenberg
Requires at least: 5.0
Tested up to: 7.1.5
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Set unique featured image alt text per post or page without changing Media Library alt text. Supports Gutenberg and Classic Editor.

== Description ==

This plugin lets you set a unique alt text for the Featured Image of each individual post or page, without changing the Media Library alt text of the image itself.

**Features**

* Custom field appears directly under the Featured Image box (Classic Editor) or in the Document sidebar (Block Editor).
* Works with posts, pages, and any post type that supports featured images.
* Frontend automatically uses the custom alt when present.
* Clean and lightweight – no external dependencies.

== Installation ==

1. Upload the `featured-image-alt-text` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Edit any post or page that has a Featured Image and you will see the new field.

== Frequently Asked Questions ==

= Does this change the Media Library alt text? =

No. The Media Library alt remains untouched. The custom value is stored only on the post/page.

= What happens if I leave the field empty? =

The normal Media Library alt text (or the post title when the featured image is linked) will be used.

= Does it work with block themes / Full Site Editing? =

Yes. The filter runs on the frontend for both classic and block themes.

== Compatibility note ==

WordPress 7.1.5 is the declared compatibility target. Live compatibility testing against this version has not been independently verified during this metadata update.

== Changelog ==

= 1.0.0 =
* Initial release.

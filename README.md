# Featured Image Alt Text

A lightweight WordPress plugin for assigning context-specific alternative text to a post's featured image without modifying the image's default alt text in the Media Library.

## Why this plugin?

The same image can illustrate multiple articles, but its relevant description may differ depending on the surrounding content. This plugin stores the override on the individual post rather than the media attachment, allowing the image to be reused without duplicating uploads.

## Features

- A dedicated **Featured Image Alt Text** panel in the Gutenberg document sidebar.
- A Classic Editor meta box positioned below the Featured Image box using a small jQuery script.
- Post-level storage for posts, pages and eligible custom post types supporting featured images.
- Frontend overrides through WordPress image attribute and thumbnail HTML filters.
- Fallback to existing WordPress/theme output when no non-empty override is set.
- No external services or npm/Composer build steps.

## Installation

1. Download the repository ZIP from GitHub or clone the repository.
2. Extract the plugin directory into `wp-content/plugins/` (or upload its ZIP through **Plugins → Add New → Upload Plugin**).
3. Activate **Featured Image Alt Text** in the WordPress Plugins screen.

The directory containing `featured-image-alt-text.php` must also contain the `js/` directory.

## Usage

1. Edit a post or page and select its featured image.
2. Find the **Featured Image Alt Text** panel in the document sidebar (Gutenberg), or the meta box below Featured Image (Classic Editor).
3. Enter a concise, meaningful description appropriate to the post.
4. Save or update the post and inspect the featured image's frontend HTML.

Leave the field empty to retain the normal image alt text behavior. The Media Library attachment's own alt text is not updated by the plugin.

### Example

The same photograph of a person at a desk may be used in two different articles:

| Post | Featured image alt text |
| --- | --- |
| Remote working | Person attending a video call from a home office |
| Ergonomic workspaces | Adjustable chair and monitor positioned at a workstation |

Describe the relevant visual content or function rather than stuffing keywords into the alt attribute.

## Technical implementation

| Component | Responsibility |
| --- | --- |
| `featured-image-alt-text.php` | Metadata registration, editor integration, saving, asset loading and frontend filters |
| `js/block-editor.js` | Native Gutenberg document panel using WordPress plugins, components and data APIs |
| `js/classic-position.js` | Positions the Classic Editor meta box below Featured Image |
| `readme.txt` | Original WordPress plugin metadata and changelog |

The post meta key is `_custom_featured_image_alt`. It is registered as a single string exposed through the REST API for the block editor. Classic Editor saves use a nonce, autosave guard, per-post edit capability check and text sanitization.

The frontend hooks are `wp_get_attachment_image_attributes` (checks the current loop post and thumbnail attachment ID) and `post_thumbnail_html` (uses the post ID supplied by WordPress). Both leave existing output unchanged when no non-empty override is found.

## Compatibility and validation

Version 1.0.0 declares WordPress 5.0+ and PHP 7.4+. The maintainer-requested metadata now specifies `Tested up to: 7.1.5`; this is a declared compatibility target, not an independently verified runtime test result.

During repository preparation, the PHP file passed `php -l` and both JavaScript files passed `node --check`. The original implementation was imported unchanged; the subsequent metadata update changes only attribution and documentation, not plugin logic. WordPress activation, editor persistence, REST permissions and frontend rendering have not yet been tested in a live WordPress installation.

Custom post types also need the appropriate REST/editor and custom-fields support for Gutenberg metadata persistence. Themes rendering images outside standard thumbnail APIs may not apply the override. An explicitly empty decorative-image override is not supported by this version. The original thumbnail HTML replacement uses a regular expression; complex markup and literal replacement characters warrant regression testing.

## License and attribution

GPL-2.0-or-later, as declared in the original plugin source and readme. See [GNU GPL v2](https://www.gnu.org/licenses/gpl-2.0.html).

Author and maintainer: [Josiah Chinedu Gerald](https://github.com/josiahking). Project home: [wp-featured-image-alt](https://github.com/josiahking/wp-featured-image-alt). Contributor identifier: `josiahking` (WordPress.org account ownership has not been verified). Plugin version remains 1.0.0.

<?php
/**
 * Plugin Name: Featured Image Alt Text
 * Plugin URI:  https://github.com/josiahking/wp-featured-image-alt
 * Description: Adds a custom "Featured Image Alt Text" field just below the Featured Image section. Works in both Classic Editor and Block Editor (Gutenberg). Allows unique alt text per post/page for the same media item.
 * Version:     1.0.0
 * Author:      Josiah Chinedu Gerald
 * Author URI:  https://github.com/josiahking
 * License:     GPL-2.0-or-later
 * Text Domain: featured-image-alt-text
 * Requires at least: 5.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FIAT_VERSION', '1.0.0' );
define( 'FIAT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'FIAT_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'FIAT_META_KEY', '_custom_featured_image_alt' );

/**
 * Register the post meta so it is available in REST API (required for Block Editor).
 */
function fiat_register_meta() {
	$post_types = get_post_types_by_support( 'thumbnail' );

	foreach ( $post_types as $post_type ) {
		register_post_meta(
			$post_type,
			FIAT_META_KEY,
			array(
				'show_in_rest'      => true,
				'single'            => true,
				'type'              => 'string',
				'auth_callback'     => function() {
					return current_user_can( 'edit_posts' );
				},
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
	}
}
add_action( 'init', 'fiat_register_meta' );

/**
 * Classic Editor: Add meta box in the side column.
 * We use high priority and later move it with JS to sit directly under Featured Image.
 */
function fiat_add_classic_meta_box() {
	$post_types = get_post_types_by_support( 'thumbnail' );

	foreach ( $post_types as $post_type ) {
		add_meta_box(
			'fiat_featured_alt_box',
			__( 'Featured Image Alt Text', 'featured-image-alt-text' ),
			'fiat_render_classic_meta_box',
			$post_type,
			'side',
			'high',
			array(
				'__back_compat_meta_box' => true, // Only show in Classic Editor
			)
		);
	}
}
add_action( 'add_meta_boxes', 'fiat_add_classic_meta_box' );

/**
 * Render the Classic Editor meta box.
 */
function fiat_render_classic_meta_box( $post ) {
	wp_nonce_field( 'fiat_save_meta_box', 'fiat_meta_box_nonce' );

	$value = get_post_meta( $post->ID, FIAT_META_KEY, true );
	?>
	<p>
		<label for="fiat_custom_alt" class="screen-reader-text">
			<?php esc_html_e( 'Custom alt text for this post\'s featured image', 'featured-image-alt-text' ); ?>
		</label>
		<textarea
			id="fiat_custom_alt"
			name="fiat_custom_alt"
			rows="3"
			style="width:100%;"
			placeholder="<?php esc_attr_e( 'Leave empty to use the Media Library alt text', 'featured-image-alt-text' ); ?>"
		><?php echo esc_textarea( $value ); ?></textarea>
	</p>
	<p class="description">
		<?php esc_html_e( 'This alt text is used only for this post/page. The Media Library alt remains unchanged.', 'featured-image-alt-text' ); ?>
	</p>
	<?php
}

/**
 * Save the Classic Editor meta box data.
 */
function fiat_save_classic_meta_box( $post_id ) {
	if ( ! isset( $_POST['fiat_meta_box_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fiat_meta_box_nonce'] ) ), 'fiat_save_meta_box' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['fiat_custom_alt'] ) ) {
		$alt = sanitize_text_field( wp_unslash( $_POST['fiat_custom_alt'] ) );
		if ( '' === $alt ) {
			delete_post_meta( $post_id, FIAT_META_KEY );
		} else {
			update_post_meta( $post_id, FIAT_META_KEY, $alt );
		}
	}
}
add_action( 'save_post', 'fiat_save_classic_meta_box' );

/**
 * Move the Classic meta box to sit directly under the Featured Image box via JS.
 */
function fiat_classic_admin_scripts( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	// Only if Classic Editor is active (no block editor script loaded heavily).
	$screen = get_current_screen();
	if ( ! $screen || ! post_type_supports( $screen->post_type, 'thumbnail' ) ) {
		return;
	}

	wp_enqueue_script(
		'fiat-classic-position',
		FIAT_PLUGIN_URL . 'js/classic-position.js',
		array( 'jquery' ),
		FIAT_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'fiat_classic_admin_scripts' );

/**
 * Enqueue Block Editor script.
 */
function fiat_enqueue_block_editor_assets() {
	$asset_file = FIAT_PLUGIN_DIR . 'js/block-editor.asset.php';
	$asset      = file_exists( $asset_file )
		? include $asset_file
		: array(
			'dependencies' => array(
				'wp-plugins',
				'wp-edit-post',
				'wp-element',
				'wp-components',
				'wp-data',
				'wp-i18n',
				'wp-compose',
			),
			'version'      => FIAT_VERSION,
		);

	wp_enqueue_script(
		'fiat-block-editor',
		FIAT_PLUGIN_URL . 'js/block-editor.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);

	wp_set_script_translations( 'fiat-block-editor', 'featured-image-alt-text' );
}
add_action( 'enqueue_block_editor_assets', 'fiat_enqueue_block_editor_assets' );

/**
 * Frontend: Override the featured image alt text when a custom value exists.
 */
function fiat_filter_thumbnail_attributes( $attr, $attachment, $size ) {
	// Only act on post thumbnails (featured images).
	if ( ! is_admin() && in_the_loop() && has_post_thumbnail() ) {
		$post_id = get_the_ID();
		if ( $post_id && (int) $attachment->ID === (int) get_post_thumbnail_id( $post_id ) ) {
			$custom_alt = get_post_meta( $post_id, FIAT_META_KEY, true );
			if ( ! empty( $custom_alt ) ) {
				$attr['alt'] = $custom_alt;
			}
		}
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'fiat_filter_thumbnail_attributes', 20, 3 );

/**
 * Also filter the HTML output for safety (covers some theme edge cases).
 */
function fiat_filter_thumbnail_html( $html, $post_id, $post_thumbnail_id, $size, $attr ) {
	$custom_alt = get_post_meta( $post_id, FIAT_META_KEY, true );
	if ( empty( $custom_alt ) || empty( $html ) ) {
		return $html;
	}

	// Replace existing alt attribute.
	if ( preg_match( '/alt=["\'][^"\']*["\']/', $html ) ) {
		$html = preg_replace(
			'/alt=["\'][^"\']*["\']/',
			'alt="' . esc_attr( $custom_alt ) . '"',
			$html
		);
	} else {
		// No alt present – inject one.
		$html = str_replace( '<img ', '<img alt="' . esc_attr( $custom_alt ) . '" ', $html );
	}

	return $html;
}
add_filter( 'post_thumbnail_html', 'fiat_filter_thumbnail_html', 20, 5 );

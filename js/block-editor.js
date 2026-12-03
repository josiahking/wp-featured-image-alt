( function ( wp ) {
	'use strict';

	var registerPlugin             = wp.plugins.registerPlugin;
	var PluginDocumentSettingPanel = wp.editPost.PluginDocumentSettingPanel;
	var el                         = wp.element.createElement;
	var useSelect                  = wp.data.useSelect;
	var useDispatch                = wp.data.useDispatch;
	var TextareaControl            = wp.components.TextareaControl;
	var __                         = wp.i18n.__;
	var compose                    = wp.compose.compose;
	var withSelect                 = wp.data.withSelect;
	var withDispatch               = wp.data.withDispatch;

	var META_KEY = '_custom_featured_image_alt';

	function FeaturedImageAltPanel( props ) {
		var postType = useSelect( function ( select ) {
			return select( 'core/editor' ).getCurrentPostType();
		}, [] );

		// Only show for post types that support featured images.
		var supportsThumbnail = useSelect( function ( select ) {
			var type = select( 'core/editor' ).getCurrentPostType();
			if ( ! type ) {
				return false;
			}
			var postTypeObject = select( 'core' ).getPostType( type );
			return postTypeObject && postTypeObject.supports && postTypeObject.supports.thumbnail;
		}, [] );

		var meta = useSelect( function ( select ) {
			return select( 'core/editor' ).getEditedPostAttribute( 'meta' ) || {};
		}, [] );

		var editPost = useDispatch( 'core/editor' ).editPost;

		if ( ! supportsThumbnail ) {
			return null;
		}

		var value = meta[ META_KEY ] || '';

		function onChange( newValue ) {
			var newMeta = {};
			newMeta[ META_KEY ] = newValue;
			editPost( { meta: newMeta } );
		}

		return el(
			PluginDocumentSettingPanel,
			{
				name: 'fiat-featured-image-alt',
				title: __( 'Featured Image Alt Text', 'featured-image-alt-text' ),
				className: 'fiat-featured-image-alt-panel',
				icon: 'format-image',
			},
			el( TextareaControl, {
				label: __( 'Custom alt text for this post\'s featured image', 'featured-image-alt-text' ),
				help: __( 'Leave empty to use the Media Library alt text. This value is unique to this post/page.', 'featured-image-alt-text' ),
				value: value,
				onChange: onChange,
				rows: 3,
			} )
		);
	}

	registerPlugin( 'featured-image-alt-text', {
		render: FeaturedImageAltPanel,
		icon: 'format-image',
	} );
} )( window.wp );

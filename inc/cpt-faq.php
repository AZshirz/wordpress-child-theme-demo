<?php
/**
 * Register the faq custom post type and associated meta fields.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register faq CPT.
 */
function twentytwentyfour_child_register_faq_cpt() {
	$labels = array(
		'name'               => 'FAQs',
		'singular_name'      => 'FAQ',
		'menu_name'          => 'FAQs',
		'add_new'            => 'Add New',
		'add_new_item'       => 'Add New FAQ',
		'edit_item'          => 'Edit FAQ',
		'new_item'           => 'New FAQ',
		'view_item'          => 'View FAQ',
		'search_items'       => 'Search FAQs',
		'not_found'          => 'No FAQs found',
		'not_found_in_trash' => 'No FAQs found in Trash',
		'all_items'          => 'All FAQs',
	);

	$args = array(
		'labels'       => $labels,
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-editor-help',
		'supports'     => array( 'title', 'editor' ),
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'faq' ),
	);

	register_post_type( 'faq', $args );
}
add_action( 'init', 'twentytwentyfour_child_register_faq_cpt' );

/**
 * Register custom meta for faq topic/category.
 */
function twentytwentyfour_child_register_faq_meta() {
	register_post_meta( 'faq', '_faq_topic', array(
		'show_in_rest'  => true,
		'single'        => true,
		'type'          => 'string',
		'auth_callback' => function () {
			return current_user_can( 'edit_posts' );
		},
	) );
}
add_action( 'init', 'twentytwentyfour_child_register_faq_meta' );

/**
 * Add meta box for FAQ topic in the classic editor.
 */
function twentytwentyfour_child_faq_meta_box() {
	add_meta_box(
		'faq_details',
		'FAQ Details',
		'twentytwentyfour_child_faq_meta_box_html',
		'faq',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'twentytwentyfour_child_faq_meta_box' );

/**
 * Render FAQ meta box HTML.
 */
function twentytwentyfour_child_faq_meta_box_html( $post ) {
	$topic = get_post_meta( $post->ID, '_faq_topic', true );

	wp_nonce_field( 'faq_meta_save', 'faq_meta_nonce' );
	?>
	<p>
		<label for="faq_topic"><strong>Topic / Category</strong></label><br>
		<input type="text" id="faq_topic" name="faq_topic"
			value="<?php echo esc_attr( $topic ); ?>" class="widefat">
	</p>
	<?php
}

/**
 * Save FAQ meta box data.
 */
function twentytwentyfour_child_save_faq_meta( $post_id ) {
	if ( ! isset( $_POST['faq_meta_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( $_POST['faq_meta_nonce'], 'faq_meta_save' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['faq_topic'] ) ) {
		update_post_meta(
			$post_id,
			'_faq_topic',
			sanitize_text_field( wp_unslash( $_POST['faq_topic'] ) )
		);
	}
}
add_action( 'save_post_faq', 'twentytwentyfour_child_save_faq_meta' );

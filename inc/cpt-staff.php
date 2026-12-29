<?php
/**
 * Register the staff_member custom post type and associated meta fields.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register staff_member CPT.
 */
function twentytwentyfour_child_register_staff_cpt() {
	$labels = array(
		'name'                  => 'Staff Members',
		'singular_name'         => 'Staff Member',
		'menu_name'             => 'Staff Members',
		'add_new'               => 'Add New',
		'add_new_item'          => 'Add New Staff Member',
		'edit_item'             => 'Edit Staff Member',
		'new_item'              => 'New Staff Member',
		'view_item'             => 'View Staff Member',
		'search_items'          => 'Search Staff Members',
		'not_found'             => 'No staff members found',
		'not_found_in_trash'    => 'No staff members found in Trash',
		'all_items'             => 'All Staff Members',
		'featured_image'        => 'Profile Photo',
		'set_featured_image'    => 'Set profile photo',
		'remove_featured_image' => 'Remove profile photo',
		'use_featured_image'    => 'Use as profile photo',
	);

	$args = array(
		'labels'       => $labels,
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-groups',
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'staff' ),
	);

	register_post_type( 'staff_member', $args );
}
add_action( 'init', 'twentytwentyfour_child_register_staff_cpt' );

/**
 * Register custom meta fields for staff_member.
 */
function twentytwentyfour_child_register_staff_meta() {
	register_post_meta( 'staff_member', '_staff_job_title', array(
		'show_in_rest'  => true,
		'single'        => true,
		'type'          => 'string',
		'auth_callback' => function () {
			return current_user_can( 'edit_posts' );
		},
	) );

	register_post_meta( 'staff_member', '_staff_department', array(
		'show_in_rest'  => true,
		'single'        => true,
		'type'          => 'string',
		'auth_callback' => function () {
			return current_user_can( 'edit_posts' );
		},
	) );
}
add_action( 'init', 'twentytwentyfour_child_register_staff_meta' );

/**
 * Add meta box for staff member fields in the classic editor.
 */
function twentytwentyfour_child_staff_meta_box() {
	add_meta_box(
		'staff_member_details',
		'Staff Member Details',
		'twentytwentyfour_child_staff_meta_box_html',
		'staff_member',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'twentytwentyfour_child_staff_meta_box' );

/**
 * Render meta box HTML.
 */
function twentytwentyfour_child_staff_meta_box_html( $post ) {
	$job_title  = get_post_meta( $post->ID, '_staff_job_title', true );
	$department = get_post_meta( $post->ID, '_staff_department', true );

	wp_nonce_field( 'staff_member_meta_save', 'staff_member_meta_nonce' );
	?>
	<p>
		<label for="staff_job_title"><strong>Job Title</strong></label><br>
		<input type="text" id="staff_job_title" name="staff_job_title"
			value="<?php echo esc_attr( $job_title ); ?>" class="widefat">
	</p>
	<p>
		<label for="staff_department"><strong>Department</strong></label><br>
		<input type="text" id="staff_department" name="staff_department"
			value="<?php echo esc_attr( $department ); ?>" class="widefat">
	</p>
	<?php
}

/**
 * Save meta box data.
 */
function twentytwentyfour_child_save_staff_meta( $post_id ) {
	if ( ! isset( $_POST['staff_member_meta_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( $_POST['staff_member_meta_nonce'], 'staff_member_meta_save' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['staff_job_title'] ) ) {
		update_post_meta(
			$post_id,
			'_staff_job_title',
			sanitize_text_field( wp_unslash( $_POST['staff_job_title'] ) )
		);
	}

	if ( isset( $_POST['staff_department'] ) ) {
		update_post_meta(
			$post_id,
			'_staff_department',
			sanitize_text_field( wp_unslash( $_POST['staff_department'] ) )
		);
	}
}
add_action( 'save_post_staff_member', 'twentytwentyfour_child_save_staff_meta' );

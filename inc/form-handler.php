<?php
/**
 * Contact form server-side processing.
 *
 * Validates nonce, sanitizes input, checks required fields,
 * and returns a result array. No email delivery — just
 * process and confirm.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Process the contact form submission.
 *
 * @return array{success: bool, errors: string[], data: array}
 */
function twentytwentyfour_child_process_contact_form() {
	$result = array(
		'success' => false,
		'errors'  => array(),
		'data'    => array(
			'name'    => '',
			'email'   => '',
			'subject' => '',
			'message' => '',
		),
	);

	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
		return $result;
	}

	if ( ! isset( $_POST['contact_form_submitted'] ) ) {
		return $result;
	}

	if ( ! isset( $_POST['contact_nonce'] ) ||
		! wp_verify_nonce( $_POST['contact_nonce'], 'contact_form_submit' ) ) {
		$result['errors'][] = 'Security check failed. Please try again.';
		return $result;
	}

	$name    = isset( $_POST['contact_name'] )
		? sanitize_text_field( wp_unslash( $_POST['contact_name'] ) ) : '';
	$email   = isset( $_POST['contact_email'] )
		? sanitize_email( wp_unslash( $_POST['contact_email'] ) ) : '';
	$subject = isset( $_POST['contact_subject'] )
		? sanitize_text_field( wp_unslash( $_POST['contact_subject'] ) ) : '';
	$message = isset( $_POST['contact_message'] )
		? sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ) ) : '';

	$result['data'] = compact( 'name', 'email', 'subject', 'message' );

	if ( empty( $name ) ) {
		$result['errors'][] = 'Name is required.';
	}

	if ( empty( $email ) ) {
		$result['errors'][] = 'Email is required.';
	} elseif ( ! is_email( $email ) ) {
		$result['errors'][] = 'Please enter a valid email address.';
	}

	$valid_subjects = array(
		'general'  => 'General Inquiry',
		'support'  => 'Technical Support',
		'feedback' => 'Feedback',
		'other'    => 'Other',
	);

	if ( empty( $subject ) ) {
		$result['errors'][] = 'Please select a subject.';
	} elseif ( ! array_key_exists( $subject, $valid_subjects ) ) {
		$result['errors'][] = 'Please select a valid subject.';
	}

	if ( empty( $message ) ) {
		$result['errors'][] = 'Message is required.';
	}

	if ( empty( $result['errors'] ) ) {
		$result['success'] = true;
	}

	return $result;
}

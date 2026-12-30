<?php
/**
 * Contact Form — PHP template.
 *
 * Loaded via template_include filter when the page-contact
 * block template is selected. Renders a contact form with
 * server-side validation and confirmation.
 */

get_header();

$form_result = twentytwentyfour_child_process_contact_form();
$errors      = $form_result['errors'];
$data        = $form_result['data'];
$submitted   = isset( $_POST['contact_form_submitted'] );

$valid_subjects = array(
	''         => '— Select a subject —',
	'general'  => 'General Inquiry',
	'support'  => 'Technical Support',
	'feedback' => 'Feedback',
	'other'    => 'Other',
);

$field_errors = array();
foreach ( $errors as $error ) {
	if ( false !== strpos( $error, 'Name' ) ) {
		$field_errors['name'] = $error;
	} elseif ( false !== strpos( $error, 'email' ) || false !== strpos( $error, 'Email' ) ) {
		$field_errors['email'] = $error;
	} elseif ( false !== strpos( $error, 'subject' ) || false !== strpos( $error, 'Subject' ) ) {
		$field_errors['subject'] = $error;
	} elseif ( false !== strpos( $error, 'Message' ) ) {
		$field_errors['message'] = $error;
	}
}
?>

<main id="main-content" class="contact-page" role="main">
	<div class="contact-page__inner">
		<h1><?php the_title(); ?></h1>

		<?php
		$page_content = apply_filters( 'the_content', get_post()->post_content );
		if ( trim( $page_content ) ) {
			echo $page_content;
		}
		?>

		<?php if ( $form_result['success'] ) : ?>
			<div class="contact-form__status contact-form__status--success" role="alert">
				<p><strong>Thank you!</strong> Your message has been received. We will get back to you shortly.</p>
			</div>
		<?php else : ?>

			<?php if ( $submitted && ! empty( $errors ) ) : ?>
				<div class="contact-form__status contact-form__status--error" role="alert">
					<p><strong>There were errors with your submission:</strong></p>
					<ul>
						<?php foreach ( $errors as $error ) : ?>
							<li><?php echo esc_html( $error ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<form method="post" class="contact-form" novalidate>
				<?php wp_nonce_field( 'contact_form_submit', 'contact_nonce' ); ?>
				<input type="hidden" name="contact_form_submitted" value="1">

				<div class="contact-form__field">
					<label for="contact-name">Name <span aria-hidden="true">*</span></label>
					<input
						type="text"
						id="contact-name"
						name="contact_name"
						value="<?php echo esc_attr( $data['name'] ); ?>"
						required
						autocomplete="name"
						<?php if ( isset( $field_errors['name'] ) ) : ?>
							aria-invalid="true"
							aria-describedby="contact-name-error"
						<?php endif; ?>
					>
					<?php if ( isset( $field_errors['name'] ) ) : ?>
						<p class="contact-form__error" id="contact-name-error" role="alert">
							<?php echo esc_html( $field_errors['name'] ); ?>
						</p>
					<?php endif; ?>
				</div>

				<div class="contact-form__field">
					<label for="contact-email">Email <span aria-hidden="true">*</span></label>
					<input
						type="email"
						id="contact-email"
						name="contact_email"
						value="<?php echo esc_attr( $data['email'] ); ?>"
						required
						autocomplete="email"
						<?php if ( isset( $field_errors['email'] ) ) : ?>
							aria-invalid="true"
							aria-describedby="contact-email-error"
						<?php endif; ?>
					>
					<?php if ( isset( $field_errors['email'] ) ) : ?>
						<p class="contact-form__error" id="contact-email-error" role="alert">
							<?php echo esc_html( $field_errors['email'] ); ?>
						</p>
					<?php endif; ?>
				</div>

				<div class="contact-form__field">
					<label for="contact-subject">Subject <span aria-hidden="true">*</span></label>
					<select
						id="contact-subject"
						name="contact_subject"
						required
						<?php if ( isset( $field_errors['subject'] ) ) : ?>
							aria-invalid="true"
							aria-describedby="contact-subject-error"
						<?php endif; ?>
					>
						<?php foreach ( $valid_subjects as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>"
								<?php selected( $data['subject'], $value ); ?>>
								<?php echo esc_html( $label ); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<?php if ( isset( $field_errors['subject'] ) ) : ?>
						<p class="contact-form__error" id="contact-subject-error" role="alert">
							<?php echo esc_html( $field_errors['subject'] ); ?>
						</p>
					<?php endif; ?>
				</div>

				<div class="contact-form__field">
					<label for="contact-message">Message <span aria-hidden="true">*</span></label>
					<textarea
						id="contact-message"
						name="contact_message"
						rows="6"
						required
						<?php if ( isset( $field_errors['message'] ) ) : ?>
							aria-invalid="true"
							aria-describedby="contact-message-error"
						<?php endif; ?>
					><?php echo esc_textarea( $data['message'] ); ?></textarea>
					<?php if ( isset( $field_errors['message'] ) ) : ?>
						<p class="contact-form__error" id="contact-message-error" role="alert">
							<?php echo esc_html( $field_errors['message'] ); ?>
						</p>
					<?php endif; ?>
				</div>

				<div class="contact-form__field">
					<button type="submit" class="contact-form__submit">Send Message</button>
				</div>

				<div aria-live="polite" class="contact-form__live-region" id="contact-live-region"></div>
			</form>

		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>

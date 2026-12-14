<?php
/**
 * Consultation & Quick Enquiry Form Handling.
 *
 * Implements server-side validation, WP nonce, honeypot, IP rate limiting,
 * mandatory privacy consent checkbox, wp-admin entry storage (hla_enquiry),
 * and wp_mail() delivery. Supports both AJAX and standard POST fallback.
 *
 * @package HakimiLaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 8 Service Division options + Other (used in Home Quick Enquiry and Book a Consultation).
 */
function hakimi_get_service_dropdown_options() {
	return array(
		'Taxation & Regulatory Compliance',
		'Audit, Assurance & Risk Advisory',
		'Accounting & Financial Management',
		'Corporate & Legal Services',
		'Business & Management Consulting',
		'Financial Advisory & Corporate Finance',
		'International Business Services',
		'HR, Payroll & Outsourcing Services',
		'Other',
	);
}

/**
 * Entity type options for Book a Consultation form.
 */
function hakimi_get_entity_type_options() {
	return array(
		'Individual',
		'Sole Proprietor',
		'AOP',
		'Pvt. Ltd.',
		'Overseas',
	);
}

/**
 * Validate and process enquiry submission.
 *
 * @param array $data Raw POST data.
 * @return array{success:bool,message:string,errors:array}
 */
function hakimi_process_enquiry_submission( $data ) {
	$nonce = isset( $data['hakimi_nonce'] ) ? sanitize_text_field( wp_unslash( $data['hakimi_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'hakimi_enquiry_nonce' ) ) {
		return array(
			'success' => false,
			'message' => __( 'Security check failed. Please refresh the page and try again.', 'hakimi-law' ),
			'errors'  => array(),
		);
	}

	// Honeypot check.
	if ( ! empty( $data['hla_company_website'] ) ) {
		return array(
			'success' => false,
			'message' => __( 'Submission rejected.', 'hakimi-law' ),
			'errors'  => array(),
		);
	}

	// IP-based rate limiting (max 5 submissions per 15 minutes).
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'hla_rl_' . md5( $ip );
	$cnt = (int) get_transient( $key );
	if ( $cnt >= 5 ) {
		return array(
			'success' => false,
			'message' => __( 'Too many enquiries submitted recently. Please wait 15 minutes or contact us directly.', 'hakimi-law' ),
			'errors'  => array(),
		);
	}

	$form_type   = isset( $data['form_type'] ) ? sanitize_text_field( wp_unslash( $data['form_type'] ) ) : 'quick';
	$full_name   = isset( $data['full_name'] ) ? sanitize_text_field( wp_unslash( $data['full_name'] ) ) : '';
	$email       = isset( $data['email'] ) ? sanitize_email( wp_unslash( $data['email'] ) ) : '';
	$phone       = isset( $data['phone'] ) ? sanitize_text_field( wp_unslash( $data['phone'] ) ) : '';
	$company     = isset( $data['company'] ) ? sanitize_text_field( wp_unslash( $data['company'] ) ) : '';
	$entity_type = isset( $data['entity_type'] ) ? sanitize_text_field( wp_unslash( $data['entity_type'] ) ) : '';
	$division    = isset( $data['service_division'] ) ? sanitize_text_field( wp_unslash( $data['service_division'] ) ) : '';
	$message     = isset( $data['brief_message'] ) ? sanitize_textarea_field( wp_unslash( $data['brief_message'] ) ) : '';
	$consent     = ! empty( $data['privacy_consent'] );

	$errors = array();
	if ( '' === $full_name ) {
		$errors['full_name'] = __( 'Please enter your full name.', 'hakimi-law' );
	}
	if ( '' === $email || ! is_email( $email ) ) {
		$errors['email'] = __( 'Please enter a valid email address.', 'hakimi-law' );
	}
	if ( '' === $phone ) {
		$errors['phone'] = __( 'Please enter your phone or WhatsApp number.', 'hakimi-law' );
	}
	if ( '' === $division ) {
		$errors['service_division'] = __( 'Please select a service division.', 'hakimi-law' );
	}
	if ( '' === $message ) {
		$errors['brief_message'] = __( 'Please provide a brief summary of your requirement.', 'hakimi-law' );
	}
	if ( ! $consent ) {
		$errors['privacy_consent'] = __( 'You must agree to the Privacy Notice before submitting.', 'hakimi-law' );
	}

	if ( ! empty( $errors ) ) {
		return array(
			'success' => false,
			'message' => __( 'Please correct the highlighted fields below.', 'hakimi-law' ),
			'errors'  => $errors,
		);
	}

	set_transient( $key, $cnt + 1, 15 * MINUTE_IN_SECONDS );

	// Save entry in wp-admin.
	$body  = "Form Type: {$form_type}\n";
	$body .= "Full Name: {$full_name}\n";
	$body .= "Email: {$email}\n";
	$body .= "Phone / WhatsApp: {$phone}\n";
	if ( $company ) {
		$body .= "Company / Entity Name: {$company}\n";
	}
	if ( $entity_type ) {
		$body .= "Entity Type: {$entity_type}\n";
	}
	$body .= "Service Division: {$division}\n\n";
	$body .= "Message:\n{$message}\n";

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'hla_enquiry',
			'post_status'  => 'publish',
			'post_title'   => sprintf( '%s — %s (%s)', $full_name, $division, gmdate( 'Y-m-d H:i' ) ),
			'post_content' => $body,
		)
	);

	// Email to configured firm address if it is a confirmed email.
	$to = hakimi_get_setting( 'official_email' );
	if ( $to && false === stripos( $to, '[VERIFY' ) && is_email( $to ) ) {
		$subject = sprintf( '[Hakimi Law Website] New %s Enquiry: %s', ucfirst( $form_type ), $division );
		$headers = array(
			'Content-Type: text/plain; charset=UTF-8',
			'Reply-To: ' . $full_name . ' <' . $email . '>',
		);
		wp_mail( $to, $subject, $body, $headers );
	}

	// Exact confirmation message from Build Section 6.4.
	return array(
		'success' => true,
		'message' => 'Thank you for contacting Hakimi Law Associates. Your consultation request has been received; our team will respond within 24 working hours.',
		'errors'  => array(),
		'id'      => $post_id,
	);
}

/**
 * AJAX handler.
 */
function hakimi_ajax_submit_enquiry() {
	$result = hakimi_process_enquiry_submission( $_POST );
	if ( $result['success'] ) {
		wp_send_json_success( $result );
	} else {
		wp_send_json_error( $result, 422 );
	}
}
add_action( 'wp_ajax_hakimi_submit_enquiry', 'hakimi_ajax_submit_enquiry' );
add_action( 'wp_ajax_nopriv_hakimi_submit_enquiry', 'hakimi_ajax_submit_enquiry' );

/**
 * Render Accessible Enquiry Form.
 *
 * @param string $context 'quick' (Home) or 'consultation' (Book a Consultation).
 */
function hakimi_render_enquiry_form( $context = 'quick' ) {
	$is_consult   = ( 'consultation' === $context );
	$privacy_url  = home_url( '/privacy-notice/' );
	$divisions    = hakimi_get_service_dropdown_options();
	$entity_types = hakimi_get_entity_type_options();
	$preselect    = isset( $_GET['service'] ) ? sanitize_text_field( wp_unslash( $_GET['service'] ) ) : '';
	$uid          = 'hla-form-' . $context;

	// Standard POST fallback if JS is disabled.
	$post_result = null;
	if ( isset( $_POST['hla_form_submitted'] ) && sanitize_text_field( wp_unslash( $_POST['form_type'] ?? '' ) ) === $context ) {
		$post_result = hakimi_process_enquiry_submission( $_POST );
	}
	?>
	<form id="<?php echo esc_attr( $uid ); ?>" class="hla-form" method="post" action="#<?php echo esc_attr( $uid ); ?>" data-hla-form="<?php echo esc_attr( $context ); ?>" novalidate>
		<input type="hidden" name="hakimi_nonce" value="<?php echo esc_attr( wp_create_nonce( 'hakimi_enquiry_nonce' ) ); ?>" />
		<input type="hidden" name="form_type" value="<?php echo esc_attr( $context ); ?>" />
		<input type="hidden" name="hla_form_submitted" value="1" />

		<!-- Honeypot field (hidden from users, traps bots) -->
		<div class="hla-hp-field" aria-hidden="true">
			<label for="<?php echo esc_attr( $uid ); ?>-hp">Website</label>
			<input type="text" id="<?php echo esc_attr( $uid ); ?>-hp" name="hla_company_website" tabindex="-1" autocomplete="off" value="" />
		</div>

		<div class="hla-form-status" role="status" aria-live="polite">
			<?php if ( is_array( $post_result ) ) : ?>
				<div class="hla-alert <?php echo $post_result['success'] ? 'hla-alert--success' : 'hla-alert--error'; ?>">
					<?php echo esc_html( $post_result['message'] ); ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="hla-form-grid">
			<div class="hla-field">
				<label for="<?php echo esc_attr( $uid ); ?>-name">Full Name <span aria-hidden="true">*</span></label>
				<input type="text" id="<?php echo esc_attr( $uid ); ?>-name" name="full_name" required autocomplete="name" />
				<span class="hla-field-error" data-error-for="full_name"></span>
			</div>

			<div class="hla-field">
				<label for="<?php echo esc_attr( $uid ); ?>-email"><?php echo $is_consult ? 'Official Email' : 'Email'; ?> <span aria-hidden="true">*</span></label>
				<input type="email" id="<?php echo esc_attr( $uid ); ?>-email" name="email" required autocomplete="email" />
				<span class="hla-field-error" data-error-for="email"></span>
			</div>

			<div class="hla-field">
				<label for="<?php echo esc_attr( $uid ); ?>-phone">Phone / WhatsApp <span aria-hidden="true">*</span></label>
				<input type="tel" id="<?php echo esc_attr( $uid ); ?>-phone" name="phone" required autocomplete="tel" />
				<span class="hla-field-error" data-error-for="phone"></span>
			</div>

			<?php if ( $is_consult ) : ?>
				<div class="hla-field">
					<label for="<?php echo esc_attr( $uid ); ?>-company">Company / Entity Name (Optional)</label>
					<input type="text" id="<?php echo esc_attr( $uid ); ?>-company" name="company" autocomplete="organization" />
				</div>

				<div class="hla-field">
					<label for="<?php echo esc_attr( $uid ); ?>-entity">Entity Type</label>
					<select id="<?php echo esc_attr( $uid ); ?>-entity" name="entity_type">
						<option value="">Select Entity Type</option>
						<?php foreach ( $entity_types as $et ) : ?>
							<option value="<?php echo esc_attr( $et ); ?>"><?php echo esc_html( $et ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endif; ?>

			<div class="hla-field <?php echo $is_consult ? '' : 'hla-field--full'; ?>">
				<label for="<?php echo esc_attr( $uid ); ?>-division">Service Division <span aria-hidden="true">*</span></label>
				<select id="<?php echo esc_attr( $uid ); ?>-division" name="service_division" required>
					<option value="">Select Service Division</option>
					<?php foreach ( $divisions as $div ) : ?>
						<option value="<?php echo esc_attr( $div ); ?>" <?php selected( $preselect, $div ); ?>><?php echo esc_html( $div ); ?></option>
					<?php endforeach; ?>
				</select>
				<span class="hla-field-error" data-error-for="service_division"></span>
			</div>

			<div class="hla-field hla-field--full">
				<label for="<?php echo esc_attr( $uid ); ?>-message"><?php echo $is_consult ? 'Brief Summary of Requirement' : 'Brief Message'; ?> <span aria-hidden="true">*</span></label>
				<textarea id="<?php echo esc_attr( $uid ); ?>-message" name="brief_message" rows="4" required></textarea>
				<span class="hla-field-error" data-error-for="brief_message"></span>
			</div>

			<div class="hla-field hla-field--full hla-field--checkbox">
				<label class="hla-checkbox-label">
					<input type="checkbox" name="privacy_consent" value="1" required />
					<span>I agree to the processing of my enquiry in line with the <a href="<?php echo esc_url( $privacy_url ); ?>">Privacy Notice</a>. <span aria-hidden="true">*</span></span>
				</label>
				<span class="hla-field-error" data-error-for="privacy_consent"></span>
			</div>
		</div>

		<div class="hla-form-actions">
			<button type="submit" class="hla-btn hla-btn--primary">Submit Request</button>
		</div>
	</form>
	<?php
}

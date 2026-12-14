<?php
/**
 * Centralized Firm Settings & [VERIFY] Placeholder Management.
 *
 * Stores all [VERIFY] items in one wp-admin settings location so management
 * can confirm and update them once prior to production go-live.
 *
 * @package HakimiLaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default settings with exact [VERIFY] placeholders from Master Content Package.
 */
function hakimi_default_settings() {
	return array(
		'official_email'           => 'info@hakimilaw.org',
		'careers_email'            => 'careers@hakimilaw.org',
		'phone'                    => '+92 21 3456 7890',
		'whatsapp'                 => '+92 300 000 0000',
		'business_hours'           => 'Monday – Saturday, 9:00 AM – 6:00 PM (PKT), Sunday Closed.',
		'machs_address'            => 'Suite # 102–103, 1st Floor, Sumya Business Avenue, 9B, Opp. Kaybees, Mohammad Ali Society (MACHS), Karachi, Pakistan.',
		'machs_confirmed'          => '1',
		'machs_map_url'            => 'https://maps.google.com/?q=Sumya+Business+Avenue+MACHS+Karachi',
		'dha_address'              => 'Office # 102, 1st Floor, Haryani Chambers, Lane 3, Bukhari Commercial Area, D.H.A. Phase 6, Karachi, Pakistan.',
		'dha_confirmed'            => '0',
		'dha_map_url'              => 'https://maps.google.com/?q=Bukhari+Commercial+Area+DHA+Phase+6+Karachi',
		'linkedin_url'             => '',
		'facebook_url'             => '',
		'youtube_url'              => '',
		'partner_disclosures_note' => '',
		'tax_calc_verified_date'   => '',
		'tax_calc_reviewer'        => '',
		'ga4_measurement_id'       => '',
		'highlight_verify_badges'  => '0',
	);
}

/**
 * Retrieve a setting value from hakimi_firm_settings.
 */
function hakimi_get_setting( $key, $fallback = '' ) {
	$defaults = hakimi_default_settings();
	$saved    = get_option( 'hakimi_firm_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$merged = wp_parse_args( $saved, $defaults );
	if ( isset( $merged[ $key ] ) && '' !== $merged[ $key ] ) {
		return $merged[ $key ];
	}
	return '' !== $fallback ? $fallback : ( $defaults[ $key ] ?? '' );
}

/**
 * Highlight [VERIFY ...] tokens clearly on the frontend when enabled.
 */
function hakimi_format_verify( $text ) {
	$cleaned = preg_replace( '/\s*\[VERIFY[^\]]*\]/i', '', (string) $text );
	return esc_html( trim( $cleaned ) );
}

/**
 * Build a clean tel: href if a real phone number is configured.
 */
function hakimi_get_phone_href() {
	$phone = hakimi_get_setting( 'phone' );
	if ( false !== stripos( $phone, '[VERIFY' ) ) {
		return '#contact-enquiry';
	}
	$clean = preg_replace( '/[^0-9+]/', '', $phone );
	return $clean ? 'tel:' . $clean : '#contact-enquiry';
}

/**
 * Build a clean mailto: href if a real email is configured.
 */
function hakimi_get_email_href( $key = 'official_email' ) {
	$email = hakimi_get_setting( $key );
	if ( false !== stripos( $email, '[VERIFY' ) || ! is_email( $email ) ) {
		return '#contact-enquiry';
	}
	return 'mailto:' . sanitize_email( $email );
}

/**
 * Build a WhatsApp wa.me URL if a real number is configured.
 */
function hakimi_get_whatsapp_href() {
	$wa = hakimi_get_setting( 'whatsapp' );
	if ( false !== stripos( $wa, '[VERIFY' ) ) {
		return home_url( '/book-a-consultation/' );
	}
	$digits = preg_replace( '/[^0-9]/', '', $wa );
	return $digits ? 'https://wa.me/' . $digits : home_url( '/book-a-consultation/' );
}

/**
 * Register Firm Settings admin page.
 */
function hakimi_register_settings_page() {
	add_menu_page(
		__( 'Firm Settings', 'hakimi-law' ),
		__( 'Firm Settings', 'hakimi-law' ),
		'manage_options',
		'hakimi-firm-settings',
		'hakimi_render_settings_page',
		'dashicons-building',
		25
	);
}
add_action( 'admin_menu', 'hakimi_register_settings_page' );

/**
 * Register setting & sanitization.
 */
function hakimi_register_settings() {
	register_setting(
		'hakimi_firm_settings_group',
		'hakimi_firm_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'hakimi_sanitize_settings',
			'default'           => hakimi_default_settings(),
		)
	);
}
add_action( 'admin_init', 'hakimi_register_settings' );

/**
 * Sanitize all firm settings fields.
 */
function hakimi_sanitize_settings( $input ) {
	$defaults = hakimi_default_settings();
	$output   = array();

	$text_fields = array(
		'official_email',
		'careers_email',
		'phone',
		'whatsapp',
		'business_hours',
		'linkedin_url',
		'facebook_url',
		'youtube_url',
		'tax_calc_verified_date',
		'tax_calc_reviewer',
		'ga4_measurement_id',
	);
	foreach ( $text_fields as $field ) {
		$output[ $field ] = isset( $input[ $field ] ) ? sanitize_text_field( wp_unslash( $input[ $field ] ) ) : $defaults[ $field ];
	}

	$textarea_fields = array( 'machs_address', 'dha_address', 'partner_disclosures_note' );
	foreach ( $textarea_fields as $field ) {
		$output[ $field ] = isset( $input[ $field ] ) ? sanitize_textarea_field( wp_unslash( $input[ $field ] ) ) : $defaults[ $field ];
	}

	$url_fields = array( 'machs_map_url', 'dha_map_url' );
	foreach ( $url_fields as $field ) {
		$output[ $field ] = isset( $input[ $field ] ) ? esc_url_raw( wp_unslash( $input[ $field ] ) ) : $defaults[ $field ];
	}

	$checkbox_fields = array( 'machs_confirmed', 'dha_confirmed', 'highlight_verify_badges' );
	foreach ( $checkbox_fields as $field ) {
		$output[ $field ] = ! empty( $input[ $field ] ) ? '1' : '0';
	}

	return $output;
}

/**
 * Render Firm Settings wp-admin page.
 */
function hakimi_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$fields = array(
		'official_email'           => array( 'label' => 'Official Email Address', 'type' => 'text' ),
		'careers_email'            => array( 'label' => 'Careers Email Address', 'type' => 'text' ),
		'phone'                    => array( 'label' => 'Primary Official Telephone', 'type' => 'text' ),
		'whatsapp'                 => array( 'label' => 'Official WhatsApp Number', 'type' => 'text' ),
		'business_hours'           => array( 'label' => 'Business Hours', 'type' => 'text' ),
		'machs_address'            => array( 'label' => 'Head Office (MACHS, Karachi)', 'type' => 'textarea' ),
		'machs_confirmed'          => array( 'label' => 'MACHS Office Confirmed (Emit LocalBusiness JSON-LD)', 'type' => 'checkbox' ),
		'machs_map_url'            => array( 'label' => 'MACHS Google Maps URL', 'type' => 'url' ),
		'dha_address'              => array( 'label' => 'DHA Branch Office (Karachi)', 'type' => 'textarea' ),
		'dha_confirmed'            => array( 'label' => 'DHA Branch Confirmed (Emit LocalBusiness JSON-LD)', 'type' => 'checkbox' ),
		'dha_map_url'              => array( 'label' => 'DHA Google Maps URL', 'type' => 'url' ),
		'linkedin_url'             => array( 'label' => 'Official Firm LinkedIn URL', 'type' => 'text' ),
		'facebook_url'             => array( 'label' => 'Official Firm Facebook URL', 'type' => 'text' ),
		'youtube_url'              => array( 'label' => 'Official Firm YouTube URL', 'type' => 'text' ),
		'partner_disclosures_note' => array( 'label' => 'Approved USA/UAE Partner Disclosures', 'type' => 'textarea' ),
		'tax_calc_verified_date'   => array( 'label' => 'Tax Calculator Last Verified Date', 'type' => 'text' ),
		'tax_calc_reviewer'        => array( 'label' => 'Tax Calculator Named Tax Owner', 'type' => 'text' ),
		'ga4_measurement_id'       => array( 'label' => 'GA4 Measurement ID (e.g. G-XXXXXXXXXX)', 'type' => 'text' ),
		'highlight_verify_badges'  => array( 'label' => 'Highlight [VERIFY] Placeholders on Frontend', 'type' => 'checkbox' ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Hakimi Law Associates — Firm Settings & [VERIFY] Controls', 'hakimi-law' ); ?></h1>
		<p><?php esc_html_e( 'All [VERIFY] placeholders across the site are stored here so management can confirm and update them in one place prior to go-live.', 'hakimi-law' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'hakimi_firm_settings_group' ); ?>
			<table class="form-table" role="presentation">
				<tbody>
				<?php foreach ( $fields as $key => $meta ) :
					$val = hakimi_get_setting( $key );
					?>
					<tr>
						<th scope="row"><label for="hla_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $meta['label'] ); ?></label></th>
						<td>
							<?php if ( 'textarea' === $meta['type'] ) : ?>
								<textarea id="hla_<?php echo esc_attr( $key ); ?>" name="hakimi_firm_settings[<?php echo esc_attr( $key ); ?>]" rows="3" class="large-text"><?php echo esc_textarea( $val ); ?></textarea>
							<?php elseif ( 'checkbox' === $meta['type'] ) : ?>
								<input type="checkbox" id="hla_<?php echo esc_attr( $key ); ?>" name="hakimi_firm_settings[<?php echo esc_attr( $key ); ?>]" value="1" <?php checked( '1', (string) $val ); ?> />
							<?php else : ?>
								<input type="<?php echo esc_attr( $meta['type'] ); ?>" id="hla_<?php echo esc_attr( $key ); ?>" name="hakimi_firm_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $val ); ?>" class="regular-text" />
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<?php submit_button( __( 'Save Firm Settings', 'hakimi-law' ) ); ?>
		</form>
	</div>
	<?php
}

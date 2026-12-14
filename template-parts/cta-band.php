<?php
/**
 * Reusable CTA Band Template Part.
 *
 * Displays [Book a Consultation] and [Chat on WhatsApp].
 *
 * @package HakimiLaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$heading = $args['heading'] ?? 'Ready to Discuss Your Requirements?';
$service = $args['service'] ?? '';
$consult_url = home_url( '/book-a-consultation/' );
if ( $service ) {
	$consult_url = add_query_arg( 'service', rawurlencode( $service ), $consult_url );
}
?>
<section class="hla-section hla-section--navy hla-cta-band">
	<div class="hla-container hla-cta-band__inner">
		<div class="hla-cta-band__copy">
			<span class="hla-eyebrow hla-eyebrow--light">Take the Next Step</span>
			<h2><?php echo esc_html( $heading ); ?></h2>
			<p>Share your requirements with our Karachi-based advisory team for a structured, confidential consultation.</p>
		</div>
		<div class="hla-cta-band__actions">
			<a href="<?php echo esc_url( $consult_url ); ?>" class="hla-btn hla-btn--primary">Book a Consultation</a>
			<a href="<?php echo esc_url( hakimi_get_whatsapp_href() ); ?>" target="_blank" rel="noopener noreferrer" class="hla-btn hla-btn--green" data-ga-event="whatsapp_click">
				<?php echo hakimi_icon( 'message-circle', '', 18 ); ?>
				Chat on WhatsApp
			</a>
		</div>
	</div>
</section>

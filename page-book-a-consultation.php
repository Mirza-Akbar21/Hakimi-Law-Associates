<?php
/**
 * Template Name: Book a Consultation
 *
 * @package HakimiLaw
 */

get_header();

get_template_part(
	'template-parts/inner-hero',
	null,
	array(
		'title'    => 'Schedule a Consultation',
		'eyebrow'  => 'Book a Consultation',
		'subtitle' => 'Share your requirements below and a relevant practice lead will respond within 24 working hours.',
	)
);
?>

<section class="hla-section">
	<div class="hla-container">
		<div class="hla-grid-12">
			<div style="grid-column: span 7;">
				<?php hakimi_render_enquiry_form( 'consultation' ); ?>
			</div>

			<div style="grid-column: span 5;">
				<div class="hla-card" style="background: var(--hla-ivory);">
					<span class="hla-eyebrow">Verified Contact</span>
					<h3>Karachi Practice Desk</h3>
					<p>
						<strong>Official Email:</strong><br>
						<?php echo hakimi_format_verify( hakimi_get_setting( 'official_email' ) ); ?>
					</p>
					<p>
						<strong>Telephone &amp; WhatsApp:</strong><br>
						<?php echo hakimi_format_verify( hakimi_get_setting( 'phone' ) ); ?>
					</p>
					<p>
						<strong>Hours:</strong><br>
						<?php echo esc_html( hakimi_get_setting( 'business_hours' ) ); ?>
					</p>
					<hr style="border:0; border-top:1px solid var(--hla-hairline); margin: 20px 0;">
					<p>
						<strong>Head Office (MACHS, Karachi):</strong><br>
						<?php echo hakimi_format_verify( hakimi_get_setting( 'machs_address' ) ); ?><br>
						<a href="<?php echo esc_url( hakimi_get_setting( 'machs_map_url' ) ); ?>" target="_blank" rel="noopener noreferrer" class="hla-link-arrow" style="margin-top:6px;">
							View Map <?php echo hakimi_icon( 'external-link', '', 14 ); ?>
						</a>
					</p>
					<p>
						<strong>DHA Branch Office (Karachi):</strong><br>
						<?php echo hakimi_format_verify( hakimi_get_setting( 'dha_address' ) ); ?><br>
						<a href="<?php echo esc_url( hakimi_get_setting( 'dha_map_url' ) ); ?>" target="_blank" rel="noopener noreferrer" class="hla-link-arrow" style="margin-top:6px;">
							View Map <?php echo hakimi_icon( 'external-link', '', 14 ); ?>
						</a>
					</p>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();

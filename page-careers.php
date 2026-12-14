<?php
/**
 * Template Name: Careers
 *
 * @package HakimiLaw
 */

get_header();

get_template_part(
	'template-parts/inner-hero',
	null,
	array(
		'title'    => 'Build Your Career in Integrated Tax, Advisory & Corporate Practice',
		'eyebrow'  => 'Careers at Hakimi Law Associates',
		'subtitle' => 'At Hakimi Law Associates, we welcome motivated professionals seeking hands-on exposure across Pakistan taxation, SECP corporate compliance, internal audit, accounting, and management consulting.',
	)
);

$hr_service = get_page_by_path( 'hr-payroll-outsourcing-services', OBJECT, 'hla_service' );
$hr_url     = $hr_service ? get_permalink( $hr_service ) : home_url( '/services/' );
?>

<section class="hla-section">
	<div class="hla-container">
		<div class="hla-section__head">
			<span class="hla-eyebrow">Career Tracks</span>
			<h2>Opportunities for Experienced Professionals &amp; Trainees</h2>
		</div>

		<div class="hla-split" style="align-items: stretch;">
			<article class="hla-card">
				<div class="hla-card__icon"><?php echo hakimi_icon( 'hr-payroll', '', 22 ); ?></div>
				<h3 class="hla-card__title">1. Experienced Professionals</h3>
				<p class="hla-card__desc">CA, ACCA, ACMA, MBA Finance, LLB/Advocates with FBR/SECP/audit experience.</p>
			</article>

			<article class="hla-card">
				<div class="hla-card__icon"><?php echo hakimi_icon( 'professional', '', 22 ); ?></div>
				<h3 class="hla-card__title">2. Trainees &amp; Associates</h3>
				<p class="hla-card__desc">Fresh graduates and students seeking structured mentorship.</p>
			</article>
		</div>

		<div class="hla-note-panel" style="margin-top: 40px;">
			<span class="hla-eyebrow">How to Apply</span>
			<h3>Submit Your Curriculum Vitae</h3>
			<p>
				Email your CV to <?php echo hakimi_format_verify( hakimi_get_setting( 'careers_email' ) ); ?> with subject <strong>‘Application – [Role / Practice Area]’</strong>.
			</p>
			<p style="margin-top:1rem;">
				Looking to recruit finance or corporate talent for your organisation? Explore our
				<a href="<?php echo esc_url( $hr_url ); ?>" class="hla-link-arrow">
					HR, Payroll &amp; Outsourcing Services <?php echo hakimi_icon( 'arrow-right', '', 15 ); ?>
				</a>
			</p>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta-band' );
get_footer();

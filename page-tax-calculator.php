<?php
/**
 * Template Name: Tax Calculator
 *
 * @package HakimiLaw
 */

get_header();

get_template_part(
	'template-parts/inner-hero',
	null,
	array(
		'title'       => 'Pakistan Salary & Business Income Tax Calculator (Tax Years 2023–24 to 2026–27)',
		'eyebrow'     => 'Interactive Tax Tool',
		'parent_link' => array(
			'label' => 'Insights & Knowledge',
			'url'   => home_url( '/insights-knowledge/' ),
		),
	)
);
?>

<section class="hla-section">
	<div class="hla-container">
		<?php get_template_part( 'template-parts/tax-calculator-slot' ); ?>

		<div class="hla-note-panel" style="margin-top: 28px;">
			<span class="hla-eyebrow">Mandatory Disclaimer</span>
			<p>
				Calculations follow published FBR income tax slabs for the selected tax year and income category. Figures are estimates for general reference only and do not account for individual tax credits, rebates, exemptions, or surcharges. For personalized tax planning or return filing, please Book a Consultation.
			</p>
		</div>
	</div>
</section>

<?php
get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'heading' => 'Need Personalized Tax Planning or Return Filing?',
		'service' => 'Taxation & Regulatory Compliance',
	)
);
get_footer();

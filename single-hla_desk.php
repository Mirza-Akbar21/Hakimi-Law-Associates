<?php
/**
 * Single International Desk Template (5 Pages: Pakistan, USA, UAE, Coordination, Disclosures).
 *
 * @package HakimiLaw
 */

get_header();

while ( have_posts() ) :
	the_post();
	$id             = get_the_ID();
	$desk_type      = get_post_meta( $id, '_hla_desk_type', true ) ?: 'standard';
	$services       = get_post_meta( $id, '_hla_desk_services', true );
	$delivery_party = get_post_meta( $id, '_hla_desk_delivery_party', true );
	$exclusions     = get_post_meta( $id, '_hla_desk_exclusions', true );
	$steps_raw      = get_post_meta( $id, '_hla_desk_steps', true );
	$steps          = $steps_raw ? array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n|->/', $steps_raw ) ) ) : array();

	get_template_part(
		'template-parts/inner-hero',
		null,
		array(
			'title'       => get_the_title(),
			'eyebrow'     => 'International Services',
			'parent_link' => array(
				'label' => 'International Services',
				'url'   => home_url( '/international-services/' ),
			),
		)
	);
	?>

	<?php if ( 'disclosures' === $desk_type ) : ?>
		<section class="hla-section">
			<div class="hla-container hla-prose">
				<span class="hla-eyebrow">Regulatory Governance</span>
				<h2>Disclosure Statement</h2>
				<div class="hla-note-panel">
					<p>
						Hakimi Law Associates is a Pakistan-based professional services firm. Services requiring overseas licences, US CPA/EA credentials, UAE FTA tax-agent status, or reserved legal/statutory audit authorisations are delivered strictly through named, appropriately qualified local partners or authorised practitioners.
						<?php echo hakimi_format_verify( hakimi_get_setting( 'partner_disclosures_note' ) ); ?>
					</p>
				</div>
				<?php if ( get_the_content() ) : ?>
					<div style="margin-top: 2rem;">
						<?php the_content(); ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php elseif ( 'coordination' === $desk_type ) : ?>
		<section class="hla-section">
			<div class="hla-container">
				<div class="hla-section__head">
					<span class="hla-eyebrow">Cross-Border Model</span>
					<h2>How It Works</h2>
				</div>
				<?php if ( $steps ) : ?>
					<div class="hla-timeline">
						<div class="hla-timeline__line" aria-hidden="true"><div class="hla-timeline__progress"></div></div>
						<?php foreach ( $steps as $idx => $step ) : ?>
							<article class="hla-timeline__step">
								<span class="hla-timeline__badge"><?php echo esc_html( $idx + 1 ); ?></span>
								<p><?php echo esc_html( preg_replace( '/^\d+\.\s*/', '', $step ) ); ?></p>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php else : ?>
		<section class="hla-section">
			<div class="hla-container">
				<div class="hla-services-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
					<?php if ( $services ) : ?>
						<article class="hla-card">
							<div class="hla-card__icon"><?php echo hakimi_icon( 'international', '', 22 ); ?></div>
							<h2 class="hla-card__title">Services Offered</h2>
							<p><?php echo esc_html( $services ); ?></p>
						</article>
					<?php endif; ?>

					<?php if ( $delivery_party ) : ?>
						<article class="hla-card">
							<div class="hla-card__icon"><?php echo hakimi_icon( 'hr-payroll', '', 22 ); ?></div>
							<h2 class="hla-card__title">Responsible Delivery Party</h2>
							<p><?php echo esc_html( $delivery_party ); ?></p>
						</article>
					<?php endif; ?>
				</div>

				<?php if ( $exclusions ) : ?>
					<div class="hla-note-panel" style="margin-top: 32px;">
						<span class="hla-eyebrow">Exclusions</span>
						<h3>Scope Boundaries</h3>
						<p><?php echo esc_html( $exclusions ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
	get_template_part(
		'template-parts/cta-band',
		null,
		array(
			'heading' => 'Discuss ' . get_the_title(),
			'service' => 'International Business Services',
		)
	);
endwhile;

get_footer();

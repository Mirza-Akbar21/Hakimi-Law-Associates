<?php
/**
 * Template Name: Our Team
 *
 * Four clearly separated tiers; hides empty tiers and empty fields on the live site.
 *
 * @package HakimiLaw
 */

get_header();

get_template_part(
	'template-parts/inner-hero',
	null,
	array(
		'title'    => 'Our Team',
		'eyebrow'  => 'Accountable Professionals',
		'subtitle' => 'Our strength lies in uniting deep Pakistani tax and legal practice with senior chartered accountancy, internal-controls, and corporate-management leadership. Explore our professionals by tier.',
	)
);

$tiers = array(
	'leadership-partners'        => 'Tier 1 — Leadership & Partners',
	'senior-associates'          => 'Tier 2 — Senior Associates',
	'professional-associates'    => 'Tier 3 — Professional Associates',
	'external-specialists'       => 'Tier 4 — Approved External Specialists & International Partners',
);

$tier_idx = 0;
foreach ( $tiers as $slug => $label ) :
	$q = new WP_Query(
		array(
			'post_type'      => 'hla_team',
			'posts_per_page' => -1,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
			'tax_query'      => array(
				array(
					'taxonomy' => 'hla_team_tier',
					'field'    => 'slug',
					'terms'    => $slug,
				),
			),
		)
	);

	// Hide empty tiers on the live site.
	if ( ! $q->have_posts() ) {
		continue;
	}
	++$tier_idx;
	$bg_class = 0 === $tier_idx % 2 ? 'hla-section--ivory' : '';
	?>
	<section class="hla-section <?php echo esc_attr( $bg_class ); ?>">
		<div class="hla-container">
			<div class="hla-section__head">
				<span class="hla-eyebrow">Team Tier</span>
				<h2><?php echo esc_html( $label ); ?></h2>
			</div>

			<div class="hla-services-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));" data-hla-stagger>
				<?php
				while ( $q->have_posts() ) :
					$q->the_post();
					$mid      = get_the_ID();
					$desig    = get_post_meta( $mid, '_hla_designation', true );
					$qual     = get_post_meta( $mid, '_hla_qualifications', true );
					$linkedin = get_post_meta( $mid, '_hla_linkedin', true );
					$name     = get_the_title();
					$parts    = preg_split( '/\s+/', trim( wp_strip_all_tags( $name ) ) );
					$initial  = '';
					foreach ( array_slice( $parts, 0, 2 ) as $part ) {
						$initial .= strtoupper( mb_substr( $part, 0, 1 ) );
					}
					?>
					<article class="hla-team-card hla-team-card--light">
						<div class="hla-avatar" aria-hidden="true">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'thumbnail', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
							<?php else : ?>
								<?php echo esc_html( $initial ?: 'HL' ); ?>
							<?php endif; ?>
						</div>
						<h3 style="margin-bottom:0.35rem;"><?php echo esc_html( $name ); ?></h3>
						<?php if ( $desig ) : ?>
							<p class="hla-team-card__role" style="color:var(--hla-body);"><?php echo hakimi_format_verify( $desig ); ?></p>
						<?php endif; ?>
						<?php if ( $qual ) : ?>
							<p style="font-size:0.88rem; color:var(--hla-green-text); font-weight:500;"><?php echo esc_html( $qual ); ?></p>
						<?php endif; ?>
						<div style="display:flex; flex-wrap:wrap; gap:14px; align-items:center; margin-top:1rem;">
							<a href="<?php the_permalink(); ?>" class="hla-card__link">
								View Profile <?php echo hakimi_icon( 'arrow-right', '', 15 ); ?>
							</a>
							<?php if ( $linkedin && false === stripos( $linkedin, '[VERIFY' ) && filter_var( $linkedin, FILTER_VALIDATE_URL ) ) : ?>
								<a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn profile of <?php echo esc_attr( $name ); ?>">
									<?php echo hakimi_icon( 'linkedin', '', 16 ); ?>
								</a>
							<?php endif; ?>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
	<?php
endforeach;

get_template_part( 'template-parts/cta-band' );
get_footer();

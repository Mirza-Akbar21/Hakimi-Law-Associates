<?php
/**
 * Single Team Member Profile Template.
 *
 * Hides empty fields on the live site.
 *
 * @package HakimiLaw
 */

get_header();

while ( have_posts() ) :
	the_post();
	$id        = get_the_ID();
	$name      = get_the_title();
	$desig     = get_post_meta( $id, '_hla_designation', true );
	$qual      = get_post_meta( $id, '_hla_qualifications', true );
	$exp       = get_post_meta( $id, '_hla_experience', true );
	$resp_raw  = get_post_meta( $id, '_hla_responsibilities', true );
	$linkedin  = get_post_meta( $id, '_hla_linkedin', true );
	$bio       = get_the_content();

	$resp_list = $resp_raw ? array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $resp_raw ) ) ) : array();
	$parts     = preg_split( '/\s+/', trim( wp_strip_all_tags( $name ) ) );
	$initial   = '';
	foreach ( array_slice( $parts, 0, 2 ) as $part ) {
		$initial .= strtoupper( mb_substr( $part, 0, 1 ) );
	}

	get_template_part(
		'template-parts/inner-hero',
		null,
		array(
			'title'       => $name,
			'eyebrow'     => 'Team Profile',
			'subtitle'    => $desig ? wp_strip_all_tags( $desig ) : '',
			'parent_link' => array(
				'label' => 'Our Team',
				'url'   => home_url( '/our-team/' ),
			),
		)
	);
	?>

	<section class="hla-section">
		<div class="hla-container">
			<div class="hla-grid-12">
				<div style="grid-column: span 4;">
					<div class="hla-card">
						<div class="hla-avatar" style="width:96px; height:96px; font-size:2rem;" aria-hidden="true">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
							<?php else : ?>
								<?php echo esc_html( $initial ?: 'HL' ); ?>
							<?php endif; ?>
						</div>
						<h2 style="font-size:1.75rem; margin-bottom:0.35rem;"><?php echo esc_html( $name ); ?></h2>
						<?php if ( $desig ) : ?>
							<p style="margin-bottom:0.75rem;"><?php echo hakimi_format_verify( $desig ); ?></p>
						<?php endif; ?>
						<?php if ( $qual ) : ?>
							<p style="font-size:0.9rem; color:var(--hla-green-text); font-weight:500;"><strong>Qualifications:</strong> <?php echo esc_html( $qual ); ?></p>
						<?php endif; ?>

						<?php if ( $linkedin ) : ?>
							<p style="margin-top:0.5rem;">
								<?php if ( false === stripos( $linkedin, '[VERIFY' ) && filter_var( $linkedin, FILTER_VALIDATE_URL ) ) : ?>
									<a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer" class="hla-link-arrow">
										<?php echo hakimi_icon( 'linkedin', '', 16 ); ?> LinkedIn Profile
									</a>
								<?php else : ?>
									<?php echo hakimi_format_verify( $linkedin ); ?>
								<?php endif; ?>
							</p>
						<?php endif; ?>

						<div style="margin-top:1.25rem;">
							<a href="<?php echo esc_url( home_url( '/book-a-consultation/' ) ); ?>" class="hla-btn hla-btn--primary hla-btn--full">
								Book a Consultation
							</a>
						</div>
					</div>
				</div>

				<div style="grid-column: span 8;" class="hla-prose">
					<?php if ( trim( wp_strip_all_tags( $bio ) ) ) : ?>
						<h2>Biography</h2>
						<?php the_content(); ?>
					<?php endif; ?>

					<?php if ( $exp ) : ?>
						<h2>Experience Summary</h2>
						<p><?php echo esc_html( $exp ); ?></p>
					<?php endif; ?>

					<?php if ( $resp_list ) : ?>
						<h2>Areas of Responsibility</h2>
						<ul class="hla-checklist" style="margin-top:1rem;">
							<?php foreach ( $resp_list as $item ) : ?>
								<li>
									<?php echo hakimi_icon( 'check', '', 18 ); ?>
									<span><?php echo esc_html( $item ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<?php
	get_template_part( 'template-parts/cta-band' );
endwhile;

get_footer();

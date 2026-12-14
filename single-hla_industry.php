<?php
/**
 * Single Industry Sector Template (1 Template, 7 Pages).
 *
 * @package HakimiLaw
 */

get_header();

while ( have_posts() ) :
	the_post();
	$id       = get_the_ID();
	$icon     = get_post_meta( $id, '_hla_icon', true ) ?: 'manufacturing';
	$overview = get_post_meta( $id, '_hla_sector_overview', true );
	$issues   = get_post_meta( $id, '_hla_business_issues', true );
	$rel_raw  = get_post_meta( $id, '_hla_relevant_services', true );

	$issue_list = $issues ? array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n|,/', $issues ) ) ) : array();
	$rel_list   = array();
	if ( $rel_raw ) {
		foreach ( preg_split( '/\r\n|\r|\n/', trim( $rel_raw ) ) as $line ) {
			$parts = explode( '|', $line, 2 );
			if ( 2 === count( $parts ) ) {
				$rel_list[] = array( 'slug' => trim( $parts[0] ), 'label' => trim( $parts[1] ) );
			}
		}
	}

	get_template_part(
		'template-parts/inner-hero',
		null,
		array(
			'title'       => get_the_title(),
			'eyebrow'     => 'Industry Sector',
			'subtitle'    => $overview,
			'parent_link' => array(
				'label' => 'Industries',
				'url'   => home_url( '/industries/' ),
			),
		)
	);
	?>

	<!-- Sector Overview (Two Columns with Image) -->
	<section class="hla-section" data-hla-split>
		<div class="hla-container">
			<div class="hla-split">
				<div data-hla-split-text>
					<span class="hla-eyebrow">Sector Overview</span>
					<h2>Operational &amp; Regulatory Reality</h2>
					<p><?php echo esc_html( $overview ); ?></p>
					<a href="<?php echo esc_url( home_url( '/book-a-consultation/' ) ); ?>" class="hla-btn hla-btn--primary">
						Book a Sector Consultation
					</a>
				</div>
				<div class="hla-media-wrap">
					<img src="<?php echo esc_url( HAKIMI_THEME_URI . '/assets/images/sectors-corporate-meeting.webp' ); ?>"
					     alt="<?php echo esc_attr( get_the_title() ); ?>"
					     width="1248"
					     height="832"
					     loading="lazy" />
				</div>
			</div>
		</div>
	</section>

	<!-- Common Business Issues (Icon Cards) -->
	<?php if ( $issue_list ) : ?>
		<section class="hla-section hla-section--ivory">
			<div class="hla-container">
				<div class="hla-section__head">
					<span class="hla-eyebrow">Key Challenges</span>
					<h2>Common Business Issues</h2>
				</div>
				<div class="hla-services-grid" style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));" data-hla-stagger>
					<?php foreach ( $issue_list as $issue ) : ?>
						<article class="hla-card">
							<div class="hla-card__icon"><?php echo hakimi_icon( $icon, '', 20 ); ?></div>
							<p style="font-weight:500; color:var(--hla-navy); margin:0;"><?php echo esc_html( $issue ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- Relevant Hakimi Services (Linked Cards) -->
	<?php if ( $rel_list ) : ?>
		<section class="hla-section">
			<div class="hla-container">
				<div class="hla-section__head">
					<span class="hla-eyebrow">Integrated Support</span>
					<h2>Relevant Hakimi Services</h2>
				</div>
				<div class="hla-services-grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));" data-hla-stagger>
					<?php foreach ( $rel_list as $rel ) :
						$svc_post = get_page_by_path( $rel['slug'], OBJECT, 'hla_service' );
						$svc_url  = $svc_post ? get_permalink( $svc_post ) : home_url( '/services/' );
						$svc_icon = $svc_post ? ( get_post_meta( $svc_post->ID, '_hla_icon', true ) ?: 'taxation' ) : 'taxation';
						?>
						<article class="hla-card">
							<div class="hla-card__icon"><?php echo hakimi_icon( $svc_icon, '', 22 ); ?></div>
							<h3 class="hla-card__title" style="font-size:1.25rem;"><?php echo esc_html( $rel['label'] ); ?></h3>
							<a href="<?php echo esc_url( $svc_url ); ?>" class="hla-card__link">
								Explore Service <?php echo hakimi_icon( 'arrow-right', '', 16 ); ?>
							</a>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	get_template_part(
		'template-parts/cta-band',
		null,
		array(
			'heading' => 'Book a Sector Consultation for ' . get_the_title(),
		)
	);
endwhile;

get_footer();

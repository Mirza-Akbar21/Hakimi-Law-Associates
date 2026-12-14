<?php
/**
 * Single Service Division Template (1 Template, 8 Pages).
 *
 * Omits any block that has no content.
 *
 * @package HakimiLaw
 */

get_header();

while ( have_posts() ) :
	the_post();
	$id             = get_the_ID();
	$icon           = get_post_meta( $id, '_hla_icon', true ) ?: 'taxation';
	$short_desc     = get_post_meta( $id, '_hla_short_desc', true );
	$who_for        = get_post_meta( $id, '_hla_who_for', true );
	$included_raw   = get_post_meta( $id, '_hla_services_included', true );
	$exclusions     = get_post_meta( $id, '_hla_exclusions', true );
	$how_raw        = get_post_meta( $id, '_hla_how_it_works', true );
	$deliverables   = get_post_meta( $id, '_hla_deliverables', true );
	$timelines      = get_post_meta( $id, '_hla_timelines', true );
	$delivery_party = get_post_meta( $id, '_hla_delivery_party', true );
	$docs_raw       = get_post_meta( $id, '_hla_documents', true );
	$faqs_raw       = get_post_meta( $id, '_hla_faqs', true );

	$included = $included_raw ? array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $included_raw ) ) ) : array();
	$steps    = $how_raw ? array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n|->/', $how_raw ) ) ) : array();
	$docs     = $docs_raw ? array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $docs_raw ) ) ) : array();

	$faqs = array();
	if ( $faqs_raw ) {
		foreach ( preg_split( '/\r\n|\r|\n/', trim( $faqs_raw ) ) as $line ) {
			$parts = explode( '|', $line, 2 );
			if ( 2 === count( $parts ) ) {
				$faqs[] = array( 'q' => trim( $parts[0] ), 'a' => trim( $parts[1] ) );
			}
		}
	}

	get_template_part(
		'template-parts/inner-hero',
		null,
		array(
			'title'       => get_the_title(),
			'eyebrow'     => 'Service Division',
			'subtitle'    => $short_desc,
			'parent_link' => array(
				'label' => 'Services',
				'url'   => home_url( '/services/' ),
			),
		)
	);
	?>

	<!-- Sticky In-Page Nav -->
	<nav class="hla-sticky-subnav" aria-label="Service Sections">
		<div class="hla-container hla-sticky-subnav__list">
			<?php if ( $who_for ) : ?><a href="#who-for">Who It Is For</a><?php endif; ?>
			<?php if ( $included ) : ?><a href="#included">Services Included</a><?php endif; ?>
			<?php if ( $exclusions ) : ?><a href="#exclusions">Scope Exclusions</a><?php endif; ?>
			<?php if ( $steps ) : ?><a href="#how-it-works">How It Works</a><?php endif; ?>
			<?php if ( $deliverables || $timelines ) : ?><a href="#deliverables">Deliverables &amp; Timelines</a><?php endif; ?>
			<?php if ( $delivery_party ) : ?><a href="#delivery-party">Delivery Party</a><?php endif; ?>
			<?php if ( $docs ) : ?><a href="#documents">Documents Required</a><?php endif; ?>
			<?php if ( $faqs ) : ?><a href="#faqs">FAQs</a><?php endif; ?>
		</div>
	</nav>

	<?php if ( $who_for ) : ?>
		<section id="who-for" class="hla-section" data-hla-split>
			<div class="hla-container">
				<div class="hla-split">
					<div data-hla-split-text>
						<span class="hla-eyebrow">Overview &amp; Who This Service Is For</span>
						<h2>Built Around Your Regulatory &amp; Commercial Scope</h2>
						<p><?php echo esc_html( $who_for ); ?></p>
					</div>
					<div class="hla-media-wrap">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
						<?php else : ?>
							<img src="<?php echo esc_url( HAKIMI_THEME_URI . '/assets/images/services-advisory-desk.webp' ); ?>"
							     alt="<?php echo esc_attr( get_the_title() ); ?>"
							     width="1248"
							     height="832"
							     loading="lazy" />
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $included ) : ?>
		<section id="included" class="hla-section hla-section--ivory">
			<div class="hla-container">
				<div class="hla-section__head">
					<span class="hla-eyebrow">Scope of Work</span>
					<h2>Services Included</h2>
				</div>
				<ul class="hla-checklist">
					<?php foreach ( $included as $item ) : ?>
						<li>
							<?php echo hakimi_icon( 'check', '', 20 ); ?>
							<span><?php echo esc_html( $item ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $exclusions ) : ?>
		<section id="exclusions" class="hla-section" style="padding-top: 48px; padding-bottom: 48px;">
			<div class="hla-container">
				<div class="hla-note-panel">
					<span class="hla-eyebrow">Scope Exclusions</span>
					<h3>Professional &amp; Regulatory Boundaries</h3>
					<p><?php echo esc_html( $exclusions ); ?></p>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $steps ) : ?>
		<section id="how-it-works" class="hla-section hla-section--ivory">
			<div class="hla-container">
				<div class="hla-section__head">
					<span class="hla-eyebrow">Process</span>
					<h2>How the Engagement Works</h2>
				</div>
				<div class="hla-timeline">
					<div class="hla-timeline__line" aria-hidden="true"><div class="hla-timeline__progress"></div></div>
					<?php foreach ( $steps as $idx => $step ) : ?>
						<article class="hla-timeline__step">
							<span class="hla-timeline__badge"><?php echo esc_html( $idx + 1 ); ?></span>
							<p><?php echo esc_html( preg_replace( '/^\d+\.\s*/', '', $step ) ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $deliverables || $timelines ) : ?>
		<section id="deliverables" class="hla-section">
			<div class="hla-container">
				<div class="hla-section__head">
					<span class="hla-eyebrow">Outputs &amp; Timing</span>
					<h2>Deliverables &amp; Indicative Timelines</h2>
				</div>
				<div class="hla-split" style="align-items: stretch;">
					<?php if ( $deliverables ) : ?>
						<article class="hla-card">
							<div class="hla-card__icon"><?php echo hakimi_icon( $icon, '', 22 ); ?></div>
							<h3 class="hla-card__title">Deliverables</h3>
							<p><?php echo esc_html( $deliverables ); ?></p>
						</article>
					<?php endif; ?>
					<?php if ( $timelines ) : ?>
						<article class="hla-card">
							<div class="hla-card__icon"><?php echo hakimi_icon( 'clock', '', 22 ); ?></div>
							<h3 class="hla-card__title">Indicative Timelines</h3>
							<p><?php echo esc_html( $timelines ); ?></p>
						</article>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $delivery_party ) : ?>
		<section id="delivery-party" class="hla-section hla-section--ivory" style="padding-top: 48px; padding-bottom: 48px;">
			<div class="hla-container">
				<span class="hla-eyebrow">Accountable Execution</span>
				<h2>Who Provides This Service — Delivery Party</h2>
				<p class="hla-prose"><?php echo esc_html( $delivery_party ); ?></p>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $docs ) :
		// Detect if lines follow "Entity Type: item1, item2" format for tabs.
		$grouped_docs = array();
		foreach ( $docs as $line ) {
			if ( preg_match( '/^([^:]{3,45}):\s*(.+)$/', $line, $m ) ) {
				$grouped_docs[] = array( 'label' => trim( $m[1] ), 'items' => trim( $m[2] ) );
			}
		}
		?>
		<section id="documents" class="hla-section">
			<div class="hla-container">
				<div class="hla-section__head">
					<span class="hla-eyebrow">Checklist</span>
					<h2>Verified Documents Normally Required</h2>
				</div>

				<?php if ( count( $grouped_docs ) >= 2 && count( $grouped_docs ) === count( $docs ) ) : ?>
					<div data-hla-tabs>
						<div class="hla-tabs__nav" role="tablist" aria-label="Documents by Entity Type">
							<?php foreach ( $grouped_docs as $i => $grp ) : ?>
								<button type="button"
								        class="hla-tab-btn"
								        role="tab"
								        id="tab-btn-<?php echo esc_attr( $i ); ?>"
								        aria-controls="tab-panel-<?php echo esc_attr( $i ); ?>"
								        aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>">
									<?php echo esc_html( $grp['label'] ); ?>
								</button>
							<?php endforeach; ?>
						</div>
						<?php foreach ( $grouped_docs as $i => $grp ) : ?>
							<div id="tab-panel-<?php echo esc_attr( $i ); ?>"
							     class="hla-tab-panel <?php echo 0 === $i ? 'is-active' : ''; ?>"
							     role="tabpanel"
							     aria-labelledby="tab-btn-<?php echo esc_attr( $i ); ?>">
								<p><?php echo esc_html( $grp['items'] ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<ul class="hla-checklist">
						<?php foreach ( $docs as $doc ) : ?>
							<li>
								<?php echo hakimi_icon( 'check', '', 18 ); ?>
								<span><?php echo esc_html( $doc ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $faqs ) : ?>
		<section id="faqs" class="hla-section hla-section--ivory">
			<div class="hla-container">
				<div class="hla-section__head">
					<span class="hla-eyebrow">Questions &amp; Answers</span>
					<h2>Frequently Asked Questions</h2>
				</div>
				<div>
					<?php foreach ( $faqs as $faq ) : ?>
						<div class="hla-faq-item">
							<button type="button" class="hla-faq-btn" aria-expanded="false" data-hla-faq-btn>
								<span><?php echo esc_html( $faq['q'] ); ?></span>
								<?php echo hakimi_icon( 'chevron-down', '', 20 ); ?>
							</button>
							<div class="hla-faq-panel">
								<p><?php echo esc_html( $faq['a'] ); ?></p>
							</div>
						</div>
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
			'heading' => 'Discuss ' . get_the_title(),
			'service' => get_the_title(),
		)
	);
endwhile;

get_footer();

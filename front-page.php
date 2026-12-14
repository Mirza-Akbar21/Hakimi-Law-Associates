<?php
/**
 * Front Page Template (Home — Exactly 7 Sections).
 *
 * @package HakimiLaw
 */

get_header();

$services = new WP_Query(
	array(
		'post_type'      => 'hla_service',
		'posts_per_page' => 8,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
	)
);

$industries = new WP_Query(
	array(
		'post_type'      => 'hla_industry',
		'posts_per_page' => 7,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
	)
);

$featured_team = new WP_Query(
	array(
		'post_type'      => 'hla_team',
		'posts_per_page' => 4,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'meta_key'       => '_hla_featured',
		'meta_value'     => '1',
		'post_status'    => 'publish',
	)
);

$insights = new WP_Query(
	array(
		'post_type'      => 'hla_insight',
		'posts_per_page' => 3,
		'post_status'    => array( 'publish', 'draft' ),
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
?>

<!-- 1. Hero Section (55/45 split) -->
<section class="hla-hero">
	<div class="hla-container">
		<div class="hla-hero__grid">
			<div>
				<span class="hla-eyebrow">Hakimi Law Associates &bull; Karachi</span>
				<h1 class="hla-hero__title">
					<span class="hla-hero__line">Professional Expertise.</span>
					<span class="hla-hero__line">Practical Business Solutions.</span>
				</h1>
				<p class="hla-hero__copy">
					Hakimi Law Associates is an integrated professional services firm delivering taxation, audit &amp; risk advisory, accounting, corporate affairs, financial management, and business consulting. We help individuals, growing enterprises, and corporate organisations in Pakistan and abroad meet regulatory obligations, strengthen internal controls, and make confident business decisions.
				</p>
				<div class="hla-hero__actions">
					<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="hla-btn hla-btn--primary">Explore Services</a>
					<a href="<?php echo esc_url( home_url( '/book-a-consultation/' ) ); ?>" class="hla-btn hla-btn--outline">Book a Consultation</a>
				</div>
			</div>
			<div class="hla-hero__media">
				<div class="hla-media-wrap">
					<img src="<?php echo esc_url( HAKIMI_THEME_URI . '/assets/images/hero-karachi-office.webp' ); ?>"
					     alt="Corporate advisors collaborating in a sunlit Karachi boardroom"
					     width="1344"
					     height="756"
					     fetchpriority="high" />
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 2. Eight Integrated Service Division Cards (4x2 grid) -->
<section class="hla-section hla-section--ivory">
	<div class="hla-container">
		<div class="hla-section__head">
			<span class="hla-eyebrow">Integrated Practice</span>
			<h2>Eight Integrated Service Divisions</h2>
			<p>Coordinated taxation, assurance, accounting, corporate, and advisory capabilities structured under one accountable firm.</p>
		</div>

		<div class="hla-services-grid" data-hla-stagger>
			<?php
			if ( $services->have_posts() ) :
				while ( $services->have_posts() ) :
					$services->the_post();
					$icon       = get_post_meta( get_the_ID(), '_hla_icon', true ) ?: 'taxation';
					$short_desc = get_post_meta( get_the_ID(), '_hla_short_desc', true ) ?: get_the_excerpt();
					?>
					<article class="hla-card">
						<div class="hla-card__icon"><?php echo hakimi_icon( $icon, '', 22 ); ?></div>
						<h3 class="hla-card__title"><?php the_title(); ?></h3>
						<p class="hla-card__desc"><?php echo esc_html( $short_desc ); ?></p>
						<a href="<?php the_permalink(); ?>" class="hla-card__link">
							Explore Division <?php echo hakimi_icon( 'arrow-right', '', 16 ); ?>
						</a>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<!-- 3. Who We Serve & 7 Confirmed Industry Sector Tiles -->
<section class="hla-section" data-hla-split>
	<div class="hla-container">
		<div class="hla-split">
			<div class="hla-media-wrap">
				<img src="<?php echo esc_url( HAKIMI_THEME_URI . '/assets/images/sectors-corporate-meeting.webp' ); ?>"
				     alt="Pakistani senior professionals reviewing sector operations and financial reports"
				     width="1248"
				     height="832"
				     loading="lazy" />
			</div>
			<div data-hla-split-text>
				<span class="hla-eyebrow">Who We Serve</span>
				<h2>Serving Individuals, SMEs, Family Enterprises &amp; Corporate Groups</h2>
				<p>
					Whether you are a salaried professional, a fast-growing startup, a family-owned business, an IT exporter, an overseas Pakistani, or an established corporate group, our multi-disciplinary teams structure practical solutions around your exact operational and regulatory reality.
				</p>
				<a href="<?php echo esc_url( home_url( '/industries/' ) ); ?>" class="hla-link-arrow">
					Explore Industry Solutions <?php echo hakimi_icon( 'arrow-right', '', 16 ); ?>
				</a>
			</div>
		</div>

		<div class="hla-sectors-grid" data-hla-stagger>
			<?php
			if ( $industries->have_posts() ) :
				while ( $industries->have_posts() ) :
					$industries->the_post();
					$icon = get_post_meta( get_the_ID(), '_hla_icon', true ) ?: 'manufacturing';
					?>
					<a href="<?php the_permalink(); ?>" class="hla-sector-tile">
						<span class="hla-sector-tile__icon"><?php echo hakimi_icon( $icon, '', 20 ); ?></span>
						<span><?php the_title(); ?></span>
					</a>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<!-- 4. Leadership & Team Highlights Strip (Navy) -->
<section class="hla-section hla-section--navy">
	<div class="hla-container">
		<div class="hla-leadership-grid">
			<div>
				<span class="hla-eyebrow hla-eyebrow--light">Leadership</span>
				<h2>Experienced Professionals. Accountable Delivery.</h2>
				<p>
					Our practice unites seasoned Pakistani tax and legal advisors with senior chartered accountancy, internal-controls, and corporate-management leadership. Every engagement is led by an accountable professional committed to accuracy, confidentiality, and clear communication.
				</p>
				<a href="<?php echo esc_url( home_url( '/our-team/' ) ); ?>" class="hla-btn hla-btn--green">
					Meet Our Team <?php echo hakimi_icon( 'arrow-right', '', 16 ); ?>
				</a>
			</div>

			<div class="hla-team-cards" data-hla-stagger>
				<?php
				if ( $featured_team->have_posts() ) :
					while ( $featured_team->have_posts() ) :
						$featured_team->the_post();
						$desig   = get_post_meta( get_the_ID(), '_hla_designation', true );
						$name    = get_the_title();
						$parts   = preg_split( '/\s+/', trim( wp_strip_all_tags( $name ) ) );
						$initial = '';
						foreach ( array_slice( $parts, 0, 2 ) as $part ) {
							$initial .= strtoupper( mb_substr( $part, 0, 1 ) );
						}
						?>
						<article class="hla-team-card">
							<div class="hla-avatar" aria-hidden="true"><?php echo esc_html( $initial ?: 'HL' ); ?></div>
							<h3><?php echo esc_html( $name ); ?></h3>
							<?php if ( $desig ) : ?>
								<p class="hla-team-card__role"><?php echo hakimi_format_verify( $desig ); ?></p>
							<?php endif; ?>
							<a href="<?php the_permalink(); ?>" class="hla-link-arrow" style="color: var(--hla-green);">
								View Profile <?php echo hakimi_icon( 'arrow-right', '', 15 ); ?>
							</a>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div>
	</div>
</section>

<!-- 5. Why Hakimi Law Associates (Sticky Image + 4 Numbered Pillars) -->
<section class="hla-section">
	<div class="hla-container">
		<div class="hla-why-grid">
			<div class="hla-why__sticky">
				<span class="hla-eyebrow">Why Hakimi Law Associates</span>
				<h2>Verifiable Governance &amp; Multi-Disciplinary Execution</h2>
				<div class="hla-media-wrap" style="margin-top: 2rem;">
					<img src="<?php echo esc_url( HAKIMI_THEME_URI . '/assets/images/why-hakimi-architecture.webp' ); ?>"
					     alt="Architectural interior of Hakimi Law Associates corporate office"
					     width="1152"
					     height="864"
					     loading="lazy" />
				</div>
			</div>

			<div>
				<article class="hla-pillar">
					<div class="hla-pillar__num">01</div>
					<div>
						<h3>Integrated Multi-Disciplinary Desk</h3>
						<p>Taxation, accounting, internal audit, corporate affairs, and management consulting coordinated under one roof.</p>
					</div>
				</article>
				<article class="hla-pillar">
					<div class="hla-pillar__num">02</div>
					<div>
						<h3>Senior Commercial Perspective</h3>
						<p>Advisory grounded in practical corporate finance, internal controls, ERP/MIS, and real-world Pakistani regulatory practice.</p>
					</div>
				</article>
				<article class="hla-pillar">
					<div class="hla-pillar__num">03</div>
					<div>
						<h3>Transparent Professional Boundaries</h3>
						<p>Written engagement letters, defined timelines, and honest disclosure of in-house vs. associate/partner-led delivery.</p>
					</div>
				</article>
				<article class="hla-pillar">
					<div class="hla-pillar__num">04</div>
					<div>
						<h3>Confidentiality &amp; Responsiveness</h3>
						<p>Disciplined client communication (24-working-hour enquiry response target) and strict safeguarding of financial and corporate records.</p>
					</div>
				</article>
			</div>
		</div>
	</div>
</section>

<!-- 6. Insights & 2026–27 Tax Calculator Spotlight -->
<section class="hla-section hla-section--ivory">
	<div class="hla-container">
		<div class="hla-section__head">
			<span class="hla-eyebrow">Insights &amp; Tools</span>
			<h2>Practical Tax &amp; Regulatory Insights</h2>
			<p>Stay informed with date-stamped FBR and provincial tax updates, practical business guides, and our interactive Pakistan Salary &amp; Business Income Tax Calculator (Tax Years 2023–24 to 2026–27).</p>
		</div>

		<div class="hla-spotlight-grid">
			<div class="hla-calc-panel">
				<div>
					<span class="hla-eyebrow hla-eyebrow--light">Interactive Tool</span>
					<h3>2026–27 Pakistan Income Tax Calculator</h3>
					<p style="margin-top: 1rem; opacity: 0.9;">
						Estimate salaried and business income tax across Tax Years 2023–24 to 2026–27 using verified FBR slabs.
					</p>
				</div>
				<div style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 2rem;">
					<a href="<?php echo esc_url( home_url( '/tax-calculator/' ) ); ?>" class="hla-btn hla-btn--green">Open Tax Calculator</a>
					<a href="<?php echo esc_url( home_url( '/insights-knowledge/' ) ); ?>" class="hla-btn hla-btn--outline-light">Explore Insights &amp; Knowledge</a>
				</div>
			</div>

			<div class="hla-insight-mini-list">
				<?php
				if ( $insights->have_posts() ) :
					while ( $insights->have_posts() ) :
						$insights->the_post();
						$terms    = get_the_terms( get_the_ID(), 'hla_insight_type' );
						$cat_name = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Insight';
						?>
						<article class="hla-insight-mini">
							<div class="hla-insight-meta"><?php echo esc_html( $cat_name ); ?></div>
							<h3 style="font-size: 1.2rem; margin-bottom: 0.4rem;"><?php the_title(); ?></h3>
							<a href="<?php echo esc_url( home_url( '/insights-knowledge/' ) ); ?>" class="hla-link-arrow" style="font-size: 0.88rem;">
								View in Insights Hub <?php echo hakimi_icon( 'arrow-right', '', 14 ); ?>
							</a>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div>
	</div>
</section>

<!-- 7. Contact & Quick Enquiry Strip -->
<section id="contact-enquiry" class="hla-section">
	<div class="hla-container">
		<div class="hla-grid-12">
			<div style="grid-column: span 5;" class="hla-contact-col">
				<span class="hla-eyebrow">Contact Us</span>
				<h2>Ready to Discuss Your Requirements?</h2>
				<p style="margin-top: 1.5rem;">
					<strong>Official Email:</strong><br>
					<?php echo hakimi_format_verify( hakimi_get_setting( 'official_email' ) ); ?>
				</p>
				<p>
					<strong>Phone &amp; WhatsApp:</strong><br>
					<?php echo hakimi_format_verify( hakimi_get_setting( 'phone' ) ); ?>
				</p>
				<p>
					<strong>Business Hours:</strong><br>
					<?php echo esc_html( hakimi_get_setting( 'business_hours' ) ); ?>
				</p>
			</div>

			<div style="grid-column: span 7;" class="hla-form-col">
				<?php hakimi_render_enquiry_form( 'quick' ); ?>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();

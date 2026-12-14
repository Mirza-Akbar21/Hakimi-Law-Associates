<?php
/**
 * Template Name: About Us
 *
 * @package HakimiLaw
 */

get_header();

get_template_part(
	'template-parts/inner-hero',
	null,
	array(
		'title'    => 'About Us',
		'eyebrow'  => 'Hakimi Law Associates',
		'subtitle' => 'Karachi-based integrated professional services firm navigating Pakistan’s taxation, corporate, accounting, and regulatory landscape.',
	)
);
?>

<!-- Our Story (Image + Text) -->
<section class="hla-section" data-hla-split>
	<div class="hla-container">
		<div class="hla-split">
			<div class="hla-media-wrap">
				<img src="<?php echo esc_url( HAKIMI_THEME_URI . '/assets/images/services-advisory-desk.webp' ); ?>"
				     alt="Advisory portfolio and structured financial documents on an executive desk"
				     width="1248"
				     height="832"
				     loading="lazy" />
			</div>
			<div data-hla-split-text>
				<span class="hla-eyebrow">Our Story</span>
				<h2>Built on Statutory Compliance &amp; Senior Financial Leadership</h2>
				<p>
					Hakimi Law Associates is a Karachi-based professional services firm dedicated to helping individuals, entrepreneurs, family businesses, and corporate organisations navigate Pakistan’s taxation, corporate, accounting, and regulatory landscape with confidence. Built on a strong foundation in tax compliance, corporate registrations, and legal advisory, the firm has evolved into an integrated eight-division platform—combining statutory compliance precision with senior financial, internal-controls, and management advisory leadership.
				</p>
			</div>
		</div>
	</div>
</section>

<!-- Purpose Statement (Large Serif Quote) + Four Value Cards -->
<section class="hla-section hla-section--ivory">
	<div class="hla-container">
		<span class="hla-eyebrow">Purpose &amp; Values</span>
		<blockquote class="hla-quote">
			Our Purpose: To simplify regulatory complexity, strengthen financial governance, and empower businesses to grow on a compliant, well-controlled foundation.
		</blockquote>

		<div class="hla-services-grid" data-hla-stagger>
			<article class="hla-card">
				<div class="hla-card__icon"><?php echo hakimi_icon( 'audit', '', 22 ); ?></div>
				<h3 class="hla-card__title">Integrity &amp; Regulatory Discipline</h3>
				<p class="hla-card__desc">We uphold high ethical standards, accurate filings, and transparent representation before tax and corporate authorities.</p>
			</article>
			<article class="hla-card">
				<div class="hla-card__icon"><?php echo hakimi_icon( 'consulting', '', 22 ); ?></div>
				<h3 class="hla-card__title">Practical Commercial Advice</h3>
				<p class="hla-card__desc">We translate technical tax laws and financial data into clear, actionable management decisions.</p>
			</article>
			<article class="hla-card">
				<div class="hla-card__icon"><?php echo hakimi_icon( 'shield-alert', '', 22 ); ?></div>
				<h3 class="hla-card__title">Strict Confidentiality</h3>
				<p class="hla-card__desc">Client records, tax filings, and strategic plans are protected with rigorous confidentiality.</p>
			</article>
			<article class="hla-card">
				<div class="hla-card__icon"><?php echo hakimi_icon( 'check', '', 22 ); ?></div>
				<h3 class="hla-card__title">Accountable Delivery</h3>
				<p class="hla-card__desc">Every mandate is backed by a clear written scope, a named practice lead, and realistic timelines.</p>
			</article>
		</div>
	</div>
</section>

<!-- Leadership Overview (Text + Image, Link to Team) -->
<section class="hla-section" data-hla-split>
	<div class="hla-container">
		<div class="hla-split">
			<div data-hla-split-text>
				<span class="hla-eyebrow">Leadership Overview</span>
				<h2>Tax, Legal &amp; Chartered Accountancy Leadership</h2>
				<p>
					Hakimi Law Associates is led by experienced tax and legal partners alongside senior chartered accountancy leadership bringing over 38 years of corporate finance, internal audit, HR, corporate governance, and ERP/MIS experience. This combination allows us to serve both compliance-driven clients and organisations seeking strategic financial transformation.
				</p>
				<a href="<?php echo esc_url( home_url( '/our-team/' ) ); ?>" class="hla-btn hla-btn--primary">
					View Full Team Profiles <?php echo hakimi_icon( 'arrow-right', '', 16 ); ?>
				</a>
			</div>
			<div class="hla-media-wrap">
				<img src="<?php echo esc_url( HAKIMI_THEME_URI . '/assets/images/sectors-corporate-meeting.webp' ); ?>"
				     alt="Leadership collaboration at Hakimi Law Associates"
				     width="1248"
				     height="832"
				     loading="lazy" />
			</div>
		</div>
	</div>
</section>

<!-- Professional Standards (Bordered Statement Panel) -->
<section class="hla-section hla-section--ivory">
	<div class="hla-container">
		<div class="hla-note-panel">
			<span class="hla-eyebrow">Professional Standards &amp; Regulatory Boundaries</span>
			<h2>Transparent Scope &amp; Authorisations</h2>
			<p>
				We operate with complete transparency regarding professional scope and regulatory authorisations. We clearly distinguish between services delivered directly by Hakimi Law Associates personnel, services delivered through qualified associates, and specialized mandates coordinated with appropriately licensed external practitioners—including statutory external audits under the Companies Act, 2017, superior-court legal representation, and regulated USA/UAE tax or corporate filings.
			</p>
		</div>
	</div>
</section>

<!-- How We Work (4-Step Timeline) -->
<section class="hla-section">
	<div class="hla-container">
		<div class="hla-section__head">
			<span class="hla-eyebrow">How We Work</span>
			<h2>Structured Four-Step Engagement Process</h2>
		</div>

		<div class="hla-timeline">
			<div class="hla-timeline__line" aria-hidden="true"><div class="hla-timeline__progress"></div></div>
			<article class="hla-timeline__step">
				<span class="hla-timeline__badge">1</span>
				<h3>Step 1 — Consultation &amp; Scoping</h3>
				<p>We review your business objectives, entity structure, and regulatory status to identify exact requirements.</p>
			</article>
			<article class="hla-timeline__step">
				<span class="hla-timeline__badge">2</span>
				<h3>Step 2 — Written Engagement &amp; Checklist</h3>
				<p>We issue a clear engagement scope detailing deliverables, fees, exclusions, timelines, and verified document checklists.</p>
			</article>
			<article class="hla-timeline__step">
				<span class="hla-timeline__badge">3</span>
				<h3>Step 3 — Technical Execution &amp; Quality Review</h3>
				<p>Work is prepared by specialized staff and reviewed by the designated practice lead before filing or submission.</p>
			</article>
			<article class="hla-timeline__step">
				<span class="hla-timeline__badge">4</span>
				<h3>Step 4 — Handover &amp; Ongoing Compliance</h3>
				<p>You receive complete filing proofs, reports, or certificates along with ongoing compliance reminders where engaged.</p>
			</article>
		</div>
	</div>
</section>

<!-- Verified Locations (Two Office Cards with Map) -->
<section class="hla-section hla-section--ivory">
	<div class="hla-container">
		<div class="hla-section__head">
			<span class="hla-eyebrow">Karachi Offices</span>
			<h2>Verified Locations</h2>
			<p><strong>Business Hours:</strong> <?php echo esc_html( hakimi_get_setting( 'business_hours' ) ); ?></p>
		</div>

		<div class="hla-split">
			<article class="hla-card">
				<div class="hla-card__icon"><?php echo hakimi_icon( 'map-pin', '', 22 ); ?></div>
				<h3 class="hla-card__title">Head Office (MACHS, Karachi)</h3>
				<p class="hla-card__desc"><?php echo hakimi_format_verify( hakimi_get_setting( 'machs_address' ) ); ?></p>
				<a href="<?php echo esc_url( hakimi_get_setting( 'machs_map_url' ) ); ?>" target="_blank" rel="noopener noreferrer" class="hla-card__link">
					Open in Google Maps <?php echo hakimi_icon( 'external-link', '', 15 ); ?>
				</a>
			</article>

			<article class="hla-card">
				<div class="hla-card__icon"><?php echo hakimi_icon( 'map-pin', '', 22 ); ?></div>
				<h3 class="hla-card__title">DHA Branch Office (Karachi)</h3>
				<p class="hla-card__desc"><?php echo hakimi_format_verify( hakimi_get_setting( 'dha_address' ) ); ?></p>
				<a href="<?php echo esc_url( hakimi_get_setting( 'dha_map_url' ) ); ?>" target="_blank" rel="noopener noreferrer" class="hla-card__link">
					Open in Google Maps <?php echo hakimi_icon( 'external-link', '', 15 ); ?>
				</a>
			</article>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta-band' );
get_footer();

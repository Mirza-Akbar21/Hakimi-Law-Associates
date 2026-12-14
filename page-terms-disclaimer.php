<?php
/**
 * Template Name: Terms & Legal Disclaimer
 *
 * @package HakimiLaw
 */

get_header();

get_template_part(
	'template-parts/inner-hero',
	null,
	array(
		'title'    => 'Terms of Use & Legal Disclaimer',
		'eyebrow'  => 'Website Governance',
		'subtitle' => 'Governing terms for accessing www.hakimilaw.org and its informational resources.',
	)
);
?>

<section class="hla-section">
	<div class="hla-container hla-prose">
		<nav class="hla-note-panel" aria-label="Table of Contents" style="margin-bottom: 2.5rem;">
			<span class="hla-eyebrow">Contents</span>
			<ol style="margin:0; padding-left: 20px;">
				<li><a href="#td-1">1. Informational Purpose Only</a></li>
				<li><a href="#td-2">2. Engagement Governance</a></li>
				<li><a href="#td-3">3. Regulatory &amp; Third-Party Disclosures</a></li>
				<li><a href="#td-4">4. Intellectual Property</a></li>
			</ol>
		</nav>

		<h2 id="td-1">1. Informational Purpose Only</h2>
		<p>All articles, tax guides, checklists, FAQs, and calculator outputs published on www.hakimilaw.org are for general informational purposes only and do not constitute formal legal, tax, accounting, or audit advice. No client–advisor relationship is created merely by browsing this website or submitting an enquiry form.</p>

		<h2 id="td-2">2. Engagement Governance</h2>
		<p>Professional services are provided strictly under a mutually agreed written engagement letter defining scope, deliverables, fees, and limitations.</p>

		<h2 id="td-3">3. Regulatory &amp; Third-Party Disclosures</h2>
		<p>Statutory external audits, reserved court representation, and overseas regulated filings (USA/UAE) are undertaken by appropriately licensed practitioners or local partners. Hakimi Law Associates makes no guarantee of third-party bank-account approvals or regulatory outcomes.</p>

		<h2 id="td-4">4. Intellectual Property</h2>
		<p>All original content, branding, and layouts on this website are the property of Hakimi Law Associates and may not be reproduced without written permission.</p>
	</div>
</section>

<?php
get_footer();

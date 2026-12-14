<?php
/**
 * Template Name: Privacy Notice
 *
 * @package HakimiLaw
 */

get_header();

get_template_part(
	'template-parts/inner-hero',
	null,
	array(
		'title'    => 'Privacy Notice',
		'eyebrow'  => 'Data Protection & Governance',
		'subtitle' => 'Effective Date: [Insert Launch Date] | Hakimi Law Associates respects your privacy and is committed to safeguarding the personal and business information you share via www.hakimilaw.org.',
	)
);
?>

<section class="hla-section">
	<div class="hla-container hla-prose">
		<nav class="hla-note-panel" aria-label="Table of Contents" style="margin-bottom: 2.5rem;">
			<span class="hla-eyebrow">Contents</span>
			<ol style="margin:0; padding-left: 20px;">
				<li><a href="#pn-1">1. Information We Collect</a></li>
				<li><a href="#pn-2">2. How We Use Information</a></li>
				<li><a href="#pn-3">3. Security &amp; Document Handling</a></li>
				<li><a href="#pn-4">4. Privacy Requests</a></li>
			</ol>
		</nav>

		<h2 id="pn-1">1. Information We Collect</h2>
		<p>Contact details (name, email, phone, company) and enquiry details voluntarily submitted through our consultation forms, together with standard non-identifying website analytics (Google Analytics 4).</p>

		<h2 id="pn-2">2. How We Use Information</h2>
		<p>Strictly to respond to your enquiry, scope potential engagements, and improve website performance. We never sell or rent client contact data to third parties.</p>

		<h2 id="pn-3">3. Security &amp; Document Handling</h2>
		<p>Form submissions are transmitted over HTTPS/SSL and restricted to authorised personnel. Please do not share sensitive CNIC, passport, or banking documents via general contact forms until an engagement is formally confirmed.</p>

		<h2 id="pn-4">4. Privacy Requests</h2>
		<p>Contact <?php echo hakimi_format_verify( hakimi_get_setting( 'official_email' ) ); ?> to request access, correction, or deletion of your enquiry data.</p>
	</div>
</section>

<?php
get_footer();

<?php
/**
 * 404 Not Found Template.
 *
 * @package HakimiLaw
 */

get_header();
get_template_part(
	'template-parts/inner-hero',
	null,
	array(
		'title'    => 'Page Not Found',
		'eyebrow'  => '404',
		'subtitle' => 'The page you requested could not be located. Explore our integrated services or return to the homepage.',
	)
);
?>
<section class="hla-section">
	<div class="hla-container">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hla-btn hla-btn--primary">Return Home</a>
	</div>
</section>
<?php
get_footer();

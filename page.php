<?php
/**
 * Default Page Template.
 *
 * @package HakimiLaw
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/inner-hero', null, array( 'title' => get_the_title() ) );
	?>
	<section class="hla-section">
		<div class="hla-container hla-prose">
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;
get_footer();

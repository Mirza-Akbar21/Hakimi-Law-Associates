<?php
/**
 * Main Index Fallback Template.
 *
 * @package HakimiLaw
 */

get_header();
get_template_part( 'template-parts/inner-hero', null, array( 'title' => get_the_title() ?: 'Hakimi Law Associates' ) );
?>
<section class="hla-section">
	<div class="hla-container hla-prose">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>
				<article style="margin-bottom: 2.5rem;">
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				</article>
				<?php
			endwhile;
		endif;
		?>
	</div>
</section>
<?php
get_footer();

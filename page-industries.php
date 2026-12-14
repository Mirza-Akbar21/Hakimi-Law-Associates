<?php
/**
 * Template Name: Industries Parent
 *
 * @package HakimiLaw
 */

get_header();

get_template_part(
	'template-parts/inner-hero',
	null,
	array(
		'title'    => 'Industry-Focused Solutions',
		'eyebrow'  => '7 Priority Sectors',
		'subtitle' => 'Every industry operates under distinct regulatory, costing, and internal-control pressures. Explore how Hakimi Law Associates tailors integrated tax, audit, accounting, corporate, and management advisory across seven priority sectors.',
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
?>

<section class="hla-section">
	<div class="hla-container">
		<div class="hla-services-grid" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));" data-hla-stagger>
			<?php
			if ( $industries->have_posts() ) :
				while ( $industries->have_posts() ) :
					$industries->the_post();
					$icon     = get_post_meta( get_the_ID(), '_hla_icon', true ) ?: 'manufacturing';
					$overview = get_post_meta( get_the_ID(), '_hla_sector_overview', true );
					?>
					<article class="hla-card">
						<div class="hla-card__icon"><?php echo hakimi_icon( $icon, '', 22 ); ?></div>
						<h2 class="hla-card__title" style="font-size:1.5rem;"><?php the_title(); ?></h2>
						<p class="hla-card__desc"><?php echo esc_html( $overview ); ?></p>
						<a href="<?php the_permalink(); ?>" class="hla-card__link">
							Explore Sector <?php echo hakimi_icon( 'arrow-right', '', 16 ); ?>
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

<?php
get_template_part( 'template-parts/cta-band' );
get_footer();

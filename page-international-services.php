<?php
/**
 * Template Name: International Services Parent
 *
 * @package HakimiLaw
 */

get_header();

get_template_part(
	'template-parts/inner-hero',
	null,
	array(
		'title'    => 'Cross-Border Business & Tax Coordination',
		'eyebrow'  => 'International Services',
		'subtitle' => 'We help Pakistani businesses expand into the USA and UAE—and support overseas Pakistanis with Pakistan-side tax, asset, and corporate compliance—through structured cross-border coordination with appropriately qualified local professionals.',
	)
);

$desks = new WP_Query(
	array(
		'post_type'      => 'hla_desk',
		'posts_per_page' => 5,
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
			if ( $desks->have_posts() ) :
				while ( $desks->have_posts() ) :
					$desks->the_post();
					$services = get_post_meta( get_the_ID(), '_hla_desk_services', true );
					$excerpt  = $services ?: get_the_excerpt();
					?>
					<article class="hla-card">
						<div class="hla-card__icon"><?php echo hakimi_icon( 'international', '', 22 ); ?></div>
						<h2 class="hla-card__title" style="font-size:1.5rem;"><?php the_title(); ?></h2>
						<p class="hla-card__desc"><?php echo esc_html( wp_trim_words( $excerpt, 28, '…' ) ); ?></p>
						<a href="<?php the_permalink(); ?>" class="hla-card__link">
							Explore Desk <?php echo hakimi_icon( 'arrow-right', '', 16 ); ?>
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

<?php
/**
 * Template Name: Services Parent
 *
 * @package HakimiLaw
 */

get_header();

get_template_part(
	'template-parts/inner-hero',
	null,
	array(
		'title'    => 'Integrated Professional Services',
		'eyebrow'  => 'Eight Practice Divisions',
		'subtitle' => 'Businesses rarely face isolated tax or registration problems—taxation, accounting, internal controls, corporate structure, and financing are deeply connected. We organize our practice into eight integrated divisions so you can access coordinated expertise from a single trusted firm.',
	)
);

$services = new WP_Query(
	array(
		'post_type'      => 'hla_service',
		'posts_per_page' => 8,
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
			if ( $services->have_posts() ) :
				$idx = 0;
				while ( $services->have_posts() ) :
					$services->the_post();
					++$idx;
					$icon       = get_post_meta( get_the_ID(), '_hla_icon', true ) ?: 'taxation';
					$short_desc = get_post_meta( get_the_ID(), '_hla_short_desc', true ) ?: get_the_excerpt();
					?>
					<article class="hla-card" style="<?php echo 0 === $idx % 2 ? 'background: var(--hla-ivory);' : ''; ?>">
						<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem;">
							<div class="hla-card__icon" style="margin-bottom:0;"><?php echo hakimi_icon( $icon, '', 22 ); ?></div>
							<span class="hla-eyebrow" style="margin-bottom:0;">0<?php echo esc_html( $idx ); ?></span>
						</div>
						<h2 class="hla-card__title" style="font-size:1.5rem;"><?php the_title(); ?></h2>
						<p class="hla-card__desc"><?php echo esc_html( $short_desc ); ?></p>
						<a href="<?php the_permalink(); ?>" class="hla-card__link">
							View Division Scope <?php echo hakimi_icon( 'arrow-right', '', 16 ); ?>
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

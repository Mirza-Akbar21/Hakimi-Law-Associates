<?php
/**
 * Template Name: Insights & Knowledge
 *
 * @package HakimiLaw
 */

get_header();

get_template_part(
	'template-parts/inner-hero',
	null,
	array(
		'title'    => 'Insights & Knowledge Hub',
		'eyebrow'  => 'Tax, Regulatory & Business Guidance',
		'subtitle' => 'Practical, date-stamped guidance on Pakistan’s Finance Acts, FBR and provincial tax updates, SECP corporate compliance, internal controls, and cross-border structuring.',
	)
);

$insights = new WP_Query(
	array(
		'post_type'      => 'hla_insight',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);

$general_faqs = hakimi_get_general_faqs();
?>

<section class="hla-section">
	<div class="hla-container">
		<div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:20px; margin-bottom:2.5rem;">
			<div class="hla-tabs__nav" role="group" aria-label="Filter Insights by Category" style="margin-bottom:0;">
				<button type="button" class="hla-tab-btn" aria-pressed="true" data-insight-filter="all">All</button>
				<button type="button" class="hla-tab-btn" aria-pressed="false" data-insight-filter="alerts">Alerts</button>
				<button type="button" class="hla-tab-btn" aria-pressed="false" data-insight-filter="guides">Guides</button>
				<button type="button" class="hla-tab-btn" aria-pressed="false" data-insight-filter="articles">Articles</button>
			</div>

			<a href="<?php echo esc_url( home_url( '/tax-calculator/' ) ); ?>" class="hla-btn hla-btn--primary hla-btn--sm">
				Open 2026–27 Tax Calculator
			</a>
		</div>

		<?php if ( $insights->have_posts() ) : ?>
			<div class="hla-services-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));" data-hla-stagger>
				<?php
				while ( $insights->have_posts() ) :
					$insights->the_post();
					$terms    = get_the_terms( get_the_ID(), 'hla_insight_type' );
					$cat_slug = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->slug : 'articles';
					$cat_name = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Article';
					?>
					<article class="hla-card" data-insight-cat="<?php echo esc_attr( $cat_slug ); ?>">
						<div class="hla-insight-meta"><?php echo esc_html( $cat_name ); ?> &bull; <?php echo esc_html( get_the_date() ); ?></div>
						<h2 class="hla-card__title" style="font-size:1.35rem;"><?php the_title(); ?></h2>
						<?php if ( has_excerpt() ) : ?>
							<p class="hla-card__desc"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<?php endif; ?>
						<a href="<?php the_permalink(); ?>" class="hla-card__link" style="margin-top:auto;">
							Read Full Brief <?php echo hakimi_icon( 'arrow-right', '', 15 ); ?>
						</a>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="hla-note-panel">
				<p>Tax &amp; regulatory alerts, business guides, and articles are currently queued in editorial review and will appear here once published.</p>
			</div>
		<?php endif; ?>
	</div>
</section>

<!-- General FAQs Accordion -->
<section class="hla-section hla-section--ivory">
	<div class="hla-container">
		<div class="hla-section__head">
			<span class="hla-eyebrow">General FAQs</span>
			<h2>Frequently Asked Questions</h2>
		</div>
		<div>
			<?php foreach ( $general_faqs as $faq ) : ?>
				<div class="hla-faq-item">
					<button type="button" class="hla-faq-btn" aria-expanded="false" data-hla-faq-btn>
						<span><?php echo esc_html( $faq['q'] ); ?></span>
						<?php echo hakimi_icon( 'chevron-down', '', 20 ); ?>
					</button>
					<div class="hla-faq-panel">
						<p><?php echo esc_html( $faq['a'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta-band' );
get_footer();

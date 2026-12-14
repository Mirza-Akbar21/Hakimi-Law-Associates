<?php
/**
 * Theme Header Template.
 *
 * @package HakimiLaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_hero_transparent = is_front_page();

$services_query = new WP_Query(
	array(
		'post_type'      => 'hla_service',
		'posts_per_page' => 8,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
	)
);

$industries_query = new WP_Query(
	array(
		'post_type'      => 'hla_industry',
		'posts_per_page' => 7,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
	)
);

$desks_query = new WP_Query(
	array(
		'post_type'      => 'hla_desk',
		'posts_per_page' => 5,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
	)
);
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="hla-skip-link" href="#main-content"><?php esc_html_e( 'Skip to main content', 'hakimi-law' ); ?></a>

<header class="hla-header <?php echo $is_hero_transparent ? 'hla-header--transparent' : 'hla-header--solid'; ?>" data-hla-header>
	<div class="hla-header__inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hla-logo" aria-label="Hakimi Law Associates — Home">
			<?php if ( has_custom_logo() ) : ?>
				<?php
				$logo_id = get_theme_mod( 'custom_logo' );
				$logo    = wp_get_attachment_image_src( $logo_id, 'full' );
				if ( $logo ) :
					?>
					<img src="<?php echo esc_url( $logo[0] ); ?>" alt="Hakimi Law Associates" width="<?php echo esc_attr( $logo[1] ); ?>" height="<?php echo esc_attr( $logo[2] ); ?>" />
				<?php endif; ?>
			<?php else : ?>
				<img src="<?php echo esc_url( HAKIMI_THEME_URI . '/assets/images/HLA-Logo.webp' ); ?>" alt="Hakimi Law Associates" width="38" height="38" class="hla-logo__img" />
				<span class="hla-logo__name">Hakimi Law Associates</span>
			<?php endif; ?>
		</a>

		<nav class="hla-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'hakimi-law' ); ?>">
			<ul class="hla-nav__list">
				<li class="hla-nav__item"><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="hla-nav__link">About</a></li>

				<li class="hla-nav__item hla-nav__item--has-mega" data-mega-parent>
					<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="hla-nav__link" aria-expanded="false" aria-haspopup="true">
						Services <?php echo hakimi_icon( 'chevron-down', 'hla-nav__caret', 13 ); ?>
					</a>
					<div class="hla-mega" role="region" aria-label="Services Divisions">
						<div class="hla-mega__grid hla-mega__grid--services">
							<?php
							if ( $services_query->have_posts() ) :
								while ( $services_query->have_posts() ) :
									$services_query->the_post();
									$icon = get_post_meta( get_the_ID(), '_hla_icon', true ) ?: 'taxation';
									?>
									<a href="<?php the_permalink(); ?>" class="hla-mega__card">
										<span class="hla-mega__icon"><?php echo hakimi_icon( $icon, '', 18 ); ?></span>
										<span class="hla-mega__title"><?php the_title(); ?></span>
									</a>
									<?php
								endwhile;
								wp_reset_postdata();
							endif;
							?>
						</div>
						<div class="hla-mega__footer">
							<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="hla-link-arrow">
								View All Eight Integrated Divisions <?php echo hakimi_icon( 'arrow-right', '', 16 ); ?>
							</a>
						</div>
					</div>
				</li>

				<li class="hla-nav__item hla-nav__item--has-mega" data-mega-parent>
					<a href="<?php echo esc_url( home_url( '/industries/' ) ); ?>" class="hla-nav__link" aria-expanded="false" aria-haspopup="true">
						Industries <?php echo hakimi_icon( 'chevron-down', 'hla-nav__caret', 13 ); ?>
					</a>
					<div class="hla-mega" role="region" aria-label="Industry Sectors">
						<div class="hla-mega__grid hla-mega__grid--industries">
							<?php
							if ( $industries_query->have_posts() ) :
								while ( $industries_query->have_posts() ) :
									$industries_query->the_post();
									$icon = get_post_meta( get_the_ID(), '_hla_icon', true ) ?: 'manufacturing';
									?>
									<a href="<?php the_permalink(); ?>" class="hla-mega__card">
										<span class="hla-mega__icon"><?php echo hakimi_icon( $icon, '', 18 ); ?></span>
										<span class="hla-mega__title"><?php the_title(); ?></span>
									</a>
									<?php
								endwhile;
								wp_reset_postdata();
							endif;
							?>
						</div>
						<div class="hla-mega__footer">
							<a href="<?php echo esc_url( home_url( '/industries/' ) ); ?>" class="hla-link-arrow">
								Explore All 7 Priority Sectors <?php echo hakimi_icon( 'arrow-right', '', 16 ); ?>
							</a>
						</div>
					</div>
				</li>

				<li class="hla-nav__item hla-nav__item--has-dropdown" data-mega-parent>
					<a href="<?php echo esc_url( home_url( '/international-services/' ) ); ?>" class="hla-nav__link" aria-expanded="false" aria-haspopup="true">
						International <?php echo hakimi_icon( 'chevron-down', 'hla-nav__caret', 13 ); ?>
					</a>
					<div class="hla-dropdown" role="region" aria-label="International Services">
						<a href="<?php echo esc_url( home_url( '/international-services/' ) ); ?>" class="hla-dropdown__link">International Overview</a>
						<?php
						if ( $desks_query->have_posts() ) :
							while ( $desks_query->have_posts() ) :
								$desks_query->the_post();
								?>
								<a href="<?php the_permalink(); ?>" class="hla-dropdown__link"><?php the_title(); ?></a>
								<?php
							endwhile;
							wp_reset_postdata();
						endif;
						?>
					</div>
				</li>

				<li class="hla-nav__item"><a href="<?php echo esc_url( home_url( '/our-team/' ) ); ?>" class="hla-nav__link">Team</a></li>
				<li class="hla-nav__item"><a href="<?php echo esc_url( home_url( '/insights-knowledge/' ) ); ?>" class="hla-nav__link">Insights</a></li>
				<li class="hla-nav__item"><a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>" class="hla-nav__link">Careers</a></li>
			</ul>
		</nav>

		<div class="hla-header__actions">
			<a href="<?php echo esc_url( home_url( '/book-a-consultation/' ) ); ?>" class="hla-btn hla-btn--primary hla-btn--sm">Book a Consultation</a>
			<button type="button" class="hla-burger" aria-label="<?php esc_attr_e( 'Open navigation menu', 'hakimi-law' ); ?>" aria-expanded="false" aria-controls="hla-mobile-drawer" data-drawer-open>
				<?php echo hakimi_icon( 'menu', '', 24 ); ?>
			</button>
		</div>
	</div>
</header>

<!-- Full-screen Mobile / Tablet Navigation Drawer (<1200px) -->
<div id="hla-mobile-drawer" class="hla-drawer" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Mobile Navigation">
	<div class="hla-drawer__top">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hla-logo">
			<img src="<?php echo esc_url( HAKIMI_THEME_URI . '/assets/images/HLA-Logo.webp' ); ?>" alt="Hakimi Law Associates" width="44" height="44" class="hla-logo__img" />
			<span class="hla-logo__text">
				<strong>Hakimi Law</strong>
				<span>Associates</span>
			</span>
		</a>
		<button type="button" class="hla-drawer__close" aria-label="<?php esc_attr_e( 'Close navigation menu', 'hakimi-law' ); ?>" data-drawer-close>
			<?php echo hakimi_icon( 'x', '', 26 ); ?>
		</button>
	</div>
	<nav class="hla-drawer__nav" aria-label="Mobile Menu">
		<ul class="hla-drawer__list">
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
			<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a></li>
			<li>
				<button type="button" class="hla-drawer__accordion-btn" aria-expanded="false" data-drawer-acc>
					Services <?php echo hakimi_icon( 'chevron-down', '', 18 ); ?>
				</button>
				<div class="hla-drawer__sub">
					<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">All 8 Divisions</a>
					<?php
					if ( $services_query->have_posts() ) :
						$services_query->rewind_posts();
						while ( $services_query->have_posts() ) :
							$services_query->the_post();
							?>
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							<?php
						endwhile;
						wp_reset_postdata();
					endif;
					?>
				</div>
			</li>
			<li>
				<button type="button" class="hla-drawer__accordion-btn" aria-expanded="false" data-drawer-acc>
					Industries <?php echo hakimi_icon( 'chevron-down', '', 18 ); ?>
				</button>
				<div class="hla-drawer__sub">
					<a href="<?php echo esc_url( home_url( '/industries/' ) ); ?>">All 7 Sectors</a>
					<?php
					if ( $industries_query->have_posts() ) :
						$industries_query->rewind_posts();
						while ( $industries_query->have_posts() ) :
							$industries_query->the_post();
							?>
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							<?php
						endwhile;
						wp_reset_postdata();
					endif;
					?>
				</div>
			</li>
			<li>
				<button type="button" class="hla-drawer__accordion-btn" aria-expanded="false" data-drawer-acc>
					International Services <?php echo hakimi_icon( 'chevron-down', '', 18 ); ?>
				</button>
				<div class="hla-drawer__sub">
					<a href="<?php echo esc_url( home_url( '/international-services/' ) ); ?>">Overview</a>
					<?php
					if ( $desks_query->have_posts() ) :
						$desks_query->rewind_posts();
						while ( $desks_query->have_posts() ) :
							$desks_query->the_post();
							?>
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							<?php
						endwhile;
						wp_reset_postdata();
					endif;
					?>
				</div>
			</li>
			<li><a href="<?php echo esc_url( home_url( '/our-team/' ) ); ?>">Our Team</a></li>
			<li><a href="<?php echo esc_url( home_url( '/insights-knowledge/' ) ); ?>">Insights &amp; Knowledge</a></li>
			<li><a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>">Careers</a></li>
		</ul>
		<div class="hla-drawer__cta">
			<a href="<?php echo esc_url( home_url( '/book-a-consultation/' ) ); ?>" class="hla-btn hla-btn--primary hla-btn--full">Book a Consultation</a>
		</div>
	</nav>
</div>

<main id="main-content">

<?php
/**
 * Theme Footer Template.
 *
 * @package HakimiLaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$services_footer = new WP_Query(
	array(
		'post_type'      => 'hla_service',
		'posts_per_page' => 8,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
	)
);

$industries_footer = new WP_Query(
	array(
		'post_type'      => 'hla_industry',
		'posts_per_page' => 7,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
	)
);

$linkedin = hakimi_get_setting( 'linkedin_url' );
$facebook = hakimi_get_setting( 'facebook_url' );
$youtube  = hakimi_get_setting( 'youtube_url' );
?>
</main>

<footer class="hla-footer">
	<div class="hla-container">
		<div class="hla-footer__grid">
			<div class="hla-footer__brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hla-logo hla-logo--footer">
					<img src="<?php echo esc_url( HAKIMI_THEME_URI . '/assets/images/HLA-Logo.webp' ); ?>" alt="Hakimi Law Associates" width="48" height="48" class="hla-logo__img" />
					<span class="hla-logo__text">
						<strong>Hakimi Law</strong>
						<span>Associates</span>
					</span>
				</a>
				<p class="hla-footer__summary">
					Hakimi Law Associates is an integrated professional services firm delivering taxation, audit &amp; risk advisory, accounting, corporate affairs, financial management, and business consulting.
				</p>
				<p class="hla-footer__hours">
					<strong>Hours:</strong> <?php echo esc_html( hakimi_get_setting( 'business_hours' ) ); ?>
				</p>
			</div>

			<div class="hla-footer__col">
				<h3 class="hla-footer__heading">Services</h3>
				<ul class="hla-footer__list">
					<?php
					if ( $services_footer->have_posts() ) :
						while ( $services_footer->have_posts() ) :
							$services_footer->the_post();
							?>
							<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
							<?php
						endwhile;
						wp_reset_postdata();
					endif;
					?>
				</ul>
			</div>

			<div class="hla-footer__col">
				<h3 class="hla-footer__heading">Industries</h3>
				<ul class="hla-footer__list">
					<?php
					if ( $industries_footer->have_posts() ) :
						while ( $industries_footer->have_posts() ) :
							$industries_footer->the_post();
							?>
							<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
							<?php
						endwhile;
						wp_reset_postdata();
					endif;
					?>
				</ul>
			</div>

			<div class="hla-footer__col">
				<h3 class="hla-footer__heading">Offices &amp; Contact</h3>
				<div class="hla-footer__office">
					<p><strong>Head Office (MACHS, Karachi):</strong><br><?php echo hakimi_format_verify( hakimi_get_setting( 'machs_address' ) ); ?></p>
					<p><strong>DHA Branch Office (Karachi):</strong><br><?php echo hakimi_format_verify( hakimi_get_setting( 'dha_address' ) ); ?></p>
					<p><strong>Email:</strong> <?php echo hakimi_format_verify( hakimi_get_setting( 'official_email' ) ); ?></p>
					<p><strong>Telephone &amp; WhatsApp:</strong> <?php echo hakimi_format_verify( hakimi_get_setting( 'phone' ) ); ?></p>
				</div>
			</div>
		</div>

		<div class="hla-footer__bottom">
			<p class="hla-footer__copyright">
				&copy; 2026 Hakimi Law Associates. All Rights Reserved.
			</p>
			<nav class="hla-footer__legal" aria-label="Legal and Social Links">
				<a href="<?php echo esc_url( home_url( '/privacy-notice/' ) ); ?>">Privacy Notice</a>
				<span aria-hidden="true">|</span>
				<a href="<?php echo esc_url( home_url( '/terms-disclaimer/' ) ); ?>">Terms &amp; Disclaimer</a>
				<span aria-hidden="true">|</span>
				<a href="<?php echo esc_url( home_url( '/international-services/partner-jurisdiction-disclosures/' ) ); ?>">Partner Disclosures</a>
				<span aria-hidden="true">|</span>
				<?php if ( $linkedin && false === stripos( $linkedin, '[VERIFY' ) ) : ?>
					<a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
				<?php else : ?>
					<span>LinkedIn</span>
				<?php endif; ?>
				<span aria-hidden="true">|</span>
				<?php if ( $facebook ) : ?>
					<a href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noopener noreferrer">Facebook</a>
				<?php else : ?>
					<span>Facebook</span>
				<?php endif; ?>
				<span aria-hidden="true">|</span>
				<?php if ( $youtube ) : ?>
					<a href="<?php echo esc_url( $youtube ); ?>" target="_blank" rel="noopener noreferrer">YouTube</a>
				<?php else : ?>
					<span>YouTube</span>
				<?php endif; ?>
			</nav>
		</div>
	</div>
</footer>

<!-- Floating WhatsApp Button (positioned to avoid covering form controls) -->
<a href="<?php echo esc_url( hakimi_get_whatsapp_href() ); ?>"
   class="hla-whatsapp-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="<?php esc_attr_e( 'Chat on WhatsApp with Hakimi Law Associates', 'hakimi-law' ); ?>"
   data-ga-event="whatsapp_click">
	<?php echo hakimi_icon( 'message-circle', '', 22 ); ?>
	<span>WhatsApp</span>
</a>

<?php wp_footer(); ?>
</body>
</html>

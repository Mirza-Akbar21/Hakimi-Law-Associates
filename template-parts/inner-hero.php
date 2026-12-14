<?php
/**
 * Inner Page Hero with Breadcrumb.
 *
 * @package HakimiLaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title       = $args['title'] ?? get_the_title();
$eyebrow     = $args['eyebrow'] ?? get_post_meta( get_the_ID(), '_hla_eyebrow', true );
$subtitle    = $args['subtitle'] ?? '';
$parent_link = $args['parent_link'] ?? null;
?>
<section class="hla-inner-hero">
	<div class="hla-container">
		<nav class="hla-breadcrumb" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
			<?php if ( is_array( $parent_link ) && ! empty( $parent_link['url'] ) ) : ?>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( $parent_link['url'] ); ?>"><?php echo esc_html( $parent_link['label'] ); ?></a>
			<?php endif; ?>
			<span aria-hidden="true">/</span>
			<span aria-current="page"><?php echo esc_html( $title ); ?></span>
		</nav>

		<?php if ( $eyebrow ) : ?>
			<span class="hla-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
		<?php endif; ?>
		<h1 class="hla-inner-hero__title"><?php echo esc_html( $title ); ?></h1>
		<?php if ( $subtitle ) : ?>
			<p class="hla-inner-hero__subtitle"><?php echo esc_html( $subtitle ); ?></p>
		<?php endif; ?>
	</div>
</section>

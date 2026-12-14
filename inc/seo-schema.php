<?php
/**
 * SEO Meta Tags, JSON-LD Structured Data, XML Sitemap & GA4 Integration.
 *
 * @package HakimiLaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom document title for unique per-page SEO titles.
 */
function hakimi_document_title_parts( $title ) {
	if ( is_singular() ) {
		$custom = get_post_meta( get_the_ID(), '_hla_meta_title', true );
		if ( $custom ) {
			return array( 'title' => $custom );
		}
	}
	if ( is_front_page() ) {
		return array(
			'title' => 'Hakimi Law Associates — Integrated Professional Services | Tax, Audit, Accounting & Corporate Advisory',
		);
	}
	return $title;
}
add_filter( 'document_title_parts', 'hakimi_document_title_parts' );

/**
 * Output meta description, canonical, and JSON-LD in wp_head.
 */
function hakimi_output_seo_and_schema() {
	$desc = 'Hakimi Law Associates is an integrated professional services firm in Karachi delivering taxation, audit & risk advisory, accounting, corporate affairs, financial management, and business consulting.';
	if ( is_singular() ) {
		$custom_desc = get_post_meta( get_the_ID(), '_hla_meta_desc', true );
		if ( $custom_desc ) {
			$desc = $custom_desc;
		} elseif ( has_excerpt() ) {
			$desc = wp_strip_all_tags( get_the_excerpt() );
		}
	}
	echo '<meta name="description" content="' . esc_attr( wp_trim_words( $desc, 30, '…' ) ) . '" />' . "\n";

	// 1. Organization Schema.
	$org = array(
		'@context' => 'https://schema.org',
		'@type'    => 'Organization',
		'name'     => 'Hakimi Law Associates',
		'url'      => 'https://www.hakimilaw.org',
	);

	$same_as = array();
	foreach ( array( 'linkedin_url', 'facebook_url', 'youtube_url' ) as $sk ) {
		$u = hakimi_get_setting( $sk );
		if ( $u && false === stripos( $u, '[VERIFY' ) && filter_var( $u, FILTER_VALIDATE_URL ) ) {
			$same_as[] = $u;
		}
	}
	if ( ! empty( $same_as ) ) {
		$org['sameAs'] = $same_as;
	}

	$schemas = array( $org );

	// 2. LocalBusiness Schema ONLY for confirmed offices.
	if ( '1' === (string) hakimi_get_setting( 'machs_confirmed', '1' ) ) {
		$machs = array(
			'@context'     => 'https://schema.org',
			'@type'        => 'LocalBusiness',
			'name'         => 'Hakimi Law Associates — Head Office (MACHS, Karachi)',
			'url'          => 'https://www.hakimilaw.org',
			'address'      => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => 'Suite # 102–103, 1st Floor, Sumya Business Avenue, 9B, Opp. Kaybees, Mohammad Ali Society (MACHS)',
				'addressLocality' => 'Karachi',
				'addressCountry'  => 'PK',
			),
			'openingHours' => 'Mo-Sa 09:00-18:00',
		);
		$phone = hakimi_get_setting( 'phone' );
		if ( $phone && false === stripos( $phone, '[VERIFY' ) ) {
			$machs['telephone'] = $phone;
		}
		$schemas[] = $machs;
	}

	if ( '1' === (string) hakimi_get_setting( 'dha_confirmed', '0' ) ) {
		$dha = array(
			'@context'     => 'https://schema.org',
			'@type'        => 'LocalBusiness',
			'name'         => 'Hakimi Law Associates — DHA Branch Office (Karachi)',
			'url'          => 'https://www.hakimilaw.org',
			'address'      => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => 'Office # 102, 1st Floor, Haryani Chambers, Lane 3, Bukhari Commercial Area, D.H.A. Phase 6',
				'addressLocality' => 'Karachi',
				'addressCountry'  => 'PK',
			),
			'openingHours' => 'Mo-Sa 09:00-18:00',
		);
		$schemas[] = $dha;
	}

	// 3. FAQPage Schema on Service Division singles and Insights page.
	$faq_entities = array();
	if ( is_singular( 'hla_service' ) ) {
		$raw_faqs = get_post_meta( get_the_ID(), '_hla_faqs', true );
		if ( $raw_faqs ) {
			foreach ( preg_split( '/\r\n|\r|\n/', trim( $raw_faqs ) ) as $line ) {
				$parts = explode( '|', $line, 2 );
				if ( count( $parts ) === 2 ) {
					$faq_entities[] = array(
						'@type'          => 'Question',
						'name'           => trim( $parts[0] ),
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => trim( $parts[1] ),
						),
					);
				}
			}
		}
	} elseif ( is_page( 'insights-knowledge' ) ) {
		$general_faqs = hakimi_get_general_faqs();
		foreach ( $general_faqs as $item ) {
			$faq_entities[] = array(
				'@type'          => 'Question',
				'name'           => $item['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $item['a'],
				),
			);
		}
	}

	if ( ! empty( $faq_entities ) ) {
		$schemas[] = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $faq_entities,
		);
	}

	foreach ( $schemas as $schema ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}

	// 4. Configurable GA4 snippet.
	$ga4 = trim( hakimi_get_setting( 'ga4_measurement_id', '' ) );
	if ( $ga4 && preg_match( '/^G-[A-Z0-9]+$/i', $ga4 ) ) {
		?>
		<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga4 ); ?>"></script>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag(){dataLayer.push(arguments);}
			gtag('js', new Date());
			gtag('config', '<?php echo esc_js( $ga4 ); ?>');
		</script>
		<?php
	}
}
add_action( 'wp_head', 'hakimi_output_seo_and_schema', 5 );

/**
 * Exclude private CPTs from WordPress XML Sitemaps.
 */
function hakimi_sitemap_post_types( $post_types ) {
	unset( $post_types['hla_enquiry'] );
	return $post_types;
}
add_filter( 'wp_sitemaps_post_types', 'hakimi_sitemap_post_types' );

/**
 * General FAQs from Build Section 6.2 (used on Insights page and FAQPage schema).
 */
function hakimi_get_general_faqs() {
	return array(
		array(
			'q' => 'Q1: How do I start an engagement?',
			'a' => 'Book via website/WhatsApp -> scoping call -> written scope & fees -> kickoff.',
		),
		array(
			'q' => 'Q2: Do you serve clients outside Karachi & overseas Pakistanis?',
			'a' => 'Yes, nationwide & globally via remote coordination.',
		),
		array(
			'q' => 'Q3: How do you protect confidentiality?',
			'a' => 'Strict confidentiality controls; no third-party data sharing.',
		),
		array(
			'q' => 'Q4: Are tax rates kept current?',
			'a' => 'Yes, every alert, guide, and calculator carries a \'Last Verified\' date stamp reviewed by our Tax Lead.',
		),
	);
}

<?php
/**
 * Custom Post Types & Taxonomies.
 *
 * Registers:
 * - hla_service (Services — 8 Divisions)
 * - hla_industry (Industries — 7 Priority Sectors)
 * - hla_desk (International Desks — 5 Subpages)
 * - hla_team (Our Team — with 'tier' taxonomy)
 * - hla_insight (Insights & Knowledge — with 'hla_insight_type' taxonomy)
 * - hla_enquiry (Private CPT storing consultation & quick enquiry submissions in wp-admin)
 *
 * Phase 2 Architectural Readiness (NOT active in Phase 1):
 * Filter hooks `hakimi_register_phase2_cpts` are reserved for later addition of
 * RFP submissions with file upload, PDF publication library, compliance calendar,
 * case studies, alert subscriptions, and client document portal.
 *
 * @package HakimiLaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme Custom Post Types and Taxonomies.
 */
function hakimi_register_cpts_and_taxonomies() {

	// 1. Services (8 Divisions).
	register_post_type(
		'hla_service',
		array(
			'labels'       => array(
				'name'          => __( 'Services', 'hakimi-law' ),
				'singular_name' => __( 'Service Division', 'hakimi-law' ),
				'add_new_item'  => __( 'Add New Service Division', 'hakimi-law' ),
				'edit_item'     => __( 'Edit Service Division', 'hakimi-law' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array(
				'slug'       => 'services',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-portfolio',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'show_in_rest' => true,
		)
	);

	// 2. Industries (7 Confirmed Sectors).
	register_post_type(
		'hla_industry',
		array(
			'labels'       => array(
				'name'          => __( 'Industries', 'hakimi-law' ),
				'singular_name' => __( 'Industry Sector', 'hakimi-law' ),
				'add_new_item'  => __( 'Add New Industry Sector', 'hakimi-law' ),
				'edit_item'     => __( 'Edit Industry Sector', 'hakimi-law' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array(
				'slug'       => 'industries',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-chart-area',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'show_in_rest' => true,
		)
	);

	// 3. International Desks (5 Subpages).
	register_post_type(
		'hla_desk',
		array(
			'labels'       => array(
				'name'          => __( 'International Desks', 'hakimi-law' ),
				'singular_name' => __( 'International Desk', 'hakimi-law' ),
				'add_new_item'  => __( 'Add New Desk', 'hakimi-law' ),
				'edit_item'     => __( 'Edit Desk', 'hakimi-law' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array(
				'slug'       => 'international-services',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-admin-site-alt3',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'show_in_rest' => true,
		)
	);

	// 4. Team Profiles + "tier" taxonomy.
	register_taxonomy(
		'hla_team_tier',
		array( 'hla_team' ),
		array(
			'labels'            => array(
				'name'          => __( 'Team Tiers', 'hakimi-law' ),
				'singular_name' => __( 'Team Tier', 'hakimi-law' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'team-tier',
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'hla_team',
		array(
			'labels'       => array(
				'name'          => __( 'Our Team', 'hakimi-law' ),
				'singular_name' => __( 'Team Member', 'hakimi-law' ),
				'add_new_item'  => __( 'Add New Team Member', 'hakimi-law' ),
				'edit_item'     => __( 'Edit Team Member', 'hakimi-law' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array(
				'slug'       => 'our-team',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-groups',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'taxonomies'   => array( 'hla_team_tier' ),
			'show_in_rest' => true,
		)
	);

	// 5. Insights & Knowledge + Category taxonomy (Alerts, Guides, Articles).
	register_taxonomy(
		'hla_insight_type',
		array( 'hla_insight' ),
		array(
			'labels'            => array(
				'name'          => __( 'Insight Categories', 'hakimi-law' ),
				'singular_name' => __( 'Insight Category', 'hakimi-law' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'insight-category',
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'hla_insight',
		array(
			'labels'       => array(
				'name'          => __( 'Insights & Knowledge', 'hakimi-law' ),
				'singular_name' => __( 'Insight', 'hakimi-law' ),
				'add_new_item'  => __( 'Add New Insight', 'hakimi-law' ),
				'edit_item'     => __( 'Edit Insight', 'hakimi-law' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array(
				'slug'       => 'insights-knowledge',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-media-document',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			'taxonomies'   => array( 'hla_insight_type' ),
			'show_in_rest' => true,
		)
	);

	// 6. Private CPT for Consultation & Quick Enquiry Submissions (saved in wp-admin).
	register_post_type(
		'hla_enquiry',
		array(
			'labels'          => array(
				'name'          => __( 'Enquiries', 'hakimi-law' ),
				'singular_name' => __( 'Enquiry', 'hakimi-law' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'menu_icon'       => 'dashicons-email-alt',
			'supports'        => array( 'title', 'editor' ),
		)
	);

	// Reserved extension point for Phase 2 modules (RFP, Publications, Compliance Calendar, Case Studies, Portal).
	do_action( 'hakimi_register_phase2_cpts' );
}
add_action( 'init', 'hakimi_register_cpts_and_taxonomies' );

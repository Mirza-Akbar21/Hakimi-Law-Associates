<?php
/**
 * Custom Meta Boxes for Services, Industries, International Desks, Team, Insights, and Pages.
 *
 * Allows the client to edit all structured content directly from wp-admin without a page builder.
 *
 * @package HakimiLaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register meta boxes.
 */
function hakimi_add_meta_boxes() {
	add_meta_box(
		'hla_service_fields',
		__( 'Service Division Details', 'hakimi-law' ),
		'hakimi_render_service_meta_box',
		'hla_service',
		'normal',
		'high'
	);

	add_meta_box(
		'hla_industry_fields',
		__( 'Industry Sector Details', 'hakimi-law' ),
		'hakimi_render_industry_meta_box',
		'hla_industry',
		'normal',
		'high'
	);

	add_meta_box(
		'hla_desk_fields',
		__( 'International Desk Details', 'hakimi-law' ),
		'hakimi_render_desk_meta_box',
		'hla_desk',
		'normal',
		'high'
	);

	add_meta_box(
		'hla_team_fields',
		__( 'Team Member Profile Fields', 'hakimi-law' ),
		'hakimi_render_team_meta_box',
		'hla_team',
		'normal',
		'high'
	);

	add_meta_box(
		'hla_insight_fields',
		__( 'Insight Verification Metadata', 'hakimi-law' ),
		'hakimi_render_insight_meta_box',
		'hla_insight',
		'normal',
		'high'
	);

	add_meta_box(
		'hla_seo_fields',
		__( 'SEO & Page Header Metadata', 'hakimi-law' ),
		'hakimi_render_seo_meta_box',
		array( 'page', 'hla_service', 'hla_industry', 'hla_desk', 'hla_team', 'hla_insight' ),
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'hakimi_add_meta_boxes' );

/**
 * Helper to render a meta field row.
 */
function hakimi_meta_row( $id, $label, $value, $type = 'text', $help = '' ) {
	?>
	<p>
		<label for="<?php echo esc_attr( $id ); ?>"><strong><?php echo esc_html( $label ); ?></strong></label><br>
		<?php if ( 'textarea' === $type ) : ?>
			<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $id ); ?>" rows="4" class="large-text"><?php echo esc_textarea( $value ); ?></textarea>
		<?php elseif ( 'checkbox' === $type ) : ?>
			<input type="checkbox" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $id ); ?>" value="1" <?php checked( '1', (string) $value ); ?> />
		<?php else : ?>
			<input type="<?php echo esc_attr( $type ); ?>" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $id ); ?>" value="<?php echo esc_attr( $value ); ?>" class="large-text" />
		<?php endif; ?>
		<?php if ( $help ) : ?>
			<span class="description"><?php echo esc_html( $help ); ?></span>
		<?php endif; ?>
	</p>
	<?php
}

function hakimi_render_service_meta_box( $post ) {
	wp_nonce_field( 'hakimi_save_meta', 'hakimi_meta_nonce' );
	$g = static fn( $k ) => get_post_meta( $post->ID, $k, true );
	hakimi_meta_row( '_hla_icon', 'Icon Key', $g( '_hla_icon' ), 'text', 'One of: taxation, audit, accounting, corporate-legal, consulting, finance, international, hr-payroll' );
	hakimi_meta_row( '_hla_short_desc', 'Card Short Description', $g( '_hla_short_desc' ), 'textarea' );
	hakimi_meta_row( '_hla_who_for', '1. Overview & Who This Service Is For', $g( '_hla_who_for' ), 'textarea' );
	hakimi_meta_row( '_hla_services_included', '2. Services Included (one per line)', $g( '_hla_services_included' ), 'textarea' );
	hakimi_meta_row( '_hla_exclusions', '3. Scope Exclusions', $g( '_hla_exclusions' ), 'textarea' );
	hakimi_meta_row( '_hla_how_it_works', '4. How the Engagement Works (steps separated by -> or newline)', $g( '_hla_how_it_works' ), 'textarea' );
	hakimi_meta_row( '_hla_deliverables', '5a. Deliverables', $g( '_hla_deliverables' ), 'textarea' );
	hakimi_meta_row( '_hla_timelines', '5b. Indicative Timelines', $g( '_hla_timelines' ), 'textarea' );
	hakimi_meta_row( '_hla_delivery_party', '6. Who Provides This Service — Delivery Party', $g( '_hla_delivery_party' ), 'textarea' );
	hakimi_meta_row( '_hla_documents', '7. Verified Documents Normally Required (one per line; prefix "Group Name: items" for entity tabs)', $g( '_hla_documents' ), 'textarea' );
	hakimi_meta_row( '_hla_faqs', '8. Frequently Asked Questions (one per line: Question | Answer)', $g( '_hla_faqs' ), 'textarea' );
}

function hakimi_render_industry_meta_box( $post ) {
	wp_nonce_field( 'hakimi_save_meta', 'hakimi_meta_nonce' );
	$g = static fn( $k ) => get_post_meta( $post->ID, $k, true );
	hakimi_meta_row( '_hla_icon', 'Icon Key', $g( '_hla_icon' ), 'text', 'One of: manufacturing, importers, trading-retail, construction, smes-family, professional, it-pseb' );
	hakimi_meta_row( '_hla_sector_overview', 'Sector Overview', $g( '_hla_sector_overview' ), 'textarea' );
	hakimi_meta_row( '_hla_business_issues', 'Common Business Issues (comma or newline separated)', $g( '_hla_business_issues' ), 'textarea' );
	hakimi_meta_row( '_hla_relevant_services', 'Relevant Hakimi Services (one per line: Service Slug | Display Label)', $g( '_hla_relevant_services' ), 'textarea' );
}

function hakimi_render_desk_meta_box( $post ) {
	wp_nonce_field( 'hakimi_save_meta', 'hakimi_meta_nonce' );
	$g = static fn( $k ) => get_post_meta( $post->ID, $k, true );
	hakimi_meta_row( '_hla_desk_type', 'Desk Type', $g( '_hla_desk_type' ), 'text', 'standard, coordination, or disclosures' );
	hakimi_meta_row( '_hla_desk_services', 'Services Offered', $g( '_hla_desk_services' ), 'textarea' );
	hakimi_meta_row( '_hla_desk_delivery_party', 'Responsible Delivery Party', $g( '_hla_desk_delivery_party' ), 'textarea' );
	hakimi_meta_row( '_hla_desk_exclusions', 'Exclusions', $g( '_hla_desk_exclusions' ), 'textarea' );
	hakimi_meta_row( '_hla_desk_steps', 'Coordination Steps (one per line, for Cross-Border Coordination)', $g( '_hla_desk_steps' ), 'textarea' );
}

function hakimi_render_team_meta_box( $post ) {
	wp_nonce_field( 'hakimi_save_meta', 'hakimi_meta_nonce' );
	$g = static fn( $k ) => get_post_meta( $post->ID, $k, true );
	hakimi_meta_row( '_hla_designation', 'Approved Designation', $g( '_hla_designation' ) );
	hakimi_meta_row( '_hla_qualifications', 'Qualifications', $g( '_hla_qualifications' ) );
	hakimi_meta_row( '_hla_experience', 'Experience Summary', $g( '_hla_experience' ), 'textarea' );
	hakimi_meta_row( '_hla_responsibilities', 'Areas of Responsibility (one per line)', $g( '_hla_responsibilities' ), 'textarea' );
	hakimi_meta_row( '_hla_linkedin', 'LinkedIn URL (or [VERIFY] placeholder)', $g( '_hla_linkedin' ) );
	hakimi_meta_row( '_hla_featured', 'Feature on Home Page', $g( '_hla_featured' ), 'checkbox' );
}

function hakimi_render_insight_meta_box( $post ) {
	wp_nonce_field( 'hakimi_save_meta', 'hakimi_meta_nonce' );
	$g = static fn( $k ) => get_post_meta( $post->ID, $k, true );
	hakimi_meta_row( '_hla_last_verified', 'Last Verified Date', $g( '_hla_last_verified' ) );
	hakimi_meta_row( '_hla_reviewer', 'Named Tax Reviewer', $g( '_hla_reviewer' ) );
}

function hakimi_render_seo_meta_box( $post ) {
	wp_nonce_field( 'hakimi_save_meta', 'hakimi_meta_nonce' );
	$g = static fn( $k ) => get_post_meta( $post->ID, $k, true );
	hakimi_meta_row( '_hla_meta_title', 'Custom Meta Title (optional)', $g( '_hla_meta_title' ) );
	hakimi_meta_row( '_hla_meta_desc', 'Custom Meta Description (optional)', $g( '_hla_meta_desc' ), 'textarea' );
	hakimi_meta_row( '_hla_eyebrow', 'Hero Eyebrow Label (optional)', $g( '_hla_eyebrow' ) );
}

/**
 * Save meta box values.
 */
function hakimi_save_meta_boxes( $post_id ) {
	if ( ! isset( $_POST['hakimi_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hakimi_meta_nonce'] ) ), 'hakimi_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_keys = array(
		'_hla_icon',
		'_hla_desk_type',
		'_hla_designation',
		'_hla_qualifications',
		'_hla_linkedin',
		'_hla_last_verified',
		'_hla_reviewer',
		'_hla_meta_title',
		'_hla_eyebrow',
	);
	foreach ( $text_keys as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}

	$textarea_keys = array(
		'_hla_short_desc',
		'_hla_who_for',
		'_hla_services_included',
		'_hla_exclusions',
		'_hla_how_it_works',
		'_hla_deliverables',
		'_hla_timelines',
		'_hla_delivery_party',
		'_hla_documents',
		'_hla_faqs',
		'_hla_sector_overview',
		'_hla_business_issues',
		'_hla_relevant_services',
		'_hla_desk_services',
		'_hla_desk_delivery_party',
		'_hla_desk_exclusions',
		'_hla_desk_steps',
		'_hla_experience',
		'_hla_responsibilities',
		'_hla_meta_desc',
	);
	foreach ( $textarea_keys as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}

	if ( 'hla_team' === get_post_type( $post_id ) ) {
		update_post_meta( $post_id, '_hla_featured', ! empty( $_POST['_hla_featured'] ) ? '1' : '0' );
	}
}
add_action( 'save_post', 'hakimi_save_meta_boxes' );

<?php
/**
 * Idempotent Content Seeder for Hakimi Law Associates.
 *
 * Populates Pages, 8 Service Divisions, 7 Industry Sectors, 5 International Desks,
 * Team Tiers & Verified Profiles, and Draft Insight Titles on theme activation.
 *
 * @package HakimiLaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper to insert or fetch a post by slug and post_type.
 */
function hakimi_seed_post( $slug, $post_type, $args, $meta = array(), $tax_input = array() ) {
	$existing = get_page_by_path( $slug, OBJECT, $post_type );
	if ( $existing ) {
		return $existing->ID;
	}

	$data = wp_parse_args(
		$args,
		array(
			'post_name'   => $slug,
			'post_type'   => $post_type,
			'post_status' => 'publish',
		)
	);

	$post_id = wp_insert_post( $data );
	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return 0;
	}

	foreach ( $meta as $k => $v ) {
		update_post_meta( $post_id, $k, $v );
	}

	foreach ( $tax_input as $taxonomy => $terms ) {
		wp_set_object_terms( $post_id, $terms, $taxonomy );
	}

	return $post_id;
}

/**
 * Run full theme content seed.
 */
function hakimi_run_seeder() {
	// Ensure CPTs and taxonomies are registered before seeding.
	if ( ! post_type_exists( 'hla_service' ) ) {
		hakimi_register_cpts_and_taxonomies();
	}

	// 1. Pages.
	$home_id = hakimi_seed_post(
		'home',
		'page',
		array(
			'post_title' => 'Home',
			'menu_order' => 1,
		)
	);
	if ( $home_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}

	$pages = array(
		'about-us'               => array( 'title' => 'About Us', 'tpl' => 'page-about-us.php' ),
		'services'               => array( 'title' => 'Services', 'tpl' => 'page-services.php' ),
		'industries'             => array( 'title' => 'Industries', 'tpl' => 'page-industries.php' ),
		'international-services' => array( 'title' => 'International Services', 'tpl' => 'page-international-services.php' ),
		'our-team'               => array( 'title' => 'Our Team', 'tpl' => 'page-our-team.php' ),
		'insights-knowledge'     => array( 'title' => 'Insights & Knowledge', 'tpl' => 'page-insights-knowledge.php' ),
		'tax-calculator'         => array( 'title' => 'Tax Calculator', 'tpl' => 'page-tax-calculator.php' ),
		'careers'                => array( 'title' => 'Careers', 'tpl' => 'page-careers.php' ),
		'book-a-consultation'    => array( 'title' => 'Book a Consultation', 'tpl' => 'page-book-a-consultation.php' ),
		'privacy-notice'         => array( 'title' => 'Privacy Notice', 'tpl' => 'page-privacy-notice.php' ),
		'terms-disclaimer'       => array( 'title' => 'Terms & Disclaimer', 'tpl' => 'page-terms-disclaimer.php' ),
	);

	foreach ( $pages as $slug => $info ) {
		hakimi_seed_post(
			$slug,
			'page',
			array( 'post_title' => $info['title'] ),
			array( '_wp_page_template' => $info['tpl'] )
		);
	}

	// 2. Eight Service Divisions (Build Section 1.2 & 3.1-3.8).
	$services = array(
		array(
			'slug'  => 'taxation-regulatory-compliance',
			'title' => 'Taxation & Regulatory Compliance',
			'order' => 1,
			'meta'  => array(
				'_hla_icon'              => 'taxation',
				'_hla_short_desc'        => 'Income tax, federal & provincial sales tax (FBR, SRB, PRA, BRA, KPRA), withholding statements, FBR audits/appeals, and PSEB tax compliance.',
				'_hla_who_for'           => 'Designed for salaried individuals, sole proprietors, AOPs, private limited companies, IT/PSEB exporters, and non-residents seeking accurate, timely compliance with FBR and provincial revenue authorities (SRB, PRA, BRA, KPRA).',
				'_hla_services_included' => "Income Tax Registration (NTN) and annual return filing for individuals, AOPs, and companies.\nFederal (FBR) and Provincial (SRB, PRA, BRA, KPRA) Sales Tax registration and monthly return filing.\nQuarterly and annual Withholding Tax (WHT) statements under Sections 165 and 149 of the Income Tax Ordinance, 2001.\nHandling FBR notices, tax audits, assessments, appeals, and tax refund/exemption applications.\nPSEB / IT-export tax compliance, tax health checks, ATL restoration, and annual tax compliance calendars.",
				'_hla_exclusions'        => 'Does not include representation in High Court or Supreme Court writ petitions unless separately engaged through an authorised High Court Advocate. Tax filings depend on accurate, complete source records provided by the client.',
				'_hla_how_it_works'      => "1. Initial Scoping & Verified Document Checklist\n2. Technical Review & Tax Computation\n3. Client Approval of Draft Return/Response\n4. Portal Filing (IRIS/SRB/PRA) & Proof of Submission",
				'_hla_deliverables'      => 'Filed tax returns, CPR/challans, IRIS/provincial acknowledgements, written tax memos, and compliance calendars.',
				'_hla_timelines'         => 'NTN (1–3 working days), Annual Returns (3–7 working days post complete data), Sales Tax Registration (5–10 working days subject to biometric/pre-verification).',
				'_hla_delivery_party'    => 'Delivered by Hakimi Law Associates’ Taxation & Regulatory team under Partner / Senior Tax Advisor supervision.',
				'_hla_documents'         => "Salaried Individual: Color copy of CNIC, annual salary/tax deduction certificate, bank statements, wealth/asset & personal expense details.\nSole Proprietor: Color copy of CNIC, business letterhead, rent agreement/ownership deed, latest paid utility bill, bank maintenance certificate, annual accounts.\nPartnership / AOP: Registered Partnership Deed, Form C, CNICs of all partners, partner authorization letter, office rent/ownership & utility bill, bank certificate, annual accounts.\nPrivate Limited Company: SECP Incorporation Certificate, Memorandum & Articles of Association, Form II/A/29, CNICs of directors, principal officer authorization, bank certificate, signed/audited financial statements.",
				'_hla_faqs'              => "Can you handle both Federal (FBR) and Provincial (SRB/PRA) sales tax? | Yes, we manage registration, monthly returns, and compliance notices across FBR, SRB, PRA, BRA, and KPRA.\nDo you assist with Active Taxpayer List (ATL) restoration? | Yes, we file pending returns and process applicable ATL surcharges to restore your active filer status.",
			),
		),
		array(
			'slug'  => 'audit-assurance-risk-advisory',
			'title' => 'Audit, Assurance & Risk Advisory',
			'order' => 2,
			'meta'  => array(
				'_hla_icon'              => 'audit',
				'_hla_short_desc'        => 'Internal and operational audits, internal-control reviews, SOP development, risk assessments, and audit-readiness support.',
				'_hla_who_for'           => 'Built for SMEs, family-owned businesses, manufacturers, distributors, and corporate boards seeking stronger internal controls, reduced operational leakage, governance discipline, and audit readiness.',
				'_hla_services_included' => "Internal and operational audit assignments (periodic, project-based, or co-sourced).\nInternal-controls review, enterprise risk assessment, and control-gap analysis.\nTargeted cycle reviews covering inventory, fixed assets, procurement, revenue, receivables, and payroll.\nCompliance reviews, SOP manual development, audit manuals, and follow-up on prior audit observations.\nFraud-risk assessments and pre-audit readiness support ahead of statutory external audits.",
				'_hla_exclusions'        => 'Statutory external audits required under the Companies Act, 2017 are strictly distinguished from internal audit and advisory work and are only undertaken where full statutory eligibility, ICAP practising requirements, and independence rules are met.',
				'_hla_how_it_works'      => "1. Risk Scoping & Audit Plan\n2. Process Walkthroughs & Sample Testing\n3. Draft Observation Discussion with Management\n4. Final Audit Report with Prioritized Action Plan\n5. Follow-Up Verification",
				'_hla_deliverables'      => 'Internal Audit Reports, Risk & Control Matrices, SOP Manuals, and Management Action Trackers.',
				'_hla_timelines'         => '2–6 weeks depending on entity size and number of cycles reviewed.',
				'_hla_delivery_party'    => 'Led by senior chartered accountancy and internal-audit advisory leadership.',
				'_hla_documents'         => "Organisation chart and delegation of authority matrix (if available).\nTrial balance, chart of accounts, and latest financial statements.\nExisting SOPs, inventory/fixed-asset registers, and prior internal/external audit reports.",
				'_hla_faqs'              => "How is internal audit different from statutory external audit? | Internal audit focuses on strengthening internal controls, preventing operational leakage, and improving efficiency for management, whereas statutory audit provides an independent opinion on financial statements for shareholders and regulators.\nCan you design SOPs from scratch for a growing family business? | Yes, we document practical finance, procurement, inventory, and sales SOPs tailored to your team size.",
			),
		),
		array(
			'slug'  => 'accounting-financial-management',
			'title' => 'Accounting & Financial Management',
			'order' => 3,
			'meta'  => array(
				'_hla_icon'              => 'accounting',
				'_hla_short_desc'        => 'Bookkeeping, monthly closing, financial statements, budgeting, cash-flow planning, costing, and Virtual CFO support.',
				'_hla_who_for'           => 'Tailored for startups, SMEs, trading/retail businesses, IT exporters, and growing companies that need reliable monthly books, management reporting, and senior financial oversight without the overhead of a full-time CFO.',
				'_hla_services_included' => "Day-to-day bookkeeping, accounting supervision, and structured monthly closing.\nPreparation of financial statements and monthly management accounts (P&L, Balance Sheet, Cash Flow).\nAnnual budgeting, financial forecasting, cash-flow planning, and working-capital management.\nProduct/project costing, margin analysis, and departmental profitability reporting.\nAccounts payable/receivable management, payroll accounting, and Virtual CFO / periodic controller support.",
				'_hla_exclusions'        => 'Does not include statutory external audit sign-off on financial statements prepared by the firm (to preserve independence) or custody of client bank signatory credentials.',
				'_hla_how_it_works'      => "1. Chart of Accounts & Software Setup\n2. Monthly Data Cutoff & Reconciliation\n3. Management Accounts & Variance Pack\n4. Monthly Executive Review Call",
				'_hla_deliverables'      => 'Monthly Management Accounts Pack, Bank/AR/AP Reconciliations, Cash-Flow Forecast, and Annual Budget Model.',
				'_hla_timelines'         => 'Monthly close completed within 7–10 working days of receiving complete source records.',
				'_hla_delivery_party'    => 'Delivered by Hakimi’s Accounting & Finance team with senior FCA oversight for Virtual CFO engagements.',
				'_hla_documents'         => "Bank statements, sales/purchase invoices, and expense vouchers.\nPrior-year financial statements and opening trial balance.\nAccess to accounting software (QuickBooks, Xero, Tally, ERP, or Excel ledgers).",
				'_hla_faqs'              => "Which accounting software do you support? | We work with QuickBooks Online, Xero, Tally, Peachtree/Sage, and local Pakistani ERPs.\nWhat does Virtual CFO support cover? | Periodic senior oversight covering monthly financial reviews, cash-flow planning, budgeting, KPI tracking, and bank/board readiness.",
			),
		),
		array(
			'slug'  => 'corporate-legal-services',
			'title' => 'Corporate & Legal Services',
			'order' => 4,
			'meta'  => array(
				'_hla_icon'              => 'corporate-legal',
				'_hla_short_desc'        => 'SECP company/SMC/LLP registrations, statutory filings, Chamber/PSW/PSEB registrations, IP/trademarks, and commercial documentation.',
				'_hla_who_for'           => 'Supports founders, SMEs, NPOs, exporters, and corporate groups with clean entity formation, SECP statutory compliance, intellectual property protection, and commercial legal documentation.',
				'_hla_services_included' => "Company & Entity Registration: Private Limited Company, Single Member Company (SMC), LLP, Partnership/AOP, and NPO/Trust.\nSECP Statutory Compliance: Annual returns (Form A/29), share transfers, director changes, board/shareholder resolutions, and statutory registers.\nTrade & Sector Registrations: Chamber of Commerce, Pakistan Single Window (PSW), and PSEB (Pakistan Software Export Board).\nIntellectual Property (IPO Pakistan): Trademark, Copyright, and Patent registration coordination.\nCommercial Contracts & Legal Documentation: Shareholder agreements, vendor/employment contracts, and legal notices.",
				'_hla_exclusions'        => 'Reserved court litigation and formal legal representation before superior courts are undertaken strictly by appropriately qualified and licensed legal practitioners under separate engagement terms.',
				'_hla_how_it_works'      => "1. Name Availability & Entity Structure Advisory\n2. Document Drafting & Verification\n3. SECP / IPO / PSEB Portal Submission\n4. Certificate Issuance & Post-Incorporation Compliance Handover",
				'_hla_deliverables'      => 'Incorporation Certificates, Certified MOA/AOA/SECP Forms, Trademark Filing Receipts, and Signed Agreements.',
				'_hla_timelines'         => 'Pvt. Ltd./SMC (3–7 working days), LLP/Partnership (5–10 working days), NPO (3–4 months subject to regulatory NOCs).',
				'_hla_delivery_party'    => 'Delivered by Hakimi’s Corporate Affairs team and appropriately authorised legal practitioners.',
				'_hla_documents'         => "Private Limited / SMC: Three proposed names, CNICs/NTNs of directors/subscribers, registered office address, principal business activity, authorized/paid-up capital, and shareholding distribution.\nLLP: Three proposed names, executed LLP Agreement, CNICs/NTNs of designated partners, registered office address, and capital contribution details. (Note: LLPs do not require share capital or a CEO.)\nTrademark / IP: TM-1 form, logo/wordmark artwork, specification of goods/services class, CNIC of applicant, and business letterhead.",
				'_hla_faqs'              => "Should I register a Sole Proprietorship, SMC, Pvt. Ltd., or LLP? | The optimal structure depends on liability protection, investor readiness, and tax profile; we walk you through the trade-offs during scoping.\nDo you handle PSEB registration for IT companies and freelancers? | Yes, we manage new PSEB registrations, annual renewals, and aligned IT-export tax compliance.",
			),
		),
		array(
			'slug'  => 'business-management-consulting',
			'title' => 'Business & Management Consulting',
			'order' => 5,
			'meta'  => array(
				'_hla_icon'              => 'consulting',
				'_hla_short_desc'        => 'Process improvement, organisational restructuring, SOPs & authority matrices, ERP/MIS oversight, and management KPI dashboards.',
				'_hla_who_for'           => 'Designed for established SMEs, family groups, and corporate leadership teams seeking operational discipline, documented SOPs, ERP/MIS modernization, and data-driven management reporting.',
				'_hla_services_included' => "Business-process reviews and organisational restructuring.\nOperational process improvement across finance, procurement, sales, inventory, and administration.\nDevelopment of Policies, SOPs, Delegation of Authority (DoA) matrices, and departmental job descriptions.\nERP / MIS requirements assessment, vendor/system-selection support, and implementation oversight.\nExecutive management dashboards, KPI design, and periodic business-performance reviews.",
				'_hla_exclusions'        => 'Does not include direct ERP software coding or third-party software licensing; we act as your independent, vendor-neutral functional advisor alongside your chosen ERP vendor.',
				'_hla_how_it_works'      => "1. Diagnostic & Stakeholder Interviews\n2. Process Mapping & Gap Analysis\n3. Target Design (SOPs/KPIs/ERP Specs)\n4. Implementation Oversight & Handover",
				'_hla_deliverables'      => 'Diagnostic Report, Approved SOP & Authority Manuals, ERP RFP/Requirements Specification, and KPI Dashboard Templates.',
				'_hla_timelines'         => '4–10 weeks depending on scope.',
				'_hla_delivery_party'    => 'Led by senior management and chartered accountancy advisory leadership (bringing 38+ years of corporate finance, HR, and ERP/MIS experience).',
				'_hla_documents'         => "Current organisation chart and departmental headcount.\nExisting process notes, ERP/software overview, and sample management reports.",
				'_hla_faqs'              => "Can you help us select and oversee an ERP without selling a specific software? | Yes—we remain strictly vendor-neutral, helping you define requirements, evaluate proposals, and oversee clean financial and control migration.\nIs this suitable for family-owned businesses transitioning to professional management? | Yes, establishing clear authority matrices, SOPs, and executive dashboards is one of our core advisory strengths.",
			),
		),
		array(
			'slug'  => 'financial-advisory-corporate-finance',
			'title' => 'Financial Advisory & Corporate Finance',
			'order' => 6,
			'meta'  => array(
				'_hla_icon'              => 'finance',
				'_hla_short_desc'        => 'Bankable feasibility studies, financial modelling, working-capital diagnostics, restructuring, and transaction coordination.',
				'_hla_who_for'           => 'Supports business owners, investors, and CFOs preparing for expansion, commercial bank financing, capital restructuring, or strategic transactions.',
				'_hla_services_included' => "Bankable business plans, project feasibility studies, and multi-year financial projections.\nDynamic financial modelling, investment appraisal (NPV/IRR/Payback), and scenario/sensitivity analysis.\nWorking-capital diagnostics and funding-requirement structuring.\nBusiness turnaround, cost-optimization, and financial-performance improvement plans.\nFinancial due diligence, valuation support, and M&A transaction coordination (subject to scope and specialist resources).",
				'_hla_exclusions'        => 'Does not constitute licensed investment-banking underwriting, securities brokerage, or a guarantee of commercial bank loan or investor approval.',
				'_hla_how_it_works'      => "1. Commercial Assumptions Workshop\n2. Model Construction & Stress-Testing\n3. Draft Feasibility/Advisory Review\n4. Final Executive Report & Editable Model Handover",
				'_hla_deliverables'      => 'Feasibility Study Report, Dynamic Excel Financial Model, and Executive Banker/Investor Pack.',
				'_hla_timelines'         => '2–5 weeks.',
				'_hla_delivery_party'    => 'Led by senior chartered accountancy and corporate-finance advisory leadership.',
				'_hla_documents'         => "Historical 3-year financial statements (for existing businesses) or project capex/opex quotes (for new ventures).\nMarket, pricing, and production/service capacity assumptions.",
				'_hla_faqs'              => 'Are your feasibility studies structured for Pakistani commercial banks? | Yes, we build projections, DSCR/cash-flow ratios, and sensitivity tables aligned with commercial banking credit evaluation standards.',
			),
		),
		array(
			'slug'  => 'international-business-services',
			'title' => 'International Business Services',
			'order' => 7,
			'meta'  => array(
				'_hla_icon'              => 'international',
				'_hla_short_desc'        => 'Cross-border Pakistan, USA (LLC/EIN/ITIN/tax), and UAE business-setup & compliance coordination through qualified local partners.',
				'_hla_who_for'           => 'Assists Pakistani entrepreneurs, IT exporters, e-commerce sellers, and overseas Pakistanis expanding into the USA and UAE or managing cross-border Pakistan compliance.',
				'_hla_services_included' => "USA Coordination: LLC formation, EIN & ITIN assistance, federal/state tax filing coordination, trademark coordination, and bookkeeping.\nUAE Coordination: Mainland/Free Zone business-setup coordination, UAE Corporate Tax, VAT registration/filing, and accounting.\nOverseas Pakistani tax, property/asset reporting, and non-resident Pakistan compliance.\nCross-border accounting alignment and international structuring guidance.",
				'_hla_exclusions'        => 'Hakimi Law Associates does NOT guarantee third-party bank-account opening, merchant-account approval, visa approvals, or overseas regulatory outcomes. Regulated US tax filings and UAE services are delivered or supervised by appropriately qualified local professionals/partners in the respective jurisdiction.',
				'_hla_how_it_works'      => "1. Jurisdiction & Structure Assessment\n2. Local Partner Alignment & Document Collection\n3. Filing & Coordination\n4. Ongoing Annual Compliance Calendar",
				'_hla_deliverables'      => 'Formation Certificates, EIN/Tax IDs, Filed Returns, and Annual Compliance Calendars.',
				'_hla_timelines'         => 'USA LLC/EIN (1–4 weeks), UAE Setup (2–4 weeks subject to authority approvals).',
				'_hla_delivery_party'    => 'Coordinated by Hakimi Law Associates in partnership with qualified US and UAE delivery partners.',
				'_hla_documents'         => "Valid passport copy, CNIC, proof of residential address, and proposed business activity.\nExisting company/tax records (for cross-border restructuring or ongoing tax filings).",
				'_hla_faqs'              => 'Can you guarantee a US or UAE business bank account? | No—bank account approval is solely at the discretion of each bank’s KYC/compliance team. We assist with complete, accurate documentation to support your application.',
			),
		),
		array(
			'slug'  => 'hr-payroll-outsourcing-services',
			'title' => 'HR, Payroll & Outsourcing Services',
			'order' => 8,
			'meta'  => array(
				'_hla_icon'              => 'hr-payroll',
				'_hla_short_desc'        => 'Executive recruitment, compliant monthly payroll processing, HR policy manuals, and outsourced finance & back-office support.',
				'_hla_who_for'           => 'Helps growing companies build structured HR foundations, run accurate compliant monthly payroll, and outsource routine finance and back-office functions.',
				'_hla_services_included' => "Talent acquisition, candidate screening, and executive search for finance, tax, and corporate roles.\nMonthly payroll processing, salary slips, income-tax withholding (u/s 149), EOBI/SESSI coordination, and payroll accounting.\nHR policy manuals, employee handbooks, job descriptions, and organisation structures.\nPerformance appraisal frameworks and HR administration systems.\nOutsourced accounting, finance, and back-office administrative support.",
				'_hla_exclusions'        => 'Does not include labour-court litigation (handled separately through authorised legal counsel) or direct employer-of-record legal liability unless explicitly contracted.',
				'_hla_how_it_works'      => "1. Scope & Headcount/Role Brief\n2. System/Policy Setup or Candidate Sourcing\n3. Monthly Payroll Run / Shortlist Review\n4. Ongoing Support",
				'_hla_deliverables'      => 'Monthly Payroll Register, Tax Deduction Schedules, HR Policy Manual, and Vetted Candidate Shortlists.',
				'_hla_timelines'         => 'Monthly payroll processed within 2–3 working days post attendance cutoff.',
				'_hla_delivery_party'    => 'Delivered by Hakimi’s HR & Outsourcing team.',
				'_hla_documents'         => 'Employee master list, salary structures, attendance/leave records, and existing HR policies (if any).',
				'_hla_faqs'              => 'Do you calculate monthly salary tax deductions as per current FBR slabs? | Yes, every monthly payroll run incorporates current Finance Act salary tax slabs and prepares annual employee tax deduction certificates.',
			),
		),
	);

	foreach ( $services as $s ) {
		hakimi_seed_post(
			$s['slug'],
			'hla_service',
			array(
				'post_title'   => $s['title'],
				'post_excerpt' => $s['meta']['_hla_short_desc'],
				'menu_order'   => $s['order'],
			),
			$s['meta']
		);
	}

	// 3. Seven Confirmed Industry Sectors (Build Section 4.1-4.7).
	$industries = array(
		array(
			'slug'  => 'manufacturing-industrial',
			'title' => 'Manufacturing & Industrial',
			'order' => 1,
			'meta'  => array(
				'_hla_icon'              => 'manufacturing',
				'_hla_sector_overview'   => 'Manufacturers manage complex raw-material supply chains, capital-intensive operations, and high sales-tax and withholding scrutiny.',
				'_hla_business_issues'   => "Inventory shrinkage\ninaccurate product costing\nfixed-asset tracking gaps\nsales-tax input adjustments\nERP reporting bottlenecks",
				'_hla_relevant_services' => "taxation-regulatory-compliance | Taxation & Regulatory Compliance\naudit-assurance-risk-advisory | Audit, Assurance & Risk Advisory\naccounting-financial-management | Accounting & Financial Management\nbusiness-management-consulting | Business & Management Consulting (ERP/SOPs)",
			),
		),
		array(
			'slug'  => 'importers-exporters-distributors',
			'title' => 'Importers, Exporters & Distributors',
			'order' => 2,
			'meta'  => array(
				'_hla_icon'              => 'importers',
				'_hla_sector_overview'   => 'Cross-border trade requires tight landed-cost visibility, customs/PSW compliance, and disciplined distributor receivables control.',
				'_hla_business_issues'   => "Import costing variances\nPSW/Chamber compliance\ndistributor credit exposure\nwithholding tax reconciliations\nworking-capital cycles",
				'_hla_relevant_services' => "taxation-regulatory-compliance | Taxation & Regulatory Compliance\ncorporate-legal-services | Corporate & Legal Services (PSW/Chamber)\naudit-assurance-risk-advisory | Audit & Risk Advisory\naccounting-financial-management | Accounting & Financial Management",
			),
		),
		array(
			'slug'  => 'trading-wholesale-retail',
			'title' => 'Trading, Wholesale & Retail',
			'order' => 3,
			'meta'  => array(
				'_hla_icon'              => 'trading-retail',
				'_hla_sector_overview'   => 'High-volume trading and retail enterprises depend on accurate margin tracking, multi-branch stock controls, and timely federal/provincial sales-tax filings.',
				'_hla_business_issues'   => "Margin erosion\nbranch-level stock leakage\nPOS-to-accounting reconciliation gaps\npayroll turnover\nSRB/PRA/FBR sales-tax compliance",
				'_hla_relevant_services' => "accounting-financial-management | Accounting & Financial Management\naudit-assurance-risk-advisory | Audit & Risk Advisory\ntaxation-regulatory-compliance | Taxation & Regulatory Compliance\nhr-payroll-outsourcing-services | HR, Payroll & Outsourcing",
			),
		),
		array(
			'slug'  => 'construction-real-estate',
			'title' => 'Construction & Real Estate',
			'order' => 4,
			'meta'  => array(
				'_hla_icon'              => 'construction',
				'_hla_sector_overview'   => 'Developers and contractors navigate multi-year project lifecycles, milestone cash flows, and specialized real-estate tax rules.',
				'_hla_business_issues'   => "Project cost overruns\ncontractor withholding compliance\nfeasibility validation\nadvance-receipt accounting\nSECP/corporate structuring",
				'_hla_relevant_services' => "financial-advisory-corporate-finance | Financial Advisory & Corporate Finance\naccounting-financial-management | Accounting & Financial Management\ntaxation-regulatory-compliance | Taxation & Regulatory Compliance\ncorporate-legal-services | Corporate & Legal Services",
			),
		),
		array(
			'slug'  => 'smes-startups-family-businesses',
			'title' => 'SMEs, Startups & Family Businesses',
			'order' => 5,
			'meta'  => array(
				'_hla_icon'              => 'smes-family',
				'_hla_sector_overview'   => 'Growing enterprises and family groups need institutional financial discipline and clean governance without excessive overhead.',
				'_hla_business_issues'   => "Informal bookkeeping\nfounder dependency\nabsence of budgets/KPIs\nscaling tax and SECP compliance",
				'_hla_relevant_services' => "accounting-financial-management | Accounting & Financial Management (Virtual CFO)\ncorporate-legal-services | Corporate & Legal Services\nbusiness-management-consulting | Business & Management Consulting\ntaxation-regulatory-compliance | Taxation & Regulatory Compliance",
			),
		),
		array(
			'slug'  => 'professional-services',
			'title' => 'Professional Services',
			'order' => 6,
			'meta'  => array(
				'_hla_icon'              => 'professional',
				'_hla_sector_overview'   => 'Consulting, medical, engineering, and agency practices require clean partner accounting, provincial service-tax compliance, and statutory upkeep.',
				'_hla_business_issues'   => "Partner drawings/taxation\nprovincial service sales tax (SRB/PRA)\npayroll withholding\nback-office administration",
				'_hla_relevant_services' => "taxation-regulatory-compliance | Taxation & Regulatory Compliance\naccounting-financial-management | Accounting & Financial Management\nhr-payroll-outsourcing-services | HR, Payroll & Outsourcing\ncorporate-legal-services | Corporate & Legal Services",
			),
		),
		array(
			'slug'  => 'it-software-exporters-freelancers-pseb',
			'title' => 'IT, Software Exporters & Freelancers (PSEB)',
			'order' => 7,
			'meta'  => array(
				'_hla_icon'              => 'it-pseb',
				'_hla_sector_overview'   => 'Pakistan’s IT and software-export sector benefits from specialized tax regimes that require precise PSEB registration and banking documentation.',
				'_hla_business_issues'   => "PSEB registration/renewals\nexport-income tax regime & PRC documentation\ninternational invoicing (USA LLC/UAE)\nscaling finance operations",
				'_hla_relevant_services' => "taxation-regulatory-compliance | Taxation & Regulatory Compliance\ncorporate-legal-services | Corporate & Legal Services (PSEB)\ninternational-business-services | International Business Services\naccounting-financial-management | Accounting & Financial Management",
			),
		),
	);

	foreach ( $industries as $ind ) {
		hakimi_seed_post(
			$ind['slug'],
			'hla_industry',
			array(
				'post_title' => $ind['title'],
				'menu_order' => $ind['order'],
			),
			$ind['meta']
		);
	}

	// 4. Five International Desks (Build Section 5.2-5.6).
	$desks = array(
		array(
			'slug'  => 'pakistan-desk',
			'title' => 'Pakistan Desk (Including Overseas Pakistanis)',
			'order' => 1,
			'meta'  => array(
				'_hla_desk_type'           => 'standard',
				'_hla_desk_services'       => 'Full-spectrum Pakistan taxation, SECP corporate affairs, internal audit, accounting, PSEB/PSW registrations, and non-resident / overseas Pakistani tax & property compliance.',
				'_hla_desk_delivery_party' => 'Hakimi Law Associates (Pakistan).',
				'_hla_desk_exclusions'     => 'Statutory external audit and superior-court litigation unless separately engaged through authorised practitioners.',
			),
		),
		array(
			'slug'  => 'usa-desk',
			'title' => 'USA Desk',
			'order' => 2,
			'meta'  => array(
				'_hla_desk_type'           => 'standard',
				'_hla_desk_services'       => 'US LLC formation coordination, EIN & ITIN assistance, federal/state tax filing coordination, US bookkeeping, and trademark filing support.',
				'_hla_desk_delivery_party' => 'Coordinated by Hakimi Law Associates; regulated US tax filings and legal filings are executed by qualified US-licensed professionals/partners.',
				'_hla_desk_exclusions'     => 'No guarantee of US bank-account approval, merchant-account approval, or US immigration/visa outcomes.',
			),
		),
		array(
			'slug'  => 'uae-desk',
			'title' => 'UAE Desk',
			'order' => 3,
			'meta'  => array(
				'_hla_desk_type'           => 'standard',
				'_hla_desk_services'       => 'UAE Mainland & Free Zone business-setup coordination, UAE Corporate Tax registration/filing, VAT compliance, and accounting support.',
				'_hla_desk_delivery_party' => 'Coordinated by Hakimi Law Associates through qualified UAE-based local partners and FTA tax agents.',
				'_hla_desk_exclusions'     => 'No guarantee of UAE corporate bank-account opening, residency visa approval, or regulated financial-sector licences.',
			),
		),
		array(
			'slug'  => 'cross-border-coordination',
			'title' => 'Cross-Border Coordination',
			'order' => 4,
			'meta'  => array(
				'_hla_desk_type'  => 'coordination',
				'_hla_desk_steps' => "1. Single Point of Contact in Karachi\n2. Scope & Dual-Jurisdiction Compliance Mapping\n3. Execution by Qualified Local Partners\n4. Unified Status Reporting & Annual Compliance Calendar",
			),
		),
		array(
			'slug'  => 'partner-jurisdiction-disclosures',
			'title' => 'Partner & Jurisdiction Disclosures',
			'order' => 5,
			'meta'  => array(
				'_hla_desk_type' => 'disclosures',
			),
		),
	);

	foreach ( $desks as $d ) {
		hakimi_seed_post(
			$d['slug'],
			'hla_desk',
			array(
				'post_title' => $d['title'],
				'menu_order' => $d['order'],
			),
			$d['meta']
		);
	}

	// 5. Team Tiers & Verified Team Profiles (Build Section 6.1).
	$tiers = array(
		'leadership-partners'     => 'Leadership & Partners',
		'senior-associates'       => 'Senior Associates',
		'professional-associates' => 'Professional Associates',
		'external-specialists'    => 'External Specialists & International Partners',
	);
	foreach ( $tiers as $slug => $name ) {
		if ( ! term_exists( $slug, 'hla_team_tier' ) ) {
			wp_insert_term( $name, 'hla_team_tier', array( 'slug' => $slug ) );
		}
	}

	$team_members = array(
		array(
			'slug'  => 'siraj-patan',
			'title' => 'Siraj Patan',
			'tier'  => 'leadership-partners',
			'order' => 1,
			'meta'  => array(
				'_hla_designation' => 'Founder',
				'_hla_featured'    => '1',
			),
		),
		array(
			'slug'  => 'moiz-mandviwala',
			'title' => 'Moiz Mandviwala',
			'tier'  => 'leadership-partners',
			'order' => 2,
			'meta'  => array(
				'_hla_designation' => 'Partner – Senior Tax Advisor',
				'_hla_featured'    => '1',
			),
		),
		array(
			'slug'  => 'huzefa-mannan',
			'title' => 'Huzefa Mannan',
			'tier'  => 'leadership-partners',
			'order' => 3,
			'meta'  => array(
				'_hla_designation' => 'Partner – Tax & Legal Advisory',
				'_hla_featured'    => '1',
			),
		),
		array(
			'slug'  => 'murtaza-abbas',
			'title' => 'Murtaza Abbas',
			'tier'  => 'leadership-partners',
			'order' => 4,
			'meta'  => array(
				'_hla_designation' => 'Partner – Tax & Legal Advisory',
				'_hla_featured'    => '0',
			),
		),
		array(
			'slug'  => 'yousuf-hameed',
			'title' => 'Yousuf Hameed',
			'tier'  => 'leadership-partners',
			'order' => 5,
			'meta'  => array(
				'_hla_designation' => 'Partner – Tax & Legal Advisory',
				'_hla_featured'    => '0',
			),
		),
		array(
			'slug'    => 'burhanuddin-rajabali-jasdenwala',
			'title'   => 'Burhanuddin Rajabali Jasdenwala, FCA',
			'tier'    => 'senior-associates',
			'order'   => 6,
			'content' => 'A Fellow Chartered Accountant with over 38 years of senior professional experience across Finance, Taxation, Corporate Affairs, HR, IT, and Business Management. His career includes senior finance leadership and advisory responsibilities, with practical expertise in financial management, corporate governance, internal controls, ERP/MIS, and business-process improvement. He brings a corporate-management perspective to professional advisory services, helping organisations strengthen financial systems, improve operational efficiency, enhance internal controls, and make informed business decisions.',
			'meta'    => array(
				'_hla_designation'      => 'Senior Associate – Financial, Management & Corporate Advisory (Subject to Management Approval)',
				'_hla_qualifications'   => 'Fellow Chartered Accountant (FCA)',
				'_hla_experience'       => 'Over 38 years of senior-level experience across Finance, Taxation, Corporate Affairs, HR, IT/ERP, and Business Management.',
				'_hla_responsibilities' => "Financial & Management Advisory\nInternal Audit & Internal Controls\nCorporate Governance\nBusiness Planning & Financial Modelling\nERP, MIS & Process Improvement\nHR & Organisational Management\nInternational Business Advisory",
				'_hla_linkedin'         => '',
				'_hla_featured'         => '1',
			),
		),
	);

	foreach ( $team_members as $tm ) {
		hakimi_seed_post(
			$tm['slug'],
			'hla_team',
			array(
				'post_title'   => $tm['title'],
				'post_content' => $tm['content'] ?? '',
				'menu_order'   => $tm['order'],
			),
			$tm['meta'],
			array( 'hla_team_tier' => array( $tm['tier'] ) )
		);
	}

	// 6. Insight Categories & Starter Drafts (Titles ONLY, empty bodies, status = draft).
	$insight_cats = array(
		'alerts'   => 'Alerts',
		'guides'   => 'Guides',
		'articles' => 'Articles',
	);
	foreach ( $insight_cats as $slug => $name ) {
		if ( ! term_exists( $slug, 'hla_insight_type' ) ) {
			wp_insert_term( $name, 'hla_insight_type', array( 'slug' => $slug ) );
		}
	}

	$draft_insights = array(
		'finance-act-2026-salaried-business-income-tax-highlights'         => array( 'title' => 'Finance Act 2026 Salaried & Business Income Tax Highlights', 'cat' => 'alerts' ),
		'monthly-fbr-srb-pra-sales-tax-withholding-compliance-checklist'   => array( 'title' => 'Monthly FBR/SRB/PRA Sales Tax & Withholding Compliance Checklist', 'cat' => 'alerts' ),
		'pseb-renewal-it-export-tax-summary'                               => array( 'title' => 'PSEB Renewal & IT Export Tax Summary', 'cat' => 'alerts' ),
		'registering-pvt-ltd-vs-smc-vs-llp-in-pakistan'                    => array( 'title' => 'Registering a Pvt. Ltd. vs. SMC vs. LLP in Pakistan', 'cat' => 'guides' ),
		'sme-internal-control-self-assessment-checklist'                   => array( 'title' => 'SME Internal Control Self-Assessment Checklist', 'cat' => 'guides' ),
		'expanding-abroad-usa-llc-uae-setup-checklist'                     => array( 'title' => 'Expanding Abroad: USA LLC & UAE Setup Checklist', 'cat' => 'guides' ),
		'common-fbr-withholding-tax-mistakes-pakistani-smes-make'          => array( 'title' => 'Common FBR Withholding Tax Mistakes Pakistani SMEs Make', 'cat' => 'articles' ),
		'why-growing-family-businesses-need-internal-controls-dashboards'  => array( 'title' => 'Why Growing Family Businesses Need Internal Controls & Dashboards', 'cat' => 'articles' ),
		'tax-efficiency-pakistani-software-exporters-freelancers-pseb'     => array( 'title' => 'Tax Efficiency for Pakistani Software Exporters & Freelancers Under PSEB', 'cat' => 'articles' ),
	);

	foreach ( $draft_insights as $slug => $ins ) {
		hakimi_seed_post(
			$slug,
			'hla_insight',
			array(
				'post_title'   => $ins['title'],
				'post_content' => '',
				'post_status'  => 'draft',
			),
			array(
				'_hla_last_verified' => '',
				'_hla_reviewer'      => '',
			),
			array( 'hla_insight_type' => array( $ins['cat'] ) )
		);
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'hakimi_run_seeder' );

<?php

/**
 * One map of the site's pages, and what each should link to.
 *
 * The footer columns, the home page's feature links and every page's
 * "Keep exploring" block are all built from this list, so a new page only needs
 * an entry here to be linked from everywhere it belongs.
 *
 * A page is only ever linked once its template exists (see co_page_exists()),
 * so entries for pages still being written never produce a broken link.
 *
 * Keys:
 *   title    Link text. Descriptive, as search engines read it as a label for the page.
 *   summary  One line shown under the title in the "Keep exploring" block.
 *   type     feature | compare | audience | template | guide | product
 *   related  Slugs to show in this page's "Keep exploring" block, most relevant first.
 */
function co_pages() {
	static $pages = null;
	if ( null !== $pages ) {
		return $pages;
	}

	$pages = [

		// ── Product ───────────────────────────────────────────────────────────
		'how-it-works' => [
			'title'   => 'How it works',
			'summary' => 'From first enquiry to final payment, step by step.',
			'type'    => 'product',
			'related' => [ 'wordpress-proposals', 'wordpress-invoicing', 'wordpress-client-portal', 'pricing' ],
		],
		'pricing' => [
			'title'   => 'Pricing',
			'summary' => 'Free forever, or Pro and Agency when you need more.',
			'type'    => 'product',
			'related' => [ 'wordpress-proposals', 'wordpress-invoicing', 'wordpress-stripe-paypal-payments', 'wordpress-client-portal', 'alternatives', 'xero-integration' ],
		],

		// ── Features ──────────────────────────────────────────────────────────
		'wordpress-proposals' => [
			'title'   => 'Proposals',
			'summary' => 'Branded proposals clients can accept, sign and pay.',
			'type'    => 'feature',
			'related' => [ 'wordpress-e-signature-proposals', 'wordpress-stripe-paypal-payments', 'wordpress-client-booking', 'vs-proposify', 'vs-pandadoc', 'best-wordpress-proposal-plugins' ],
		],
		'wordpress-e-signature-proposals' => [
			'title'   => 'E-signatures',
			'summary' => 'Clients sign proposals online, with a signing record kept.',
			'type'    => 'feature',
			'related' => [ 'wordpress-proposals', 'wordpress-stripe-paypal-payments', 'wordpress-client-portal', 'vs-pandadoc', 'vs-proposify', 'pricing' ],
		],
		'wordpress-invoicing' => [
			'title'   => 'Invoicing',
			'summary' => 'Invoices with VAT per line, reminders and an accounting export.',
			'type'    => 'feature',
			'related' => [ 'wordpress-recurring-invoices', 'wordpress-stripe-paypal-payments', 'xero-integration', 'wordpress-time-tracking', 'vs-sliced-invoices', 'pricing' ],
		],
		'wordpress-recurring-invoices' => [
			'title'   => 'Recurring invoices',
			'summary' => 'Retainers and payment plans that bill on schedule.',
			'type'    => 'feature',
			'related' => [ 'wordpress-invoicing', 'wordpress-stripe-paypal-payments', 'xero-integration', 'wordpress-client-portal', 'vs-sliced-invoices', 'pricing' ],
		],
		'wordpress-stripe-paypal-payments' => [
			'title'   => 'Stripe & PayPal payments',
			'summary' => 'Deposits, Pay Now and auto-charge, straight to your account.',
			'type'    => 'feature',
			'related' => [ 'wordpress-invoicing', 'wordpress-recurring-invoices', 'wordpress-client-portal', 'vs-bonsai', 'vs-honeybook', 'pricing' ],
		],
		'wordpress-client-booking' => [
			'title'   => 'Call booking',
			'summary' => 'Let leads book a call, synced with your calendar.',
			'type'    => 'feature',
			'related' => [ 'wordpress-proposals', 'wordpress-client-portal', 'how-it-works', 'vs-honeybook', 'vs-dubsado', 'pricing' ],
		],
		'wordpress-client-portal' => [
			'title'   => 'Client portal',
			'summary' => 'One branded place for each client’s work and payments.',
			'type'    => 'feature',
			'related' => [ 'wordpress-proposals', 'what-is-a-client-portal', 'wordpress-stripe-paypal-payments', 'wordpress-client-booking', 'vs-jetpack-crm', 'pricing' ],
		],
		'wordpress-time-tracking' => [
			'title'   => 'Time tracking',
			'summary' => 'Track hours and bill them onto invoices.',
			'type'    => 'feature',
			'related' => [ 'wordpress-invoicing', 'wordpress-recurring-invoices', 'wordpress-client-portal', 'pricing' ],
		],
		'xero-integration' => [
			'title'   => 'Xero integration',
			'summary' => 'Send invoices to Xero as drafts, with tax codes checked.',
			'type'    => 'feature',
			'related' => [ 'wordpress-invoicing', 'wordpress-recurring-invoices', 'wordpress-stripe-paypal-payments', 'for-agencies', 'pricing' ],
		],

		// ── Who it's for ──────────────────────────────────────────────────────
		'for-web-designers' => [
			'title'   => 'For web designers',
			'summary' => 'Proposals, deposits and sign-off for website projects.',
			'type'    => 'audience',
			'related' => [ 'wordpress-proposals', 'wordpress-stripe-paypal-payments', 'wordpress-client-portal', 'templates/web-design-proposal', 'vs-dubsado', 'pricing' ],
		],
		'for-agencies' => [
			'title'   => 'For agencies',
			'summary' => 'Team seats, projects and Xero for small agencies.',
			'type'    => 'audience',
			'related' => [ 'wordpress-client-portal', 'wordpress-time-tracking', 'xero-integration', 'wordpress-invoicing', 'vs-suitedash', 'pricing' ],
		],
		'for-freelancers' => [
			'title'   => 'For freelancers',
			'summary' => 'Win work and get paid without another subscription.',
			'type'    => 'audience',
			'related' => [ 'wordpress-proposals', 'wordpress-invoicing', 'wordpress-recurring-invoices', 'templates/freelance-invoice', 'vs-bonsai', 'pricing' ],
		],

		// ── Compare ───────────────────────────────────────────────────────────
		'alternatives' => [
			'title'   => 'All comparisons',
			'summary' => 'How Client Octopus compares with the tools you know.',
			'type'    => 'compare',
			'related' => [ 'vs-dubsado', 'vs-honeybook', 'vs-bonsai', 'vs-pandadoc', 'vs-proposify', 'best-wordpress-proposal-plugins' ],
		],
		'best-wordpress-proposal-plugins' => [
			'title'   => 'Best WordPress proposal plugins',
			'summary' => 'The proposal plugins for WordPress, compared.',
			'type'    => 'compare',
			'related' => [ 'wordpress-proposals', 'wordpress-e-signature-proposals', 'alternatives', 'vs-proposify', 'pricing' ],
		],
		'vs-dubsado'         => [ 'title' => 'Client Octopus vs Dubsado', 'summary' => 'A WordPress-native alternative to Dubsado.', 'type' => 'compare', 'related' => [ 'wordpress-client-portal', 'wordpress-client-booking', 'wordpress-recurring-invoices', 'vs-suitedash', 'alternatives', 'pricing' ] ],
		'vs-honeybook'       => [ 'title' => 'Client Octopus vs HoneyBook', 'summary' => 'A WordPress-native alternative to HoneyBook.', 'type' => 'compare', 'related' => [ 'wordpress-client-booking', 'wordpress-stripe-paypal-payments', 'wordpress-client-portal', 'vs-dubsado', 'alternatives', 'pricing' ] ],
		'vs-bonsai'          => [ 'title' => 'Client Octopus vs Bonsai', 'summary' => 'A WordPress-native alternative to Bonsai.', 'type' => 'compare', 'related' => [ 'wordpress-invoicing', 'wordpress-recurring-invoices', 'wordpress-proposals', 'for-freelancers', 'alternatives', 'pricing' ] ],
		'vs-pandadoc'        => [ 'title' => 'Client Octopus vs PandaDoc', 'summary' => 'Proposals and e-signatures without PandaDoc.', 'type' => 'compare', 'related' => [ 'wordpress-e-signature-proposals', 'wordpress-proposals', 'vs-proposify', 'best-wordpress-proposal-plugins', 'alternatives', 'pricing' ] ],
		'vs-proposify'       => [ 'title' => 'Client Octopus vs Proposify', 'summary' => 'A WordPress-native alternative to Proposify.', 'type' => 'compare', 'related' => [ 'wordpress-proposals', 'wordpress-e-signature-proposals', 'vs-pandadoc', 'best-wordpress-proposal-plugins', 'alternatives', 'pricing' ] ],
		'vs-sliced-invoices' => [ 'title' => 'Client Octopus vs Sliced Invoices', 'summary' => 'Two WordPress invoicing plugins, compared.', 'type' => 'compare', 'related' => [ 'wordpress-invoicing', 'wordpress-recurring-invoices', 'wordpress-stripe-paypal-payments', 'vs-wp-erp', 'alternatives', 'pricing' ] ],
		'vs-jetpack-crm'     => [ 'title' => 'Client Octopus vs Jetpack CRM', 'summary' => 'Two WordPress client tools, compared.', 'type' => 'compare', 'related' => [ 'wordpress-client-portal', 'wordpress-proposals', 'wordpress-invoicing', 'vs-wp-erp', 'alternatives', 'pricing' ] ],
		'vs-wp-erp'          => [ 'title' => 'Client Octopus vs WP ERP', 'summary' => 'A focused client tool against a full WordPress ERP.', 'type' => 'compare', 'related' => [ 'wordpress-invoicing', 'wordpress-client-portal', 'xero-integration', 'vs-jetpack-crm', 'vs-sliced-invoices', 'pricing' ] ],
		'vs-suitedash'       => [ 'title' => 'Client Octopus vs SuiteDash', 'summary' => 'A WordPress plugin against an all-in-one portal app.', 'type' => 'compare', 'related' => [ 'wordpress-client-portal', 'wordpress-proposals', 'what-is-a-client-portal', 'vs-jetpack-crm', 'alternatives', 'pricing' ] ],

		// ── Templates & guides ────────────────────────────────────────────────
		'templates' => [
			'title'   => 'Free templates',
			'summary' => 'Proposal and invoice templates to copy and use.',
			'type'    => 'template',
			'related' => [ 'templates/web-design-proposal', 'templates/freelance-invoice', 'wordpress-proposals', 'wordpress-invoicing' ],
		],
		'templates/web-design-proposal' => [
			'title'   => 'Web design proposal template',
			'summary' => 'A free, ready-to-edit proposal for website projects.',
			'type'    => 'template',
			'related' => [ 'wordpress-proposals', 'wordpress-e-signature-proposals', 'for-web-designers', 'templates/freelance-invoice', 'pricing' ],
		],
		'templates/freelance-invoice' => [
			'title'   => 'Freelance invoice template',
			'summary' => 'A free invoice template with everything a client needs.',
			'type'    => 'template',
			'related' => [ 'wordpress-invoicing', 'wordpress-recurring-invoices', 'for-freelancers', 'templates/web-design-proposal', 'pricing' ],
		],
		'what-is-a-client-portal' => [
			'title'   => 'What is a client portal?',
			'summary' => 'What a client portal does, and whether you need one.',
			'type'    => 'guide',
			'related' => [ 'wordpress-client-portal', 'vs-suitedash', 'vs-jetpack-crm', 'vs-dubsado', 'pricing' ],
		],
		'e-invoicing-for-freelancers' => [
			'title'   => 'E-invoicing for freelancers',
			'summary' => 'ZUGFeRD, EN 16931 and the EU rules, in plain English.',
			'type'    => 'guide',
			'related' => [ 'wordpress-invoicing', 'xero-integration', 'templates/freelance-invoice' ],
		],
		'docs' => [
			'title'   => 'Documentation',
			'summary' => 'Set-up guides and answers for every feature.',
			'type'    => 'guide',
			'related' => [],
		],
	];

	return $pages;
}

/**
 * Whether a page is live: in the map and with a template on disk.
 */
function co_page_exists( $slug ) {
	$pages = co_pages();
	return isset( $pages[ $slug ] ) && is_readable( ABS_PATH . 'page-templates/' . $slug . '.php' );
}

/**
 * Live pages of one type, in map order.
 *
 * @param string $type    A page type from co_pages().
 * @param array  $exclude Slugs to leave out.
 */
function co_pages_of_type( $type, $exclude = [] ) {
	$out = [];
	foreach ( co_pages() as $slug => $page ) {
		if ( $page['type'] === $type && ! in_array( $slug, $exclude, true ) && co_page_exists( $slug ) ) {
			$out[ $slug ] = $page;
		}
	}
	return $out;
}

/**
 * The live related pages for a slug, capped at $limit.
 */
function co_related_pages( $slug, $limit = 6 ) {
	$pages = co_pages();
	$out   = [];
	foreach ( $pages[ $slug ]['related'] ?? [] as $rel ) {
		if ( $rel !== $slug && co_page_exists( $rel ) ) {
			$out[ $rel ] = $pages[ $rel ];
		}
		if ( count( $out ) >= $limit ) {
			break;
		}
	}
	return $out;
}

/**
 * Link label for a page type, shown above each "Keep exploring" title.
 */
function co_page_type_label( $type ) {
	$labels = [
		'feature'  => 'Feature',
		'compare'  => 'Comparison',
		'audience' => 'Who it’s for',
		'template' => 'Free template',
		'guide'    => 'Guide',
		'product'  => 'Client Octopus',
	];
	return $labels[ $type ] ?? '';
}

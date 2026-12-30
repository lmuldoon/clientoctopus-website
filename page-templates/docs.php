<?php

/**
 * Documentation page — Client Octopus
 */

global $meta;

$meta->title = 'Docs — Client Octopus';
$meta->description = 'Documentation for Client Octopus — guides, setup instructions, and feature references to help you install, configure, and use the plugin in WordPress.';
$meta->slug = 'docs';
get_header();

// Single source of truth for sidebar groups, section order, breadcrumbs and prev/next.
$docs_groups = [
	'Get started' => [
		'getting-started' => 'Getting Started',
		'requirements'    => 'Requirements',
		'installation'    => 'Installation',
		'quick-start'     => 'Quick Start',
	],
	'Win clients' => [
		'leads'         => 'Lead Capture',
		'clients'       => 'Clients',
		'proposals'     => 'Proposals',
		'booking'       => 'Call Booking',
		'calendar-sync' => 'Calendar Sync',
	],
	'Get paid' => [
		'invoices' => 'Invoices',
		'payments' => 'Payments',
		'accounting' => 'Accounting &amp; Xero',
	],
	'Deliver and run' => [
		'client-portal' => 'Client Portal',
		'projects'      => 'Projects &amp; Milestones',
		'team'          => 'Team Management',
		'webhooks'      => 'Webhooks',
		'automations'   => 'Automated Reminders',
		'time-tracking' => 'Time Tracking',
		'analytics'     => 'Analytics',
		'ai'            => 'AI Features',
	],
	'Reference' => [
		'appearance'      => 'Appearance',
		'settings'        => 'Settings',
		'free-vs-pro'     => 'Free vs Pro',
		'troubleshooting' => 'Troubleshooting',
		'privacy'         => 'Privacy &amp; Data',
		'api'             => 'REST API',
	],
];

$docs_plans = [
	'leads'         => ['Free', 'Pro', 'Agency'],
	'clients'       => ['Free', 'Pro', 'Agency'],
	'proposals'     => ['Free', 'Pro', 'Agency'],
	'booking'       => ['Pro', 'Agency'],
	'calendar-sync' => ['Pro', 'Agency'],
	'invoices'      => ['Free', 'Pro', 'Agency'],
	'payments'      => ['Pro', 'Agency'],
	'accounting'    => ['Free', 'Pro', 'Agency'],
	'appearance'    => ['Free', 'Pro', 'Agency'],
	'client-portal' => ['Pro', 'Agency'],
	'projects'      => ['Agency'],
	'team'          => ['Agency'],
	'webhooks'      => ['Pro', 'Agency'],
	'automations'   => ['Free', 'Pro', 'Agency'],
	'time-tracking' => ['Pro', 'Agency'],
	'analytics'     => ['Pro', 'Agency'],
	'ai'            => ['Pro', 'Agency'],
];

$docs_titles = [];
$docs_group_of = [];
foreach ($docs_groups as $group => $items) {
	foreach ($items as $id => $title) {
		$docs_titles[$id] = $title;
		$docs_group_of[$id] = $group;
	}
}

$docs_crumb = function ($id) use ($docs_titles, $docs_group_of) {
	echo '<p class="docs-crumb">' . $docs_group_of[$id] . ' / ' . $docs_titles[$id] . '</p>';
};

$docs_badges = function ($id) use ($docs_plans) {
	if (empty($docs_plans[$id])) {
		return;
	}
	echo '<div class="docs-badges">';
	foreach ($docs_plans[$id] as $plan) {
		echo '<span class="badge badge--plan badge--' . strtolower($plan) . '">' . $plan . '</span>';
	}
	echo '</div>';
};

$docs_pager = function ($id) use ($docs_titles) {
	$ids = array_keys($docs_titles);
	$i = array_search($id, $ids, true);
	$prev = $i > 0 ? $ids[$i - 1] : null;
	$next = $i < count($ids) - 1 ? $ids[$i + 1] : null;

	echo '<nav class="docs-pager" aria-label="Previous and next sections">';
	if ($prev) {
		echo '<a class="docs-pager__link" href="#' . $prev . '"><span class="docs-pager__label">&larr; Previous</span><span class="docs-pager__title">' . $docs_titles[$prev] . '</span></a>';
	} else {
		echo '<span></span>';
	}
	if ($next) {
		echo '<a class="docs-pager__link docs-pager__link--next" href="#' . $next . '"><span class="docs-pager__label">Next &rarr;</span><span class="docs-pager__title">' . $docs_titles[$next] . '</span></a>';
	}
	echo '</nav>';
};

$docs_start = [
	['installation', 'Install the plugin', 'From WordPress.org or a ZIP file.'],
	['quick-start', 'Quick start', 'Branding, payments and your first proposal.'],
	['leads', 'Add the lead form', 'Drop a shortcode on any page.'],
	['payments', 'Connect Stripe or PayPal', 'Take deposits and payments.'],
	['client-portal', 'Set up the client portal', 'Magic-link login, branded to you.'],
	['troubleshooting', 'Fix a problem', 'Portal 404s, webhooks and email.'],
];

?>

<article class="docs-page">

	<div class="sections-header section section--gradient">
		<div class="container">
			<div class="animated-up">
				<h1 class="text-white">Documentation</h1>
				<p style="color: rgba(255,255,255,0.75);">Everything you need to install, configure, and get the most out of Client Octopus.</p>

				<div class="docs-search" role="search">
					<iconify-icon class="docs-search__icon" icon="lucide:search" width="18" height="18" aria-hidden="true"></iconify-icon>
					<input class="docs-search__input" id="js-docs-search" type="search" placeholder="Search the docs" autocomplete="off" aria-label="Search the docs" aria-controls="js-docs-search-results" aria-expanded="false">
					<ul class="docs-search__results" id="js-docs-search-results" role="listbox" hidden></ul>
				</div>
			</div>
		</div>
	</div>

	<div class="docs-start">
		<div class="container animated-up">
			<h2 class="docs-start__heading">Start here</h2>
			<div class="docs-start__grid animated-up">
				<?php foreach ($docs_start as [$id, $title, $desc]) : ?>
					<a class="docs-task-card" href="#<?php echo $id; ?>">
						<span class="docs-task-card__text">
							<span class="docs-task-card__title"><?php echo $title; ?></span>
							<span class="docs-task-card__desc"><?php echo $desc; ?></span>
						</span>
						<iconify-icon icon="lucide:arrow-right" width="18" height="18" aria-hidden="true"></iconify-icon>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<div class="docs-layout container animated-up">

		<!-- Sidebar Nav -->
		<nav class="docs-sidebar" aria-label="Documentation navigation">
			<?php foreach ($docs_groups as $group => $items) : ?>
				<p class="docs-nav__group"><?php echo $group; ?></p>
				<ul class="docs-nav">
					<?php foreach ($items as $id => $title) : ?>
						<li><a href="#<?php echo $id; ?>" class="docs-nav__link"><?php echo $title; ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>
		</nav>

		<!-- On this page (filled by JS from the current section's subheadings) -->
		<aside class="docs-toc" id="js-docs-toc" aria-label="On this page" hidden>
			<p class="docs-nav__group">On this page</p>
			<ul class="docs-toc__list"></ul>
		</aside>

		<!-- Main Content -->
		<div class="docs-content">

			<div class="docs-jump" hidden>
				<label class="docs-nav__group" for="js-docs-jump">Jump to section</label>
				<select class="docs-jump__select" id="js-docs-jump">
					<?php foreach ($docs_groups as $group => $items) : ?>
						<optgroup label="<?php echo $group; ?>">
							<?php foreach ($items as $id => $title) : ?>
								<option value="<?php echo $id; ?>"><?php echo $title; ?></option>
							<?php endforeach; ?>
						</optgroup>
					<?php endforeach; ?>
				</select>
			</div>

			<!-- ─── GETTING STARTED ───────────────────────────────────────────── -->

			<section class="docs-section stack" id="getting-started">
				<?php $docs_crumb('getting-started'); ?>
				<h2>Getting Started</h2>
				<?php $docs_badges('getting-started'); ?>
				<p>Client Octopus is a WordPress plugin that turns your WordPress admin into a complete client management system. It covers the full client lifecycle: lead capture, proposals, call booking, payments, a client portal, project milestones, file delivery, approvals, and team messaging — all without leaving WordPress.</p>
				<p>Three plans are available. The <strong>Free</strong> plan covers lead capture, proposals, invoices, and the client database. <strong>Pro</strong> adds Stripe or PayPal payments, call booking with calendar sync, the client portal, AI writing tools, webhooks, and analytics. <strong>Agency</strong> adds projects, milestones, messaging, file storage, approval workflows, and up to 10 team seats.</p>

				<?php $docs_pager('getting-started'); ?>
			</section>

			<!-- ─── REQUIREMENTS ──────────────────────────────────────────────── -->

			<section class="docs-section stack" id="requirements">
				<?php $docs_crumb('requirements'); ?>
				<h2>Requirements</h2>
				<?php $docs_badges('requirements'); ?>
				<ul>
					<li>WordPress 6.0 or later</li>
					<li>PHP 8.0 or later</li>
					<li>A Stripe or PayPal account (Pro and Agency only — required for payment collection)</li>
				</ul>
				<p>Client Octopus is single-site only. Multisite networks are not supported.</p>

				<h3 class="h4">Email deliverability</h3>
				<div class="docs-callout docs-callout--warning">
					<span class="docs-callout__label">Heads up</span>
					<p>Client Octopus sends transactional emails (proposal delivery, portal invites, payment confirmations, testimonial requests) via WordPress's built-in <code>wp_mail()</code>. Without an SMTP plugin, emails may be marked as spam or fail to deliver entirely depending on your hosting environment.</p>
				</div>
				<p>For reliable delivery, install an SMTP plugin and connect it to a transactional email provider:</p>
				<ul>
					<li><strong>SMTP plugins:</strong> WP Mail SMTP, FluentSMTP, GoSMTP</li>
					<li><strong>Transactional providers:</strong> Mailgun, Postmark, SendGrid</li>
				</ul>

				<?php $docs_pager('requirements'); ?>
			</section>

			<!-- ─── INSTALLATION ──────────────────────────────────────────────── -->

			<section class="docs-section stack" id="installation">
				<?php $docs_crumb('installation'); ?>
				<h2>Installation</h2>
				<?php $docs_badges('installation'); ?>

				<h3 class="h4">From WordPress.org <span class="badge badge--plan badge--free">Free</span></h3>
				<ol>
					<li>In your WordPress admin, go to <strong>Plugins &rarr; Add New</strong>.</li>
					<li>Search for <strong>Client Octopus</strong>.</li>
					<li>Click <strong>Install Now</strong>, then <strong>Activate</strong>.</li>
				</ol>

				<h3 class="h4">From a ZIP file <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></h3>
				<ol>
					<li>Download the plugin ZIP from your purchase confirmation email.</li>
					<li>In your WordPress admin, go to <strong>Plugins &rarr; Add New &rarr; Upload Plugin</strong>.</li>
					<li>Select the ZIP file and click <strong>Install Now</strong>, then <strong>Activate</strong>.</li>
					<li>On first activation you will be prompted to enter your licence key. Paste the key from your licence dashboard and click <strong>Activate Licence</strong>.</li>
				</ol>

				<p>On activation, Client Octopus creates its database tables, registers the client portal rewrite rules, and schedules a monthly usage-reset cron event. If the client portal URLs return 404 after activation, go to <strong>Settings &rarr; Permalinks</strong> and click <strong>Save Changes</strong> to flush the rewrite rules.</p>

				<?php $docs_pager('installation'); ?>
			</section>

			<!-- ─── QUICK START ───────────────────────────────────────────────── -->

			<section class="docs-section stack" id="quick-start">
				<?php $docs_crumb('quick-start'); ?>
				<h2>Quick Start</h2>
				<?php $docs_badges('quick-start'); ?>
				<p>After activation a <strong>Client Octopus</strong> entry appears in your WordPress admin sidebar. The first time you open it, the setup wizard guides you through the essential steps. You can revisit any of these from <strong>Client Octopus &rarr; Settings</strong> later.</p>

				<h3 class="h4">Step 1 — Add your branding</h3>
				<p>Go to <strong>Client Octopus &rarr; Settings</strong> and enter your business name and sender email. Then open <strong>Client Octopus &rarr; Appearance</strong> to add your logo and brand colour, and optionally your fonts and colours. These are applied to your proposals, invoices, the client portal and every email your clients receive. See <a href="#appearance">Appearance</a>.</p>

				<h3 class="h4">Step 2 — Connect a payment provider <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></h3>
				<p>Go to <strong>Client Octopus &rarr; Settings</strong> and choose Stripe or PayPal as your payment provider, then enter its API credentials and webhook details before sending any proposals, so payment collection is ready from the start. See the <a href="#payments">Payments</a> section for the full setup steps.</p>

				<h3 class="h4">Step 3 — Create and send a proposal</h3>
				<p>Go to <strong>Client Octopus &rarr; Proposals &rarr; New Proposal</strong>. In the proposal builder, fill in the client&rsquo;s details (name, email, company, phone) — this automatically creates their client record. Build your proposal from the template library, set pricing, and optionally enable payment collection. When ready, click <strong>Send to Client</strong>. The client receives a magic-link email — no account required to view or accept.</p>

				<div class="docs-callout docs-callout--tip">
					<span class="docs-callout__label">Tip</span>
					<p><strong>Portal URLs returning 404?</strong> Go to <strong>Settings &rarr; Permalinks</strong> and click <strong>Save Changes</strong> to flush the rewrite rules. This only needs to be done once after activation.</p>
				</div>

				<?php $docs_pager('quick-start'); ?>
			</section>

			<!-- ─── LEADS ─────────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="leads">
				<?php $docs_crumb('leads'); ?>
				<h2>Lead Capture</h2>
				<?php $docs_badges('leads'); ?>
				<p>Collect inquiries directly into Client Octopus instead of a separate form plugin. Available on <strong>every plan</strong>, including Free.</p>

				<h3 class="h4">Adding the form to a page</h3>
				<p>Add this shortcode to any page or post:</p>
				<div class="docs-code">
					<div class="docs-code__bar">
						<span class="docs-code__label">Shortcode</span>
						<button class="docs-code__copy" type="button">Copy</button>
					</div>
<pre><code>[clientoctopus_lead_form]</code></pre>
				</div>
				<p>Under <strong>Client Octopus &rarr; Settings &rarr; Leads</strong>, choose which fields to show (Name and Email are always on; Phone, Company, Message, Budget Range, Preferred Contact Method, and Source are optional), mark any of them as required, and customise their labels. You can also add a consent line for the visitor to agree to before submitting.</p>

				<h3 class="h4">Sales pipeline</h3>
				<p>Every submission lands in the <strong>Leads</strong> admin screen as a <strong>New</strong> lead. From there it moves through six stages: <strong>New</strong>, <strong>Contacted</strong>, <strong>Proposal Sent</strong>, <strong>Won</strong>, <strong>Lost</strong> and <strong>Archived</strong>. Change a lead's stage from the dropdown in its own row, so moving an enquiry along takes one click. The filters above the table cover every stage, each with a running count.</p>
				<p>A lead is <strong>Won</strong> when you <strong>convert it into a client record</strong>, which also takes one click. The lead stays in your list, linked to the client it became.</p>

				<h3 class="h4">Opportunity details</h3>
				<p>Each lead can carry an <strong>opportunity value</strong> (with its own currency), an <strong>expected close date</strong>, a <strong>next follow-up date</strong>, a <strong>source</strong> such as a referral or a directory listing, and, if it's lost, a <strong>note of why</strong>.</p>
				<p>The value has its own column, and the <strong>open pipeline</strong> (everything in New, Contacted or Proposal Sent) is totalled above the table. If your leads are in more than one currency, the total is listed separately for each one rather than added together, so a mix of pounds and dollars is never shown as one meaningless figure.</p>

				<h3 class="h4">Exporting leads</h3>
				<p>Export your leads to CSV from the Leads screen. The export includes the stage, source, value, currency, expected close date, next follow-up date and lost reason alongside the form fields.</p>

				<h3 class="h4">Spam prevention</h3>
				<p>Optionally enable <strong>Cloudflare Turnstile</strong> CAPTCHA and configure submission-rate limits under Settings &rarr; Leads to help block automated spam. Both are off by default.</p>

				<h3 class="h4">Notifications</h3>
				<p>You're emailed the moment a lead comes in. You can also turn on an automatic reply to the person who submitted the form — if Call Booking is enabled, this reply can include a "Pick a Time to Talk" link straight to your booking page.</p>

				<?php $docs_pager('leads'); ?>
			</section>

			<!-- ─── CLIENTS ───────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="clients">
				<?php $docs_crumb('clients'); ?>
				<h2>Clients</h2>
				<?php $docs_badges('clients'); ?>
				<p>Every proposal, invoice, project, and booking is tied to a client record. Client Octopus supports <strong>unlimited clients</strong> on every plan, including Free.</p>

				<h3 class="h4">Client Detail</h3>
				<p>Opening a client shows an <strong>Activity Timeline</strong> of every proposal, invoice, and payment associated with them, so you don't have to piece their history together from separate admin screens. Quick-create buttons let you start a new Proposal, Invoice, or Recurring Invoice already prefilled with that client, and two stats — <strong>Lifetime Value</strong> and <strong>Outstanding Balance</strong> — sit at the top of the page. If a client has been billed in more than one currency, both stats are shown broken out per currency rather than added together into one misleading number.</p>

				<h3 class="h4">Contacts</h3>
				<p>A client record has one main email address, but most companies have more than one person you deal with. Add as many <strong>contacts</strong> to a client as you need, each with a name, email, role and phone number. Contacts are free on every plan.</p>
				<p>Tick <strong>Cc</strong> on anyone who should be copied in on the emails you send that client, such as invoices, proposals and project updates. New contacts are ticked by default. Reminder emails are sent to each ticked contact individually rather than as a copy, so everyone can unsubscribe for themselves without switching anything off for the client.</p>
				<div class="docs-callout">
					<span class="docs-callout__label">Tip</span>
					<p>Add the client's accounts team as a contact with Cc ticked. They'll get the invoices and payment reminders directly, without you forwarding anything.</p>
				</div>
				<p>Contacts are people to email, not people who can sign in. Portal sign-in links only ever go to the client's main email address and are never copied to a contact. A contact can be stored without an email address if you just want them on record.</p>

				<h3 class="h4">Billing address and VAT number</h3>
				<p>A client can carry an optional <strong>Billing Address</strong> and <strong>VAT Number</strong> on their own record. Where set, both print in the <strong>Billed To</strong> block on the invoice your client sees, which is what a VAT invoice to a business customer is expected to carry. They're also what the <a href="#accounting">accounting export</a> uses to identify the customer. Both are included in the client's personal data export and removed by an erasure request.</p>

				<h3 class="h4">Tags</h3>
				<p>Add custom tags to any client to organise and filter your client list — useful for grouping by service type, retainer status, referral source, or anything else that matters to your workflow. Manage the tags available across your account from the <strong>Manage Tags</strong> screen.</p>

				<h3 class="h4">Duplicate protection</h3>
				<p>When creating a client, Client Octopus checks the email and phone number against your existing records and warns you before a duplicate is created — useful when a returning client comes in through a new lead or a different proposal.</p>

				<h3 class="h4">Exporting</h3>
				<p>Export your full client list to CSV at any time, or export a single client's complete transaction history from their Client Detail page — useful for accountants, spreadsheets, or bringing records into another tool.</p>

				<h3 class="h4">Importing</h3>
				<p>Bring clients in from another tool via CSV. Upload your export from Moxie, HoneyBook, Dubsado, or anywhere else, map the columns yourself (including split First/Last Name columns), preview the results, and bulk-create the records.</p>

				<?php $docs_pager('clients'); ?>
			</section>

			<!-- ─── PROPOSALS ─────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="proposals">
				<?php $docs_crumb('proposals'); ?>
				<h2>Proposals</h2>
				<?php $docs_badges('proposals'); ?>
				<p>Proposals are the core workflow in Client Octopus. Each proposal has a unique shareable link that clients open without needing a WordPress account. For an overview, see <a href="/wordpress-proposals">proposals in Client Octopus</a>.</p>

				<h3 class="h4">Lifecycle</h3>
				<p>A proposal moves through the following statuses:</p>
				<ol>
					<li><strong>Draft</strong> — Created but not yet sent. You can edit all content freely.</li>
					<li><strong>Sent</strong> — Delivered to the client by email. The client sees Accept, Decline, and Request Revision actions.</li>
					<li><strong>Viewed</strong> — The client has opened the link. Recorded automatically.</li>
					<li><strong>Accepted</strong> — Client approved the proposal. On Agency, a project is automatically created. On Pro/Agency, the client receives a portal invite.</li>
					<li><strong>Declined</strong> — Client rejected the proposal. An optional decline reason is stored.</li>
					<li><strong>Revision Requested</strong> — Client asked for changes. Their note is stored and visible in the admin.</li>
					<li><strong>Completed</strong> — Work finished and any payment collected. On Agency, the associated project is locked.</li>
					<li><strong>Expired</strong> — The proposal link is no longer valid once its expiry date passes. It stays open for the whole of its expiry date, in your site's timezone, and can't be paid after it. Expiry date is required on every proposal.</li>
				</ol>
				<p><strong>Accepted and completed proposals are read-only.</strong> Once a client has signed, the proposal can no longer be edited — this protects the signing certificate, which records a fingerprint of the proposal as it stood at signing and would otherwise report a tampered document. If you need to change something after acceptance, duplicate the proposal to create an editable copy rather than editing the signed original.</p>

				<h3 class="h4">Editing proposal content</h3>
				<p>After creating a proposal, the proposal detail screen shows a summary of the settings (client, pricing, payment options). To write or edit the actual proposal content — sections, text, and line items — click the <strong>Edit Content</strong> button. This opens the full proposal editor where you can build out your proposal before sending it to the client. Content blocks, including the Pricing block, can be reordered — the client-facing proposal renders each block wherever you place it, rather than always pushing pricing to the end.</p>
				<p>Add images anywhere in a proposal by picking one from your Media Library. Choose full, wide, or half width, and add a description for clients using a screen reader — images appear both in the client's copy and when they print or save the proposal as a PDF.</p>
				<p>Two more block types round out the editor: a <strong>Callout</strong> puts something in a tinted box so it can't be missed — a deadline, an exclusion, a condition — and a <strong>Divider</strong> draws a plain rule between sections. A <strong>Subheading</strong> block adds a smaller heading inside a section, a step down in size from a full heading and without the rule line that marks a new section starting.</p>
				<p>Wrap a word in <code>**double asterisks**</code> to make it bold, and start a line with <code>- </code> for a bullet or <code>1. </code> for a numbered step. This works in body sections, Callouts, line item and add-on descriptions, package tiers, and invoice descriptions and notes — so a scope of work doesn't have to be crammed into one long sentence.</p>

				<h3 class="h4">Terms and conditions</h3>
				<p>Add a <strong>Terms and Conditions</strong> block anywhere in a proposal — typically below the pricing. It renders as small print rather than body copy, so it reads like terms rather than part of your pitch. Set a default under <strong>Settings &rarr; General</strong> so you write your terms once instead of retyping them on every proposal; the Retainer template uses this default out of the box.</p>

				<h3 class="h4">Custom document terminology</h3>
				<p>If you send estimates, quotes, or statements of work rather than "proposals," set the word you use under <strong>Settings &rarr; General</strong> — with an optional plural for labels like "Statement of Work," where adding an "s" would read oddly. It replaces "Proposal" everywhere a client sees it: the document itself, the Accept and Decline buttons, the wording they sign against, the browser tab, the client portal, and every email they receive.</p>

				<h3 class="h4">Package Selector pricing</h3>
				<p>Every proposal uses one of two pricing modes. <strong>Flat Pricing</strong> is a single set of line items totalling one price, same as before. <strong>Package Selector</strong> lets you define unlimited pricing tiers — each with its own independent line items — plus optional add-ons the client can toggle on top of whichever tier they pick. The client-facing proposal recalculates the total live as they choose, and their selection is locked in the moment they accept. Available on <strong>every plan</strong>.</p>

				<h3 class="h4">Recurring billing</h3>
				<p>A proposal can be set to <strong>Recurring billing</strong> instead of a one-off payment or deposit. Set the frequency, start date, and end condition on the proposal — the moment the client accepts, Client Octopus automatically creates a Recurring Invoice profile for them, fully editable afterward just like one created manually from <strong>Client Octopus &rarr; Recurring Invoices</strong>. Recurring proposals don't take a deposit or direct payment at acceptance; billing runs entirely through the generated invoice profile. Available on <strong>every plan</strong>.</p>

				<h3 class="h4">Payment Plans</h3>
				<p>A proposal can also be set to <strong>Payment Plan</strong> billing — a fixed number of equal instalments on a schedule (e.g. 3 monthly payments), instead of a single payment, a deposit, or open-ended recurring billing. Choose Payment Plan as the billing type when creating the proposal, then set how many instalments and how often. The client sees the full payment schedule before accepting. Once accepted, each instalment is invoiced and emailed automatically as it comes due, and — on Pro/Agency — can be auto-charged to the client's saved card the same way a recurring profile can. Unlike Recurring billing, a Payment Plan has a fixed end point: once the set number of instalments is paid, billing stops on its own. Available on <strong>every plan</strong>.</p>

				<h3 class="h4">E-signature</h3>
				<p>When a client accepts a proposal, they're prompted to type their full legal name and confirm a checkbox in a signing modal. The typed name, acceptance timestamp, and the device they signed from are recorded on the proposal and visible in the admin. The certificate also stores a fingerprint of the proposal exactly as it stood at the moment of signing — if the proposal is edited afterwards, the certificate reports that it has changed since signing rather than silently appearing to cover the new version.</p>

				<h3 class="h4">Templates</h3>
				<p>The template library provides preset proposal layouts. Start from a template and customise content, line items, and pricing per client. Most templates are filtered by your current plan, but the Marketing Campaign template is available on every plan.</p>

				<h3 class="h4">Payment collection</h3>
				<p>Enable payment on any proposal (Pro/Agency). Set a deposit percentage (1–100%) if you want to collect a partial amount at acceptance and the balance on completion, or collect the full amount upfront. Your payment provider (Stripe or PayPal) handles all PCI compliance. This doesn't apply to proposals set to <strong>Recurring billing</strong> — those never take a deposit or direct payment at acceptance; see <a href="#proposals">Recurring billing</a> above.</p>

				<h3 class="h4">AI writing assist <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></h3>
				<p>While editing a proposal, highlight any text and use the AI toolbar to <strong>Improve</strong>, <strong>Shorten</strong>, make it more <strong>Persuasive</strong>, or <strong>Generate</strong> content from a brief. See the <a href="#ai">AI Features</a> section for quota details.</p>

				<h3 class="h4">Limits</h3>
				<p>All plans, including Free, can create unlimited proposals. There is no monthly cap or counter.</p>

				<?php $docs_pager('proposals'); ?>
			</section>

			<!-- ─── BOOKING ───────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="booking">
				<?php $docs_crumb('booking'); ?>
				<h2>Call Booking</h2>
				<?php $docs_badges('booking'); ?>
				<p>Let leads and clients book a call with you directly, without back-and-forth emails. Available on <strong>Pro and Agency</strong>.</p>

				<h3 class="h4">Adding the booking form to a page</h3>
				<p>Configure your weekly availability, buffer time between calls, minimum notice required before a booking, and maximum booking window (how far in advance someone can book) under <strong>Client Octopus &rarr; Settings &rarr; Booking</strong>. Then add this shortcode to any page, and visitors see your available slots and book one directly:</p>
				<div class="docs-code">
					<div class="docs-code__bar">
						<span class="docs-code__label">Shortcode</span>
						<button class="docs-code__copy" type="button">Copy</button>
					</div>
<pre><code>[clientoctopus_booking_form]</code></pre>
				</div>

				<h3 class="h4">Confirmations and reminders</h3>
				<p>Both you and the client receive a confirmation email with a calendar invite (<code>.ics</code> attachment) and a one-click "Add to Google Calendar" link, followed by a reminder email an hour before the call.</p>

				<h3 class="h4">Managing bookings</h3>
				<p>View, search, and cancel booked calls from the <strong>Bookings</strong> admin screen.</p>

				<?php $docs_pager('booking'); ?>
			</section>

			<!-- ─── CALENDAR SYNC ─────────────────────────────────────────────── -->

			<section class="docs-section stack" id="calendar-sync">
				<?php $docs_crumb('calendar-sync'); ?>
				<h2>Calendar Sync</h2>
				<?php $docs_badges('calendar-sync'); ?>
				<p>Keep your booking availability accurate against your real calendar, and have confirmed bookings show up there automatically. Available on <strong>Pro and Agency</strong>.</p>

				<h3 class="h4">Connecting a calendar</h3>
				<p>Under <strong>Client Octopus &rarr; Settings &rarr; Booking</strong>, connect <strong>Google Calendar</strong>, <strong>Microsoft 365/Outlook</strong>, or <strong>Apple iCloud</strong>. Google and Microsoft connect via OAuth through the Client Octopus relay service; Apple iCloud connects directly from your site using your Apple ID and an app-specific password. If more than one calendar is found on a connected Apple iCloud account, you're asked which one to sync.</p>

				<h3 class="h4">How syncing works</h3>
				<p>Existing events on any connected calendar automatically block matching slots in your booking availability, shown with their real event title — so you never get double-booked. Every confirmed booking made through Client Octopus is also pushed out to every connected calendar as a real event, including your configured meeting link, so it's already on your calendar without any manual entry.</p>

				<h3 class="h4">Manual sync</h3>
				<p>Syncing normally happens automatically in the background, roughly every 15 minutes. If you've just added or removed an event and don't want to wait, use the <strong>Sync now</strong> button in Settings to pull the latest calendar events immediately, or <strong>Sync existing bookings</strong> to push any bookings made before you connected a calendar out to it right away.</p>

				<?php $docs_pager('calendar-sync'); ?>
			</section>

			<!-- ─── INVOICES ──────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="invoices">
				<?php $docs_crumb('invoices'); ?>
				<h2>Invoices</h2>
				<?php $docs_badges('invoices'); ?>
				<p>Standalone invoices are separate from proposals and available on <strong>every plan</strong>, including Free. Use them when you need to bill a client directly without going through the proposal workflow. For an overview, see <a href="/wordpress-invoicing">invoicing in Client Octopus</a>.</p>

				<h3 class="h4">Creating and sending an invoice</h3>
				<p>Go to <strong>Client Octopus &rarr; Invoices &rarr; New Invoice</strong>. Assign a client, add line items, and optionally apply a discount and VAT. Each invoice is auto-numbered (<code>INV-0001</code>, <code>INV-0002</code>, &hellip;). Click <strong>Send</strong> to email the client a link to their invoice — no WordPress account required to view it. Saving keeps you in the editor so you can carry on working, rather than sending you back to the invoice list.</p>

				<h3 class="h4">Quantity and unit price</h3>
				<p>Tick <strong>Itemise with quantity and unit price</strong> on a line item to bill it as a quantity and a rate instead of a single amount — the line reads "12.5 &times; 75.00" with the total worked out for you, which is what hourly, day-rate, and per-unit work needs. Invoices that don't use it are unaffected, and the line total is always calculated on the server, so it can never disagree with what the client is actually charged. An invoice raised from an accepted proposal keeps that proposal's quantities instead of flattening every line to one figure.</p>

				<h3 class="h4">VAT per line</h3>
				<p>Tick <strong>Set VAT per line</strong> in the invoice editor to give each line its own VAT rate, so one invoice can mix standard-rated work with something zero-rated. The client's invoice gains a VAT column and lists the VAT for each rate separately, with the zero-rated amount stated, so the figures add up on the page. Invoices with a single rate are unchanged.</p>

				<h3 class="h4">Billing tracked time</h3>
				<p>If you track time against a client (Pro/Agency — see <a href="#time-tracking">Time Tracking</a>), add it to a draft invoice as quantity-and-rate line items via <strong>Add unbilled time</strong>, grouped however you like. See the Time Tracking section for the full billing flow, including the 60-day staleness guard and what happens if the invoice is cancelled.</p>

				<h3 class="h4">VAT registration number</h3>
				<p>If you're VAT registered, set your <strong>VAT Registration Number</strong> once in Settings and it's filled in automatically on every new invoice, including ones generated from an accepted proposal — no retyping it by hand each time. Leave it blank if you're not VAT registered.</p>

				<h3 class="h4">Statuses</h3>
				<p>Invoices move through <strong>Draft &rarr; Sent &rarr; Paid</strong>, with <strong>Overdue</strong> applied automatically once the due date passes and <strong>Cancelled</strong> available at any point before payment.</p>

				<h3 class="h4">Client-facing invoice page</h3>
				<p>Clients view their invoice at a unique link, with no login required. A <strong>Print / Save as PDF</strong> button on the page renders a clean, A4-formatted layout — useful for clients who need a paper or PDF copy for their own records.</p>

				<h3 class="h4">Getting paid</h3>
				<p>On the <strong>Free</strong> plan, clients pay you directly (e.g. bank transfer) and you mark the invoice as <strong>Paid</strong> manually from the admin. On <strong>Pro and Agency</strong>, a <strong>Pay Now</strong> button appears on the client-facing invoice page — it routes to whichever payment provider you've configured (Stripe or PayPal), and the invoice is automatically marked paid once the provider confirms the payment via webhook. See <a href="#payments">Payments</a> for provider setup.</p>

				<h3 class="h4">Recurring invoices</h3>
				<p>For clients you bill on a schedule, set up a recurring profile instead of creating invoices manually each time. Choose a client and a cadence — weekly, monthly, quarterly, or yearly — and Client Octopus automatically generates and sends a fresh invoice on that schedule. Recurring profiles support their own Payment Terms and Notes &amp; Payment Instructions, matching standalone invoices, and are available on <strong>every plan</strong>.</p>
				<p>By default, each generated invoice is still paid individually through the existing Pay Now flow — recurring profiles automate invoice creation and delivery, not payment collection. Pause, resume, or cancel a profile at any time from <strong>Client Octopus &rarr; Recurring Invoices</strong>.</p>

				<h3 class="h4">Auto-charge <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></h3>
				<p>Opt a recurring profile into <strong>Auto-charge</strong> to automatically charge the client's saved Stripe or PayPal payment method each billing cycle instead of sending a Pay Now link every time. The first invoice on the profile is always paid manually first — that's what securely saves the client's payment method for reuse on future cycles.</p>
				<p>If a charge fails, the client is notified and Client Octopus retries automatically. After repeated failures, the profile pauses itself so you can follow up with the client — it resumes automatically the next time a charge succeeds. Auto-charge requires a fully configured payment provider; if you switch providers or your gateway configuration becomes invalid, affected profiles fall back to the manual Pay Now flow rather than failing silently.</p>

				<?php $docs_pager('invoices'); ?>
			</section>

			<!-- ─── PAYMENTS ──────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="payments">
				<?php $docs_crumb('payments'); ?>
				<h2>Payments</h2>
				<?php $docs_badges('payments'); ?>
				<p class="docs-intro">Payment collection is available on Pro and Agency plans. Choose <strong>Stripe</strong> or <strong>PayPal</strong> as your active payment provider under <strong>Client Octopus &rarr; Settings &rarr; Payment Provider</strong>. Whichever you choose, clients always see a single &ldquo;Pay Now&rdquo; button on proposals and invoices, and it routes to that provider automatically.</p>

				<h3 class="h4">Connecting Stripe</h3>
				<ol>
					<li>Log in to your <a href="https://dashboard.stripe.com/apikeys" rel="noopener noreferrer" target="_blank">Stripe dashboard</a> and copy your <strong>Publishable key</strong> and <strong>Secret key</strong>.</li>
					<li>In your WordPress admin, go to <strong>Client Octopus &rarr; Settings</strong>.</li>
					<li>Paste both keys into the Stripe API Keys fields and save. The status badge will show <strong>Live</strong> or <strong>Test</strong> depending on which key prefix you entered.</li>
				</ol>

				<div class="docs-callout docs-callout--tip">
					<span class="docs-callout__label">Tip</span>
					<p><strong>Testing in sandbox mode.</strong> Use your <code>pk_test_…</code> and <code>sk_test_…</code> keys and create a separate webhook endpoint in Stripe pointing to your staging or test site. The test card number <code>4242 4242 4242 4242</code> (any future expiry, any CVC) triggers a successful payment.</p>
				</div>

				<h3 class="h4">Setting up the webhook</h3>
				<ol>
					<li>In your Stripe Dashboard, go to <strong>Developers &rarr; Workbench &rarr; Webhooks</strong> and click <strong>Add destination</strong>.</li>
					<li>Select <strong>Webhook endpoint</strong> as the destination type.</li>
					<li>Copy the <strong>Webhook Endpoint URL</strong> from <strong>Client Octopus &rarr; Settings</strong> and paste it into the Endpoint URL field.</li>
					<li>Under events, select the six events shown below.</li>
					<li>Save the endpoint, then click into it to reveal the <strong>Signing secret</strong> (<code>whsec_…</code>).</li>
					<li>Paste that secret into the <strong>Stripe Webhook Signing Secret</strong> field in <strong>Client Octopus &rarr; Settings</strong>.</li>
				</ol>

				<div class="docs-code">
					<div class="docs-code__bar">
						<span class="docs-code__label">Events to select</span>
						<button class="docs-code__copy" type="button">Copy</button>
					</div>
<pre><code>checkout.session.completed
checkout.session.async_payment_succeeded
checkout.session.async_payment_failed
checkout.session.expired
payment_intent.payment_failed
charge.refunded</code></pre>
				</div>

				<p>Those are the only six events Client Octopus acts on, and each one earns its place. <code>checkout.session.completed</code> is what marks an invoice or proposal paid. The two <code>async_payment</code> events cover bank transfers and other delayed methods, where the session finishes before the money actually arrives. <code>checkout.session.expired</code> and <code>payment_intent.payment_failed</code> are what allow a failed payment to be marked failed rather than left sitting as pending. <code>charge.refunded</code> takes a refund you make in Stripe off your revenue, and emails you about it. Any other Stripe event sent to this endpoint is accepted and ignored.</p>
				<p>If you set this up before, note that Stripe moved the path: <strong>Workbench &rarr; Webhooks &rarr; Add destination</strong> replaces the older <strong>Webhooks &rarr; Add endpoint</strong>.</p>

				<h3 class="h4">Connecting PayPal</h3>
				<ol>
					<li>Log in to the <a href="https://developer.paypal.com/dashboard/applications" rel="noopener noreferrer" target="_blank">PayPal Developer Dashboard</a> and create (or open) an app under <strong>Apps &amp; Credentials</strong>.</li>
					<li>Copy the app's <strong>Client ID</strong> and <strong>Secret</strong>.</li>
					<li>In <strong>Client Octopus &rarr; Settings</strong>, set <strong>Payment Provider</strong> to <strong>PayPal</strong>, then paste the Client ID and Secret into the PayPal API Credentials fields.</li>
					<li>Set <strong>Mode</strong> to <strong>Sandbox</strong> for testing or <strong>Live</strong> for real payments. This must match whether your Client ID and Secret came from a sandbox or live app.</li>
					<li>Configure a webhook in the PayPal Developer Dashboard pointing to the webhook URL shown in Client Octopus &rarr; Settings, then paste the resulting <strong>Webhook ID</strong> back into the PayPal API Credentials fields.</li>
					<li>Subscribe that webhook to the five event types shown below. Selecting &ldquo;All events&rdquo; also works; selecting fewer than these five means some payments or refunds will never be recorded.</li>
				</ol>

				<div class="docs-code">
					<div class="docs-code__bar">
						<span class="docs-code__label">Events to select</span>
						<button class="docs-code__copy" type="button">Copy</button>
					</div>
<pre><code>CHECKOUT.ORDER.APPROVED
PAYMENT.CAPTURE.COMPLETED
PAYMENT.CAPTURE.DENIED
CHECKOUT.ORDER.VOIDED
PAYMENT.CAPTURE.REFUNDED</code></pre>
				</div>
				<p>Switching <strong>Payment Provider</strong> back to Stripe at any time keeps your PayPal credentials saved but inactive — clients will see Stripe checkout again immediately.</p>

				<h3 class="h4">Deposit payments</h3>
				<p>On any proposal, enable payment and set a <strong>deposit percentage</strong> (1–100%). The client pays the deposit when they accept. You can mark the balance as due on project completion, which triggers a second checkout session with your active payment provider.</p>

				<h3 class="h4">Currencies</h3>
				<p>Client Octopus supports 21 currencies, including GBP, USD, EUR, CAD, AUD, JPY, CHF, NZD, SEK, NOK, DKK, SGD, HKD, INR, PLN, CZK, BRL, MXN, ZAR, KRW, and AED. Set a <strong>Default Currency</strong> in Settings (or during first-time setup) so new proposals and invoices open in the currency you actually bill in, or set the currency on each proposal individually. Existing records keep whichever currency they were created with if you change your default later.</p>
				<p>PayPal doesn't take payments in INR, ZAR, KRW or AED. With PayPal as your payment provider, invoices and proposals in those currencies don't show a Pay Now button, and Settings and each editor's currency picker warn you. Stripe takes all 21.</p>

				<h3 class="h4">Refunds</h3>
				<p>Issue refunds in your Stripe Dashboard or PayPal account. With the <code>charge.refunded</code> (Stripe) or <code>PAYMENT.CAPTURE.REFUNDED</code> (PayPal) webhook event selected, Client Octopus takes each refund off your revenue in Analytics, the Analytics CSV, the client's Total Paid and the invoice list, and emails you about it. A refunded invoice still shows as paid, so nothing is billed again.</p>
				<p>If a payment arrives for an invoice or proposal that was already paid, cancelled or declined, for example a client paying from two browser tabs, you're emailed so you can refund it.</p>

				<h3 class="h4">Payment failure notifications</h3>
				<p>If a payment attempt on a proposal or invoice is declined, expired, cancelled, or needs extra verification from the client's bank, both you and the client are emailed automatically. Verification-required attempts get distinct, reassuring copy explaining the next step, rather than reading like a broken card.</p>

				<h3 class="h4">What each plan includes</h3>
				<div class="docs-plan-table">
					<table>
						<thead>
							<tr><th>Feature</th><th>Free</th><th>Pro</th><th>Agency</th></tr>
						</thead>
						<tbody>
							<tr><td>Stripe or PayPal payments</td><td><span class="docs-dash" aria-label="Not included">&mdash;</span></td><td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td><td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td></tr>
							<tr><td>Deposit payments</td><td><span class="docs-dash" aria-label="Not included">&mdash;</span></td><td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td><td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td></tr>
							<tr><td>Auto-charge recurring invoices</td><td><span class="docs-dash" aria-label="Not included">&mdash;</span></td><td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td><td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td></tr>
							<tr><td>&ldquo;Pay Now&rdquo; on invoices</td><td><span class="docs-dash" aria-label="Not included">&mdash;</span></td><td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td><td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td></tr>
						</tbody>
					</table>
				</div>

				<?php $docs_pager('payments'); ?>
			</section>

			<!-- ─── ACCOUNTING ────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="accounting">
				<?php $docs_crumb('accounting'); ?>
				<h2>Accounting &amp; Xero</h2>
				<?php $docs_badges('accounting'); ?>
				<p>Get your invoices into your accounting system without retyping them. Every plan can export invoices as a file your accounting software imports. On <strong>Agency</strong>, you can also connect Xero and send invoices to it directly. For an overview, see <a href="/xero-integration">the Xero integration</a>.</p>

				<h3 class="h4">Setting up your codes</h3>
				<p>Go to <strong>Client Octopus &rarr; Settings &rarr; Accounting</strong>. For each VAT rate your invoices actually use, enter the tax code your accounting system uses for it, then enter the account your sales post to. Only the rates found on your own invoices are listed.</p>
				<p>Nothing is filled in for you, on purpose. A wrong tax code would put the wrong VAT in your accounts, so Client Octopus never guesses. An invoice using a rate you haven't mapped is left out of the export rather than exported with a guess.</p>

				<h3 class="h4">Exporting for your accounting system</h3>
				<p>On the Invoices screen, click <strong>Export for accounting</strong>. Unlike the regular <strong>Export CSV</strong>, which gives one summary line per invoice, this file has a row for every invoice line, each with the tax code and account code it needs. That's what Xero and similar systems require to import invoices.</p>
				<p>Sent, paid and overdue invoices are included. Drafts are not, because their figures can still change. Add a <a href="#clients">billing address and VAT number</a> to your clients so the export can identify each customer.</p>

				<h3 class="h4">Connecting Xero <span class="badge badge--plan badge--agency">Agency</span></h3>
				<p>Click <strong>Connect Xero</strong> on the Accounting tab and sign in to Xero to choose your organisation. Once connected, your real tax codes are read from Xero, so you pick each code from a list instead of typing it. Only codes that can be used on a sales invoice are offered.</p>
				<p>Client Octopus also checks the codes you've already set and tells you if one doesn't exist in your organisation, is an expenses code (your invoices are sales), or doesn't match the rate it's mapped to.</p>
				<div class="docs-callout">
					<span class="docs-callout__label">Tip</span>
					<p>A UK Xero organisation has fifteen tax rates, eleven of them showing 0%. For zero-rated sales, pick the zero-rated income code, not <strong>No VAT</strong>. No VAT means the sale is outside the scope of VAT, which is a different thing on your VAT return.</p>
				</div>

				<h3 class="h4">Sending invoices to Xero <span class="badge badge--plan badge--agency">Agency</span></h3>
				<p>Sent, paid and overdue invoices are created in Xero as <strong>drafts</strong> for you to approve. Nothing is deleted, and nothing already in your accounts is changed. An invoice already in Xero is never sent twice, even if the connection drops mid-send.</p>
				<p>Automatic sending is off until you turn it on, so connecting just to read your tax codes doesn't start writing to your books. Before anything is sent, the Accounting tab shows how many invoices are in Xero, how many are waiting, and which will be skipped and why. A rate you haven't mapped, or a currency your Xero organisation isn't set up for, means that invoice is skipped rather than sent with a guess.</p>
				<p>Automatic sending runs on WordPress's scheduled tasks. If those stop, you'll see a warning; see <a href="#troubleshooting">Troubleshooting</a>.</p>

				<?php $docs_pager('accounting'); ?>
			</section>

			<!-- ─── CLIENT PORTAL ─────────────────────────────────────────────── -->

			<section class="docs-section stack" id="client-portal">
				<?php $docs_crumb('client-portal'); ?>
				<h2>Client Portal</h2>
				<?php $docs_badges('client-portal'); ?>
				<p>The client portal is a set of pages hosted on your WordPress site where clients can review proposals, track payments, and (on Agency) interact with their projects. It is available on Pro and Agency plans. For an overview, see <a href="/wordpress-client-portal">the client portal</a>.</p>

				<h3 class="h4">How clients log in</h3>
				<p>Client Octopus uses <strong>magic links</strong>. When a proposal is accepted, the client receives an email with a one-time login link. Clicking it authenticates them and redirects to the portal dashboard. Links are single-use and expire after 24 hours. Clients can optionally set a password for future logins.</p>
				<p>The portal login page lives at <code>/clientoctopus/login</code> on your site. No custom domain or subdomain is required — it runs on the same domain as your WordPress install.</p>
				<p>Under <strong>Client Octopus &rarr; Appearance</strong>, you can upload a <strong>Login Background Image</strong> for this screen. When set, the login card becomes a frosted glass panel with your logo moved inside it, so it stays legible over the photo.</p>

				<h3 class="h4">Portal pages</h3>
				<div class="docs-table">
				<table>
					<thead>
						<tr>
							<th>URL</th>
							<th>What the client sees</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><code>/clientoctopus/dashboard</code></td>
							<td>Overview of their account</td>
						</tr>
						<tr>
							<td><code>/clientoctopus/proposals</code></td>
							<td>List of their proposals — view, accept, decline, or request revision</td>
						</tr>
						<tr>
							<td><code>/clientoctopus/invoices</code></td>
							<td>All sent, paid, and overdue invoices, with status badges and a link to each invoice</td>
						</tr>
						<tr>
							<td><code>/clientoctopus/payments</code></td>
							<td>One list of everything the client has paid, with a single total. Each payment links to its invoice, its receipt, or both</td>
						</tr>
						<tr>
							<td><code>/clientoctopus/projects</code></td>
							<td>Active projects, milestones, files, and messaging (Agency only)</td>
						</tr>
					</tbody>
				</table>
				</div>

				<h3 class="h4">Portal colours</h3>
				<p>Set the portal's background, menu, heading, body text and accent colours under <strong>Client Octopus &rarr; Appearance</strong>. Leave them unset and the portal follows your document colours. If a client is billed in more than one currency, the amount outstanding is listed per currency rather than added together. See <a href="#appearance">Appearance</a>.</p>

				<h3 class="h4">Basic vs Full portal</h3>
				<p><strong>Pro (Basic)</strong> — Clients can view proposals, accept or decline, and see payment history. No project access.</p>
				<p><strong>Agency (Full)</strong> — Clients also see project milestones, can approve deliverables, download files, and message the agency directly from the portal. An unread-message indicator shows on the Projects menu and on the project itself, so a client can see at a glance which project has something new waiting for them.</p>

				<h3 class="h4">Permalinks</h3>
				<p>If portal URLs return 404, go to <strong>Settings &rarr; Permalinks</strong> and click <strong>Save Changes</strong> to regenerate the rewrite rules.</p>

				<?php $docs_pager('client-portal'); ?>
			</section>

			<!-- ─── PROJECTS ──────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="projects">
				<?php $docs_crumb('projects'); ?>
				<h2>Projects &amp; Milestones</h2>
				<?php $docs_badges('projects'); ?>
				<p>Projects are available on the <strong>Agency plan</strong> only. When a client accepts a proposal, a project is automatically created and linked to that proposal and client.</p>
				<p>For a client on a retainer or maintenance agreement who hasn't signed a proposal, open the client's record, go to the <strong>Projects</strong> tab and click <strong>New project</strong>.</p>

				<h3 class="h4">Project statuses</h3>
				<ul>
					<li><strong>Active</strong> — Work is in progress.</li>
					<li><strong>On Hold</strong> — Paused. Can be reactivated.</li>
					<li><strong>Completed</strong> — Finished. The project is locked for editing.</li>
				</ul>

				<h3 class="h4">Milestones</h3>
				<p>Break a project into milestones under <strong>Client Octopus &rarr; Projects &rarr; [project name]</strong>. Each milestone has a title, description, due date, and status (<strong>Pending</strong>, <strong>In Progress</strong>, <strong>Submitted</strong>, or <strong>Completed</strong>). Milestones can be reordered by dragging.</p>
				<p>When a client accepts a proposal, a milestone is created automatically for each line item — its name comes from the first line of the line item, with the rest kept as its detail and shown underneath in both the project and the client portal.</p>

				<h3 class="h4">Approvals</h3>
				<p>Create approval requests against any project for designs, content, deliverables, or other items. The client sees the request in the portal and can approve or reject it with a comment. Statuses: <strong>Pending</strong>, <strong>Approved</strong>, <strong>Rejected</strong>. A client can still respond to an approval on a project marked complete that hasn't been fully paid.</p>

				<h3 class="h4">File uploads</h3>
				<p>Upload files to any project from <strong>Client Octopus &rarr; Projects</strong>. Clients can download them from the portal. Each Agency account has a <strong>1 GB total storage limit</strong> across all projects. Files are stored securely and served via authenticated URLs.</p>

				<h3 class="h4">Messaging</h3>
				<p>Each project has a message thread visible to both the agency team and the client. Clients send messages from the portal; the agency replies from the WordPress admin. Unread message counts appear as a badge on the <strong>Projects</strong> menu item. Messages are marked read when either party opens the thread.</p>

				<?php $docs_pager('projects'); ?>
			</section>

			<!-- ─── TEAM ──────────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="team">
				<?php $docs_crumb('team'); ?>
				<h2>Team Management</h2>
				<?php $docs_badges('team'); ?>
				<p>Team seats are available on the <strong>Agency plan</strong>. Agency accounts support up to <strong>10 users</strong> (the account owner plus 9 invited members).</p>

				<h3 class="h4">Inviting a team member</h3>
				<ol>
					<li>Go to <strong>Client Octopus &rarr; Team &rarr; Invite Member</strong>.</li>
					<li>Enter the member&rsquo;s email address and assign a role.</li>
					<li>The invitee receives an email with a link to accept and set up their WordPress account. They are created with the <code>clientoctopus_member</code> role.</li>
				</ol>

				<h3 class="h4">Roles</h3>
				<div class="docs-table">
				<table>
					<thead>
						<tr>
							<th>Role</th>
							<th>What they can do</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><strong>Admin</strong></td>
							<td>Full access to all Client Octopus features and settings</td>
						</tr>
						<tr>
							<td><strong>Editor</strong></td>
							<td>Create and edit proposals, clients, and projects — cannot access Settings or Team</td>
						</tr>
						<tr>
							<td><strong>Viewer</strong></td>
							<td>Read-only access to proposals, clients, projects, and analytics</td>
						</tr>
					</tbody>
				</table>
				</div>

				<p>All data created by a team member is owned by and counted against the account owner. Usage quotas (AI, storage, proposals) are shared across the team.</p>

				<?php $docs_pager('team'); ?>
			</section>

			<!-- ─── WEBHOOKS ──────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="webhooks">
				<?php $docs_crumb('webhooks'); ?>
				<h2>Webhooks</h2>
				<?php $docs_badges('webhooks'); ?>
				<p>Webhooks are available on <strong>Pro and Agency</strong>. They allow Client Octopus to notify external services (Zapier, Make, custom endpoints) when events occur.</p>

				<h3 class="h4">Registering a webhook</h3>
				<ol>
					<li>Go to <strong>Client Octopus &rarr; Webhooks &rarr; Add Webhook</strong>.</li>
					<li>Enter the endpoint URL and select which events should trigger it.</li>
					<li>Copy the generated <strong>signing secret</strong> — you&rsquo;ll use this to verify payloads on your endpoint.</li>
					<li>Use the <strong>Test</strong> button to send a sample payload and confirm delivery.</li>
				</ol>

				<h3 class="h4">Sending to Slack</h3>
				<p>Choose <strong>Slack</strong> as the destination type instead of a generic endpoint, and paste the <strong>Incoming Webhook URL</strong> from your Slack workspace (Slack &rarr; Apps &rarr; Incoming Webhooks). Events are formatted as readable chat messages rather than raw JSON, so there's nothing to parse on your end. Since Slack's own webhook format doesn't support the signature header described below, payload verification doesn't apply to a Slack destination.</p>

				<h3 class="h4">Available events</h3>
				<ul>
					<li><code>proposal.sent</code></li>
					<li><code>proposal.accepted</code></li>
					<li><code>proposal.declined</code></li>
					<li><code>proposal.revision_requested</code></li>
					<li><code>payment.completed</code></li>
					<li><code>payment.failed</code></li>
					<li><code>project.created</code></li>
					<li><code>project.completed</code></li>
					<li><code>invoice.sent</code></li>
					<li><code>invoice.paid</code></li>
					<li><code>invoice.overdue</code></li>
					<li><code>invoice.cancelled</code></li>
					<li><code>milestone.submitted</code></li>
					<li><code>milestone.approved</code></li>
					<li><code>milestone.completed</code></li>
					<li><code>approval.responded</code></li>
					<li><code>message.sent</code></li>
					<li><code>lead.captured</code></li>
					<li><code>lead.status_changed</code>: a lead moved to a different pipeline stage</li>
					<li><code>lead.converted</code>: a lead became a client. The payload includes the new client's ID, so an external tool can link the two records</li>
				</ul>
				<p>You'll only be offered events for features on your plan. The project, milestone, approval and message events need <strong>Agency</strong>, because projects and messaging are Agency features.</p>

				<h3 class="h4">Delivery and retries</h3>
				<p>Deliveries are queued and sent in the background rather than inline, so triggering an event (like a proposal being accepted) never waits on your endpoint responding. If a delivery fails — your endpoint is down, times out, or returns an error — Client Octopus retries automatically rather than losing the event. A webhook that keeps failing is paused, with the full response from the last attempt recorded so you can diagnose what went wrong.</p>

				<h3 class="h4">Verifying payloads</h3>
				<p>Every request includes an <code>X-ClientOctopus-Signature</code> header containing an HMAC-SHA256 signature of the raw request body, signed with your webhook secret. Verify this on your endpoint before processing the payload. The last 3 delivery attempts for each webhook are logged and visible in the admin.</p>

				<h3 class="h4">Example verification</h3>
				<div class="docs-code">
					<div class="docs-code__bar">
						<span class="docs-code__label">PHP</span>
						<button class="docs-code__copy" type="button">Copy</button>
					</div>
<pre><code>$secret   = 'your_webhook_secret';
$payload  = file_get_contents( 'php://input' );
$header   = $_SERVER['HTTP_X_CLIENTOCTOPUS_SIGNATURE'] ?? '';
$expected = 'sha256=' . hash_hmac( 'sha256', $payload, $secret );

if ( ! hash_equals( $expected, $header ) ) {
    http_response_code( 401 );
    exit;
}

$data = json_decode( $payload, true );
// Process $data['event'] and $data['payload'] here</code></pre>
				</div>

				<?php $docs_pager('webhooks'); ?>
			</section>

			<!-- ─── AUTOMATIONS ───────────────────────────────────────────────── -->

			<section class="docs-section stack" id="automations">
				<?php $docs_crumb('automations'); ?>
				<h2>Automated Reminders</h2>
				<?php $docs_badges('automations'); ?>
				<p>Automated reminders are available on <strong>every plan</strong>, including Free. They send follow-up emails to clients on your behalf so proposals don't stall waiting on a response.</p>

				<h3 class="h4">Triggers</h3>
				<div class="docs-table">
				<table>
					<thead>
						<tr>
							<th>Trigger</th>
							<th>Fires when</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>Not viewed</td>
							<td>A sent proposal hasn't been opened by the client</td>
						</tr>
						<tr>
							<td>Not accepted</td>
							<td>A viewed proposal hasn't been accepted, declined, or had revisions requested</td>
						</tr>
						<tr>
							<td>Expiring soon</td>
							<td>A proposal's expiry date is approaching and it's still awaiting a response</td>
						</tr>
						<tr>
							<td>Invoice overdue</td>
							<td>An invoice has passed its due date and hasn't been marked paid</td>
						</tr>
					</tbody>
				</table>
				</div>

				<h3 class="h4">Configuring delays</h3>
				<p>Each trigger has its own configurable delay, in days, under <strong>Client Octopus &rarr; Settings &rarr; Automations</strong>. Reminders are checked once daily via WordPress cron, so a change to the delay takes effect on the next daily run.</p>

				<h3 class="h4">Client unsubscribe</h3>
				<p>Every reminder email carries an unsubscribe link and a preferences page where the client can switch proposal reminders, invoice reminders, call reminders, and testimonial requests on or off individually. Essential emails — proposals, invoices, payment receipts, booking confirmations, portal login links, and approval requests — are never affected, since they concern work already agreed. A client's current preferences, and a link to copy them, are shown on their Client Detail page.</p>

				<?php $docs_pager('automations'); ?>
			</section>

			<!-- ─── TIME TRACKING ─────────────────────────────────────────────── -->

			<section class="docs-section stack" id="time-tracking">
				<?php $docs_crumb('time-tracking'); ?>
				<h2>Time Tracking</h2>
				<?php $docs_badges('time-tracking'); ?>
				<p>Time tracking is available on <strong>Pro and Agency</strong> plans under <strong>Client Octopus &rarr; Time</strong>.</p>

				<h3 class="h4">Starting a timer</h3>
				<p>Start a timer from the Time screen, or from the clock icon in the WordPress toolbar on any admin page. The timer lives on your site rather than in your browser, so it keeps running even if you close the tab — it's only stopped when you stop it.</p>

				<h3 class="h4">Logging time manually</h3>
				<p>Prefer to log time after the fact? Add an entry directly with a duration, date, and description. Every entry — timed or manual — is assigned to a client and, on Agency, optionally to a project and one of its milestones, and can be marked <strong>non-billable</strong> if it shouldn't be invoiced. Durations can be corrected in place afterwards.</p>

				<h3 class="h4">Team timesheets <span class="badge badge--plan badge--agency">Agency</span></h3>
				<p>On Agency accounts with more than one team member, the timesheet shows who logged each entry and can be filtered by person, so you can see where time is actually going across the team.</p>

				<h3 class="h4">Hourly rates</h3>
				<p>Set a default hourly rate under <strong>Settings</strong>, override it on an individual client, or override it again on a specific project — the most specific rate wins. Each rate carries its own currency and is never converted: billing tracked time onto an invoice in a different currency is refused rather than guessed at. Optionally round tracked time to the nearest 5, 6, 15, or 30 minutes when it's invoiced — your timesheet still shows what actually happened; only the invoiced figure is rounded.</p>

				<h3 class="h4">Billing tracked time</h3>
				<p>On a draft invoice, click <strong>Add unbilled time</strong> to see everything not yet invoiced for that client. Choose how it's summarised — one line per entry, per day, per project, or as a single total — and it's added as proper quantity-and-rate line items. Hours are never billed twice. Anything older than 60 days is listed but left unticked by default, so old work doesn't get swept onto an invoice by accident. If the invoice is later cancelled or deleted, those hours return to the unbilled pool automatically.</p>

				<h3 class="h4">Filtering and exporting</h3>
				<p>Pick a <strong>from</strong> and <strong>to</strong> date on the Time screen and the list, the total and the export all narrow to that range together. Click <strong>Export CSV</strong> to download the result, with one row per entry:</p>
				<ul>
					<li>Date, client, project and who logged it</li>
					<li>The description</li>
					<li>The duration, in minutes and in decimal hours</li>
					<li>The rate and value, for entries that have already been invoiced</li>
				</ul>
				<p>Unbilled entries deliberately show no rate. The rate isn't fixed until the time is invoiced, because a client or project rate can still change before then.</p>

				<?php $docs_pager('time-tracking'); ?>
			</section>

			<!-- ─── ANALYTICS ─────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="analytics">
				<?php $docs_crumb('analytics'); ?>
				<h2>Analytics</h2>
				<?php $docs_badges('analytics'); ?>
				<p>The analytics dashboard is available on <strong>Pro and Agency</strong> plans under <strong>Client Octopus &rarr; Analytics</strong>. It gives you an at-a-glance view of your proposal pipeline and revenue performance.</p>

				<h3 class="h4">Overview metrics</h3>
				<div class="docs-table">
				<table>
					<thead>
						<tr>
							<th>Metric</th>
							<th>What it shows</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>Total Revenue</td>
							<td>Revenue net of VAT for the selected period, with the VAT-inclusive figure shown beneath it, so it matches what your accounting system reports</td>
						</tr>
						<tr>
							<td>Proposals Sent</td>
							<td>Number of proposals sent to clients</td>
						</tr>
						<tr>
							<td>Acceptance Rate</td>
							<td>Percentage of sent proposals that were accepted</td>
						</tr>
						<tr>
							<td>Avg. Time to Close</td>
							<td>Median days between proposal sent and accepted</td>
						</tr>
					</tbody>
				</table>
				</div>

				<h3 class="h4">Revenue chart</h3>
				<p>The revenue chart plots completed payment totals over time. Use the time filter (This Week / This Month / This Year) to narrow the view. Hover over data points to see exact figures.</p>

				<h3 class="h4">Proposal performance</h3>
				<p>The proposal performance table breaks down each proposal by status, value, and close time, so you can see which types of work convert fastest and at what price point.</p>

				<h3 class="h4">Exporting data</h3>
				<p>Click <strong>Export CSV</strong> on the analytics page to download all proposal and payment data for the selected period. The export includes proposal ID, client name, value, status, sent date, accepted date, and payment total — suitable for spreadsheets, accountants, or external reporting tools.</p>

				<h3 class="h4">Reporting Currency <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></h3>
				<p>If you bill clients in more than one currency, set a <strong>Reporting Currency</strong> in <strong>Client Octopus &rarr; Settings</strong>. Once set, the Revenue KPI and revenue chart convert every proposal, invoice, and payment into that currency using daily exchange rates, instead of incorrectly adding figures in different currencies together as if they were the same one. This only affects the Analytics dashboard — Client Detail always shows each client's Lifetime Value and Outstanding Balance in their real billed currency, unconverted.</p>

				<?php $docs_pager('analytics'); ?>
			</section>

			<!-- ─── AI ────────────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="ai">
				<?php $docs_crumb('ai'); ?>
				<h2>AI Features</h2>
				<?php $docs_badges('ai'); ?>
				<p>AI writing assistance is available on <strong>Pro and Agency</strong> plans. It works inside the proposal editor.</p>

				<h3 class="h4">How to use it</h3>
				<p>Select any text in the proposal editor and choose an action from the AI toolbar:</p>
				<ul>
					<li><strong>Improve</strong> — Rewrite the selection to be clearer and more professional.</li>
					<li><strong>Shorten</strong> — Condense the selection without losing meaning.</li>
					<li><strong>Persuasive</strong> — Rewrite the selection to be more compelling.</li>
					<li><strong>Generate</strong> — Produce new content from a brief you enter.</li>
				</ul>

				<h3 class="h4">Quotas and limits</h3>
				<div class="docs-table">
				<table>
					<thead>
						<tr>
							<th>Plan</th>
							<th>AI requests per month</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>Free</td>
							<td>Not available</td>
						</tr>
						<tr>
							<td>Pro</td>
							<td>100</td>
						</tr>
						<tr>
							<td>Agency</td>
							<td>500</td>
						</tr>
					</tbody>
				</table>
				</div>
				<p>A 3-second cooldown applies between requests. Quotas reset on the 1st of each month. Shared across your team on Agency. One request can send up to 12,000 characters per section, or 2,000 for a Generate brief, and the Generate box shows a character count.</p>

				<h3 class="h4">How it works</h3>
				<p>AI requests are processed through a Client Octopus relay server. Your WordPress site never calls the AI provider directly. This keeps your credentials private and allows Client Octopus to track costs and enforce plan quotas server-side. Proposal text is sent to the relay only when you trigger an AI action and is not retained after the response is returned.</p>

				<?php $docs_pager('ai'); ?>
			</section>

			<!-- ─── APPEARANCE ────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="appearance">
				<?php $docs_crumb('appearance'); ?>
				<h2>Appearance</h2>
				<?php $docs_badges('appearance'); ?>
				<p>Go to <strong>Client Octopus &rarr; Appearance</strong> to style everything your clients see. A live preview of a sample proposal, invoice, email and client portal updates as you change anything, and nothing changes for your clients until you save. Leave it alone and nothing changes: every default is the colour and size the documents already used.</p>
				<p>Your choices apply to the proposal, the invoice, the client portal and the emails your clients receive, so the four never disagree.</p>

				<h3 class="h4">Fonts and text size</h3>
				<p>Choose a heading font and a body font from fifteen families. Six are web-safe fonts that need no download, and they're the ones most mail apps will actually show. Then pick a <strong>Compact</strong>, <strong>Default</strong> or <strong>Relaxed</strong> text size. Fonts are served from your own site, so no request is made to Google or any other third party.</p>

				<h3 class="h4">Brand and logo</h3>
				<p>Set your <strong>Brand Colour</strong>, an optional <strong>Button Colour</strong> for when your brand colour doesn't work as a solid button, and your <strong>Logo</strong>. Add an optional <strong>Logo for dark backgrounds</strong> and it's used wherever your main logo would sit on a dark surface: a dark proposal or invoice header, a dark portal menu, or a dark-mode email. Without one, a logo on a dark-mode email is given a white plate so it doesn't disappear.</p>

				<h3 class="h4">Proposal and invoice colours</h3>
				<p>Set the page and document backgrounds, heading and body text colours, and header colours for proposals and invoices separately.</p>

				<h3 class="h4">Client portal colours <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></h3>
				<p>Set the <strong>Portal Background</strong>, <strong>Portal Menu Colour</strong> and <strong>Portal Menu Item Colour</strong>. The menu's text, icons, dividers and hover states are worked out from the colour you pick, so a dark menu stays readable. <strong>Portal Heading Colour</strong>, <strong>Portal Body Text Colour</strong> and <strong>Portal Accent Colour</strong> let you colour the portal in its own right; leave them unset and it follows your document colours. The portal's <strong>Login Background Image</strong> is set here too.</p>

				<h3 class="h4">Email colours</h3>
				<p>Emails follow your document colours until you set their own, so an email can't disagree with the proposal it links to unless you choose that. <strong>Email Body Text Colour</strong> covers all of an email's text, including names, amounts, labels and the footer.</p>
				<p>Add <strong>Email Background (Dark Mode)</strong> and <strong>Email Card Background (Dark Mode)</strong> to control how your emails look on a device set to dark mode. Your client still receives one email: the dark colours are applied only when their device is in dark mode, and the text, rules and tinted panels inside are adjusted to match. Leave them unset and your emails are exactly as they were.</p>

				<h3 class="h4">Readable colours, checked for you</h3>
				<p>Every text colour is checked against the background it will actually sit on. If a pairing can't be read, it's adjusted until it can, and the Appearance screen shows each colour's contrast and tells you when one has been adjusted. A readable combination is left exactly as you set it.</p>

				<?php $docs_pager('appearance'); ?>
			</section>

			<!-- ─── SETTINGS ──────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="settings">
				<?php $docs_crumb('settings'); ?>
				<h2>Settings</h2>
				<?php $docs_badges('settings'); ?>
				<p>All settings are under <strong>Client Octopus &rarr; Settings</strong>, organised into tabs: <strong>General</strong>, <strong>Lead Capture</strong>, <strong>Automations</strong>, <strong>Payments</strong>, <strong>Booking</strong>, <strong>Accounting</strong>, and <strong>Advanced</strong>. Your logo, colours and fonts live on their own <a href="#appearance">Appearance</a> screen. This page requires the WordPress <code>manage_options</code> capability (site administrators only).</p>

				<h3 class="h4">General (all plans)</h3>
				<div class="docs-table">
				<table>
					<thead>
						<tr>
							<th>Field</th>
							<th>Used in</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>Business Name</td>
							<td>Client-facing proposals, the client portal, and emails sent to clients</td>
						</tr>
						<tr>
							<td>Business Address</td>
							<td>Foot of proposals and invoices, client portal, payment receipts, and client emails. Left out if blank &mdash; required for a valid VAT invoice if you're VAT registered (see <a href="#invoices">Invoices</a>)</td>
						</tr>
						<tr>
							<td>Phone Number</td>
							<td>Same places as Business Address. Left out if blank</td>
						</tr>
						<tr>
							<td>Business Email</td>
							<td>Same places as Business Address. Left out if blank</td>
						</tr>
						<tr>
							<td>Website</td>
							<td>Same places as Business Address. Left out if blank</td>
						</tr>
						<tr>
							<td>Powered by Client Octopus credit</td>
							<td>Off by default. When enabled, a small credit appears on client-facing proposals, the client portal, and your emails. Nothing of ours appears anywhere your clients look unless you opt in</td>
						</tr>
						<tr>
							<td>Sender Name</td>
							<td>The "From" name on all outgoing emails</td>
						</tr>
						<tr>
							<td>Sender Email</td>
							<td>The "From" address on all outgoing emails</td>
						</tr>
					</tbody>
				</table>
				</div>

				<h3 class="h4">Payment Provider <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></h3>
				<p>Choose <strong>Stripe</strong> or <strong>PayPal</strong> as your active payment provider. Only the credential fields for the selected provider are shown; switching providers doesn't clear the other provider's saved credentials.</p>

				<h3 class="h4">Stripe API Keys <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></h3>
				<p>Enter your Stripe <strong>Publishable Key</strong> (<code>pk_live_&hellip;</code> or <code>pk_test_&hellip;</code>) and <strong>Secret Key</strong> (<code>sk_live_&hellip;</code> or <code>sk_test_&hellip;</code>). A status badge shows whether Client Octopus is in Live or Test mode. See <a href="#payments">Payments</a> for webhook setup.</p>

				<h3 class="h4">PayPal API Credentials <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></h3>
				<p>Enter your PayPal <strong>Client ID</strong> and <strong>Secret</strong> from the PayPal Developer Dashboard, set <strong>Mode</strong> to Sandbox or Live, and paste in the <strong>Webhook ID</strong> from your configured PayPal webhook. A status badge shows whether Client Octopus is in Live or Test mode. See <a href="#payments">Payments</a> for full setup steps.</p>

				<h3 class="h4">Accounting</h3>
				<p>Map each of your VAT rates to your accounting system's tax code, set the account your sales post to, and (on Agency) connect Xero. See <a href="#accounting">Accounting &amp; Xero</a>.</p>

				<h3 class="h4">Testimonial Emails <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></h3>
				<p>Enable automated review-request emails sent to clients after their final payment is collected. Configure the email body, the URL you want them to visit (e.g. a Google Reviews or Trustpilot page), and the button label (default: &ldquo;Leave a Review&rdquo;).</p>

				<h3 class="h4">Translations</h3>
				<p>Emails, the Settings and Plan &amp; Usage screens, and the public booking and lead capture forms can be translated using a standard WordPress translation plugin (e.g. Loco Translate) with the included translation template. The React-based admin screens, the client portal, and the client-facing proposal view aren't covered yet.</p>

				<h3 class="h4">Danger Zone</h3>
				<div class="docs-callout docs-callout--warning">
					<span class="docs-callout__label">Heads up</span>
					<p>By default, uninstalling Client Octopus only removes the plugin's code — your proposals, clients, projects, and invoices stay in your database and are there again if you reinstall or upgrade. To permanently delete all Client Octopus data when the plugin is deleted, enable <strong>Delete all Client Octopus data when this plugin is deleted</strong> under Danger Zone. This is off by default and should only be enabled if you intend to remove Client Octopus and its data for good.</p>
				</div>

				<?php $docs_pager('settings'); ?>
			</section>

			<!-- ─── FREE VS PRO ───────────────────────────────────────────────── -->

			<section class="docs-section stack" id="free-vs-pro">
				<?php $docs_crumb('free-vs-pro'); ?>
				<h2>Free vs Pro vs Agency</h2>
				<?php $docs_badges('free-vs-pro'); ?>
				<div class="docs-plan-table">
				<table>
					<thead>
						<tr>
							<th>Feature</th>
							<th>Free</th>
							<th>Pro</th>
							<th>Agency</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>Lead Capture</td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Sales pipeline &amp; deal values</td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Proposals</td>
							<td>Unlimited</td>
							<td>Unlimited</td>
							<td>Unlimited</td>
						</tr>
						<tr>
							<td>Client database</td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Proposal templates</td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Package Selector pricing</td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Stripe or PayPal payments</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Deposit payments</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Analytics</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Time tracking</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> (with per-team-member timesheets)</td>
						</tr>
						<tr>
							<td>Webhooks</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Testimonial emails</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>AI requests/month</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td>100</td>
							<td>500</td>
						</tr>
						<tr>
							<td>Client portal</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td>Basic</td>
							<td>Full</td>
						</tr>
						<tr>
							<td>Call Booking</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Calendar Sync</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Invoices</td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Recurring invoices</td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Per-line VAT on invoices</td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Accounting export</td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Xero sync</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Auto-charge recurring invoices</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>"Pay Now" on invoices</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Automated reminders</td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Projects &amp; milestones</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Approvals</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Client messaging</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>File uploads</td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td><span class="docs-dash" aria-label="Not included">&mdash;</span></td>
							<td>1 GB total</td>
						</tr>
						<tr>
							<td>Custom fonts &amp; colours (Appearance)</td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
							<td><span class="docs-tick" aria-label="Included"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span></td>
						</tr>
						<tr>
							<td>Team seats</td>
							<td>1</td>
							<td>1</td>
							<td>10</td>
						</tr>
					</tbody>
				</table>
				</div>

				<?php $docs_pager('free-vs-pro'); ?>
			</section>

			<!-- ─── TROUBLESHOOTING ───────────────────────────────────────────── -->

			<section class="docs-section stack" id="troubleshooting">
				<?php $docs_crumb('troubleshooting'); ?>
				<h2>Troubleshooting</h2>
				<?php $docs_badges('troubleshooting'); ?>

				<h3 class="h4">Client portal pages return 404</h3>
				<p>WordPress registers the portal URL on activation. If the pages return 404, the rewrite rules need to be flushed:</p>
				<ol>
					<li>Go to <strong>Settings &rarr; Permalinks</strong> in the WordPress admin.</li>
					<li>Click <strong>Save Changes</strong> without changing anything.</li>
					<li>Reload the portal page.</li>
				</ol>
				<p>This only needs to be done once. If the 404 persists after flushing, check that your web server has <code>mod_rewrite</code> enabled and that <code>.htaccess</code> is writable by WordPress.</p>

				<h3 class="h4">Payment webhook not delivering</h3>
				<p>If payment events are not reaching Client Octopus, work through this checklist:</p>
				<p><strong>Stripe:</strong></p>
				<ul>
					<li><strong>Correct events selected</strong> — at minimum the endpoint must be subscribed to <code>checkout.session.completed</code>, the event that marks a payment received. The full set of six is listed under <a href="#payments">Payments</a>. Check <strong>Stripe Dashboard &rarr; Webhooks &rarr; [your endpoint] &rarr; Events</strong>. Note that <code>payment_intent.succeeded</code> is <em>not</em> used by Client Octopus — subscribing to that alone shows successful deliveries in Stripe while no payment is ever recorded.</li>
					<li><strong>Signing secret copied correctly</strong> — the webhook signing secret (starting with <code>whsec_</code>) must match the value saved in <strong>Client Octopus &rarr; Settings &rarr; Stripe</strong>. It is different from your API secret key.</li>
					<li><strong>Endpoint is publicly accessible</strong> — Stripe cannot reach <code>localhost</code> or sites behind a VPN. Use a live URL or the <a href="https://stripe.com/docs/stripe-cli" rel="noopener noreferrer" target="_blank">Stripe CLI</a> (<code>stripe listen --forward-to</code>) for local testing.</li>
					<li><strong>Test with the Stripe CLI</strong> — run <code>stripe trigger checkout.session.completed</code>. To confirm it arrived, open the endpoint in the <strong>Stripe Dashboard</strong> and check its delivery list: a <code>200</code> response means Client Octopus received and accepted the event. Triggering <code>payment_intent.succeeded</code> also returns <code>200</code> but does nothing, so it is not a useful test.</li>
				</ul>
				<p><strong>PayPal:</strong></p>
				<ul>
					<li><strong>Webhook ID saved correctly</strong> — the Webhook ID from the PayPal Developer Dashboard must match the value saved in <strong>Client Octopus &rarr; Settings &rarr; PayPal API Credentials</strong>.</li>
					<li><strong>Sandbox/Live mode matches</strong> — a sandbox app's webhook events won't reach a site configured for Live mode, and vice versa.</li>
					<li><strong>Endpoint is publicly accessible</strong> — same requirement as Stripe; PayPal cannot reach <code>localhost</code> or sites behind a VPN.</li>
				</ul>

				<h3 class="h4">"Scheduled tasks have not run" warning</h3>
				<p>Recurring invoices, overdue marking, payment reconciliation, calendar sync and Xero sync all rely on WordPress cron. WordPress cron only fires when someone visits your site, so on a quiet site these tasks can quietly stop. If they haven't run for over an hour, Client Octopus shows a warning in your admin.</p>
				<p>The fix is to ask your host to run WordPress cron every five minutes, or to add a server cron job that requests <code>wp-cron.php</code>. The warning tells you exactly what to ask for.</p>

				<h3 class="h4">Emails not sending</h3>
				<p>Client Octopus sends email via <code>wp_mail()</code>. If emails are not arriving, check your WordPress mail configuration — many hosts block outgoing PHP mail by default. Install an SMTP plugin (e.g. WP Mail SMTP) and configure a transactional mail provider such as Postmark, SendGrid, or Mailgun.</p>

				<?php $docs_pager('troubleshooting'); ?>
			</section>

			<!-- ─── PRIVACY ───────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="privacy">
				<?php $docs_crumb('privacy'); ?>
				<h2>Privacy &amp; Data</h2>
				<?php $docs_badges('privacy'); ?>

				<h3 class="h4">Where your data is stored</h3>
				<p>All client data — names, email addresses, proposal content, project activity, and file attachments — is stored in your own WordPress database on your own server. Client Octopus does not copy or transmit this data to external servers except where explicitly described below.</p>

				<h3 class="h4">AI relay</h3>
				<p>When you trigger an AI action in the proposal editor, the selected proposal text is sent to the Client Octopus relay server to process the request. The text is not stored after the response is returned. The relay does not share your content with third parties. No AI actions are triggered automatically — data is only sent when you explicitly click an AI action button.</p>

				<h3 class="h4">Xero <span class="badge badge--plan badge--agency">Agency</span></h3>
				<p>Xero is only contacted if you connect it. The connection runs through the Client Octopus relay, which holds the Xero access tokens, so your WordPress site never stores them. Invoices are only sent to Xero when you send them or turn on automatic sending, and each one includes the client details the invoice needs, such as name, billing address and VAT number.</p>

				<h3 class="h4">Payments</h3>
				<p>Payment card details are handled entirely by your active payment provider (Stripe or PayPal) and never pass through your WordPress site or the Client Octopus relay. Client Octopus stores only the provider's payment/order reference and payment status — never card numbers, CVVs, or bank details.</p>

				<h3 class="h4">Client portal authentication</h3>
				<p>Clients authenticate via a magic link sent to their email address. Tokens are single-use and expire after 24 hours. Session cookies are scoped to your domain and are not shared with any third party.</p>

				<h3 class="h4">GDPR considerations</h3>
				<p>Because all client data lives in your database, you are the data controller. You are responsible for your own privacy policy, cookie notice, and any data subject requests from your clients. Client Octopus does not act as a data processor on your behalf beyond the AI relay described above.</p>
				<p>Client Octopus integrates with WordPress's own <strong>Tools &rarr; Export/Erase Personal Data</strong> tools, so you don't have to track down a client's records by hand when a request comes in. An export or erasure request covers client records (including billing addresses and VAT numbers), client contacts, leads, booked calls, the name and IP address recorded when a proposal was signed, project messages, approval comments, and unsubscribe preferences. Erasure deletes booked calls, project messages, approval comments, and client contacts outright; invoices, payments, and accepted proposals are kept but stripped of personal details (including anonymising the signing IP), since accounting records have to be retained for tax purposes — the confirmation shown at the end of an erasure states exactly what was kept and why.</p>

				<?php $docs_pager('privacy'); ?>
			</section>

			<!-- ─── API ───────────────────────────────────────────────────────── -->

			<section class="docs-section stack" id="api">
				<?php $docs_crumb('api'); ?>
				<h2>REST API</h2>
				<?php $docs_badges('api'); ?>
				<p>Client Octopus exposes a REST API under the base path <code>/wp-json/clientoctopus/v1/</code>. All endpoints return JSON.</p>

				<h3 class="h4">Authentication</h3>
				<p>Admin endpoints require a WordPress nonce passed in the <code>X-WP-Nonce</code> header (the calling user must be logged in to WordPress and have the <code>manage_clientoctopus</code> capability). Client-facing portal routes accept either a short-lived portal token (passed as a query parameter or <code>Authorization: Bearer</code> header) or a portal session cookie.</p>

				<h3 class="h4">Admin endpoints</h3>
				<div class="docs-table">
				<table>
					<thead>
						<tr>
							<th>Method</th>
							<th>Route</th>
							<th>Description</th>
						</tr>
					</thead>
					<tbody>
						<tr><td>GET</td><td><code>/proposals</code></td><td>List proposals</td></tr>
						<tr><td>POST</td><td><code>/proposals/create</code></td><td>Create a proposal</td></tr>
						<tr><td>POST</td><td><code>/proposals/{id}/send</code></td><td>Send proposal to client</td></tr>
						<tr><td>POST</td><td><code>/proposals/{id}/duplicate</code></td><td>Clone a proposal</td></tr>
						<tr><td>GET</td><td><code>/projects</code></td><td>List projects (Agency)</td></tr>
						<tr><td>GET</td><td><code>/projects/{id}</code></td><td>Project details + milestones</td></tr>
						<tr><td>POST</td><td><code>/ai/process</code></td><td>AI text action (improve / shorten / persuasive / generate)</td></tr>
						<tr><td>GET</td><td><code>/analytics/overview</code></td><td>Revenue KPIs and chart data</td></tr>
						<tr><td>GET</td><td><code>/webhooks</code></td><td>List configured webhooks</td></tr>
						<tr><td>POST</td><td><code>/webhooks</code></td><td>Register a webhook</td></tr>
						<tr><td>POST</td><td><code>/webhooks/{id}/test</code></td><td>Send a test ping</td></tr>
						<tr><td>GET</td><td><code>/user/usage</code></td><td>Live usage stats (AI, proposals, storage, team)</td></tr>
						<tr><td>GET</td><td><code>/invoices</code></td><td>List invoices</td></tr>
						<tr><td>POST</td><td><code>/invoices/create</code></td><td>Create an invoice</td></tr>
						<tr><td>POST</td><td><code>/invoices/{id}/send</code></td><td>Send invoice to client</td></tr>
						<tr><td>POST</td><td><code>/invoices/{id}/mark-paid</code></td><td>Mark an invoice as paid manually</td></tr>
						<tr><td>GET</td><td><code>/recurring-profiles</code></td><td>List recurring invoice profiles</td></tr>
						<tr><td>POST</td><td><code>/recurring-profiles/create</code></td><td>Create a recurring invoice profile</td></tr>
						<tr><td>POST</td><td><code>/recurring-profiles/{id}/pause</code></td><td>Pause a recurring profile</td></tr>
						<tr><td>POST</td><td><code>/recurring-profiles/{id}/cancel</code></td><td>Cancel a recurring profile</td></tr>
						<tr><td>GET</td><td><code>/automations</code></td><td>List automation reminder settings</td></tr>
						<tr><td>POST</td><td><code>/automations/{trigger}</code></td><td>Update a reminder trigger's settings</td></tr>
						<tr><td>GET</td><td><code>/leads</code></td><td>List leads</td></tr>
						<tr><td>PATCH</td><td><code>/leads/{id}</code></td><td>Update a lead's stage (new / contacted / proposal_sent / converted / lost / archived), value, currency, dates, source and lost reason</td></tr>
						<tr><td>POST</td><td><code>/leads/{id}/convert</code></td><td>Convert a lead into a client</td></tr>
						<tr><td>GET</td><td><code>/bookings</code></td><td>List bookings (Pro/Agency)</td></tr>
						<tr><td>POST</td><td><code>/bookings/{id}/cancel</code></td><td>Cancel a booking (Pro/Agency)</td></tr>
					</tbody>
				</table>
				</div>

				<h3 class="h4">Client-facing portal endpoints</h3>
				<p>These routes do not require a WordPress login and are used by the client portal frontend.</p>
				<div class="docs-table">
				<table>
					<thead>
						<tr>
							<th>Method</th>
							<th>Route</th>
							<th>Description</th>
						</tr>
					</thead>
					<tbody>
						<tr><td>GET</td><td><code>/client/proposals/{token}</code></td><td>View a proposal</td></tr>
						<tr><td>POST</td><td><code>/client/proposals/{token}/accept</code></td><td>Accept a proposal</td></tr>
						<tr><td>POST</td><td><code>/portal/send-magic-link</code></td><td>Request a magic link</td></tr>
						<tr><td>POST</td><td><code>/portal/verify</code></td><td>Verify token and log in</td></tr>
						<tr><td>GET</td><td><code>/portal/projects/{id}</code></td><td>Client project view</td></tr>
						<tr><td>GET</td><td><code>/invoices/public/{token}</code></td><td>View an invoice</td></tr>
						<tr><td>POST</td><td><code>/invoices/{id}/pay</code></td><td>Create a checkout session for an invoice with the active payment provider (Pro/Agency)</td></tr>
						<tr><td>POST</td><td><code>/leads/submit</code></td><td>Submit the lead capture form</td></tr>
						<tr><td>GET</td><td><code>/bookings/availability</code></td><td>Get available booking slots (Pro/Agency)</td></tr>
						<tr><td>POST</td><td><code>/bookings/create</code></td><td>Book a call (Pro/Agency)</td></tr>
					</tbody>
				</table>
				</div>

				<div class="docs-callout docs-callout--warning">
					<span class="docs-callout__label">Heads up</span>
					<p><strong>API stability.</strong> The REST API is currently internal and subject to change between minor versions. If you build integrations against it, pin your plugin version and test on upgrades. A stable, versioned public API is planned for a future release.</p>
				</div>

				<?php $docs_pager('api'); ?>
			</section>

			<div class="faq-contact docs-contact">
				<p class="faq-contact__title">Still have a question?</p>
				<a class="faq-contact__link" href="mailto:info@clientoctopus.com?subject=Docs%20question">Drop us a message &rarr;</a>
			</div>

		</div><!-- /.docs-content -->

	</div><!-- /.docs-layout -->

</article>

<?php get_footer(); ?>
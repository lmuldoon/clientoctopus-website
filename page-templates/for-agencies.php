<?php

/**
 * Audience page: For agencies
 */

global $meta;

$meta->title = 'Client Octopus for Agencies - Team Client Management in WordPress';
$meta->description = 'For small agencies on WordPress: 10 team seats, projects and milestones, client approvals, messaging, file sharing, team timesheets and Xero sync for one price of $24.99 a month.';
$meta->slug = 'for-agencies';

$faqs = [
	[
		'q' => 'How many people can use the Agency plan?',
		'a' => 'Up to 10: the account owner plus 9 invited team members, all for one price of $24.99 a month or $229 a year.',
	],
	[
		'q' => 'Can clients approve work?',
		'a' => 'Yes. Create an approval request against any project for designs, content or deliverables. The client approves or rejects it in their portal, with a comment.',
	],
	[
		'q' => 'Does it connect to Xero?',
		'a' => 'Yes, on the Agency plan. Invoices are sent to Xero as drafts for you to approve, and tax codes are checked against your Xero organisation first.',
	],
	[
		'q' => 'How much file storage is included?',
		'a' => 'Each Agency account has 1 GB of storage in total across all projects. Clients download shared files from their portal.',
	],
	[
		'q' => 'Can we try it before buying Agency?',
		'a' => 'Yes. The free plan has no time limit, so your team can try proposals, invoices and e-signatures first, then upgrade when you need the team and project features.',
	],
];

get_header();

?>

<article>

	<!-- ═══════════════════════════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="hero section--gradient">
		<div class="container">
			<div class="hero__inner">

				<h1 class="text-white">Client management for small agencies, inside WordPress</h1>

				<p class="hero__lede text-white">Proposals, projects, approvals, invoices and payments for up to 10 people, on the WordPress site your agency already runs. One price for the whole team, not a fee per seat.</p>

				<div class="hero__actions">
					<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
					<a class="button button--ghost button--white" href="/pricing">See pricing</a>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     TEAM
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Your team</p>
			<h2 class="section-heading">One workspace for the whole team</h2>
			<p class="section-lede">The Agency plan includes up to 10 users: the account owner plus 9 invited team members. Everyone works from the same clients, proposals, projects and invoices.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">10 team seats</span>
					<p>Invite up to 9 team members alongside the account owner, for $24.99 a month or $229 a year in total.</p>
					<div><span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Team timesheets</span>
					<p>See who logged each time entry and filter by person, then bill the hours onto invoices without billing anything twice.</p>
					<div><span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Xero sync</span>
					<p>Send invoices to <a href="/xero-integration">Xero</a> as drafts for approval, with tax codes checked against your Xero organisation.</p>
					<div><span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     PROJECTS
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Delivery</p>
			<h2 class="section-heading">From signed proposal to finished project</h2>
			<p class="section-lede">When a client accepts a <a href="/wordpress-proposals">proposal</a>, a project is created automatically, with a milestone for each line item. Clients follow progress in their <a href="/wordpress-client-portal">portal</a>.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Projects and milestones</span>
					<p>Each milestone has a due date and a status: Pending, In Progress, Submitted or Completed. Reorder them by dragging.</p>
					<div><span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Client approvals</span>
					<p>Ask the client to approve designs, content or deliverables. They approve or reject in the portal, with a comment.</p>
					<div><span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Messages and files</span>
					<p>Message clients inside the portal and share files they can download, with 1 GB of storage across all projects.</p>
					<div><span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     BILLING
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Billing</p>
			<h2 class="section-heading">Retainers and payments, handled</h2>
			<p class="section-lede">Bill retainers with <a href="/wordpress-recurring-invoices">recurring invoices</a>, take deposits when proposals are signed and auto-charge saved cards through <a href="/wordpress-stripe-paypal-payments">Stripe or PayPal</a>. Clients pay into your own account, and Client Octopus takes no cut.</p>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     FAQ
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section bg-stone">
		<div class="container animated-up">
			<div class="faq-layout">

				<div class="faq-intro">
					<h2 class="section-heading">Common questions</h2>
					<p class="faq-intro__lede">Client Octopus for agencies.</p>

					<div class="faq-contact">
						<p class="faq-contact__title">Still have a question?</p>
						<a class="faq-contact__link" href="mailto:info@clientoctopus.com?subject=Website%20Inquiry">Drop us a message &rarr;</a>
					</div>
				</div>

				<div class="accordions-wrapper">
					<?php foreach ($faqs as $faq) : ?>
						<div class="accordion">
							<div class="js-accordion-trigger">
								<h3><?php echo $faq['q']; ?></h3>
							</div>
							<div class="accordion-content">
								<p><?php echo $faq['a']; ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

			</div>
		</div>
	</section>


	<?php get_template_part( 'related-links' ); ?>


	<!-- ─── CTA ─────────────────────────────────────────────────────── -->

	<section class="section section--cta-strip section--gradient">
		<div class="container animated-up">
			<h2>Bring your agency’s client work together</h2>
			<p>Start free, then move to Agency when your team is ready.</p>
			<div class="cta-strip__actions">
				<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				<a class="button button--ghost button--white" href="/pricing">Compare the plans</a>
			</div>
		</div>
	</section>

	<?php
	$faq_schema = [
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array_map(function ($faq) {
			return [
				'@type'          => 'Question',
				'name'           => $faq['q'],
				'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
			];
		}, $faqs),
	];
	?>
	<script type="application/ld+json"><?php echo json_encode($faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>

</article>

<?php get_footer(); ?>

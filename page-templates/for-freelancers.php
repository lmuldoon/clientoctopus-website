<?php

/**
 * Audience page: For freelancers
 */

global $meta;

$meta->title = 'Client Octopus for Freelancers - Free Proposals & Invoices in WordPress';
$meta->description = 'For freelancers with a WordPress site: free unlimited proposals, invoices, recurring billing and e-signatures. Add Stripe or PayPal payments, call booking and a client portal from $9.99 a month.';
$meta->slug = 'for-freelancers';

$faqs = [
	[
		'q' => 'Is Client Octopus really free for freelancers?',
		'a' => 'Yes. The free plan has no time limit and includes unlimited proposals, invoices, recurring invoices, e-signatures and lead capture. You only pay if you want Pro or Agency features.',
	],
	[
		'q' => 'What do I get with Pro?',
		'a' => 'Pro adds Stripe or PayPal payments, deposits, auto-charge, a client portal, call booking with calendar sync, analytics, time tracking and 100 AI requests a month, for $9.99 a month or $89 a year.',
	],
	[
		'q' => 'How do clients pay on the free plan?',
		'a' => 'Add your payment details, such as bank transfer instructions, to the invoice. The client pays you directly and you mark the invoice paid in one click.',
	],
	[
		'q' => 'Do I need a WordPress website?',
		'a' => 'Yes. Client Octopus is a WordPress plugin, so it runs on your own WordPress site and your client data stays in your own database.',
	],
	[
		'q' => 'Can I track time and bill for it?',
		'a' => 'On Pro and Agency, yes. Track time against a client, then add the unbilled hours to a draft invoice as quantity and rate lines.',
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

				<h1 class="text-white">Proposals and invoices for freelancers, free in WordPress</h1>

				<p class="hero__lede text-white">Send proposals, get them signed and invoice the work from the WordPress site you already have. The free plan has no time limit and no cap on how many you send.</p>

				<div class="hero__actions">
					<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
					<a class="button button--ghost button--white" href="/pricing">See pricing</a>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     FREE PLAN
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Free forever</p>
			<h2 class="section-heading">Everything you need to get paid, for free</h2>
			<p class="section-lede">Most freelancers don’t need another monthly subscription to send a proposal and an invoice. The free plan covers the whole job, from first enquiry to paid invoice.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Proposals and e-signatures</span>
					<p>Unlimited <a href="/wordpress-proposals">proposals</a> with package pricing, signed online by your client.</p>
					<div><span class="badge badge--plan badge--free">Free</span> <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Invoices and reminders</span>
					<p><a href="/wordpress-invoicing">Invoices</a> with VAT per line, quantity and rate, overdue reminders and an accounting export.</p>
					<div><span class="badge badge--plan badge--free">Free</span> <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Retainers and payment plans</span>
					<p><a href="/wordpress-recurring-invoices">Recurring invoices</a> for ongoing work, and fixed instalments for bigger projects.</p>
					<div><span class="badge badge--plan badge--free">Free</span> <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     PRO
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">When you’re ready</p>
			<h2 class="section-heading">Upgrade to Pro when it pays for itself</h2>
			<p class="section-lede">Pro is $9.99 a month, or $89 a year. It adds the things that save time once work is steady.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Online payments</span>
					<p>A Pay Now button on every invoice, and deposits on proposals, through <a href="/wordpress-stripe-paypal-payments">Stripe or PayPal</a>.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Call booking</span>
					<p>Let leads <a href="/wordpress-client-booking">book a call</a> from your site, synced with your calendar.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Time tracking</span>
					<p>Track hours against a client and bill them onto an invoice in a few clicks.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     FAQ
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section">
		<div class="container animated-up">
			<div class="faq-layout">

				<div class="faq-intro">
					<h2 class="section-heading">Common questions</h2>
					<p class="faq-intro__lede">Client Octopus for freelancers.</p>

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
			<h2>Send your first proposal today</h2>
			<p>Free forever for proposals and invoices. Upgrade only when you need payments or booking.</p>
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

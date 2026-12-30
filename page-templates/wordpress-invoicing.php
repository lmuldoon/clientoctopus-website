<?php

/**
 * Feature page: WordPress Invoicing Plugin
 */

global $meta;

$meta->title = 'WordPress Invoicing Plugin - Client Octopus';
$meta->description = 'Send invoices from WordPress on the free plan: recurring invoices, VAT per line, quantity and rate, reminders, Stripe or PayPal payments, an accounting export and Xero sync.';
$meta->slug = 'wordpress-invoicing';

$faqs = [
	[
		'q' => 'Can I send invoices on the free plan?',
		'a' => 'Yes. Standalone invoices, recurring invoices, VAT per line, overdue reminders and the accounting export are all included on the Free plan, with no limit on how many you send. Clients pay you directly, by bank transfer for example, and you mark the invoice paid.',
	],
	[
		'q' => 'How do clients pay online?',
		'a' => 'On Pro and Agency, each invoice gets a Pay Now button that takes payment through your own Stripe or PayPal account. Once the payment is confirmed, the invoice is marked paid automatically and the client can download a receipt.',
	],
	[
		'q' => 'Do I need an invoice to come from a proposal?',
		'a' => 'No. Standalone invoices are a separate workflow, so you can bill any client directly. Invoices can also be raised from an accepted proposal, keeping that proposal\'s line items and quantities.',
	],
	[
		'q' => 'Can I use different VAT rates on one invoice?',
		'a' => 'Yes. Tick Set VAT per line in the invoice editor and each line gets its own rate. The client\'s invoice shows a VAT column and lists the VAT for each rate separately, so standard-rated and zero-rated work can sit on the same invoice.',
	],
	[
		'q' => 'Does it work with my accounting software?',
		'a' => 'Every plan can export invoices as a file your accounting system can import, with a row per invoice line and the tax and account codes each line needs. On the Agency plan you can also connect Xero and send invoices to it directly as drafts for you to approve.',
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

				<h1 class="text-white">WordPress invoicing, without another subscription</h1>

				<p class="hero__lede text-white">Create, send and track invoices from the WordPress site you already run. Recurring billing, VAT per line, automatic reminders and an accounting export are all included on the free plan.</p>

				<div class="hero__actions">
					<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
					<a class="button button--ghost button--white" href="/pricing">See pricing</a>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     CREATE AND SEND
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Invoices</p>
			<h2 class="section-heading">Professional invoices that get paid</h2>
			<p class="section-lede">Pick a client, add your line items and send. Each invoice is numbered automatically, emailed to your client as a secure link and tracked from draft to paid. On the Free plan, clients pay you directly and you mark the invoice paid in one click. On Pro and Agency, a Pay Now button takes payment through your own Stripe or PayPal account.</p>
		</div>
	</section>

	<section class="section section--feature pt-0">
		<div class="container">
			<div class="feature__container">
				<div class="feature__content stack animated-up">
					<h3>From sent to paid, without the chasing</h3>
					<p>Bill a line as a single amount, or as a quantity and a rate for hourly, day-rate and per-unit work. Add a discount and VAT, or tick Set VAT per line to mix standard-rated and zero-rated items on one invoice. Your VAT registration number and your client's billing details are filled in for you. Not sure what to include? See our <a href="/templates/freelance-invoice">freelance invoice template</a>.</p>
					<p>When a payment is confirmed, the invoice is marked paid and your client gets a receipt. Unpaid invoices turn Overdue on their own, and an automatic reminder can follow up after however many days you choose.</p>
				</div>
				<div class="feature__image animated-up">
					<a class="feature__zoom js-screenshot-zoom" href="/static/images/screenshots/client-invoice-paid.jpg" data-type="image" aria-label="View full-size screenshot: Client Octopus invoice marked as paid">
						<img src="/static/images/screenshots/client-invoice-paid.jpg" srcset="/static/images/screenshots/client-invoice-paid-800.jpg 800w, /static/images/screenshots/client-invoice-paid.jpg 1477w" sizes="(max-width: 768px) 100vw, 800px" alt="Client Octopus invoice marked as paid, as the client sees it" width="1477" height="2416" fetchpriority="high" />
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     RECURRING, PLANS, TIME
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Billing on a schedule</p>
			<h2 class="section-heading">Retainers, instalments and tracked time</h2>
			<p class="section-lede">Not every job is a single invoice. Client Octopus handles the ways freelancers and agencies actually bill.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Recurring invoices</span>
					<p>Bill a client weekly, monthly, quarterly or yearly and a fresh invoice is generated and sent on schedule. On Pro and Agency, turn on Auto-charge to take payment from the client's saved card each cycle. <a href="/wordpress-recurring-invoices">More on recurring invoices</a>.</p>
					<div><span class="badge badge--plan badge--free">Free</span> <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Payment plans</span>
					<p>Split a proposal into a fixed number of equal instalments. Each instalment is invoiced and emailed as it comes due, VAT included, and billing stops on its own once the plan is paid.</p>
					<div><span class="badge badge--plan badge--free">Free</span> <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Billing tracked time</span>
					<p><a href="/wordpress-time-tracking">Track time</a> against a client, then add the unbilled hours to a draft invoice as quantity and rate lines. Hours are never billed twice, and cancelling the invoice hands them back as unbilled.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     ACCOUNTING
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Accounting</p>
			<h2 class="section-heading">Get invoices into your books without retyping them</h2>
			<p class="section-lede">Every plan can export invoices as a file your accounting system can import, with a row for every invoice line and the tax code and account code each line needs. Map your VAT rates to your accounting codes once, and an invoice using a rate you have not mapped is left out rather than exported with a guess. Selling to businesses in Germany, France or, from 2029, the UK? Read our guide to <a href="/e-invoicing-for-freelancers">e-invoicing for freelancers</a>.</p>
			<p class="section-lede">On the Agency plan, connect Xero and send invoices straight to it as drafts for you to approve. <a href="/xero-integration">See how the Xero integration works</a>.</p>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     PLANS
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Plans</p>
			<h2 class="section-heading">What each plan includes</h2>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="badge badge--plan badge--free">Free</span>
					<ul class="card-list">
						<li>Unlimited standalone and recurring invoices</li>
						<li>VAT per line, discounts, quantity and rate</li>
						<li>Overdue reminders and accounting export</li>
					</ul>
				</div>

				<div class="card card--before stack">
					<span class="badge badge--plan badge--pro">Pro</span>
					<ul class="card-list">
						<li>Pay Now through <a href="/wordpress-stripe-paypal-payments">Stripe or PayPal</a></li>
						<li>Auto-charge for recurring invoices</li>
						<li>Bill tracked time onto invoices</li>
					</ul>
				</div>

				<div class="card card--after stack">
					<span class="badge badge--plan badge--agency">Agency</span>
					<ul class="card-list">
						<li>Everything in Pro</li>
						<li>Send invoices to Xero</li>
						<li>Tax codes checked against your Xero organisation</li>
					</ul>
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
					<p class="faq-intro__lede">How invoicing works in Client Octopus.</p>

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
			<h2>Send your next invoice from WordPress</h2>
			<p>Invoicing is free on every plan. Add online payments with Pro, or Xero with Agency, whenever you need them.</p>
			<div class="cta-strip__actions">
				<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				<a class="button button--ghost button--white" href="/docs#invoices">Read the invoicing docs</a>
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

<?php

/**
 * Feature page: WordPress Recurring Invoices
 */

global $meta;

$meta->title = 'WordPress Recurring Invoices Plugin - Client Octopus';
$meta->description = 'Bill retainers from WordPress: recurring invoices weekly, monthly, quarterly or yearly, payment plans in fixed instalments, and auto-charge to a saved card on Pro. Free plan included.';
$meta->slug = 'wordpress-recurring-invoices';

$faqs = [
	[
		'q' => 'Are recurring invoices free?',
		'a' => 'Yes. Recurring profiles and payment plans are on every plan, including Free, with no limit on how many invoices they send. Auto-charge, which takes payment from a saved card each cycle, needs Pro or Agency.',
	],
	[
		'q' => 'How does auto-charge get the client’s card?',
		'a' => 'The first invoice on the profile is paid by the client through your Stripe or PayPal account. That payment saves their payment method securely with the provider, and each later invoice is charged to it automatically. Client Octopus never stores card details itself.',
	],
	[
		'q' => 'What happens if an automatic charge fails?',
		'a' => 'The client is told and the charge is retried automatically. After repeated failures the profile pauses itself so you can contact the client, and it resumes on its own the next time a charge succeeds.',
	],
	[
		'q' => 'What is the difference between recurring billing and a payment plan?',
		'a' => 'Recurring billing carries on until the end condition you set, which suits retainers and maintenance plans. A payment plan splits a fixed total into a set number of equal instalments and stops once the total has been paid.',
	],
	[
		'q' => 'Can a recurring invoice end on a date?',
		'a' => 'Yes. A profile can end on a chosen date, after a set number of invoices, or never. You can also pause or cancel it at any time.',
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

				<h1 class="text-white">Recurring invoices that send themselves</h1>

				<p class="hero__lede text-white">Set up a retainer once and Client Octopus creates and emails each invoice on schedule, from your own WordPress site. Recurring invoices and payment plans are on every plan, including Free.</p>

				<div class="hero__actions">
					<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
					<a class="button button--ghost button--white" href="/pricing">See pricing</a>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     SCHEDULES
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Recurring billing</p>
			<h2 class="section-heading">Set the schedule once, then stop thinking about it</h2>
			<p class="section-lede">Choose a client and a cadence (weekly, monthly, quarterly or yearly), a start date and when it should end: on a date, after a number of invoices, or never. A fresh invoice is generated and sent on that schedule, with its own payment terms and payment instructions.</p>
		</div>
	</section>

	<section class="section section--feature pt-0">
		<div class="container">
			<div class="feature__container">
				<div class="feature__content stack animated-up">
					<h3>Every invoice in the client’s portal</h3>
					<p>Each generated invoice is a normal Client Octopus invoice, so it gets a secure link, turns Overdue on its own once the due date passes and can trigger an automatic reminder. On Pro and Agency, clients also find every invoice and payment in their <a href="/wordpress-client-portal">client portal</a>.</p>
					<p>Pause, resume or cancel a profile at any time from Client Octopus &rarr; Recurring Invoices, for example while a client takes a month off.</p>
				</div>
				<div class="feature__image animated-up">
					<a class="feature__zoom js-screenshot-zoom" href="/static/images/screenshots/client-portal-invoices.jpg" data-type="image" aria-label="View full-size screenshot: Client Octopus client portal listing a client’s invoices">
						<img src="/static/images/screenshots/client-portal-invoices.jpg" srcset="/static/images/screenshots/client-portal-invoices-800.jpg 800w, /static/images/screenshots/client-portal-invoices.jpg 1920w" sizes="(max-width: 768px) 100vw, 800px" alt="Client Octopus client portal listing a client’s invoices" width="1920" height="984" fetchpriority="high" />
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     WAYS TO BILL
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Three ways to bill on a schedule</p>
			<h2 class="section-heading">Retainers, instalments and auto-charge</h2>
			<p class="section-lede">Recurring billing can start from a profile you set up yourself, or from a proposal the moment your client accepts it.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Recurring profiles</span>
					<p>Bill an ongoing retainer or subscription. A <a href="/wordpress-proposals">proposal</a> set to Recurring billing creates the profile automatically when the client accepts, and you can edit it afterwards like any other.</p>
					<div><span class="badge badge--plan badge--free">Free</span> <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Payment plans</span>
					<p>Split a project into a fixed number of equal instalments, for example 3 monthly payments. The client sees the full schedule before accepting, and billing stops on its own once the plan is paid.</p>
					<div><span class="badge badge--plan badge--free">Free</span> <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Auto-charge</span>
					<p>Charge the client’s saved card through Stripe or PayPal each cycle instead of sending a Pay Now link. Failed charges are retried, and after repeated failures the profile pauses so you can follow up.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     AUTO-CHARGE
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Auto-charge</p>
			<h2 class="section-heading">Get paid on the day the invoice goes out</h2>
			<p class="section-lede">The first invoice on a profile is always paid by the client, through <a href="/wordpress-stripe-paypal-payments">Stripe or PayPal</a>. That payment securely saves their card, and every later cycle is charged to it automatically, with a receipt each time.</p>
			<p class="section-lede">If the payment setup stops working, for example after you switch providers, affected profiles fall back to sending a Pay Now link rather than failing silently.</p>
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
						<li>Recurring profiles: weekly, monthly, quarterly or yearly</li>
						<li>Payment plans with fixed instalments</li>
						<li>Pause, resume or cancel at any time</li>
					</ul>
				</div>

				<div class="card card--before stack">
					<span class="badge badge--plan badge--pro">Pro</span>
					<ul class="card-list">
						<li>Auto-charge to a saved Stripe or PayPal payment method</li>
						<li>Automatic retries when a charge fails</li>
						<li>Invoices and payments in the client portal</li>
					</ul>
				</div>

				<div class="card card--after stack">
					<span class="badge badge--plan badge--agency">Agency</span>
					<ul class="card-list">
						<li>Everything in Pro</li>
						<li>Xero sync for your invoices</li>
						<li>Team seats to share the billing</li>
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
					<p class="faq-intro__lede">How recurring invoices work in Client Octopus.</p>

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
			<h2>Put your retainers on autopilot</h2>
			<p>Recurring invoices are free on every plan. Add auto-charge with Pro whenever you want payments to arrive by themselves.</p>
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

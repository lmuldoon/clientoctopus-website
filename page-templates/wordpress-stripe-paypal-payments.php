<?php

/**
 * Feature page: WordPress Stripe & PayPal Payments
 */

global $meta;

$meta->title = 'Stripe & PayPal Payments for WordPress - Client Octopus';
$meta->description = 'Take Stripe or PayPal payments on proposals and invoices from WordPress: deposits, a Pay Now button, auto-charge, refunds and 21 currencies. No commission on top of provider fees.';
$meta->slug = 'wordpress-stripe-paypal-payments';

$faqs = [
	[
		'q' => 'Does Client Octopus take a percentage of payments?',
		'a' => 'No. Clients pay through your own Stripe or PayPal account and the money goes straight to you. You pay only your provider’s usual processing fees, and Client Octopus adds nothing on top.',
	],
	[
		'q' => 'Which plan do I need to take online payments?',
		'a' => 'Pro or Agency. On the Free plan, clients pay you directly, by bank transfer for example, and you mark the invoice paid.',
	],
	[
		'q' => 'Can I take a deposit when a client signs?',
		'a' => 'Yes. Set a deposit of 1–100% on the proposal. The client pays it straight after accepting and signing, and you can request the balance when the project is complete.',
	],
	[
		'q' => 'Which currencies can I use?',
		'a' => '21, including GBP, USD, EUR, CAD, AUD, JPY, CHF, NZD, INR and AED. Stripe takes all 21. PayPal doesn’t take INR, ZAR, KRW or AED, so with PayPal those invoices don’t show a Pay Now button.',
	],
	[
		'q' => 'How do refunds work?',
		'a' => 'Refund the payment in your Stripe Dashboard or PayPal account. Client Octopus picks up the refund automatically, takes it off your revenue in Analytics, records it on the invoice and emails your client.',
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

				<h1 class="text-white">Take Stripe and PayPal payments from WordPress</h1>

				<p class="hero__lede text-white">Add a Pay Now button to every invoice, take a deposit the moment a proposal is signed, and auto-charge retainers. Clients pay through your own Stripe or PayPal account, and Client Octopus takes no cut.</p>

				<div class="hero__actions">
					<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
					<a class="button button--ghost button--white" href="/pricing">See pricing</a>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     PAY NOW
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Payments</p>
			<h2 class="section-heading">One button, paid straight to your account</h2>
			<p class="section-lede">Connect Stripe or PayPal once in Settings. From then on, each invoice and proposal shows one Pay Now button that goes to your chosen provider. When the payment is confirmed, the invoice or proposal is marked paid and the client gets a receipt, with no manual updating.</p>
		</div>
	</section>

	<section class="section section--feature pt-0">
		<div class="container">
			<div class="feature__container">
				<div class="feature__content stack animated-up">
					<h3>Paid, confirmed and recorded</h3>
					<p>Your payment provider handles the card details and the PCI compliance, so card numbers never touch your WordPress site. Client Octopus records the payment against the right invoice and client, and it shows in your Analytics revenue.</p>
					<p>If a client pays something twice, for example from two browser tabs, you’re emailed so you can refund the second payment.</p>
				</div>
				<div class="feature__image animated-up">
					<a class="feature__zoom js-screenshot-zoom" href="/static/images/screenshots/client-payment-confirmed.jpg" data-type="image" aria-label="View full-size screenshot: Client Octopus payment confirmation, as the client sees it">
						<img src="/static/images/screenshots/client-payment-confirmed.jpg" srcset="/static/images/screenshots/client-payment-confirmed-800.jpg 800w, /static/images/screenshots/client-payment-confirmed.jpg 1920w" sizes="(max-width: 768px) 100vw, 800px" alt="Client Octopus payment confirmation, as the client sees it" width="1920" height="2150" fetchpriority="high" />
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     WAYS TO GET PAID
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Ways to get paid</p>
			<h2 class="section-heading">Deposits, invoices and retainers</h2>
			<p class="section-lede">Payments work across the whole client journey, from the signed proposal to the last invoice.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Deposits on proposals</span>
					<p>Set a deposit of 1&ndash;100% on a <a href="/wordpress-proposals">proposal</a>. The client pays it when they accept and sign, and you can request the balance when the project is complete.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Pay Now on invoices</span>
					<p>Every <a href="/wordpress-invoicing">invoice</a> gets a Pay Now button on its client page. It’s marked paid automatically once the provider confirms the payment.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Auto-charge retainers</span>
					<p><a href="/wordpress-recurring-invoices">Recurring invoices</a> and payment plans can charge the client’s saved card each cycle, with automatic retries if a charge fails.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     REFUNDS AND CURRENCIES
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Refunds and currencies</p>
			<h2 class="section-heading">Refunds and currencies handled for you</h2>
			<p class="section-lede">Issue a refund in your Stripe Dashboard or PayPal account and Client Octopus takes it off your revenue in Analytics, records it on the invoice and emails the client.</p>
			<p class="section-lede">Client Octopus works in 21 currencies, including GBP, USD, EUR, CAD and AUD. Stripe takes all 21. PayPal doesn’t take INR, ZAR, KRW or AED, so invoices in those currencies don’t show a Pay Now button and the currency picker warns you.</p>
		</div>
	</section>

	<section class="section section--feature pt-0">
		<div class="container">
			<div class="feature__container">
				<div class="feature__content stack animated-up">
					<h3>Know the moment you’re paid</h3>
					<p>You get an email as soon as a payment lands, and another if a payment fails, so you can follow up before an invoice goes overdue. Your client is told too.</p>
				</div>
				<div class="feature__image animated-up">
					<a class="feature__zoom js-screenshot-zoom" href="/static/images/screenshots/admin-payment-notification.jpg" data-type="image" aria-label="View full-size screenshot: Client Octopus payment notification email">
						<img src="/static/images/screenshots/admin-payment-notification.jpg" srcset="/static/images/screenshots/admin-payment-notification-800.jpg 800w, /static/images/screenshots/admin-payment-notification.jpg 1264w" sizes="(max-width: 768px) 100vw, 800px" alt="Client Octopus payment notification email" width="1264" height="1058" loading="lazy" />
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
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
						<li>Invoices and proposals with your payment instructions</li>
						<li>Mark invoices paid in one click</li>
						<li>No online card payments</li>
					</ul>
				</div>

				<div class="card card--before stack">
					<span class="badge badge--plan badge--pro">Pro</span>
					<ul class="card-list">
						<li>Stripe or PayPal Pay Now button</li>
						<li>Deposits on proposals and balance on completion</li>
						<li>Auto-charge, refunds and payment emails</li>
					</ul>
				</div>

				<div class="card card--after stack">
					<span class="badge badge--plan badge--agency">Agency</span>
					<ul class="card-list">
						<li>Everything in Pro</li>
						<li>Xero sync for your invoices</li>
						<li>Team seats to share the work</li>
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
					<p class="faq-intro__lede">How online payments work in Client Octopus.</p>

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
			<h2>Get paid without leaving WordPress</h2>
			<p>Start free, then turn on Stripe or PayPal payments with Pro.</p>
			<div class="cta-strip__actions">
				<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				<a class="button button--ghost button--white" href="/docs#payments">Read the payments docs</a>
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

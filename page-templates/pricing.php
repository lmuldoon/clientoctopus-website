<?php

/**
 * Pricing — the same tiers as the home page's #pricing section, with their own URL.
 */

global $meta;

$meta->title = 'Pricing - Client Octopus';
$meta->description = 'Client Octopus is free forever for proposals, invoices and e-signatures. Pro adds payments, booking and a client portal from $9.99/month; Agency adds a team, projects and Xero.';
$meta->slug = 'pricing';

$faqs = [
	[
		'q' => 'Is the free plan really free forever?',
		'a' => 'Yes. The free plan installs from WordPress.org and has no time limit. It includes unlimited proposals, standalone and recurring invoices, e-signatures, lead capture and your own fonts and colours, with no monthly cap on what you send.',
	],
	[
		'q' => 'What is the difference between Pro and Agency?',
		'a' => 'Pro is for one person taking payments: the client portal, call booking with calendar sync, Stripe or PayPal payments, auto-charge for recurring invoices, analytics, time tracking and 100 AI requests a month. Agency adds 10 team seats, team timesheets, projects and milestones, approvals, client messaging, file uploads, Xero sync and 500 AI requests a month.',
	],
	[
		'q' => 'Does Client Octopus take a cut of my payments?',
		'a' => 'No. Clients pay through your own Stripe or PayPal account, so the money goes straight to you. You pay only Stripe’s or PayPal’s usual processing fees, and Client Octopus adds nothing on top.',
	],
	[
		'q' => 'Can I pay yearly?',
		'a' => 'Yes. Pro is $89 a year instead of $9.99 a month, and Agency is $229 a year instead of $24.99 a month, a saving of up to 26%. Use the Monthly and Annually switch above to compare.',
	],
	[
		'q' => 'Do I lose anything when I upgrade?',
		'a' => 'No. Everything lives in your own WordPress database, so moving from Free to Pro or Agency keeps every proposal, client and invoice exactly as it was. The new features simply switch on.',
	],
];

get_header();

?>

<article>

	<section class="hero section--gradient">
		<div class="container">
			<div class="hero__inner">

				<h1 class="text-white">Client Octopus pricing</h1>

				<p class="hero__lede text-white">Proposals, invoices and e-signatures are free forever. Upgrade to <a class="text-white" href="/wordpress-stripe-paypal-payments">take payments</a>, <a class="text-white" href="/wordpress-client-booking">book calls</a> and give clients a <a class="text-white" href="/wordpress-client-portal">portal</a>, or bring in your team.</p>

			</div>
		</div>
	</section>


	<?php get_template_part( 'pricing' ); ?>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     FAQ
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section">
		<div class="container animated-up">
			<div class="faq-layout">

				<div class="faq-intro">
					<h2 class="section-heading">Pricing questions</h2>
					<p class="faq-intro__lede">What each plan includes, and how billing works.</p>

					<div class="faq-contact">
						<p class="faq-contact__title">Still have a question?</p>
						<a class="faq-contact__link" href="mailto:info@clientoctopus.com?subject=Pricing%20question">Drop us a message &rarr;</a>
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
			<h2>Start free.<br>Upgrade when you're ready.</h2>
			<div class="cta-strip__actions">
				<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				<a class="button button--ghost button--white" href="/alternatives">Compare with other tools</a>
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

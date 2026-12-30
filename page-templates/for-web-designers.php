<?php

/**
 * Audience page: For web designers
 */

global $meta;

$meta->title = 'Client Octopus for Web Designers - Proposals, Payments & Client Portal in WordPress';
$meta->description = 'For web designers who build in WordPress: a free Web Design proposal template, package pricing, e-signatures, deposits on signing, care-plan billing and a client portal, all on your own site.';
$meta->slug = 'for-web-designers';

$faqs = [
	[
		'q' => 'Is there a proposal template for web design projects?',
		'a' => 'Yes. The Web Design template is built in on every plan, including Free. It covers discovery, wireframes and UX, visual design, responsive development, CMS setup and training, and 30 days of post-launch support, ready for you to edit.',
	],
	[
		'q' => 'Can I bill hosting and maintenance plans?',
		'a' => 'Yes. Recurring invoices are on every plan and can run monthly, quarterly or yearly. On Pro and Agency, auto-charge takes payment from the client’s saved card each cycle.',
	],
	[
		'q' => 'Can I take a deposit before I start?',
		'a' => 'On Pro and Agency, yes. Set a deposit of 1–100% on the proposal and the client pays it through Stripe or PayPal as soon as they sign.',
	],
	[
		'q' => 'Do my clients need a WordPress login?',
		'a' => 'No. Clients open proposals and invoices from a secure link. On Pro and Agency, the client portal uses its own sign-in link, separate from WordPress user accounts.',
	],
	[
		'q' => 'Can clients approve designs?',
		'a' => 'On the Agency plan, yes. Create an approval request on the project and the client approves or rejects it in their portal, with a comment.',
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

				<h1 class="text-white">Run your web design business from WordPress</h1>

				<p class="hero__lede text-white">You already build your clients’ sites in WordPress. Win the project, take the deposit, bill the care plan and give each client one place to find everything, without another monthly SaaS subscription.</p>

				<div class="hero__actions">
					<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
					<a class="button button--ghost button--white" href="/pricing">See pricing</a>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     WIN THE PROJECT
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Win the project</p>
			<h2 class="section-heading">Proposals that close website projects</h2>
			<p class="section-lede">Start from the built-in Web Design template, which covers discovery, wireframes, visual design, responsive build, CMS training and post-launch support. Change what you need and send it as a secure link.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">A ready-made Web Design template</span>
					<p>Scope, deliverables, pricing and next steps already laid out, on every plan. <a href="/templates/web-design-proposal">See the template</a>.</p>
					<div><span class="badge badge--plan badge--free">Free</span> <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Packages the client can choose</span>
					<p>Offer Starter, Standard and Premium builds, plus add-ons such as copywriting or SEO setup. The total updates live as the client picks.</p>
					<div><span class="badge badge--plan badge--free">Free</span> <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Signed with a deposit</span>
					<p>The client <a href="/wordpress-e-signature-proposals">signs online</a> and pays a deposit of 1&ndash;100% straight away, through <a href="/wordpress-stripe-paypal-payments">Stripe or PayPal</a>.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     AFTER LAUNCH
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">After launch</p>
			<h2 class="section-heading">Care plans and clients, looked after</h2>
			<p class="section-lede">For many web designers, the steadiest income comes after launch, from hosting and maintenance. Client Octopus bills it on schedule so you don’t have to remember.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Care plans that bill themselves</span>
					<p>Set up monthly or yearly <a href="/wordpress-recurring-invoices">recurring invoices</a> for hosting and maintenance. On Pro and Agency, auto-charge the client’s saved card.</p>
					<div><span class="badge badge--plan badge--free">Free</span> <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">A portal for every client</span>
					<p>Proposals, invoices and payments in one <a href="/wordpress-client-portal">branded client portal</a> on your own site.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Design approvals</span>
					<p>Send designs and content for sign-off. The client approves or rejects in the portal, with a comment, so feedback isn’t lost in email.</p>
					<div><span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     ON YOUR SITE
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">On your own site</p>
			<h2 class="section-heading">Your brand, your website, your data</h2>
			<p class="section-lede">Client Octopus is a WordPress plugin, so proposals, invoices and the client portal sit on your own domain, in your own fonts and colours. Client records stay in your WordPress database rather than on someone else’s platform.</p>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     PLANS
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Plans</p>
			<h2 class="section-heading">Which plan fits</h2>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="badge badge--plan badge--free">Free</span>
					<ul class="card-list">
						<li>Web Design proposal template</li>
						<li>Package pricing and e-signatures</li>
						<li>Recurring invoices for care plans</li>
					</ul>
				</div>

				<div class="card card--before stack">
					<span class="badge badge--plan badge--pro">Pro</span>
					<ul class="card-list">
						<li>Deposits through Stripe or PayPal</li>
						<li>Client portal and call booking</li>
						<li>Auto-charge care plans</li>
					</ul>
				</div>

				<div class="card card--after stack">
					<span class="badge badge--plan badge--agency">Agency</span>
					<ul class="card-list">
						<li>Everything in Pro</li>
						<li>Projects, milestones and design approvals</li>
						<li>10 team seats and Xero sync</li>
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
					<p class="faq-intro__lede">Client Octopus for web designers.</p>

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
			<h2>Win your next website project</h2>
			<p>Start free with the Web Design template, then add deposits and a client portal with Pro.</p>
			<div class="cta-strip__actions">
				<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				<a class="button button--ghost button--white" href="/templates/web-design-proposal">See the Web Design template</a>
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

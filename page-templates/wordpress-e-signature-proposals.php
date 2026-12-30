<?php

/**
 * Feature page: WordPress E-Signature Proposals
 */

global $meta;

$meta->title = 'WordPress E-Signature Plugin for Proposals - Client Octopus';
$meta->description = 'Clients sign proposals online from your WordPress site. Each signature records the name, time and device, with a fingerprint of the proposal as signed. Free on every plan.';
$meta->slug = 'wordpress-e-signature-proposals';

$faqs = [
	[
		'q' => 'Are e-signatures included on the free plan?',
		'a' => 'Yes. Every plan, including Free, can send unlimited proposals for clients to accept and sign online.',
	],
	[
		'q' => 'What is recorded when a client signs?',
		'a' => 'The full legal name they typed, the time they signed and the device they signed from. A fingerprint of the proposal as it stood at signing is stored too, so the record shows if anything changed afterwards.',
	],
	[
		'q' => 'Does my client need an account to sign?',
		'a' => 'No. They open the secure link you send, read the proposal, then type their name and confirm to sign.',
	],
	[
		'q' => 'Can a signed proposal be edited?',
		'a' => 'No. Accepted proposals are read-only, so the signing record always matches what the client agreed to. To change the terms, send a new proposal.',
	],
	[
		'q' => 'Is this a legally binding e-signature?',
		'a' => 'Typed-name e-signatures with a record of who signed and when are widely used for business agreements, but the rules differ by country and by type of contract. If you’re unsure for your work, check with a legal adviser.',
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

				<h1 class="text-white">E-signatures for proposals, built into WordPress</h1>

				<p class="hero__lede text-white">Send a proposal as a secure link and your client reads, accepts and signs it in one go. No separate e-signature subscription, and it’s included on the free plan.</p>

				<div class="hero__actions">
					<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
					<a class="button button--ghost button--white" href="/pricing">See pricing</a>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     SIGNING
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">E-signatures</p>
			<h2 class="section-heading">Signed in a minute, recorded for good</h2>
			<p class="section-lede">When your client accepts a proposal, they type their full legal name and tick a box to confirm. There’s no account to create and nothing to download: they sign from the same link you sent.</p>
		</div>
	</section>

	<section class="section section--feature pt-0">
		<div class="container">
			<div class="feature__container">
				<div class="feature__content stack animated-up">
					<h3>A signing record you can rely on</h3>
					<p>The typed name, the time of signing and the device it came from are recorded on the proposal and shown in your admin. The record also stores a fingerprint of the proposal exactly as it stood when it was signed.</p>
					<p>Signed proposals are locked. If the content were changed later, the record would report that it no longer matches what was signed, rather than appearing to cover the new version.</p>
				</div>
				<div class="feature__image animated-up">
					<a class="feature__zoom js-screenshot-zoom" href="/static/images/screenshots/client-proposal.jpg" data-type="image" aria-label="View full-size screenshot: Client Octopus proposal ready for the client to accept and sign">
						<img src="/static/images/screenshots/client-proposal.jpg" srcset="/static/images/screenshots/client-proposal-800.jpg 800w, /static/images/screenshots/client-proposal.jpg 1600w" sizes="(max-width: 768px) 100vw, 800px" alt="Client Octopus proposal ready for the client to accept and sign" width="1600" height="3538" fetchpriority="high" />
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     AFTER SIGNING
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">After the signature</p>
			<h2 class="section-heading">Signing is where the work starts</h2>
			<p class="section-lede">Accepting a proposal can set off the next steps automatically, so nothing waits on you.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Take a deposit</span>
					<p>Ask for a deposit of 1&ndash;100% and the client pays it straight after signing, through <a href="/wordpress-stripe-paypal-payments">Stripe or PayPal</a>.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Start the billing</span>
					<p>A proposal set to recurring billing or a payment plan creates its <a href="/wordpress-recurring-invoices">recurring invoices</a> the moment it’s signed.</p>
					<div><span class="badge badge--plan badge--free">Free</span> <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Open the portal</span>
					<p>The client gets a sign-in link to their <a href="/wordpress-client-portal">client portal</a>, where they can find the signed proposal, invoices and payments.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     PLANS
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Plans</p>
			<h2 class="section-heading">What each plan includes</h2>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="badge badge--plan badge--free">Free</span>
					<ul class="card-list">
						<li>Unlimited proposals with e-signatures</li>
						<li>Name, time and device recorded</li>
						<li>Fingerprint of the signed proposal</li>
					</ul>
				</div>

				<div class="card card--before stack">
					<span class="badge badge--plan badge--pro">Pro</span>
					<ul class="card-list">
						<li>Everything in Free</li>
						<li>Deposits straight after signing</li>
						<li>Client portal with signed proposals</li>
					</ul>
				</div>

				<div class="card card--after stack">
					<span class="badge badge--plan badge--agency">Agency</span>
					<ul class="card-list">
						<li>Everything in Pro</li>
						<li>Approvals and client messaging</li>
						<li>Team seats</li>
					</ul>
				</div>

			</div>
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
					<p class="faq-intro__lede">How e-signatures work in Client Octopus.</p>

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
			<h2>Get your next proposal signed</h2>
			<p>E-signatures are free on every plan. Add deposits and a client portal with Pro.</p>
			<div class="cta-strip__actions">
				<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				<a class="button button--ghost button--white" href="/docs#proposals">Read the proposals docs</a>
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

<?php

/**
 * Feature page: WordPress Proposal Plugin
 */

global $meta;

$meta->title = 'WordPress Proposal Plugin with E-Signatures - Client Octopus';
$meta->description = 'Create proposals in WordPress with templates, package pricing, e-signatures, deposits and payment plans. Clients accept and sign from a secure link. Unlimited proposals on the free plan.';
$meta->slug = 'wordpress-proposals';

$faqs = [
	[
		'q' => 'Is there a limit on how many proposals I can send?',
		'a' => 'No. Every plan, including Free, can create unlimited proposals, with no monthly cap or counter.',
	],
	[
		'q' => 'How does the e-signature work?',
		'a' => 'When a client accepts, they type their full legal name and confirm a checkbox. The name, the time and the device they signed from are recorded on the proposal, along with a fingerprint of the proposal exactly as it stood when they signed. If it were changed afterwards, the record would show it.',
	],
	[
		'q' => 'Can clients choose between packages?',
		'a' => 'Yes. Package Selector pricing lets you offer as many tiers as you like, each with its own line items, plus optional add-ons. The client picks a tier, toggles add-ons and sees the total update before they accept. It is available on every plan.',
	],
	[
		'q' => 'Can I take a deposit when a proposal is accepted?',
		'a' => 'On Pro and Agency, yes. Set a deposit percentage, or take the full amount, and the client pays through your Stripe or PayPal account when they accept. You can also set up a payment plan of equal instalments, or recurring billing, on any plan.',
	],
	[
		'q' => 'I send quotes, not proposals. Can I change the wording?',
		'a' => 'Yes. Set your own document label, such as Estimate, Quote or Statement of Work, and it replaces the word Proposal everywhere your client sees it, including the buttons, the emails and the portal.',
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

				<h1 class="text-white">A WordPress proposal plugin that gets you signed and paid</h1>

				<p class="hero__lede text-white">Build a polished proposal in minutes, send it as a secure link, and let your client choose a package, sign and pay a deposit in one go. Unlimited proposals, even on the free plan.</p>

				<div class="hero__actions">
					<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
					<a class="button button--ghost button--white" href="/pricing">See pricing</a>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     BUILDING
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Building a proposal</p>
			<h2 class="section-heading">From blank page to ready to send in minutes</h2>
			<p class="section-lede">A guided builder walks you through the client, the settings and the pricing, then you shape the content in an editor made for proposals rather than blog posts.</p>
		</div>
	</section>

	<section class="section section--feature pt-0">
		<div class="container">
			<div class="feature__container">
				<div class="feature__content stack animated-up">
					<h3>Start from a template, make it yours</h3>
					<p>Pick a template, such as the <a href="/templates/web-design-proposal">Web Design proposal template</a>, and fill in the details. The editor has headings, subheadings, text, lists, images, callouts for deadlines and exclusions, dividers and a terms and conditions block that prints as proper small print. Move any block, including pricing, wherever you want it.</p>
					<p>Wrap a word in double asterisks to make it bold, or start a line with a dash for a bullet. On Pro and Agency, highlight any text and let AI improve it, shorten it or draft a section from a brief.</p>
				</div>
				<div class="feature__image animated-up">
					<a class="feature__zoom js-screenshot-zoom" href="/static/images/screenshots/proposal-template-wizard.jpg?v=1" data-type="image" aria-label="View full-size screenshot: Client Octopus proposal builder">
						<img src="/static/images/screenshots/proposal-template-wizard.jpg?v=1" srcset="/static/images/screenshots/proposal-template-wizard-800.jpg 782w, /static/images/screenshots/proposal-template-wizard.jpg 1675w" sizes="(max-width: 768px) 100vw, 800px" alt="Client Octopus proposal builder template step" width="1675" height="1712" fetchpriority="high" />
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     PRICING OPTIONS
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Pricing</p>
			<h2 class="section-heading">Price it the way you actually sell</h2>
			<p class="section-lede">A single total works for some jobs. For everything else, there are options that let the client choose, spread the cost or sign up for ongoing work.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Package Selector</span>
					<p>Offer as many tiers as you like, each with its own line items, plus optional add-ons. The client picks what fits and watches the total update before they accept.</p>
					<div><span class="badge badge--plan badge--free">Free</span> <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Payment plans</span>
					<p>Split the price into a set number of equal instalments. The client sees the full schedule before accepting, and each instalment is invoiced automatically as it comes due.</p>
					<div><span class="badge badge--plan badge--free">Free</span> <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Recurring billing</span>
					<p>For retainers and maintenance plans. The moment the client accepts, a recurring invoice profile is created to bill them weekly, monthly, quarterly or yearly.</p>
					<div><span class="badge badge--plan badge--free">Free</span> <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     CLIENT EXPERIENCE
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">For your client</p>
			<h2 class="section-heading">Accept, sign and pay from one link</h2>
			<p class="section-lede">Your client opens the proposal from a secure link, with no account needed, and can accept it, decline it or ask for changes. You see the moment they view it.</p>
		</div>
	</section>

	<section class="section section--feature pt-0">
		<div class="container">
			<div class="feature__container feature__container-right">
				<div class="feature__content stack animated-up">
					<h3>A signature you can rely on</h3>
					<p>To accept, the client types their full legal name and confirms. Their name, the time and the device they signed from are recorded, with a fingerprint of the proposal exactly as it stood. Signed proposals are locked, so the record always matches what was agreed. <a href="/wordpress-e-signature-proposals">How e-signatures work</a>.</p>
					<p>On Pro and Agency, the client can pay a deposit or the full amount through <a href="/wordpress-stripe-paypal-payments">Stripe or PayPal</a> as they accept. Proposals work on any device, and clients can download a PDF copy for their records.</p>
				</div>
				<div class="feature__image animated-up">
					<a class="feature__zoom js-screenshot-zoom" href="/static/images/screenshots/client-proposal.jpg?v=2" data-type="image" aria-label="View full-size screenshot: Client Octopus proposal as the client sees it">
						<div class="browser-frame">
							<div class="browser-frame__bar"><span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span></div>
							<div class="browser-frame__content">
								<img src="/static/images/screenshots/client-proposal.jpg?v=2" srcset="/static/images/screenshots/client-proposal-800.jpg 361w, /static/images/screenshots/client-proposal.jpg 1600w" sizes="(max-width: 768px) 100vw, 800px" alt="Client Octopus proposal as the client sees it" width="1600" height="3538" loading="lazy" />
							</div>
						</div>
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     AFTER ACCEPTANCE
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">After they say yes</p>
			<h2 class="section-heading">The admin that follows takes care of itself</h2>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Reminders</span>
					<p>Automatic follow-ups when a proposal has not been opened, has been viewed but not answered, or is about to expire, each after a delay you choose.</p>
					<div><span class="badge badge--plan badge--free">Free</span> <span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Portal invite</span>
					<p>An accepted proposal sends your client a sign-in link to their portal, where they can find the proposal, their invoices and their payments.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Project created</span>
					<p>A project is created automatically, with a milestone for each line item, ready for approvals, files and messages.</p>
					<div><span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     BRANDING
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Branding</p>
			<h2 class="section-heading">Proposals that look like your business</h2>
			<p class="section-lede">Choose your fonts and colours on the Appearance screen and see them on a sample proposal as you go. Call your documents proposals, estimates, quotes or statements of work, and that word is used everywhere your client sees it.</p>
		</div>
	</section>

	<section class="section section--feature pt-0">
		<div class="container">
			<div class="feature-showcase">
				<div class="feature-showcase__intro animated-up">
					<h3>Your brand, previewed live</h3>
					<div class="feature-showcase__copy stack">
						<p>Pick a heading and body font from fifteen families, then set your colours for the proposal and its header. Every text colour is checked against its background, so your client can always read it.</p>
						<p>It is free on every plan, and nothing changes for your clients until you save.</p>
					</div>
				</div>
				<div class="feature-showcase__media animated-up">
					<a class="feature-showcase__frame js-screenshot-zoom" href="/static/images/screenshots/admin-appearance.jpg?v=1" data-type="image" aria-label="View full-size screenshot: Client Octopus Appearance settings">
						<div class="browser-frame">
							<div class="browser-frame__bar"><span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span></div>
							<img src="/static/images/screenshots/admin-appearance.jpg?v=1" srcset="/static/images/screenshots/admin-appearance-800.jpg 800w, /static/images/screenshots/admin-appearance.jpg 1920w" sizes="(max-width: 768px) 100vw, 1300px" alt="Client Octopus Appearance settings with a live proposal preview" width="1920" height="1055" loading="lazy" />
						</div>
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     COMPARING
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Comparing options</p>
			<h2 class="section-heading">Weighing up proposal tools?</h2>
			<p class="section-lede">We have compared the WordPress proposal plugins and the SaaS tools people usually weigh them against, on pricing, e-signatures, invoicing and client portals. <a href="/best-wordpress-proposal-plugins">Read the comparison of the best WordPress proposal plugins</a>, or see how Client Octopus compares with <a href="/vs-proposify">Proposify</a>, <a href="/vs-pandadoc">PandaDoc</a> and <a href="/alternatives">other tools</a>.</p>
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
					<p class="faq-intro__lede">How proposals work in Client Octopus.</p>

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
			<h2>Send your next proposal from WordPress</h2>
			<p>Unlimited proposals with e-signatures on the free plan. Add deposits and online payments with Pro whenever you are ready.</p>
			<div class="cta-strip__actions">
				<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				<a class="button button--ghost button--white" href="/docs#proposals">Read the proposal docs</a>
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

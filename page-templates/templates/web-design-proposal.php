<?php

/**
 * Free template: Web design proposal
 */

global $meta;

$meta->title = 'Free Web Design Proposal Template - Client Octopus';
$meta->description = 'A free web design proposal template with scope, timeline, package pricing, payment terms and next steps. Copy it, or send it from WordPress for your client to sign online.';
$meta->slug = 'templates/web-design-proposal';

$faqs = [
	[
		'q' => 'What should a web design proposal include?',
		'a' => 'A short overview of the client’s goals, the scope of work, what is not included, a timeline, the price or package options, payment terms and how to accept. This template has a section for each.',
	],
	[
		'q' => 'How long should a web design proposal be?',
		'a' => 'Long enough to remove doubt and no longer. For most small business websites, one to three pages is plenty: clients mainly want to see the scope, the timeline and the price.',
	],
	[
		'q' => 'Should I offer packages or one price?',
		'a' => 'Packages often help. Offering two or three options lets the client choose how much to spend instead of deciding yes or no. In Client Octopus, the Package Selector lets the client pick a tier and add-ons, and the total updates as they choose.',
	],
	[
		'q' => 'How much deposit should I ask for?',
		'a' => 'Many web designers ask for somewhere between 25% and 50% before starting, with the rest on launch or split across milestones. Choose what suits your cash flow and your clients; in Client Octopus you can set any deposit from 1% to 100%.',
	],
	[
		'q' => 'Can I use this template for free?',
		'a' => 'Yes. Copy it into any document and edit it. The same Web Design template is also built into Client Octopus on every plan, including Free, so you can send it as a proposal your client signs online.',
	],
];

get_header();

?>

<article>

	<section class="hero section--gradient">
		<div class="container">
			<div class="hero__inner">

				<h1 class="text-white">Free web design proposal template</h1>

				<p class="hero__lede text-white">A proposal template for website projects, with scope, timeline, package pricing and payment terms laid out. Copy it into your own document, or send it from WordPress for your client to sign and pay a deposit.</p>

				<div class="hero__actions">
					<a class="button button--primary" href="#template">See the template</a>
					<a class="button button--ghost button--white" href="/wordpress-proposals">Send it with Client Octopus</a>
				</div>

			</div>
		</div>
	</section>


	<section class="section bg-stone" id="template">
		<div class="container animated-up">
			<p class="section-eyebrow">The template</p>
			<h2 class="section-heading">Website design and development proposal</h2>
			<p class="section-lede">Replace the highlighted parts with your own details. The structure follows the Web Design template built into Client Octopus.</p>

			<div class="template-doc-wrap">
				<div class="template-doc__toolbar">
					<p class="template-doc__hint">Highlighted text is yours to replace.</p>
					<button type="button" class="button button--primary" data-copy-target="#template-web-design">
						<iconify-icon icon="lucide:copy" width="16" height="16" aria-hidden="true"></iconify-icon>
						<span class="js-copy-label">Copy template</span>
					</button>
				</div>

				<div class="template-doc" id="template-web-design">
					<h2>Website design and development proposal</h2>
					<p class="template-doc__meta">Prepared for <span class="template-doc__field">[Client name]</span>, <span class="template-doc__field">[Company]</span> &middot; by <span class="template-doc__field">[Your name / studio]</span> &middot; <span class="template-doc__field">[Date]</span></p>

					<h3>Project overview</h3>
					<p>We are pleased to present this proposal for the design and development of your new website. It outlines the scope of work, deliverables, timeline and investment.</p>
					<p><span class="template-doc__field">[One or two sentences on the client’s goal, in their words: for example, “a site that brings in enquiries for the new clinic and is easy for the team to update.”]</span></p>

					<h3>Scope of work</h3>
					<ul>
						<li>Discovery and strategy session</li>
						<li>Wireframes and UX design</li>
						<li>Visual design (up to <span class="template-doc__field">[5]</span> pages)</li>
						<li>Responsive development</li>
						<li>CMS setup and training</li>
						<li>Launch and post-launch support (<span class="template-doc__field">[30]</span> days)</li>
					</ul>

					<h3>Not included</h3>
					<p>To keep the price clear, the following are not included unless added as an option: <span class="template-doc__field">[copywriting, photography, logo design, ongoing hosting and maintenance]</span>.</p>

					<h3>Timeline</h3>
					<div class="template-doc__table">
						<table>
							<thead><tr><th>Phase</th><th>What happens</th><th class="num">Timing</th></tr></thead>
							<tbody>
								<tr><td>Discovery</td><td>Strategy session, sitemap and content plan</td><td class="num">Week <span class="template-doc__field">[1]</span></td></tr>
								<tr><td>Design</td><td>Wireframes, then visual design for your approval</td><td class="num">Weeks <span class="template-doc__field">[2–3]</span></td></tr>
								<tr><td>Build</td><td>Responsive development and CMS setup</td><td class="num">Weeks <span class="template-doc__field">[4–5]</span></td></tr>
								<tr><td>Launch</td><td>Testing, launch and training</td><td class="num">Week <span class="template-doc__field">[6]</span></td></tr>
							</tbody>
						</table>
					</div>

					<h3>Investment</h3>
					<div class="template-doc__table">
						<table>
							<thead><tr><th>Package</th><th>Includes</th><th class="num">Price</th></tr></thead>
							<tbody>
								<tr><td>Starter</td><td>Up to <span class="template-doc__field">[3]</span> pages, one round of design changes</td><td class="num"><span class="template-doc__field">[£0,000]</span></td></tr>
								<tr><td>Standard</td><td>Up to <span class="template-doc__field">[5]</span> pages, two rounds of design changes</td><td class="num"><span class="template-doc__field">[£0,000]</span></td></tr>
								<tr><td>Premium</td><td>Up to <span class="template-doc__field">[10]</span> pages, blog setup and SEO basics</td><td class="num"><span class="template-doc__field">[£0,000]</span></td></tr>
							</tbody>
						</table>
					</div>
					<p>Optional extras: <span class="template-doc__field">[copywriting — £000]</span>, <span class="template-doc__field">[care plan with hosting and updates — £00 per month]</span>.</p>

					<h3>Payment terms</h3>
					<p>A <span class="template-doc__field">[50]</span>% deposit is due on acceptance, and the balance is due on launch. Invoices are payable within <span class="template-doc__field">[14]</span> days.</p>

					<h3>Next steps</h3>
					<p>To proceed, please review the detail above and accept this proposal. A deposit invoice will be issued on acceptance, and we will book your discovery session within <span class="template-doc__field">[5]</span> working days.</p>
				</div>
			</div>
		</div>
	</section>


	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Using the template</p>
			<h2 class="section-heading">Three ways to make it win more work</h2>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Lead with their goal</span>
					<p>Open with what the client wants to achieve, not with what you do. It shows you listened, and it’s what they’ll judge the price against.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Spell out what’s excluded</span>
					<p>A short “Not included” list prevents most scope arguments later, and turns extras into paid options instead of favours.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Offer two or three packages</span>
					<p>Clients compare your options with each other rather than with another designer. In Client Octopus, they pick a package and add-ons, and the total updates live.</p>
				</div>

			</div>
		</div>
	</section>

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Send it from WordPress</p>
			<h2 class="section-heading">Signed and deposit paid, from one link</h2>
			<p class="section-lede">This template is built into <a href="/wordpress-proposals">Client Octopus proposals</a> on every plan. Send it as a secure link and your client chooses a package, <a href="/wordpress-e-signature-proposals">signs online</a> and, on Pro, pays the deposit through <a href="/wordpress-stripe-paypal-payments">Stripe or PayPal</a>. See how it fits a whole <a href="/for-web-designers">web design business</a>.</p>
		</div>
	</section>

	<section class="section">
		<div class="container animated-up">
			<div class="faq-layout">

				<div class="faq-intro">
					<h2 class="section-heading">Common questions</h2>
					<p class="faq-intro__lede">Writing a web design proposal.</p>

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
			<h2>Send this proposal from WordPress</h2>
			<p>The Web Design template is free in Client Octopus. Your client signs online, and on Pro pays the deposit straight away.</p>
			<div class="cta-strip__actions">
				<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				<a class="button button--ghost button--white" href="/templates">More free templates</a>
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

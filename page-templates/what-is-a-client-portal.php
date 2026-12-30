<?php

/**
 * Guide: What is a client portal?
 */

global $meta;

$meta->title = 'What Is a Client Portal? A Guide for Freelancers and Agencies - Client Octopus';
$meta->description = 'What a client portal is, what it should include, and whether a freelancer or small agency needs one, with the options for adding one to a WordPress site.';
$meta->slug = 'what-is-a-client-portal';

$faqs = [
	[
		'q' => 'What is a client portal?',
		'a' => 'A private, signed-in area of your website where each client can see their own proposals, invoices, payments, files and project progress in one place.',
	],
	[
		'q' => 'Do clients need a password?',
		'a' => 'Not necessarily. Some portals, including Client Octopus, sign clients in with a one-time link sent to their email, so there’s nothing to remember.',
	],
	[
		'q' => 'Is a client portal secure?',
		'a' => 'A good portal only shows each client their own records and serves files through authenticated links. In Client Octopus, sign-in links are single-use and expire after 24 hours.',
	],
	[
		'q' => 'Can I add a client portal to WordPress?',
		'a' => 'Yes. Plugins such as Client Octopus add a portal to your existing WordPress site, on your own domain, with the client data stored in your WordPress database.',
	],
	[
		'q' => 'How much does a client portal cost?',
		'a' => 'It varies widely, from free WordPress plugins to monthly SaaS subscriptions. The Client Octopus portal is included in Pro at $9.99 a month or $89 a year.',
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

				<h1 class="text-white">What is a client portal?</h1>

				<p class="hero__lede text-white">A client portal is a private area of your website where each client can sign in and find everything about their work with you: proposals, invoices, payments, files and progress, in one place instead of scattered across email.</p>

				<div class="hero__actions">
					<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
					<a class="button button--ghost button--white" href="/pricing">See pricing</a>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     DEFINITION
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">The short answer</p>
			<h2 class="section-heading">One place for each client</h2>
			<p class="section-lede">Without a portal, a client’s history with you lives in their inbox: a proposal in one thread, three invoices in others, files in a shared drive. A client portal gathers those into a single, signed-in view that belongs to that client and shows only their own work.</p>
			<p class="section-lede">For you, it means fewer “can you resend that invoice?” emails. For the client, it means they can always find what they agreed to, what they owe and what has been delivered.</p>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     WHAT IT INCLUDES
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">What to look for</p>
			<h2 class="section-heading">What a good client portal includes</h2>
			<p class="section-lede">Portals range from a simple list of documents to a full project workspace. These are the parts most freelancers and agencies use.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Proposals and agreements</span>
					<p>Every proposal the client has received, with what they accepted and signed, so there’s never a question about what was agreed.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Invoices and payments</span>
					<p>What’s been paid, what’s due and a way to pay online, with receipts kept for their records.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Projects, approvals and files</span>
					<p>Milestones, sign-off on designs and deliverables, files to download and messages, all attached to the right project.</p>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     DO YOU NEED ONE
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Do you need one?</p>
			<h2 class="section-heading">When a portal is worth it</h2>
			<p class="section-lede">A one-off job with a single invoice rarely needs a portal. It starts paying off when clients come back, when you bill them on a schedule, or when a project involves several deliverables and approvals.</p>
			<p class="section-lede">Easy sign-in matters more than features. Clients won’t remember another password, so look for a portal that signs them in from a link in their email.</p>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     WORDPRESS
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">On WordPress</p>
			<h2 class="section-heading">Adding a client portal to a WordPress site</h2>
			<p class="section-lede">If your business website runs on WordPress, a portal plugin keeps everything on your own domain and your client data in your own database, rather than sending clients to another company’s app.</p>
			<p class="section-lede">The <a href="/wordpress-client-portal">Client Octopus client portal</a> signs clients in with a one-time link that expires after 24 hours, so there’s no password to manage. It shows their proposals and invoices on Pro, and adds projects, approvals, files and messages on Agency.</p>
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
					<p class="faq-intro__lede">Client portals, explained.</p>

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
			<h2>Give every client their own portal</h2>
			<p>Start free, then add the client portal with Pro.</p>
			<div class="cta-strip__actions">
				<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				<a class="button button--ghost button--white" href="/wordpress-client-portal">See the Client Octopus portal</a>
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

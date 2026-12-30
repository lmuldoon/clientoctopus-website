<?php

/**
 * Free templates hub
 */

global $meta;

$meta->title = 'Free Proposal & Invoice Templates for Freelancers - Client Octopus';
$meta->description = 'Free templates for freelancers and web designers: a web design proposal and a freelance invoice. Copy them into your own documents, or send them from WordPress with Client Octopus.';
$meta->slug = 'templates';

$faqs = [
	[
		'q' => 'Are these templates free?',
		'a' => 'Yes. Copy them into any document and use them as often as you like, with no sign-up.',
	],
	[
		'q' => 'Can I send them from WordPress?',
		'a' => 'Yes. Client Octopus has the Web Design proposal template built in on every plan, and creates invoices like the freelance invoice template on the free plan.',
	],
];

get_header();

?>

<article>

	<section class="hero section--gradient">
		<div class="container">
			<div class="hero__inner">

				<h1 class="text-white">Free proposal and invoice templates</h1>

				<p class="hero__lede text-white">Templates for freelancers and web designers, ready to copy. Each one matches what Client Octopus sends from WordPress, so you can start on paper and move online when you’re ready.</p>

				<div class="hero__actions">
					<a class="button button--primary" href="#templates">Browse the templates</a>
				</div>

			</div>
		</div>
	</section>


	<section class="section" id="templates">
		<div class="container animated-up">
			<p class="section-eyebrow">Templates</p>
			<h2 class="section-heading">Pick a template</h2>

			<ul class="related-links__grid template-cards">
				<?php foreach ( co_pages_of_type( 'template', [ 'templates' ] ) as $co_slug => $co_page ) : ?>
					<li>
						<a class="related-link related-link--template" href="/<?php echo htmlspecialchars( $co_slug ); ?>">
							<span class="related-link__type">Free template</span>
							<span class="related-link__title"><?php echo htmlspecialchars( $co_page['title'] ); ?><span class="related-link__arrow" aria-hidden="true"><iconify-icon icon="lucide:arrow-right" width="16" height="16"></iconify-icon></span></span>
							<span class="related-link__summary"><?php echo htmlspecialchars( $co_page['summary'] ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="section bg-stone">
		<div class="container animated-up">
			<div class="faq-layout">

				<div class="faq-intro">
					<h2 class="section-heading">Common questions</h2>
					<p class="faq-intro__lede">About these templates.</p>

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
			<h2>Send proposals and invoices from WordPress</h2>
			<p>Client Octopus is free for unlimited proposals and invoices.</p>
			<div class="cta-strip__actions">
				<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				<a class="button button--ghost button--white" href="/pricing">See pricing</a>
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

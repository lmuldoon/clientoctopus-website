<?php

/**
 * Integration page: Xero
 */

global $meta;

$meta->title = 'WordPress Xero Integration for Invoices - Client Octopus';
$meta->description = 'Send invoices from WordPress straight into Xero as drafts for you to approve. Tax codes are read and checked against your Xero organisation, and nothing is sent with a guess.';
$meta->slug = 'xero-integration';

$faqs = [
	[
		'q' => 'Which plan includes the Xero integration?',
		'a' => 'Sending invoices to Xero is on the Agency plan. Every plan, including Free, can export invoices as a file that Xero and other accounting systems can import.',
	],
	[
		'q' => 'Will it change anything already in my Xero account?',
		'a' => 'No. Invoices are created in Xero as drafts for you to approve. Nothing is deleted and nothing already in your accounts is changed, and an invoice already in Xero is never sent twice.',
	],
	[
		'q' => 'Does connecting Xero start sending invoices straight away?',
		'a' => 'No. Automatic sending is off until you turn it on, so you can connect just to read and check your tax codes first. You can also send invoices yourself whenever you choose.',
	],
	[
		'q' => 'Which invoices are sent?',
		'a' => 'Sent, paid and overdue invoices. Drafts are not, because their figures can still change. An invoice using a VAT rate you have not mapped, or a currency your Xero organisation is not set up for, is skipped and listed with the reason.',
	],
	[
		'q' => 'Do you integrate with QuickBooks?',
		'a' => 'Not yet. QuickBooks sync is on our roadmap. In the meantime, the accounting export creates a file with a row per invoice line, including tax and account codes, that you can import.',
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

				<h1 class="text-white">Send your WordPress invoices straight into Xero</h1>

				<p class="hero__lede text-white">Client Octopus creates your invoices in Xero as drafts for you to approve, with the right tax codes on every line. No retyping, no copying figures across, and nothing sent with a guess.</p>

				<div class="hero__actions">
					<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
					<a class="button button--ghost button--white" href="/pricing">See pricing</a>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     HOW IT WORKS
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Xero</p>
			<h2 class="section-heading">Set up once, then let it run</h2>
			<p class="section-lede">On the Agency plan, connect your Xero organisation from the Accounting tab in Client Octopus settings, map your VAT rates to Xero's tax codes, and choose whether invoices are sent automatically or when you say so.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">1. Connect Xero</span>
					<p>Click Connect Xero and sign in to choose your organisation. Your real tax codes are read straight from Xero, so you pick from a list rather than typing codes in.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">2. Map your VAT rates</span>
					<p>Match each VAT rate your invoices use to the right Xero tax code, and set the account your sales post to. Only the rates on your own invoices are listed.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">3. Send to Xero</span>
					<p>Send invoices yourself, or turn on automatic sending. Before anything goes, you can see how many invoices are in Xero, how many are waiting and which will be skipped.</p>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     SAFETY
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Built to protect your books</p>
			<h2 class="section-heading">Nothing reaches your accounts without you seeing it</h2>
			<p class="section-lede">An integration that writes to your accounting system has to be careful. Client Octopus is designed so a mistake stops before it reaches Xero, not after.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--after stack">
					<span class="card__title text-indigo">Drafts, not final invoices</span>
					<p>Every invoice arrives in Xero as a draft for you to approve. Nothing is deleted and nothing already in your accounts is changed.</p>
				</div>

				<div class="card card--after stack">
					<span class="card__title text-indigo">Never sent twice</span>
					<p>An invoice already in Xero is never sent again, even if the connection drops halfway through sending.</p>
				</div>

				<div class="card card--after stack">
					<span class="card__title text-indigo">Skipped, with the reason</span>
					<p>A VAT rate you have not mapped, or a currency your Xero organisation is not set up for, means that invoice is skipped and listed with the reason, never sent with a guess.</p>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     TAX CODES
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Tax codes</p>
			<h2 class="section-heading">The right tax code on every line</h2>
			<p class="section-lede">A UK Xero organisation has fifteen tax rates, and eleven of them show as 0%. Only one of those is right for a zero-rated sale, and picking the wrong one puts the wrong figures on your VAT return. So Client Octopus only offers codes that can be used on a sales invoice, and checks the codes you have already set.</p>
			<p class="section-lede">You are told if a code does not exist in your organisation, is an expenses code on what are sales invoices, or does not match the rate it is mapped to. Pair it with <a href="/wordpress-invoicing">VAT per invoice line</a> and an invoice can mix standard-rated and zero-rated work, with each line posted correctly.</p>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     NOT ON XERO / NOT ON AGENCY
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Not using Xero?</p>
			<h2 class="section-heading">Export invoices for any accounting system</h2>
			<p class="section-lede">Every plan, including Free, can export invoices as a file your accounting system can import. Unlike a simple summary, it has a row for every invoice line with the tax code and account code that line needs. Sent, paid and overdue invoices are included, and drafts are left out because their figures can still change.</p>
			<p class="section-lede">Add a billing address and VAT number to your clients so each customer is identified correctly. <a href="/docs#accounting">Read the accounting docs</a>.</p>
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
					<p class="faq-intro__lede">How the Client Octopus Xero integration works.</p>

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
			<h2>Stop retyping invoices into Xero</h2>
			<p>Start free with invoicing and the accounting export, then connect Xero on the Agency plan.</p>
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

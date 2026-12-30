<?php

/**
 * Guide: E-invoicing for freelancers
 */

global $meta;

$meta->title = 'E-Invoicing for Freelancers: EN 16931, ZUGFeRD, Peppol and the Deadlines - Client Octopus';
$meta->description = 'What e-invoicing means for freelancers and small agencies: EN 16931, ZUGFeRD and Peppol explained, the deadlines in Germany, France, Belgium, Poland and the UK, and what to do now.';
$meta->slug = 'e-invoicing-for-freelancers';

$faqs = [
	[
		'q' => 'Is a PDF invoice an e-invoice?',
		'a' => 'No. Under the new rules, an e-invoice is a structured file that software can read, such as XML. A PDF emailed to a client doesn’t count, unless it has the structured data embedded, as ZUGFeRD and Factur-X do.',
	],
	[
		'q' => 'Do freelancers have to send e-invoices?',
		'a' => 'It depends on your country, whether you’re VAT-registered and whether your clients are businesses. In Germany, most businesses must send them for domestic B2B sales by 2028, and in the UK VAT invoices between businesses will need to be electronic from April 2029.',
	],
	[
		'q' => 'When does UK e-invoicing start?',
		'a' => 'The government has confirmed 1 April 2029 for VAT invoices between businesses and to the public sector, using Peppol. Detailed rules are due between October 2027 and April 2028.',
	],
	[
		'q' => 'Can Client Octopus send ZUGFeRD or Peppol invoices?',
		'a' => 'Not today. Client Octopus sends web and PDF invoices. You can export invoices to your accounting software on every plan, or send them to Xero on Agency, and send e-invoices from there.',
	],
	[
		'q' => 'Is this legal advice?',
		'a' => 'No. This guide summarises the rules as we understood them in December 2026. They’re still changing, so check with your accountant or your tax authority before relying on a date.',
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

				<h1 class="text-white">E-invoicing for freelancers, explained</h1>

				<p class="hero__lede text-white">Across Europe, and in the UK from 2029, invoices between businesses are moving from PDFs to structured electronic files. Here’s what EN 16931, ZUGFeRD and Peppol mean, which deadlines apply where, and what a freelancer actually needs to do.</p>

				<div class="hero__actions">
					<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
					<a class="button button--ghost button--white" href="/pricing">See pricing</a>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     WHAT IT IS
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">The basics</p>
			<h2 class="section-heading">An e-invoice is data, not a PDF</h2>
			<p class="section-lede">A PDF invoice is made to be read by a person. An e-invoice is a structured file, usually XML, that your client’s accounting software can read automatically, with no retyping. Under the new rules, a PDF emailed to a business client no longer counts as an e-invoice.</p>
			<p class="section-lede">The rules generally cover invoices between businesses (B2B). Invoices to private individuals are usually outside them.</p>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     THE TERMS
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">The jargon</p>
			<h2 class="section-heading">EN 16931, ZUGFeRD and Peppol</h2>
			<p class="section-lede">You’ll see these three terms everywhere. They’re different layers of the same idea.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">EN 16931</span>
					<p>The European standard for what an electronic invoice must contain and what each field means. It defines the data, not a particular file format.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">ZUGFeRD and Factur-X</span>
					<p>A German and French format that follows EN 16931: a normal-looking PDF with the machine-readable XML embedded inside it, readable by people and software alike.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Peppol</span>
					<p>A network for sending e-invoices between businesses’ accounting systems, like email for invoices. Belgium uses it, and the UK plans to.</p>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     DEADLINES
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Deadlines</p>
			<h2 class="section-heading">Which rules apply where</h2>
			<p class="section-lede">Dates are for invoices between businesses, checked in December 2026 against the <a href="https://ec.europa.eu/digital-building-blocks/sites/display/DIGITAL/eInvoicing%2Bin%2BGermany" target="_blank" rel="noopener noreferrer">European Commission’s eInvoicing country pages</a>, <a href="https://entreprendre.service-public.gouv.fr/actualites/A18953?lang=en" target="_blank" rel="noopener noreferrer">French government guidance</a> and published tax-adviser summaries. Rules are still changing, so confirm with your accountant.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Germany</span>
					<p>Every business has had to be able to receive e-invoices since 1 January 2025. Businesses with more than €800,000 turnover must send them from 1 January 2027, and everyone else from 1 January 2028. Invoices of €250 or less are exempt, and businesses using Germany’s small-business scheme (Kleinunternehmerregelung) don’t have to send them.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">France</span>
					<p>Since 1 September 2026, every business must be able to receive e-invoices, and large and mid-sized companies must send them. Small and micro businesses follow from September 2027.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Belgium</span>
					<p>B2B e-invoices sent over Peppol have been required for all VAT-registered businesses since 1 January 2026.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Poland</span>
					<p>Invoices go through the national KSeF system, phased in during 2026, with micro-businesses from January 2027.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">United Kingdom</span>
					<p>The government has confirmed that VAT invoices between businesses, and to the public sector, must be electronic from 1 April 2029, using Peppol. Detailed rules are due between October 2027 and April 2028.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Across the EU</span>
					<p>Under the VAT in the Digital Age (ViDA) package, e-invoices become required for cross-border B2B sales within the EU from July 2030.</p>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     WHAT TO DO
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">What to do now</p>
			<h2 class="section-heading">A practical plan for freelancers</h2>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Check if you’re in scope</span>
					<p>Look at where you’re based, whether you’re VAT-registered and whether your clients are businesses. Private clients and very small invoices are often outside the rules.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Make sure you can receive</span>
					<p>In Germany, France and Belgium you may already need to accept e-invoices from suppliers. Your accounting software or a Peppol provider can usually do this.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Plan how you’ll send</span>
					<p>Ask your accounting software whether it can send e-invoices in your country. Many freelancers will send through it rather than from their invoicing tool.</p>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     CLIENT OCTOPUS
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Where Client Octopus fits</p>
			<h2 class="section-heading">Client Octopus and e-invoicing</h2>
			<p class="section-lede">Client Octopus <a href="/wordpress-invoicing">invoices</a> are web and PDF invoices, built for people to read and pay. They are not EN 16931, ZUGFeRD or Peppol e-invoices today, so they don’t on their own meet a mandate to send e-invoices.</p>
			<p class="section-lede">If you’re in scope, get your invoices into an accounting system that can send e-invoices in your country: every plan can export invoices for import, and Agency sends them to <a href="/xero-integration">Xero</a>. If e-invoice output would help your business, <a href="mailto:info@clientoctopus.com?subject=E-invoicing">tell us</a>; demand from customers decides what we build next.</p>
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
					<p class="faq-intro__lede">E-invoicing, in plain English.</p>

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
			<h2>Invoice clients from WordPress</h2>
			<p>Client Octopus invoicing is free, with an accounting export on every plan.</p>
			<div class="cta-strip__actions">
				<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				<a class="button button--ghost button--white" href="/wordpress-invoicing">See invoicing</a>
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

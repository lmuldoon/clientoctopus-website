<?php

/**
 * Free template: Freelance invoice
 */

global $meta;

$meta->title = 'Free Freelance Invoice Template - Client Octopus';
$meta->description = 'A free freelance invoice template with invoice number, dates, quantity and rate lines, VAT, payment terms and bank details, plus a checklist of what every invoice should include.';
$meta->slug = 'templates/freelance-invoice';

$faqs = [
	[
		'q' => 'What should a freelance invoice include?',
		'a' => 'Your name and contact details, your client’s name and address, a unique invoice number, the invoice date, a description of the work, the amounts, the total due, the payment due date and how to pay. If you’re registered for VAT or sales tax, add your registration number and the tax for each line.',
	],
	[
		'q' => 'How should I number my invoices?',
		'a' => 'Use a unique number that goes up in sequence, such as INV-0001, INV-0002. Never reuse a number, even for a cancelled invoice. Client Octopus numbers each invoice automatically.',
	],
	[
		'q' => 'What payment terms should I use?',
		'a' => '14 or 30 days are common for freelancers. Shorter terms get you paid sooner; whatever you choose, put the due date on the invoice so there’s no doubt.',
	],
	[
		'q' => 'Are there legal rules for invoices?',
		'a' => 'Yes, and they vary by country. In the UK, for example, HMRC sets out what a valid invoice and a VAT invoice must show. Check the rules where you’re based, or ask your accountant.',
	],
	[
		'q' => 'Can I send this invoice from WordPress?',
		'a' => 'Yes. Client Octopus creates invoices like this one on the free plan, numbers them for you, emails your client a secure link and reminds them when the invoice is overdue.',
	],
];

get_header();

?>

<article>

	<section class="hero section--gradient">
		<div class="container">
			<div class="hero__inner">

				<h1 class="text-white">Free freelance invoice template</h1>

				<p class="hero__lede text-white">A clean invoice layout with everything a client needs to pay you: numbering, dates, hourly and fixed-price lines, VAT and payment details. Copy it, or send invoices like it from WordPress for free.</p>

				<div class="hero__actions">
					<a class="button button--primary" href="#template">See the template</a>
					<a class="button button--ghost button--white" href="/wordpress-invoicing">Send it with Client Octopus</a>
				</div>

			</div>
		</div>
	</section>


	<section class="section bg-stone" id="template">
		<div class="container animated-up">
			<p class="section-eyebrow">The template</p>
			<h2 class="section-heading">Freelance invoice</h2>
			<p class="section-lede">Replace the highlighted parts with your own details. Leave out the VAT lines if you’re not registered.</p>

			<div class="template-doc-wrap">
				<div class="template-doc__toolbar">
					<p class="template-doc__hint">Highlighted text is yours to replace.</p>
					<button type="button" class="button button--primary" data-copy-target="#template-freelance-invoice">
						<iconify-icon icon="lucide:copy" width="16" height="16" aria-hidden="true"></iconify-icon>
						<span class="js-copy-label">Copy template</span>
					</button>
				</div>

				<div class="template-doc" id="template-freelance-invoice">
					<h2>Invoice</h2>
					<p class="template-doc__meta">Invoice number <span class="template-doc__field">[INV-0001]</span> &middot; Invoice date <span class="template-doc__field">[1 March 2027]</span> &middot; Due <span class="template-doc__field">[15 March 2027]</span></p>

					<div class="template-doc__parties">
						<p><span class="template-doc__label">From</span><span class="template-doc__field">[Your name or business name]</span><br><span class="template-doc__field">[Address]</span><br><span class="template-doc__field">[Email]</span><br>VAT number: <span class="template-doc__field">[GB000000000, if registered]</span></p>
						<p><span class="template-doc__label">Bill to</span><span class="template-doc__field">[Client name]</span><br><span class="template-doc__field">[Company]</span><br><span class="template-doc__field">[Address]</span><br><span class="template-doc__field">[Client email]</span></p>
					</div>

					<div class="template-doc__table">
						<table>
							<thead><tr><th>Description</th><th class="num">Qty</th><th class="num">Rate</th><th class="num">Amount</th></tr></thead>
							<tbody>
								<tr><td><span class="template-doc__field">[Website design: homepage and 4 inner pages]</span></td><td class="num">1</td><td class="num"><span class="template-doc__field">[1,200.00]</span></td><td class="num"><span class="template-doc__field">[1,200.00]</span></td></tr>
								<tr><td><span class="template-doc__field">[Copy edits, March]</span></td><td class="num"><span class="template-doc__field">[6.5]</span> hrs</td><td class="num"><span class="template-doc__field">[60.00]</span></td><td class="num"><span class="template-doc__field">[390.00]</span></td></tr>
							</tbody>
							<tfoot>
								<tr><td colspan="3">Subtotal</td><td class="num"><span class="template-doc__field">[1,590.00]</span></td></tr>
								<tr><td colspan="3">VAT at <span class="template-doc__field">[20]</span>%</td><td class="num"><span class="template-doc__field">[318.00]</span></td></tr>
								<tr class="template-doc__total"><td colspan="3">Total due (<span class="template-doc__field">[GBP]</span>)</td><td class="num"><span class="template-doc__field">[1,908.00]</span></td></tr>
							</tfoot>
						</table>
					</div>

					<h3>Payment terms</h3>
					<p>Payment is due within <span class="template-doc__field">[14]</span> days of the invoice date. Please quote the invoice number as your payment reference.</p>

					<h3>How to pay</h3>
					<p>Bank transfer to <span class="template-doc__field">[Account name]</span>, sort code <span class="template-doc__field">[00-00-00]</span>, account number <span class="template-doc__field">[00000000]</span>.</p>

					<p>Thank you for your business.</p>
				</div>
			</div>
		</div>
	</section>


	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Checklist</p>
			<h2 class="section-heading">What every invoice should show</h2>
			<p class="section-lede">The exact rules depend on your country, so check yours. These are the details clients and accountants expect to see.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Who and when</span>
					<p>Your details and your client’s, a unique invoice number, the invoice date and the date payment is due.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">What and how much</span>
					<p>A clear description of each piece of work, the quantity and rate for hourly or day-rate work, the subtotal, any tax and the total.</p>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">How to pay</span>
					<p>Your payment terms and payment details, so the client never has to ask. With online payments, a Pay Now button does this for you.</p>
				</div>

			</div>
		</div>
	</section>

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Send it from WordPress</p>
			<h2 class="section-heading">Invoices that number, send and chase themselves</h2>
			<p class="section-lede"><a href="/wordpress-invoicing">Client Octopus invoicing</a> is free on every plan: automatic numbering, quantity and rate lines, VAT per line and overdue reminders. Bill ongoing work with <a href="/wordpress-recurring-invoices">recurring invoices</a>, and on Pro add a Pay Now button through <a href="/wordpress-stripe-paypal-payments">Stripe or PayPal</a>. See how it fits <a href="/for-freelancers">freelance work</a>.</p>
		</div>
	</section>

	<section class="section">
		<div class="container animated-up">
			<div class="faq-layout">

				<div class="faq-intro">
					<h2 class="section-heading">Common questions</h2>
					<p class="faq-intro__lede">Invoicing as a freelancer.</p>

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
			<h2>Send your next invoice from WordPress</h2>
			<p>Invoicing is free in Client Octopus, with automatic numbering and overdue reminders.</p>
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

<?php

/**
 * Feature page: WordPress Time Tracking
 */

global $meta;

$meta->title = 'WordPress Time Tracking & Hourly Billing Plugin - Client Octopus';
$meta->description = 'Track time from the WordPress toolbar, set hourly rates per client or project, and bill unbilled hours onto invoices without double-billing. On Client Octopus Pro and Agency.';
$meta->slug = 'wordpress-time-tracking';

$faqs = [
	[
		'q' => 'Which plan includes time tracking?',
		'a' => 'Time tracking and hourly billing are on Pro and Agency. Team timesheets, which show who logged each entry, are on Agency.',
	],
	[
		'q' => 'Does the timer stop if I close my browser?',
		'a' => 'No. The timer runs on your WordPress site, not in your browser, so it keeps running until you stop it.',
	],
	[
		'q' => 'How do I bill tracked time?',
		'a' => 'Open a draft invoice and click Add unbilled time. Choose how to group the hours and they’re added as quantity and rate lines at the right rate.',
	],
	[
		'q' => 'Can I round time when I invoice it?',
		'a' => 'Yes. You can round invoiced time to the nearest 5, 6, 15 or 30 minutes. Your timesheet still shows the actual time; only the invoiced figure is rounded.',
	],
	[
		'q' => 'Can I export my timesheet?',
		'a' => 'Yes. Choose a date range and export it as a CSV file, with one row per entry.',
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

				<h1 class="text-white">Track time in WordPress and bill it in a few clicks</h1>

				<p class="hero__lede text-white">Start a timer from the WordPress toolbar, log time against a client, then add the unbilled hours to an invoice as proper quantity and rate lines. No separate time-tracking app, and no hours billed twice.</p>

				<div class="hero__actions">
					<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
					<a class="button button--ghost button--white" href="/pricing">See pricing</a>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     TRACKING
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Time tracking</p>
			<h2 class="section-heading">A timer that lives on your site</h2>
			<p class="section-lede">Start a timer from the Time screen or from the clock icon in the WordPress toolbar, on any admin page. The timer runs on your site rather than in your browser, so it keeps going if you close the tab and only stops when you stop it.</p>
			<p class="section-lede">Prefer to log time afterwards? Add an entry with a duration, date and description. Every entry belongs to a client, can be marked non-billable, and can be corrected later.</p>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     RATES AND BILLING
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">From hours to invoice</p>
			<h2 class="section-heading">Bill tracked time without retyping it</h2>
			<p class="section-lede">On a draft <a href="/wordpress-invoicing">invoice</a>, click Add unbilled time to see everything not yet invoiced for that client.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Rates that follow the work</span>
					<p>Set a default hourly rate, override it for a client, then override it again for a project. The most specific rate wins, and each rate keeps its own currency.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Lines the way you want them</span>
					<p>Add time as one line per entry, per day, per project or as a single total, with quantity and rate shown. Optionally round to the nearest 5, 6, 15 or 30 minutes.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Never billed twice</span>
					<p>Billed hours are marked as invoiced. Time older than 60 days is listed but left unticked, and cancelling the invoice returns the hours to the unbilled pool.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     TEAMS AND EXPORT
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Teams and reporting</p>
			<h2 class="section-heading">See where the time goes</h2>
			<p class="section-lede">On Agency, team timesheets show who logged each entry and can be filtered by person, and time can be logged against a project and one of its milestones.</p>
			<p class="section-lede">Pick a date range and export the timesheet as a CSV file, with the client, project, person, description and duration in minutes and decimal hours for each entry.</p>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     PLANS
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Plans</p>
			<h2 class="section-heading">What each plan includes</h2>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="badge badge--plan badge--free">Free</span>
					<ul class="card-list">
						<li>Unlimited proposals and invoices</li>
						<li>Quantity and rate lines for hourly work</li>
						<li>No time tracking</li>
					</ul>
				</div>

				<div class="card card--before stack">
					<span class="badge badge--plan badge--pro">Pro</span>
					<ul class="card-list">
						<li>Timer in the WordPress toolbar, and manual entries</li>
						<li>Hourly rates by client and project</li>
						<li>Add unbilled time to invoices</li>
					</ul>
				</div>

				<div class="card card--after stack">
					<span class="badge badge--plan badge--agency">Agency</span>
					<ul class="card-list">
						<li>Everything in Pro</li>
						<li>Team timesheets, filtered by person</li>
						<li>Time logged against projects and milestones</li>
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
					<p class="faq-intro__lede">How time tracking works in Client Octopus.</p>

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
			<h2>Turn tracked hours into paid invoices</h2>
			<p>Start free with proposals and invoices, then add time tracking with Pro.</p>
			<div class="cta-strip__actions">
				<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				<a class="button button--ghost button--white" href="/docs#time-tracking">Read the time tracking docs</a>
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

<?php

/**
 * Feature page: WordPress Client Booking
 */

global $meta;

$meta->title = 'WordPress Call Booking Plugin with Calendar Sync - Client Octopus';
$meta->description = 'Let leads book a call from your WordPress site: weekly availability, buffers and notice periods, Google, Outlook and iCloud calendar sync, confirmations and reminders. On Pro and Agency.';
$meta->slug = 'wordpress-client-booking';

$faqs = [
	[
		'q' => 'Which plan includes call booking?',
		'a' => 'Call booking and calendar sync are on the Pro and Agency plans.',
	],
	[
		'q' => 'Which calendars does it sync with?',
		'a' => 'Google Calendar, Microsoft 365 or Outlook, and Apple iCloud. Events already on a connected calendar block the matching booking slots, and new bookings are added to each connected calendar as events.',
	],
	[
		'q' => 'How do I add the booking form to my site?',
		'a' => 'Set your availability under Client Octopus → Settings → Booking, then add the [clientoctopus_booking_form] shortcode to any page or post.',
	],
	[
		'q' => 'Can I stop people booking at short notice?',
		'a' => 'Yes. Set a minimum notice period, a buffer between calls and a maximum booking window, so people can only book slots that suit you.',
	],
	[
		'q' => 'Do clients get reminders?',
		'a' => 'Yes. You and the client each get a confirmation email with a calendar invite, then a reminder an hour before the call.',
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

				<h1 class="text-white">Let leads book a call from your WordPress site</h1>

				<p class="hero__lede text-white">Add a booking form to any page and visitors pick a free slot from your real availability. No back-and-forth emails, no separate scheduling subscription, and every call lands in your calendar.</p>

				<div class="hero__actions">
					<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
					<a class="button button--ghost button--white" href="/pricing">See pricing</a>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     BOOKING FORM
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Call booking</p>
			<h2 class="section-heading">Your availability, on your own website</h2>
			<p class="section-lede">Set your weekly hours, the buffer between calls, the minimum notice you need and how far ahead people can book, under Client Octopus &rarr; Settings &rarr; Booking. Then add the <code>[clientoctopus_booking_form]</code> shortcode to any page, and visitors see your open slots and book one directly.</p>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     HOW IT WORKS
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">From booking to call</p>
			<h2 class="section-heading">Everything a booked call needs</h2>
			<p class="section-lede">Bookings are managed in the same place as your <a href="/wordpress-proposals">proposals</a>, <a href="/wordpress-invoicing">invoices</a> and clients.</p>

			<div class="card-grid card-grid-3 animated-up">

				<div class="card card--before stack">
					<span class="card__title text-indigo">Confirmations and reminders</span>
					<p>You and the client both get a confirmation email with a calendar invite and an “Add to Google Calendar” link, then a reminder an hour before the call.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Calendar sync</span>
					<p>Connect Google Calendar, Microsoft 365 or Outlook, or Apple iCloud. Your existing events block matching slots, so you’re never double-booked.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

				<div class="card card--before stack">
					<span class="card__title text-indigo">Bookings screen</span>
					<p>View, search and cancel booked calls from the Bookings screen in your WordPress admin.</p>
					<div><span class="badge badge--plan badge--pro">Pro</span> <span class="badge badge--plan badge--agency">Agency</span></div>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     CALENDAR SYNC
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Calendar sync</p>
			<h2 class="section-heading">Always in step with your real calendar</h2>
			<p class="section-lede">Every confirmed booking is pushed to each connected calendar as a real event, with your meeting link included. Syncing runs in the background roughly every 15 minutes, and a Sync now button pulls in the latest events straight away.</p>
			<p class="section-lede">Google and Microsoft connect with a one-click sign-in. Apple iCloud connects directly from your site with an app-specific password.</p>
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
						<li>Lead capture forms and a lead pipeline</li>
						<li>Unlimited proposals and invoices</li>
						<li>No call booking</li>
					</ul>
				</div>

				<div class="card card--before stack">
					<span class="badge badge--plan badge--pro">Pro</span>
					<ul class="card-list">
						<li>Booking form shortcode for any page</li>
						<li>Google, Outlook and iCloud calendar sync</li>
						<li>Confirmations, invites and 1-hour reminders</li>
					</ul>
				</div>

				<div class="card card--after stack">
					<span class="badge badge--plan badge--agency">Agency</span>
					<ul class="card-list">
						<li>Everything in Pro</li>
						<li>Team seats</li>
						<li>Projects, approvals and client messaging</li>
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
					<p class="faq-intro__lede">How call booking works in Client Octopus.</p>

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
			<h2>Turn website visitors into booked calls</h2>
			<p>Start free with proposals and invoices, then add call booking with Pro.</p>
			<div class="cta-strip__actions">
				<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				<a class="button button--ghost button--white" href="/docs#booking">Read the booking docs</a>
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

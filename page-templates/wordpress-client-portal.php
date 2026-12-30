<?php

/**
 * Feature page: WordPress Client Portal Plugin
 */

global $meta;

$meta->title = 'WordPress Client Portal Plugin - Client Octopus';
$meta->description = 'Give clients a branded portal on your own WordPress site to view proposals, pay invoices, see payments, approve work, download files and message you. No extra logins to remember.';
$meta->slug = 'wordpress-client-portal';

$faqs = [
	[
		'q' => 'Do my clients need to create an account?',
		'a' => 'No. Clients sign in with a one-time link sent to their email address, so there is nothing to set up or remember. Links are single-use and expire after 24 hours, and clients can set a password if they would rather sign in that way.',
	],
	[
		'q' => 'Does the portal run on my own domain?',
		'a' => 'Yes. The portal is part of your WordPress site, with the login page at /clientoctopus/login. There is no separate subdomain or hosted platform, and your client data stays in your own WordPress database.',
	],
	[
		'q' => 'Which plan includes the client portal?',
		'a' => 'Pro includes the Basic portal, where clients view and respond to proposals, see their invoices and check their payment history. Agency adds the Full portal, with projects, milestones, approvals, file downloads and messaging. On the Free plan, clients still view, accept and pay from secure links, just without a portal to sign in to.',
	],
	[
		'q' => 'Can I make the portal match my branding?',
		'a' => 'Yes. On the Appearance screen you can set the portal background, menu, heading, body text and accent colours, along with your fonts and logo, and see the result in a live preview before you save. You can also add a background image to the login screen.',
	],
	[
		'q' => 'What if a client is billed in more than one currency?',
		'a' => 'Each currency is listed on its own line rather than being added together, so a client never sees a misleading total. A client billed in one currency just sees a single figure.',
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

				<h1 class="text-white">A WordPress client portal your clients will actually use</h1>

				<p class="hero__lede text-white">Give every client one place on your own website to review proposals, pay invoices, check payments, approve work and message you. No new accounts to set up, no extra platform to pay for.</p>

				<div class="hero__actions">
					<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
					<a class="button button--ghost button--white" href="/pricing">See pricing</a>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     OVERVIEW
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Client Portal</p>
			<h2 class="section-heading">Everything your client needs, on your own website</h2>
			<p class="section-lede">Most client portals (<a href="/what-is-a-client-portal">what is a client portal?</a>) live on someone else's platform, with their branding and their login. Client Octopus adds a portal to the WordPress site you already own, so clients come to you, see your brand and find everything about their work in one place.</p>
		</div>
	</section>

	<section class="section section--feature pt-0">
		<div class="container">
			<div class="feature-showcase">
				<div class="feature-showcase__intro animated-up">
					<h3>One dashboard for every client</h3>
					<div class="feature-showcase__copy stack">
						<p>Clients see their proposals, invoices, payments and, on Agency, their projects as soon as they sign in. No more digging through old emails to find the latest version of a quote or the link to pay an invoice.</p>
						<p>Every page lives under your own domain, and you manage it all from the WordPress admin you already use.</p>
					</div>
				</div>
				<div class="feature-showcase__media animated-up">
					<a class="feature-showcase__frame js-screenshot-zoom" href="/static/images/screenshots/client-portal-dashboard.jpg" data-type="image" aria-label="View full-size screenshot: Client Octopus client portal dashboard">
						<div class="browser-frame">
							<div class="browser-frame__bar"><span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span></div>
							<img src="/static/images/screenshots/client-portal-dashboard.jpg" srcset="/static/images/screenshots/client-portal-dashboard-800.jpg 800w, /static/images/screenshots/client-portal-dashboard.jpg 1920w" sizes="(max-width: 768px) 100vw, 1300px" alt="Client Octopus client portal dashboard with estimates, payments and totals" width="1920" height="1009" fetchpriority="high" />
						</div>
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     SIGNING IN
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Signing in</p>
			<h2 class="section-heading">No passwords to forget</h2>
			<p class="section-lede">When a client accepts a proposal, they get an email with a secure sign-in link. One click and they are in. There is no account to create and nothing to remember.</p>
		</div>
	</section>

	<section class="section section--feature pt-0 bg-stone">
		<div class="container">
			<div class="feature__container">
				<div class="feature__content stack animated-up">
					<h3>Magic links, on your own domain</h3>
					<p>Sign-in links are single-use and expire after 24 hours. Clients who prefer a password can set one for future visits. The login page sits on your own site at <code>/clientoctopus/login</code>, with your logo and an optional background image of your choosing.</p>
					<p>If you add extra contacts to a client so they are copied in on emails, sign-in links still only go to the client's main email address, so access to the portal stays with the right person.</p>
				</div>
				<div class="feature__image animated-up">
					<a class="feature__zoom js-screenshot-zoom" href="/static/images/screenshots/client-email.jpg?v=2" data-type="image" aria-label="View full-size screenshot: Client Octopus email sent to a client">
						<img src="/static/images/screenshots/client-email.jpg?v=2" srcset="/static/images/screenshots/client-email-800.jpg 791w, /static/images/screenshots/client-email.jpg 1258w" sizes="(max-width: 768px) 100vw, 800px" alt="Client Octopus email sent to a client" width="1258" height="1272" loading="lazy" />
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     PROPOSALS, INVOICES, PAYMENTS
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Proposals, invoices and payments</p>
			<h2 class="section-heading">The paperwork, all in one place</h2>
			<p class="section-lede">Clients can review a proposal, accept it, decline it or ask for changes, then pay their invoices and download receipts, without hunting for the right email.</p>
		</div>
	</section>

	<section class="section section--feature pt-0">
		<div class="container">
			<div class="feature-showcase">
				<div class="feature-showcase__intro animated-up">
					<h3>A clear record of what has been agreed and paid</h3>
					<div class="feature-showcase__copy stack">
						<p>The Invoices page lists every invoice with its status, and clients can filter by sent, paid or overdue. The Payments page shows one list of everything a client has paid, with a single total, and each payment links to its invoice, its receipt or both.</p>
						<p>On Pro and Agency, a Pay Now button on each invoice takes card payment through Stripe or PayPal, and the invoice is marked paid automatically once the payment is confirmed.</p>
					</div>
				</div>
				<div class="feature-showcase__media animated-up">
					<a class="feature-showcase__frame js-screenshot-zoom" href="/static/images/screenshots/client-portal-invoices.jpg" data-type="image" aria-label="View full-size screenshot: Client Octopus client portal invoices page">
						<div class="browser-frame">
							<div class="browser-frame__bar"><span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span></div>
							<img src="/static/images/screenshots/client-portal-invoices.jpg" srcset="/static/images/screenshots/client-portal-invoices-800.jpg 800w, /static/images/screenshots/client-portal-invoices.jpg 1920w" sizes="(max-width: 768px) 100vw, 1300px" alt="Client Octopus client portal showing a client's paid and overdue invoices" width="1920" height="984" loading="lazy" />
						</div>
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     PROJECTS (AGENCY)
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Projects</p>
			<h2 class="section-heading">Approvals, files and messages, without the email chains</h2>
			<p class="section-lede">On the Agency plan, the portal becomes the home for the work itself. Clients follow progress, approve deliverables, download files and message your team, all tied to the right project.</p>
		</div>
	</section>

	<section class="section section--feature pt-0 bg-stone">
		<div class="container">
			<div class="feature-showcase">
				<div class="feature-showcase__intro animated-up">
					<h3>Keep every project conversation in one place</h3>
					<div class="feature-showcase__copy stack">
						<p>Clients see each project's milestones and status, approve or reject requests with a comment, and download the files you upload. Each project has its own message thread, with an unread indicator so clients can see at a glance where something new is waiting.</p>
						<p>Projects are created automatically when a proposal is accepted, or you can add one yourself for a client on a retainer or maintenance agreement.</p>
					</div>
				</div>
				<div class="feature-showcase__media animated-up">
					<a class="feature-showcase__frame js-screenshot-zoom" href="/static/images/screenshots/admin-project.jpg?v=1" data-type="image" aria-label="View full-size screenshot: Client Octopus project management">
						<div class="browser-frame">
							<div class="browser-frame__bar"><span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span></div>
							<img src="/static/images/screenshots/admin-project.jpg?v=1" srcset="/static/images/screenshots/admin-project-800.jpg 800w, /static/images/screenshots/admin-project.jpg 1920w" sizes="(max-width: 768px) 100vw, 1300px" alt="Client Octopus project with milestones, approvals and messages" width="1920" height="1493" loading="lazy" />
						</div>
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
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
			<h2 class="section-heading">Your portal, in your colours</h2>
			<p class="section-lede">Set the portal's background, menu, headings, text and accent colours on the Appearance screen and watch them update in a live preview. Nothing changes for your clients until you save.</p>
		</div>
	</section>

	<section class="section section--feature pt-0">
		<div class="container">
			<div class="feature-showcase">
				<div class="feature-showcase__intro animated-up">
					<h3>Readable, whatever colours you choose</h3>
					<div class="feature-showcase__copy stack">
						<p>The menu's text, icons and hover states are worked out from the colour you pick, so a dark menu stays readable. Every text colour is checked against the background it sits on and adjusted if your clients would struggle to read it.</p>
						<p>Leave the portal colours unset and it simply follows your proposal and invoice colours, so everything a client sees matches.</p>
					</div>
				</div>
				<div class="feature-showcase__media animated-up">
					<a class="feature-showcase__frame js-screenshot-zoom" href="/static/images/screenshots/admin-appearance-portal.jpg" data-type="image" aria-label="View full-size screenshot: Client Octopus Appearance settings for the client portal">
						<div class="browser-frame">
							<div class="browser-frame__bar"><span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span></div>
							<img src="/static/images/screenshots/admin-appearance-portal.jpg" srcset="/static/images/screenshots/admin-appearance-portal-800.jpg 800w, /static/images/screenshots/admin-appearance-portal.jpg 1920w" sizes="(max-width: 768px) 100vw, 1300px" alt="Client Octopus Appearance settings with a live preview of the client portal" width="1920" height="1034" loading="lazy" />
						</div>
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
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
						<li>Clients view and accept proposals from a secure link</li>
						<li>Clients view invoices from a secure link</li>
						<li>No portal to sign in to</li>
					</ul>
				</div>

				<div class="card card--before stack">
					<span class="badge badge--plan badge--pro">Pro</span>
					<ul class="card-list">
						<li>Basic portal with magic-link sign-in</li>
						<li>Proposals, invoices and payment history</li>
						<li>Pay Now through Stripe or PayPal</li>
					</ul>
				</div>

				<div class="card card--after stack">
					<span class="badge badge--plan badge--agency">Agency</span>
					<ul class="card-list">
						<li>Everything in the Basic portal</li>
						<li>Projects, milestones and approvals</li>
						<li>File downloads and client messaging</li>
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
					<p class="faq-intro__lede">How the Client Octopus client portal works.</p>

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
			<h2>Give your clients a better place to work with you</h2>
			<p>Start free, then add the client portal with Pro or Agency whenever you are ready.</p>
			<div class="cta-strip__actions">
				<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				<a class="button button--ghost button--white" href="/docs#client-portal">Read the portal docs</a>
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

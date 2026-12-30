<?php

/**
 * Homepage — Client Octopus
 */

global $meta;

$meta->title = 'How It Works - Client Octopus';
$meta->description = 'See how Client Octopus lets you capture leads, book calls, create proposals and invoices, collect payments, and manage your entire client workflow inside WordPress.';
$meta->slug = 'how-it-works';

get_header();

?>

<article>

	<!-- ═══════════════════════════════════════════════════════════════════════════
     HERO — Apple variant
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="hero section--gradient">
		<div class="container">
			<div class="hero__inner">

				<h1 class="text-white">Everything from proposal to delivery in one workflow</h1>

				<p class="hero__lede text-white">Client Octopus connects lead capture, booking, proposals, invoices, payments, projects, client communication, and delivery into one seamless system inside WordPress.</p>

				<div class="hero__actions">
					<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				</div>

			</div>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     LEAD CAPTURE & CALL BOOKING
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Lead Capture &amp; Call Booking</p>
			<h2 class="section-heading">Turn website visitors into leads and booked calls</h2>
			<p class="section-lede">Embed the <code>[clientoctopus_lead_form]</code> shortcode on any page and every inquiry lands directly in Client Octopus, instead of a separate form plugin you have to check on its own. Choose which fields to show and require, customise their labels, and add a consent line — available on every plan, including Free.</p>

			<p class="section-lede">Every submission appears in a dedicated Leads screen where you can track status, mark a lead as contacted, archive it, or convert it straight into a client record with one click. Optional Cloudflare Turnstile CAPTCHA and configurable submission rate limits help keep automated spam out, and you can turn on an automatic reply to whoever submits the form — including a direct link to book a call.</p>

			<p class="section-lede">On <strong>Pro and Agency</strong>, add the <code>[clientoctopus_booking_form]</code> shortcode and leads and clients can book a call based on your weekly availability, buffer time between calls, minimum notice, and how far in advance someone's allowed to book. Both of you get a confirmation email with a calendar invite (<code>.ics</code> attachment) and a one-click "Add to Google Calendar" link, followed by a reminder an hour before the call. Manage every booking — view, search, cancel — from a dedicated Bookings screen.</p>

			<p class="section-lede">Connect <strong>Google Calendar</strong>, <strong>Microsoft 365/Outlook</strong>, or <strong>Apple iCloud</strong> to sync both ways: existing events on your calendar automatically block matching slots in your availability (shown with their real event title), and every confirmed booking is pushed out to every connected calendar as a real event, including your meeting link — no manually adding calls to your calendar ever again.</p>
		</div>
	</section>


	<!-- ═══════════════════════════════════════════════════════════════════════════
     REPLACES — Before vs After
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Proposals</p>
			<h2 class="section-heading">Create proposals that look professional and close faster</h2>
			<p class="section-lede">Build polished client proposals in minutes with a guided workflow, reusable templates, automated pricing calculations, and AI-assisted writing. Send proposals through a branded client experience where clients can review, request changes, accept, and pay, all from a secure link without needing an account.</p>

			<p class="section-lede">Client Octopus handles the entire proposal lifecycle for you, from draft to payment, with built-in tracking, automated notifications, Stripe or PayPal integration, and seamless project creation when work is approved.</p>

			<p class="section-lede">Pricing isn't limited to a single flat total either. Switch a proposal to <strong>Package Selector</strong> pricing to offer unlimited tiers — each with its own line items — plus optional add-ons, and let the client pick what fits as the total recalculates live. Or set a proposal to <strong>Recurring billing</strong> instead of a one-off payment, and the moment it's accepted, Client Octopus automatically creates a Recurring Invoice profile to handle billing from there on.</p>

			<div class="section-cta">
				<a class="button button--ghost" href="/wordpress-proposals">Explore proposals</a>
			</div>
		</div>
	</section>


	<section class="section section--feature pt-0 bg-stone">
		<div class="container">
			<div class="feature__container">
				<div class="feature__content stack animated-up">
					<h3>Build proposals in minutes</h3>
					<p>Client Octopus includes a guided 5-step proposal builder with customisable templates, AI-assisted writing, and drag-and-drop content sections to help you create polished proposals quickly. It also supports dynamic pricing with VAT, discounts, deposits, and multi-currency handling to keep every proposal accurate and client-ready.</p>
				</div>
				<div class="feature__image animated-up">
					<a class="feature__zoom js-screenshot-zoom" href="/static/images/screenshots/proposal-template-wizard.jpg?v=1" data-type="image" aria-label="View full-size screenshot: Wordpress plugin Client Octopus proposal builder">
						<img src="/static/images/screenshots/proposal-template-wizard.jpg?v=1" srcset="/static/images/screenshots/proposal-template-wizard-800.jpg 782w, /static/images/screenshots/proposal-template-wizard.jpg 1675w" sizes="(max-width: 768px) 100vw, 900px" alt="Wordpress plugin Client Octopus proposal builder" width="1675" height="1712" fetchpriority="high" />
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>

	<section class="section section--feature pt-0 bg-stone">
		<div class="container">
			<div class="feature__container feature__container-right">
				<div class="feature__content stack animated-up">
					<h3>Give clients a smoother approval experience</h3>
					<p>Client Octopus lets you securely share proposals via email with one click, where clients can accept, decline, or request revisions, with Stripe or PayPal payments available on acceptance. It also provides real-time proposal status tracking, email notifications, and fully mobile-friendly proposal pages for a smooth client experience across devices.</p>
				</div>
				<div class="feature__image animated-up">
					<a class="feature__zoom js-screenshot-zoom" href="/static/images/screenshots/client-proposal.jpg?v=2" data-type="image" aria-label="View full-size screenshot: Wordpress plugin Client Octopus proposal example">
						<div class="browser-frame">
						<div class="browser-frame__bar">
							<span class="browser-dot"></span>
							<span class="browser-dot"></span>
							<span class="browser-dot"></span>
							<!-- <span class="browser-frame__url">wpClient Octopus.co.uk/wp-admin/admin.php?page=Client Octopus</span> -->
						</div>
						<div class="browser-frame__content">
							<img src="/static/images/screenshots/client-proposal.jpg?v=2" srcset="/static/images/screenshots/client-proposal-800.jpg 361w, /static/images/screenshots/client-proposal.jpg 1600w" sizes="(max-width: 768px) 100vw, 900px" alt="Wordpress plugin Client Octopus proposal example" width="1600" height="3538" loading="lazy" />
						</div>
					</div>
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
					<!-- <img src="/static/images/screenshots/client-proposal.jpg?v=1" alt="WP Mailblox editor" width="1920" height="1080" /> -->
				</div>
			</div>
		</div>
	</section>


	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Appearance</p>
			<h2 class="section-heading">Make every proposal, invoice and email look like yours</h2>
			<p class="section-lede">Choose your fonts and colours on one screen and watch them update on a sample proposal, invoice, email and client portal as you go. Nothing changes for your clients until you save, and it's included on every plan, including Free.</p>

			<p class="section-lede">Your choices apply everywhere your clients look, so the proposal they read, the invoice they pay and the emails they receive always match.</p>
		</div>
	</section>


	<section class="section section--feature pt-0">
		<div class="container">
			<div class="feature-showcase">
				<div class="feature-showcase__intro animated-up">
					<h3>Your brand, previewed live</h3>
					<div class="feature-showcase__copy stack">
						<p>Pick a heading and body font from fifteen families, set your text size, and choose the colours for your proposals, invoices, client portal and emails. Switch between the Proposal, Invoice, Email and Portal previews, on desktop or mobile, to see exactly what your client will see.</p>
						<p>Every text colour is checked against the background it sits on, so a combination your clients can't read is adjusted for you. Add a second logo for dark backgrounds and set dark mode colours for your emails, so your brand still looks right on every device. Fonts are served from your own site, with no requests to Google.</p>
					</div>
				</div>
				<div class="feature-showcase__media animated-up">
					<a class="feature-showcase__frame js-screenshot-zoom" href="/static/images/screenshots/admin-appearance.jpg?v=1" data-type="image" aria-label="View full-size screenshot: Wordpress plugin Client Octopus appearance settings with live proposal preview">
						<div class="browser-frame">
							<div class="browser-frame__bar"><span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span></div>
							<img src="/static/images/screenshots/admin-appearance.jpg?v=1" srcset="/static/images/screenshots/admin-appearance-800.jpg 800w, /static/images/screenshots/admin-appearance.jpg 1920w" sizes="(max-width: 768px) 100vw, 1300px" alt="Wordpress plugin Client Octopus appearance settings with live proposal preview" width="1920" height="1055" loading="lazy" />
						</div>
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Payments</p>
			<h2 class="section-heading">Get paid faster without leaving WordPress</h2>
			<p class="section-lede">Turn accepted proposals into real payments instantly with built-in Stripe or PayPal integration, automated deposit handling, and seamless client checkout flows. Client Octopus keeps proposals, invoices, payment requests, and project balances connected in one system, so you always know what's been paid, what's outstanding, and what happens next.</p>

			<p class="section-lede">From deposits to final balances, the payment experience is designed to feel simple for clients and effortless for you.</p>
		</div>
	</section>


	<section class="section section--feature pt-0 bg-stone">
		<div class="container">
			<div class="feature__container">
				<div class="feature__content stack animated-up">
					<h3>A smoother payment experience for you and your clients</h3>
					<p>Clients can review pricing, pay deposits or final balances, download receipts, and complete the entire approval process directly from their proposal or client portal, without confusing payment links or endless email follow-ups.</p>
					<p>Automatic payment tracking, receipt generation, and email notifications keep every stage of the payment lifecycle organised for both sides. If a payment is declined, expires, is cancelled, or needs extra verification from the client's bank, both of you are notified automatically instead of being left wondering what happened.</p>
				</div>
				<div class="feature__image animated-up">
					<a class="feature__zoom js-screenshot-zoom" href="/static/images/screenshots/client-payment-confirmed.jpg?v=1" data-type="image" aria-label="View full-size screenshot: Wordpress plugin Client Octopus payment confirmation">
						<img src="/static/images/screenshots/client-payment-confirmed.jpg?v=1" srcset="/static/images/screenshots/client-payment-confirmed-800.jpg 714w, /static/images/screenshots/client-payment-confirmed.jpg 1675w" sizes="(max-width: 768px) 100vw, 900px" alt="Wordpress plugin Client Octopus payment confirmation" width="1675" height="2310" loading="lazy" />
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Invoices</p>
			<h2 class="section-heading">Send invoices without waiting on a proposal</h2>
			<p class="section-lede">Standalone invoices are a separate workflow from proposals, available on every plan including Free. Assign a client, add line items with VAT and discounts, and send an auto-numbered invoice directly to their inbox, with no proposal required first.</p>

			<p class="section-lede">Clients pay how it suits your plan: mark invoices as paid manually once a bank transfer lands, or let the "Pay Now" button — powered by Stripe or PayPal, whichever you've connected — collect payment automatically and update the invoice status for you.</p>

			<p class="section-lede">Bill the same client on a schedule? Set up a recurring profile — weekly, monthly, quarterly, or yearly — and Client Octopus generates and sends a fresh invoice automatically every cycle, with each one still paid individually through the same Pay Now flow by default.</p>

			<p class="section-lede">On Pro and Agency, opt a recurring profile into <strong>Auto-charge</strong> instead, and Client Octopus charges the client's saved Stripe or PayPal payment method automatically each cycle — no Pay Now link needed. The first invoice is always paid manually to securely save the payment method; if a later charge fails, the client is notified and it's retried automatically, with the profile pausing itself for you to follow up after repeated failures. Use Xero? On Agency, <a href="/xero-integration">invoices can be sent straight to Xero</a>.</p>

			<div class="section-cta">
				<a class="button button--ghost" href="/wordpress-invoicing">Explore invoicing</a>
			</div>
		</div>
	</section>


	<section class="section section--feature pt-0">
		<div class="container">
			<div class="feature__container feature__container-right">
				<div class="feature__content stack animated-up">
					<h3>A dedicated invoice page your clients can pay from</h3>
					<p>Clients open their invoice at a secure link (no login required) and see a clean, itemised breakdown with VAT, discounts, and the due date. The page supports browser printing to a tidy A4 layout, so clients who need a paper or PDF copy for their own records are covered too.</p>
					<p>On Pro and Agency, a "Pay Now" button creates a checkout session on demand with your active payment provider — Stripe or PayPal. Once the provider confirms payment, the invoice is automatically marked paid via webhook, with no manual reconciliation needed.</p>
				</div>
				<div class="feature__image animated-up">
					<a class="feature__zoom js-screenshot-zoom" href="/static/images/screenshots/client-invoice.jpg" data-type="image" aria-label="View full-size screenshot: Wordpress plugin Client Octopus client-facing invoice page">
						<img src="/static/images/screenshots/client-invoice.jpg" alt="Wordpress plugin Client Octopus client-facing invoice page" width="1060" height="1059" loading="lazy" />
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Client Portal</p>
			<h2 class="section-heading">Give clients a professional portal they'll actually use</h2>
			<p class="section-lede">Client Octopus includes a dedicated client portal where clients can view proposals, track project progress, upload files, review deliverables, download receipts, and stay connected throughout the entire project lifecycle.</p>
			<p class="section-lede">Instead of relying on scattered email threads and shared folders, clients get one branded space to access everything related to their work, directly inside your WordPress site.</p>

			<div class="section-cta">
				<a class="button button--ghost" href="/wordpress-client-portal">Explore the client portal</a>
			</div>
		</div>
	</section>


	<section class="section section--feature pt-0 bg-stone">
		<div class="container">
			<div class="feature-showcase">
				<div class="feature-showcase__intro animated-up">
					<h3>Everything clients need, in one place</h3>
					<div class="feature-showcase__copy stack">
						<p>Clients can log in to a clean, branded portal to review proposals, approve deliverables, send messages, access shared files, and manage payments without needing separate tools or accounts across multiple platforms.</p>
						<p>The portal keeps communication, project activity, files, and approvals organised in one streamlined experience that feels modern, professional, and easy to use.</p>
					</div>
				</div>
				<div class="feature-showcase__media animated-up">
					<a class="feature-showcase__frame js-screenshot-zoom" href="/static/images/screenshots/client-dashboard.jpg?v=2" data-type="image" aria-label="View full-size screenshot: Wordpress plugin Client Octopus client dashboard">
						<div class="browser-frame">
							<div class="browser-frame__bar"><span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span></div>
							<img src="/static/images/screenshots/client-dashboard.jpg?v=2" srcset="/static/images/screenshots/client-dashboard-800.jpg 800w, /static/images/screenshots/client-dashboard.jpg 1920w" sizes="(max-width: 768px) 100vw, 1300px" alt="Wordpress plugin Client Octopus client dashboard" width="1920" height="1197" loading="lazy" />
						</div>
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Projects</p>
			<h2 class="section-heading">Keep every client project organised in one place</h2>
			<p class="section-lede">When a proposal is accepted, Client Octopus automatically creates a project workspace where you can manage progress, track activity, communicate with clients, and keep everything related to the job connected in one system.</p>

			<p class="section-lede">Instead of juggling email threads, shared drives, and separate project tools, every project stays organised inside your WordPress dashboard, from kickoff to final delivery.</p>
		</div>
	</section>


	<section class="section section--feature pt-0">
		<div class="container">
			<div class="feature-showcase">
				<div class="feature-showcase__intro animated-up">
					<h3>Approved work becomes a project</h3>
					<div class="feature-showcase__copy stack">
						<p>Accepted proposals instantly become active projects with timelines, activity tracking, client messaging, file management, and status updates already connected. Your team and clients always know what's happening, what's been delivered, and what still needs attention.</p>
						<p>Everything stays centralised, searchable, and tied to the original proposal and payment history, giving you a cleaner workflow and a more professional client experience.</p>
					</div>
				</div>
				<div class="feature-showcase__media animated-up">
					<a class="feature-showcase__frame js-screenshot-zoom" href="/static/images/screenshots/admin-project.jpg?v=1" data-type="image" aria-label="View full-size screenshot: Wordpress plugin Client Octopus project interface">
						<div class="browser-frame">
							<div class="browser-frame__bar"><span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span></div>
							<img src="/static/images/screenshots/admin-project.jpg?v=1" srcset="/static/images/screenshots/admin-project-800.jpg 800w, /static/images/screenshots/admin-project.jpg 1920w" sizes="(max-width: 768px) 100vw, 1300px" alt="Wordpress plugin Client Octopus project interface" width="1920" height="1493" loading="lazy" />
						</div>
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Notifications</p>
			<h2 class="section-heading">Keep clients informed automatically at every stage</h2>
			<p class="section-lede">Client Octopus sends automated email notifications throughout the entire client lifecycle, from proposal delivery and payment confirmations to project updates, approval requests, and completed work notifications.</p>

			<p class="section-lede">Every interaction stays clear, professional, and timely without requiring manual follow-ups or repetitive admin work.</p>
		</div>
	</section>


	<section class="section section--feature pt-0 bg-stone">
		<div class="container">
			<div class="feature__container">
				<div class="feature__content stack animated-up">
					<h3>Professional communication without the constant follow-ups</h3>
					<p>Clients automatically receive branded email notifications whenever proposals are viewed, payments are completed, files are shared, approvals are requested, or project statuses change, helping projects move forward without missed messages or confusion.</p>

					<p>For you, that means fewer manual emails, fewer “just checking in” conversations, and a smoother experience for everyone involved.</p>
				</div>
				<div class="feature__image animated-up">
					<a class="feature__zoom js-screenshot-zoom" href="/static/images/screenshots/client-email.jpg?v=2" data-type="image" aria-label="View full-size screenshot: Wordpress plugin Client Octopus email notification">
						<img src="/static/images/screenshots/client-email.jpg?v=2" srcset="/static/images/screenshots/client-email-800.jpg 791w, /static/images/screenshots/client-email.jpg 1675w" sizes="(max-width: 768px) 100vw, 900px" alt="Wordpress plugin Client Octopus email notification" width="1675" height="1858" loading="lazy" />
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<section class="section section--feature">
		<div class="container animated-up">
			<p class="section-eyebrow">Analytics</p>
			<h2 class="section-heading">Understand how your business is performing at a glance</h2>
			<p class="section-lede">Client Octopus gives you a clear overview of your proposal pipeline, revenue, and conversion performance so you can understand how your business is growing over time. Track proposal acceptance rates, monitor revenue trends, measure average time-to-close, and see how efficiently proposals are turning into paid work.</p>

			<p class="section-lede">Everything is centralised into one reporting dashboard designed specifically for freelancers and agencies managing client projects inside WordPress.</p>
		</div>
	</section>


	<section class="section section--feature pt-0">
		<div class="container">
			<div class="feature-showcase">
				<div class="feature-showcase__intro animated-up">
					<h3>See how your business is growing</h3>
					<div class="feature-showcase__copy stack">
						<p>View revenue over time, proposal conversion rates, average close times, recent activity, and proposal performance through a clean analytics dashboard with filters for this week, month, or year.</p>
						<p>Client Octopus also lets you export reporting data as CSV files, making it easy to share insights, analyse performance externally, or keep records for your business reporting workflows.</p>
					</div>
				</div>
				<div class="feature-showcase__media animated-up">
					<a class="feature-showcase__frame js-screenshot-zoom" href="/static/images/screenshots/admin-analytics.jpg?v=1" data-type="image" aria-label="View full-size screenshot: Wordpress plugin Client Octopus analytics interface">
						<div class="browser-frame">
							<div class="browser-frame__bar"><span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span></div>
							<img src="/static/images/screenshots/admin-analytics.jpg?v=1" srcset="/static/images/screenshots/admin-analytics-800.jpg 800w, /static/images/screenshots/admin-analytics.jpg 1920w" sizes="(max-width: 768px) 100vw, 1300px" alt="Wordpress plugin Client Octopus analytics interface" width="1920" height="1663" loading="lazy" />
						</div>
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<section class="section section--feature bg-stone">
		<div class="container animated-up">
			<p class="section-eyebrow">Webhooks & Automation</p>
			<h2 class="section-heading">Connect Client Octopus to the tools you already use</h2>
			<p class="section-lede">Client Octopus includes webhook and automation support so every key action in your workflow can trigger external tools, internal systems, or third-party integrations. From proposal creation and acceptance to payments, project updates, and completion events, you can automate your entire client lifecycle without manual intervention.</p>

			<p class="section-lede">Build workflows that connect Client Octopus to your existing stack and remove repetitive admin work from your day-to-day process.</p>
		</div>
	</section>


	<section class="section section--feature pt-0 bg-stone">
		<div class="container">
			<div class="feature-showcase">
				<div class="feature-showcase__intro animated-up">
					<h3>Automate your workflow end to end</h3>
					<div class="feature-showcase__copy stack">
						<p>Trigger real-time webhooks when proposals are sent, viewed, accepted, or declined, when payments are completed, or when projects are created and updated. Connect Client Octopus to tools like Zapier, CRMs, project management platforms, spreadsheets, and internal systems to automate your entire workflow.</p>
						<p>With flexible event-based automation, Client Octopus becomes the central source of truth for your entire client workflow, powering everything from onboarding to delivery without manual updates.</p>
					</div>
				</div>
				<div class="feature-showcase__media animated-up">
					<a class="feature-showcase__frame js-screenshot-zoom" href="/static/images/screenshots/admin-webhooks.jpg?v=1" data-type="image" aria-label="View full-size screenshot: Wordpress plugin Client Octopus webhooks interface">
						<div class="browser-frame">
							<div class="browser-frame__bar"><span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span></div>
							<img src="/static/images/screenshots/admin-webhooks.jpg?v=1" srcset="/static/images/screenshots/admin-webhooks-800.jpg 800w, /static/images/screenshots/admin-webhooks.jpg 1920w" sizes="(max-width: 768px) 100vw, 1300px" alt="Wordpress plugin Client Octopus webhooks interface" width="1920" height="1107" loading="lazy" />
						</div>
						<span class="screenshot-zoom-hint" aria-hidden="true"><iconify-icon icon="lucide:maximize-2" width="14" height="14"></iconify-icon> Click to enlarge</span>
					</a>
				</div>
			</div>
		</div>
	</section>


	<?php get_template_part( 'related-links' ); ?>


	<section class="section section--cta-strip section--gradient">
		<div class="container animated-up">

			<h2>Ready to streamline your client workflow?</h2>
			<p>Join freelancers and agencies using Client Octopus to manage proposals, payments, projects, and delivery from one connected platform.</p>

			<div class="cta-strip__actions">
				<a class="button button--primary plan-button" data-plan-id="48154" href="#">Get Client Octopus free</a>
				<a class="button button--ghost button--white" href="/pricing">See pricing</a>
			</div>

		</div>
	</section>


</article>

<?php get_footer(); ?>
<?php

/**
 * The pricing tiers, with the monthly/annual toggle.
 * Shared by the home page (#pricing) and /pricing, so the two never disagree.
 */

?>
	<!-- ═══════════════════════════════════════════════════════════════════════════
     PRICING — 3 tiers
════════════════════════════════════════════════════════════════════════════════ -->

	<section class="section section--pricing menu-section bg-stone" id="pricing">
		<div class="container animated-up">

			<p class="section-eyebrow">Pricing</p>
			<h2 class="section-heading">Simple pricing that scales with your business</h2>
			<p class="section-lede">Whether you're sending your first proposal or managing multiple client projects, Client Octopus grows with your workflow.</p>

			<div class="cf-billing-toggle">
				<span class="cf-billing-toggle__label">Monthly</span>
				<button class="cf-billing-toggle__switch" id="js-billing-toggle" role="switch" aria-checked="false" aria-label="Toggle annual billing">
					<span class="cf-billing-toggle__knob"></span>
				</button>
				<span class="cf-billing-toggle__label">Annually</span>
			</div>
			<p class="cf-billing-toggle__save">Pay annually and save up to 26%</p>

			<div class="cf-pricing-grid" id="js-pricing-grid">

				<!-- FREE -->
				<div class="cf-pricing-tier">
					<span class="cf-pricing-tier__name">Free (Forever)</span>
					<div class="cf-pricing-tier__month-price"><span><sup>&dollar;</sup>0</span></div>
					<div class="cf-pricing-tier__year-price"><span><sup>&dollar;</sup>0</span></div>
					<hr class="cf-pricing-divider">
					<ul class="cf-pricing-features">
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Lead Capture</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Sales pipeline with deal values</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Unlimited proposals</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Proposal builder</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Package Selector pricing</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Payment Plans</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Client Tags</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Multiple contacts per client</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> 1 team seat</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Track viewed, accepted, and declined proposals</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Collect client feedback and revisions</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Automated status notification emails</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Standalone invoices</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Recurring invoices</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Accounting export with per-line VAT</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Custom fonts &amp; colours, with live preview</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Automated proposal reminders</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Client e-signature</li>
					</ul>
					<a class="button button--ghost plan-button" data-plan-id="48154" style="width:100%; justify-content:center;" href="#">Download free</a>
				</div>

				<!-- PRO -->
				<div class="cf-pricing-tier cf-pricing-tier--featured">
					<span class="cf-pricing-tier__pill">Most popular</span>
					<span class="cf-pricing-tier__name">Pro</span>
					<div class="cf-pricing-tier__month-price"><span><sup>&dollar;</sup>9.99</span><span class="cf-pricing-tier__period">/ month</span></div>
					<div class="cf-pricing-tier__year-price"><span><sup>&dollar;</sup>89</span><span class="cf-pricing-tier__period">/ year</span><span class="cf-save-badge">Save 26%</span></div>
					<hr class="cf-pricing-divider">
					<p class="cf-pricing-features__intro">Everything in Free, plus:</p>
					<ul class="cf-pricing-features">
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Client portal</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Call Booking</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Calendar Sync</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Stripe or PayPal payments</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> "Pay Now" on invoices</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Auto-charge recurring invoices</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Analytics</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Time tracking & hourly billing</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Automated testimonial request</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> 100 AI requests/month</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Email support</li>
					</ul>
					<a class="button button--primary plan-button" data-plan-id="48155" style="width:100%; justify-content:center;" href="#">Get Pro</a>
				</div>

				<!-- AGENCY -->
				<div class="cf-pricing-tier">
					<span class="cf-pricing-tier__name">Agency</span>
					<div class="cf-pricing-tier__month-price"><span><sup>&dollar;</sup>24.99</span><span class="cf-pricing-tier__period">/ month</span></div>
					<div class="cf-pricing-tier__year-price"><span><sup>&dollar;</sup>229</span><span class="cf-pricing-tier__period">/ year</span><span class="cf-save-badge">Save 24%</span></div>
					<hr class="cf-pricing-divider">
					<p class="cf-pricing-features__intro">Everything in Pro, plus:</p>
					<ul class="cf-pricing-features">
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> 10 team seats (up from 1)</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Team timesheets</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> 500 AI requests/month</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Priority email support</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Project &amp; milestone management</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Approval workflows</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> Client messaging</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> File uploads</li>
						<li><span class="cf-check"><iconify-icon icon="lucide:check" width="12" height="12"></iconify-icon></span> <a href="/xero-integration">Xero sync</a></li>
					</ul>
					<a class="button button--ghost plan-button" data-plan-id="48156" style="width:100%; justify-content:center;" href="#">Get Agency</a>
				</div>

			</div>

		</div>
	</section>

<?php

/**
 * Changelog page.
 */

global $meta;

$meta->title = 'Changelog — Client Octopus';
$meta->description = 'Client Octopus changelog — track new features, improvements, and bug fixes across all releases of the WordPress plugin.';$meta->slug = 'changelog';

get_header();

?>

<article>

	<div class="sections-header section section--gradient">
		<div class="container">
			<div class="animated-up">
				<h1 class="text-white">Changelog</h1>
				<p style="color: rgba(255,255,255,0.75);">Version history and release notes for Client Octopus.</p>
			</div>
		</div>
	</div>

	<div class="section section-changelog">
		<div class="container small-text-container">
			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.5.1</h2>
					<span class="changelog-entry__date">December 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>UAE Dirham (AED). Analytics converts it through its fixed US dollar rate, as the exchange-rate service does not quote it</li>
						<li>An email to you when a payment arrives for an invoice or proposal that was already paid, cancelled or declined, for example a client paying from two tabs, so you can refund it in Stripe or PayPal</li>
						<li>Refunds you make in Stripe or PayPal now come off your revenue in Analytics, the Analytics CSV, a client's Total Paid and the invoice list, and you get an email about each one. Nothing is billed again: a refunded invoice still shows as paid. Add the charge.refunded event to your Stripe webhook, or PAYMENT.CAPTURE.REFUNDED to your PayPal webhook, to turn this on</li>
					</ul>

					<h3>Tweaks</h3>
					<ul>
						<li>Exchange rates are now fetched from Frankfurter's current address, api.frankfurter.dev. The old address only redirects there</li>
						<li>With PayPal selected, invoices and proposals in a currency PayPal does not take (INR, ZAR, KRW, AED) no longer show a Pay Now button that could only fail. Settings &rarr; Payments and each editor's currency picker now warn you about it</li>
						<li>Updated to the current Stripe API version. Checkout stays card-only, with Apple Pay and Google Pay where the client's device supports them</li>
						<li>AI writing tools now limit how much text one request can send: 12,000 characters per section, 2,000 for a Generate brief. The Generate box shows a character count</li>
					</ul>

					<h3>Fixes</h3>
					<ul>
						<li>A payment confirmed by Stripe or PayPal and by the client's return page at the same moment could be processed twice: two payment emails, two portal invites, a duplicate deposit invoice and doubled revenue in Analytics. Each payment is now processed once</li>
						<li>The payment.completed webhook was sent twice for every proposal payment</li>
						<li>A proposal now stays open for the whole of its expiry date, in your site's timezone. It used to close at the start of that day, while still showing the Accept button</li>
						<li>A proposal could still be paid after its expiry date, until the nightly check marked it expired</li>
						<li>The expiry warning email sent to clients when no "Proposal expiring soon" automation is set up went to the wrong address</li>
						<li>Two overlapping scheduled runs could create and charge a recurring invoice twice, and recurring invoices could go out a day early or late depending on the database timezone</li>
						<li>Someone retrying a rate-limited action, such as a booking or sign-in, could stay locked out well past the stated limit, because each attempt restarted the wait</li>
						<li>A recurring invoice set to end on a date, or never, could not be saved ("Invalid parameter(s): max_occurrences"). Only "After N invoices" worked</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.5.0</h2>
					<span class="changelog-entry__date">December 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>An Appearance screen, on every plan including Free, with a live preview of a sample proposal, invoice, email and client portal that updates as you change anything. Nothing changes for your clients until you save. Choose the heading and body font from fifteen families, six of them web-safe fonts that need no download and are the ones most mail apps show as chosen, a Compact, Default or Relaxed text size, and the accent, page, document, heading and body-text colours. Everything applies to the proposal, the invoice, the client portal and the emails your clients receive, so the four cannot disagree. Fonts are served from your own site, so no request is made to Google or any other third party. Leave it alone and nothing changes: every default is the colour and size the documents already used</li>
						<li>Portal Background, Portal Menu Colour and Portal Menu Item Colour, for accounts with the client portal. The menu's text, icons, dividers and hover states are worked out from the colour you pick rather than set separately, so a dark menu stays readable. The portal's panels and text follow the document colours above unless you set the portal's own, below, because a client reads their proposal and invoice inside those panels</li>
						<li>Portal Heading Colour, Portal Body Text Colour and Portal Accent Colour, for accounts with the client portal. Headings, body text, table values and links follow these where set, so the portal can be coloured in its own right rather than only inheriting from the documents. Leave them unset and it inherits exactly as before</li>
						<li>Email Background (Dark Mode) and Email Card Background (Dark Mode). Your client still receives one email, not two: the colours you picked are what an ordinary mail client shows, and the dark pair is applied on top only for a reader whose device is set to dark mode. Each email background has its own dark counterpart, so a dark email is a colour you chose rather than whatever the mail client decides to do to it, and the text, rules and tinted panels inside are adjusted to match. Leave the dark fields unset and your emails are exactly as they were</li>
						<li>Logo for dark backgrounds: an optional second logo, used wherever your main one would otherwise sit on a dark surface, such as a dark proposal or invoice header, a dark portal menu, and a dark-mode email. Without one, a logo on a dark-mode email background is given a white plate to sit on rather than disappearing into it</li>
						<li>Email colours of their own. They follow the document until you set them, so an email cannot disagree with the proposal it links to unless you choose that. Email Body Text Colour covers all of an email's text, including names, amounts, labels and the footer, and that text stays readable on a dark email card</li>
						<li>Every text colour is checked against the background it will actually sit on. A pairing that cannot be read there is adjusted until it can, and the Appearance screen shows each colour's contrast and tells you when one has been adjusted rather than appearing to apply it. A readable combination is left exactly as you set it</li>
						<li>Log time against a specific milestone, not just a client and project. Pick the milestone on the timer or when adding an entry by hand and it is stored with the hours. The list only offers milestones from the project you have selected, so time cannot be attributed to another job</li>
						<li>Export your invoices as a file your accounting system can import. Unlike the existing CSV, which is a one-line-per-invoice summary, this one has a row per invoice line with the tax code and account code each line needs, which is what Xero and similar actually require. Sent, paid and overdue invoices are included; drafts are not, because their figures can still change</li>
						<li>An Accounting tab in Settings, where you tell Client Octopus which code your accounting system uses for each of your VAT rates and which account your sales post to. It lists only the VAT rates your own invoices actually use. Nothing is filled in for you on purpose, because a wrong tax code would put the wrong VAT in your accounts, and an invoice using a rate you have not mapped is left out of the export rather than exported with a guess</li>
						<li>Clients can now carry a billing address and a VAT number, on the client's own record. Both appear in the client's data export and are removed by an erasure request, like every other personal detail. They are optional, and they are what an accounting export needs in order to identify the customer. Where set, they also print in the Billed To block on the invoice your client sees, which is what a VAT invoice to a business customer is expected to carry</li>
						<li>Set a different VAT rate on each invoice line. Tick "Set VAT per line" in the invoice editor and each line gets its own rate, so an invoice can mix standard-rated work with something zero-rated and still show the right VAT. The client's invoice gains a VAT column and lists the VAT for each rate separately, with the zero-rated amount stated, so the figures add up on the page. Invoices with a single rate are unchanged</li>
						<li>Connect Xero and send your invoices to it (Agency). Sent, paid and overdue invoices are created in Xero as drafts for you to approve. Nothing is deleted, and nothing already in your accounts is changed. Automatic sending is off until you turn it on, so connecting to read your tax codes does not start writing to your books. An invoice already in Xero is never sent twice, even if the connection drops mid-send</li>
						<li>Your real tax codes are read from Xero, so the Accounting tab offers a list to choose from instead of a box to type in. It also checks what you have already set and tells you if a code does not exist in your organisation, is an expenses code on what are sales invoices, or is mapped to a rate it does not match. Only codes that can be used on a sales invoice are offered: a UK organisation has fifteen tax rates, eleven of them showing 0%, and only one of those is right for a zero-rated sale</li>
						<li>An invoice that cannot be sent is listed with the reason, before you send anything. A rate you have not mapped, or a currency your Xero organisation is not set up for, means that invoice is skipped rather than sent with a guess, and the Accounting tab now shows how many are in Xero, how many are waiting, and which will be skipped and why</li>
						<li>A warning when scheduled tasks stop running. Recurring invoices, overdue marking, payment reconciliation, calendar sync and Xero sync all depend on WordPress cron, which only fires when someone visits the site, so on a quiet site they can stop with nothing to show for it. If they have not run for over an hour you now get told, along with what to ask your host for</li>
						<li>Create a project for a client who has not signed a proposal. A project could previously only come into being when a client accepted one, so a client on a retainer or an ongoing maintenance agreement could not be given a project at all, and messages, milestones, files and approvals all hang off a project. There is now a New project button on the Projects tab of the client's record</li>
					</ul>

					<h3>Tweaks</h3>
					<ul>
						<li>Analytics now leads with revenue net of VAT, with the VAT-inclusive figure shown beneath it. The headline number was previously the gross amount, which is not what revenue usually means and is not what an accounting system reports, so the two would never have agreed</li>
					</ul>

					<h3>Fixes</h3>
					<ul>
						<li>The muted and secondary text on proposals, invoices and the client portal is now dark enough to meet the AA contrast standard. Several of the default greys, used for labels, captions, table headings and totals, sat below it, which is hardest on anyone reading on a phone outdoors. Colours you have set yourself are untouched</li>
						<li>A payment taken through PayPal is now reconciled when the confirmation from PayPal never arrives. The check that runs every 15 minutes to catch this only ever ran for Stripe, so on an account set up with PayPal a completed payment could sit as pending indefinitely with nothing to clear it. Stripe accounts are unaffected</li>
						<li>A client can now respond to an approval request on a project marked complete but not yet fully paid. Two rules disagreed about what complete meant, one counting payment and the other not, so the client was blocked at exactly the point you still need an answer from them</li>
						<li>The client portal no longer adds different currencies together in the amount outstanding. A client with work billed in more than one currency saw a single total labelled with whichever currency happened to come first. Each currency is now listed on its own line, and a client billed in one currency still sees a plain figure</li>
						<li>Invoices from a payment plan now show the VAT. The plan total already included it, but each instalment invoice was issued showing no VAT at all. The instalments still add up to exactly the plan total. Plans with no VAT rate are unchanged, and invoices already sent are left as they are</li>
						<li>Images in a proposal no longer run off the page when the client clicks Download PDF. A large image printed at its full size, wider than the text, and was cut off at the right-hand edge, worst on images set to 80% or 50% width. Each image now stays within its set width and is centred, and the proposal on screen is unchanged</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.4.8</h2>
					<span class="changelog-entry__date">November 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>Fixes</h3>
					<ul>
						<li>The "Pay Now" button now shows on invoices for accounts using PayPal. It previously appeared only when Stripe was configured, so PayPal-only accounts did not see it. Stripe accounts are unaffected</li>
						<li>Invoices with no itemised breakdown now show their recorded amount on the client's invoice page. The page previously worked the total out from the line items alone, so an invoice saved without any, instalment invoices among them, displayed zero. The amount recorded against the invoice itself was always correct</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.4.7</h2>
					<span class="changelog-entry__date">November 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>A sales pipeline for your leads. Two new stages, Proposal Sent and Lost, join New, Contacted, Won and Archived, and you change a lead's stage from a dropdown in its own row, so moving an enquiry along takes one click. The filters above the table cover every stage, each with a running count</li>
						<li>Leads can now carry an opportunity value, an expected close date, a next follow-up date, a source and, if one is lost, a note of why. The value has its own column, and the open pipeline total sits above the table, listed separately per currency so a mix of pounds and dollars is never added together into one meaningless figure</li>
						<li>Multiple contacts per client. Add as many people at a client company as you need, with name, email, role and phone, and tick the ones who should be copied in on emails you send that client. Your accounts contact gets the invoices and your project contact gets the updates, without you forwarding anything. Reminder emails go to each person individually, so everyone can unsubscribe for themselves, and portal sign-in links are never copied to anyone</li>
						<li>Export logged time to CSV, and filter the timesheet by date. Pick a from and to date on the Time screen and the list, the total and the export all narrow together. The export has a row per entry: date, client, project, who logged it, the description, the duration in minutes and decimal hours, and the rate and value for anything already invoiced. Unbilled time shows no rate, because it hasn't been fixed yet (Pro &amp; Agency)</li>
						<li>Two new webhooks for leads: one when a lead moves between stages, and one when a lead becomes a client, which carries the new client's ID so an external tool can join the two up. Lead capture is free on every plan; webhooks remain Pro &amp; Agency</li>
						<li>Lead CSV exports, and lead data exported through Tools &rarr; Export Personal Data, now include all of the new fields</li>
					</ul>

					<h3>Fixes</h3>
					<ul>
						<li>The client portal's Payments screen is now one list of everything a client has paid, with a single correct total. Proposal payments and paid invoices used to be two separate tables, each with its own subtotal and no overall figure, and a payment that appeared in both was counted twice. Each payment now appears once, linking to its invoice, its receipt, or both</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.4.6</h2>
					<span class="changelog-entry__date">November 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>Time tracking &mdash; start a timer from the new Time screen, or from the clock in the WordPress toolbar on any admin page; it keeps running if you close the tab, because the timer lives on your site rather than in the browser. Log time after the fact too, assign it to a client and, on Agency, to a project, and mark anything non-billable. Durations can be corrected in place afterwards. On Agency accounts with more than one team member, the timesheet also shows who logged each entry and can be filtered by person (Pro &amp; Agency)</li>
						<li>Bill tracked time onto an invoice &mdash; on a draft invoice, "Add unbilled time" lists what hasn't been invoiced yet and adds it as proper quantity-and-rate lines, summarised one line per entry, per day, per project, or as a single total. Hours are never billed twice; anything older than 60 days is listed but left unticked, so old work isn't swept onto an invoice by accident; and deleting or cancelling the invoice hands the hours back as unbilled</li>
						<li>Hourly rates &mdash; set a default under Settings, or a rate on an individual client, or on a project; the most specific one wins. Each rate carries its own currency and is never converted: billing time onto an invoice in a different currency is refused rather than guessed at. Optional rounding, up to the nearest 5, 6, 15, or 30 minutes, applied when time is invoiced so your timesheet still shows what actually happened</li>
						<li>Invoice line items can now carry a quantity and a unit price, not just a single amount. Tick "Itemise with quantity and unit price" on an invoice and each line reads "12.5 x 75.00" with the line total worked out for you &mdash; what hourly, day-rate, and per-unit work needs. Invoices that don't use it are completely unchanged, and the line total is always calculated on the server so it can't disagree with what the client is charged</li>
						<li>An invoice raised from an accepted proposal now keeps the quantities from that proposal instead of flattening each line into one figure. Proposals whose lines are all a quantity of one are unaffected</li>
					</ul>

					<h3>Fixes</h3>
					<ul>
						<li>PayPal could not take payment on an invoice in a currency without decimal places, such as Japanese Yen or South Korean Won &mdash; the amount was sent with two decimals, which PayPal rejects outright. Auto-charging a recurring profile in those currencies failed the same way, counting as a declined payment and eventually pausing the schedule. The equivalent fault on proposals was fixed in 1.4.1; these two paths were missed</li>
						<li>Client invoices showed amounts in currencies without decimal places with a meaningless ".00" on the end &mdash; a Yen invoice read "&yen;17,088.00" throughout, including the total due. Overdue reminder emails did the same</li>
						<li>Saving a new invoice now keeps you in the editor instead of sending you back to the invoice list, so you can carry on working on it</li>
						<li>Updating the plugin no longer prints a wall of PHP warnings and database errors on sites configured to display them. Nothing was ever changed or lost &mdash; it just looked alarming</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.4.5</h2>
					<span class="changelog-entry__date">November 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>Two more content blocks for proposals &mdash; a <strong>Callout</strong> puts something in a tinted box so it cannot be missed (a deadline, an exclusion, a condition), and a <strong>Divider</strong> draws a plain rule between sections. Both can hold bullets and bold like any other text</li>
						<li><strong>Subheadings</strong> &mdash; a new content block for a smaller heading inside a section, a step down in size from a full heading and without the rule line that marks the start of a new section</li>
						<li>Line item descriptions can now run to several lines and contain lists &mdash; start a line with "- " for a bullet or "1. " for a numbered step, and wrap a word in <code>**double asterisks**</code> for bold. This works on proposals, package tiers, add-ons, and invoices, so a scope of work no longer has to be crammed into one long sentence</li>
						<li>When a proposal is accepted, a milestone now takes its name from the first line of the line item and keeps the rest as its detail, shown beneath it in the project and in the client portal. Previously that detail was squeezed into the milestone name and cut off after 255 characters</li>
					</ul>

					<h3>Fixes</h3>
					<ul>
						<li>On a downloaded PDF, a pricing table or list of invoice line items no longer gets left as a stub at the foot of a page. If the heading row and at least two lines fit, it still splits as before; if fewer would fit, the whole table drops to the next page rather than leaving a lonely row behind. A single line item with a long bulleted description is no longer cut through the middle, the totals are no longer severed from each other, and the "Pricing Breakdown" label now travels with the table it belongs to</li>
						<li>On a downloaded proposal PDF, your address, phone, email, and website now sit in the header, stacked and right-aligned opposite your logo, instead of being left stranded mid-page when a footer couldn't be pinned to a short final page. On screen they stay where they were, in the footer, and invoices are unchanged</li>
						<li>On a downloaded PDF, the logo, title, and "Prepared for" line sat further in from the edge than the rest of the document</li>
						<li>Line items on recurring billing profiles were not being cleaned up when saved, unlike those on proposals and invoices</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.4.4</h2>
					<span class="changelog-entry__date">November 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>Fixes</h3>
					<ul>
						<li>Improved text input behaviour across plugin dialogs, resolving an issue with cursor positioning that affected fields such as Email Subject in Send Proposal and the client name field when signing a proposal</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.4.3</h2>
					<span class="changelog-entry__date">November 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>Terms and conditions are now a section type of their own, so they can be placed anywhere in a proposal &mdash; below the pricing, typically &mdash; and they render as small print rather than as body copy. Settings &rarr; Branding takes a default, so you write them once instead of on every proposal</li>
						<li>Your business address, phone number, email address, and website can be set under Settings &rarr; Branding, and appear wherever your clients deal with you &mdash; at the foot of proposals and invoices, in your client portal, on payment receipts, and in every email you send them, including booking confirmations. Each line is left out when you leave it blank. If you're VAT registered, the address matters: an invoice is only valid if it carries one</li>
						<li>If you send estimates or quotes rather than proposals, Settings &rarr; Branding now takes the word you use &mdash; and an optional plural, for a label like "Statement of Work" where adding an "s" would read oddly. It replaces "Proposal" throughout everything your clients see: the document and its Accept and Decline buttons, the wording you ask them to sign against, the browser tab, your client portal, and the emails they receive</li>
						<li>Bold text, written by wrapping a word in <code>**double asterisks**</code>, now works everywhere your clients read your writing &mdash; body sections, bullet lists, line item and add-on descriptions, and invoice descriptions and notes. Previously only body sections supported it</li>
						<li>Proposals now show the date they were sent, alongside the expiry date, so a client can see how current the quote is</li>
					</ul>

					<h3>Fixes</h3>
					<ul>
						<li>The "Powered by Client Octopus" credit appeared on client-facing proposals and in the client portal with no way to switch it off, on every plan. It is now controlled by the existing Branding setting, which is off by default &mdash; so unless you opt in, nothing of ours appears on anything your clients see. If you had already enabled it for emails, it will now also show on proposals and the portal</li>
						<li>The Business Name you set under Branding was ignored on client-facing proposals, the client portal, and two of the emails sent to clients &mdash; all four showed your WordPress site title instead, despite the setting saying it applies to them</li>
						<li>The Blank template filled every new proposal with the placeholder text "Proposal Title" and "Add your proposal introduction here." That was real content, not a prompt, so it was sent to clients as written. A blank proposal now starts blank</li>
						<li>A proposal's expiry date was never shown to the client unless it had already expired or was within seven days. It now appears in the header throughout, and the internal status label is no longer shown to clients</li>
						<li>On a phone, the action bar at the foot of a proposal squeezed its buttons into a row too narrow for them, so "Accept Proposal" was cut off at the edge of the screen and could not be reached. The row now scrolls sideways, and the page leaves enough room below it that the last of the content is no longer hidden behind the bar</li>
						<li>Multi-line boxes in Settings &mdash; the lead auto-reply, booking confirmation, and testimonial message bodies &mdash; were only one line tall with the text pressed against the top edge. They now open at a sensible height and can be dragged taller</li>
						<li>Several things your clients read were not translatable, so they stayed in English on a translated site &mdash; the expiry dates on a proposal, the accepted and declined notices, and a number of labels in the client portal</li>
						<li>"Prepared for" ran into the client's name with no space between them</li>
						<li>A package tier left with no line items showed clients a selectable "&pound;0.00" option they could accept but never pay, failing at checkout with a message about the total not being set. Tiers now need at least one line item, and any already saved without one are hidden from the client</li>
					</ul>

					<h3>Tweaked</h3>
					<ul>
						<li>The proposal title is a little smaller, so a longer title sits better against the rest of the document</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.4.2</h2>
					<span class="changelog-entry__date">November 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>Slack is now a webhook destination — choose Slack when adding a webhook and paste your Incoming Webhook URL, and events arrive as readable chat messages (Pro &amp; Agency)</li>
						<li>The client portal shows which project has unread messages, on the Projects menu and on the project itself (Agency)</li>
					</ul>

					<h3>Fixes</h3>
					<ul>
						<li>Editing a proposal through the wizard replaced any content you had written in the content editor with the template's default text. If you wrote your own sections and later reopened the wizard to change a price, your writing was lost. Choosing a different template still resets the sections, as before</li>
						<li>An accepted proposal could still be edited, which silently broke its signature — the signing certificate then reported the client's own signed document as altered. Accepted and completed proposals are now read-only; duplicate one to make an editable copy</li>
						<li>Previously, a Slack URL was rejected by Slack and the webhook switched itself off after repeated failures</li>
						<li>An invoice raised from a proposal could never be marked paid by hand, so a client paying by bank transfer could not be recorded at all. It can now, and the payment is counted in your revenue figures, the client's lifetime value, and their activity timeline. An invoice already paid by card or PayPal is still protected from being counted twice</li>
						<li>Deposit and balance invoices showed the amount not yet due as a "Discount" — a 25% deposit on a &pound;10,000 proposal appeared to give the client &pound;7,500 off. The line is now labelled for what it is</li>
						<li>Six webhook events could be sent by the plugin but not chosen when setting one up — new client messages, the three milestone events, approval responses, and proposal revision requests. Every event your plan can send is now listed, and none that it cannot (Pro &amp; Agency)</li>
						<li>A project's Messages tab showed the unread count for your whole account, so a project with nothing new still carried a badge (Agency)</li>
						<li>New-message emails opened the portal home page or the project list rather than the conversation. They now open the message itself, on both sides (Agency)</li>
						<li>A project's message view loaded every message ever sent, and reloaded all of them every thirty seconds. It now loads the most recent 200 and says so when there are more, which keeps a long-running conversation quick to open</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.4.1</h2>
					<span class="changelog-entry__date">October 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>Emails, the settings and plan screens, and the public booking and lead capture forms are now translatable, with a translation template included for translators. The React-based admin screens, the client portal, and the proposal view are not covered yet</li>
						<li>Set a Default Currency in Settings, and during first-time setup. New proposals and invoices open in your currency instead of always defaulting to British Pounds. Existing records keep the currency they were created with</li>
						<li>15 more currencies, bringing the total to 20 — Japanese Yen, Swiss Franc, New Zealand Dollar, Swedish Krona, Norwegian Krone, Danish Krone, Singapore Dollar, Hong Kong Dollar, Indian Rupee, Polish Zloty, Czech Koruna, Brazilian Real, Mexican Peso, South African Rand, and South Korean Won — all working everywhere the original five did, including Analytics currency conversion</li>
						<li>Choose Stripe or PayPal during first-time setup and enter your details there, instead of finishing PayPal setup afterwards in Settings</li>
						<li>Pick your logo from the WordPress Media Library, in Settings and during setup, instead of pasting in a direct image URL</li>
						<li>VAT Registration Number in Settings — once set, it's filled in automatically on new invoices and on invoices generated from an accepted proposal, instead of being typed in by hand each time</li>
						<li>Add images to a proposal — pick from your Media Library, choose full, wide, or half width, and add a description for clients using a screen reader. Images appear in the client's copy and when printed</li>
						<li>Change a team member's role from the Team screen, applying immediately instead of requiring removal and re-invitation (Agency)</li>
						<li>The signing certificate on an accepted proposal now records the device the client signed from, and a fingerprint of the proposal exactly as it stood when they accepted it — if the proposal is edited afterwards, the certificate reports that it has changed since signing</li>
						<li>Clients can now unsubscribe from reminder emails — proposal reminders, invoice reminders, call reminders, and testimonial requests each carry an unsubscribe link and a preferences page. Essential emails (proposals, invoices, receipts, booking confirmations, portal logins, approval requests) are never affected</li>
						<li>Each client's detail screen now shows which reminder emails they still receive and which they've unsubscribed from, with a button to copy their preferences link</li>
					</ul>

					<h3>Improved</h3>
					<ul>
						<li>Webhooks are now queued and delivered in the background with automatic retries, so a proposal acceptance no longer waits on them and a temporary outage at the receiving end no longer loses the event permanently. Repeated failures pause the webhook with the full response recorded for diagnosis (Pro &amp; Agency)</li>
						<li>The plan comparison screen was missing seven features that differ between plans — Call Booking, Calendar Sync, Webhooks, Analytics, Testimonials, Leads, and Invoices — so it understated what the paid plans include</li>
						<li>Accessibility — popups now keep keyboard focus inside them, close with the Escape key, and return focus to where you were when they close. Form fields across the admin are now properly associated with their labels</li>
						<li>The Plan &amp; Usage screen has been reorganised — your plan and usage figures sit in a single band at the top, quick actions moved up beneath it, and the feature list is grouped into Win Clients, Deliver Work, and Get Paid &amp; Automate instead of one long grid</li>
						<li>Emails that can be unsubscribed from now include standard List-Unsubscribe headers, so Gmail and Outlook can offer their own one-click unsubscribe button</li>
						<li>Privacy requests handled through Tools &rarr; Export/Erase Personal Data now cover far more than before — booked calls, the name and IP address recorded when a proposal is signed, project messages, approval comments, and unsubscribe records, alongside the client records and leads already covered</li>
						<li>An erasure request now reports honestly about what was kept — booked calls, project messages, and approval comments are deleted outright, while invoices, payments, and accepted proposals are kept but stripped of personal details (including anonymising the signing IP) because accounting records must be retained for tax purposes</li>
					</ul>

					<h3>Fixes</h3>
					<ul>
						<li>Currencies written without decimal places, such as Japanese Yen and South Korean Won, are no longer shown with a meaningless ".00" on the end</li>
						<li>Online payments in Japanese Yen or South Korean Won were sent to Stripe at 100 times the correct amount, and rejected by PayPal, because the code assumed every currency has a sub-unit like pence. Affected proposals, invoices, recurring billing, and payment plans</li>
						<li>Payment confirmation emails showed the currency code and two decimal places regardless of currency, so a yen payment read "JPY 17,088.00" instead of "&yen;17,088"</li>
						<li>A recurring invoice set to auto-charge tried to charge the first invoice before the client had a chance to pay one and save a card, incorrectly telling them their card was declined. Auto-charge now starts from the second invoice (Pro &amp; Agency)</li>
						<li>The currency dropdowns listed Canadian and Australian Dollars with a plain "$", making them impossible to tell apart from US Dollars</li>
						<li>Booking cancellation links in emails could be triggered by corporate mail scanners and link previewers, silently cancelling a confirmed booking nobody actually cancelled. Cancelling now requires a deliberate confirmation step (Pro &amp; Agency)</li>
						<li>Team members with the Viewer role could perform destructive actions — bulk-deleting leads, cancelling booked calls, editing blocked time, changing automated email content — that now correctly require Editor or Admin</li>
						<li>Team members with the app's Admin role could create brand-new WordPress user accounts and email a password-reset link to any address. Creating a new WordPress account now requires a site administrator</li>
						<li>Downgrading from Agency to Pro left Messaging, File Sharing, and Approvals usable on existing projects — these are now correctly restricted, with existing conversations and files still readable but not addable to</li>
						<li>Ticking "Delete all Client Octopus data when this plugin is deleted" left six database tables behind, including active portal session tokens, encrypted calendar credentials, and client-uploaded files. Uninstalling now removes all of it</li>
						<li>Public proposal and invoice links now use a cryptographically secure random token instead of a predictable one. Links already issued remain valid</li>
						<li>The payment status check did not verify its token, so payment amount, currency, and status could be read without it</li>
						<li>Currency symbols didn't match between the admin and the client's emailed invoice copy — now consistent everywhere</li>
						<li>The project completion email always showed the outstanding balance in pounds regardless of the proposal's actual currency</li>
						<li>The button on the project completion email read "View Project" but opened the final invoice — it now reads "Pay Final Invoice" or "View in Portal" depending on whether a balance remains</li>
						<li>The client email preferences page offered to switch off reminders your plan can't send in the first place — only categories your plan actually sends are now listed</li>
						<li>When a client's portal session expired, the portal showed raw error text instead of returning them to the login screen</li>
						<li>Database updates could run too late after an automatic plugin update, including when updated via WordPress auto-update or a manual file upload rather than activation</li>
						<li>Team members always saw "0" on the unread messages badge regardless of actual unread count (Agency)</li>
						<li>AI usage records stored no token counts and no cost, leaving AI usage reporting blank (Pro &amp; Agency)</li>
						<li>Free-plan users opening Bookings or Analytics saw an error message with no way forward — both now explain the feature and link to upgrade</li>
						<li>The Unsubscribe link in reminder emails acted as soon as it was followed, so mail scanners could unsubscribe a client who never clicked it. It now opens a preferences page instead</li>
						<li>The booking confirmation and reminder emails didn't state which timezone the time was in, which could read as a different time than the one the visitor actually booked</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.4.0</h2>
					<span class="changelog-entry__date">September 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>Client Detail — an Activity Timeline of proposals, invoices, and payments for that client, quick-create actions for a new Proposal, Invoice, or Recurring Invoice already prefilled with the client, Lifetime Value and Outstanding Balance stats, and Client Tags with a Manage Tags screen for filtering your client list. Available on all plans</li>
						<li>Duplicate client protection — creating a client with an email or phone number that matches an existing client now warns you before a duplicate record is created</li>
						<li>Export a client's full transaction history to CSV</li>
						<li>Invoice Overdue Automated Reminders — automatically follow up on invoices that have passed their due date, alongside the existing Automated Reminders for proposals</li>
						<li>Analytics Reporting Currency — choose which currency Analytics converts figures into, in Settings. The Revenue KPI and revenue chart now correctly convert proposals, invoices, and payments made in other currencies using daily exchange rates, instead of adding every currency together as if it were one (Pro &amp; Agency)</li>
						<li>Payment Plans — split a proposal's total into equal instalments billed on a schedule (e.g. 3 monthly payments), as an alternative to a single payment, a deposit, or open-ended recurring billing. Choose "Payment Plan" as the billing type when creating a proposal, set how many payments and how often, and the rest — invoicing, emails, and optionally auto-charging the client's saved card — happens automatically. Available on all plans</li>
					</ul>

					<h3>Improved</h3>
					<ul>
						<li>Outstanding Balance and Lifetime Value on Client Detail now show each currency separately for clients billed in more than one currency, instead of incorrectly adding different currencies together into one number</li>
						<li>Several admin screens (Proposals, Invoices, Recurring Invoices, Leads) no longer show an empty page after deleting the last item on it</li>
						<li>Client phone numbers are no longer truncated when longer than 20 characters</li>
						<li>Recurring invoices can no longer be saved with an incomplete "Ends" condition, which previously could result in a billing schedule that never stopped</li>
						<li>The Team screen's member table now matches the styling used across the rest of the admin instead of using its own inconsistent layout</li>
					</ul>

					<h3>Fixes</h3>
					<ul>
						<li>Invoices that passed their due date were never actually marked overdue in the background, so the overdue badge shown in the admin table and client portal could go stale until the invoice was next opened. Overdue status is now refreshed automatically every day</li>
						<li>Proposal currency is now validated to the same supported currencies as Invoices and Recurring Invoices, preventing an unrecognised currency code from being saved</li>
						<li>Plan changes (upgrade, downgrade, and cancellation) now sync correctly in both directions — previously a downgrade or cancellation wasn't always reflected locally, which could leave an account with more access than its current plan allows</li>
						<li>Tightened access control on account setup and the internal usage-report endpoint so both are restricted to the site administrator, not any invited team member</li>
						<li>Analytics revenue could be double-counted for proposals paid via a deposit followed by a final invoice — the Revenue KPI, chart, and CSV export now count each payment once</li>
						<li>A payment completed just after its invoice was cancelled, or just after its proposal was declined, is no longer silently applied as if nothing had changed — the underlying charge is preserved for reconciliation instead</li>
						<li>The client portal's one-time login link could, in rare cases, be used more than once if opened twice in quick succession</li>
						<li>A cancelled call-booking slot could become permanently unbookable instead of reopening</li>
						<li>Various background jobs (reminders, calendar sync) are now more resilient to being triggered more than once in overlapping runs</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.3.2</h2>
					<span class="changelog-entry__date">September 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>Import Clients from CSV — upload a client list exported from Moxie, HoneyBook, Dubsado, or any other tool, map the columns yourself (including split First/Last Name columns), preview the results, and bulk-create client records. Available on all plans</li>
						<li>Export Clients to CSV — download your client list to bring into Mailchimp, Campaign Monitor, or any other tool. Available on all plans</li>
						<li>Export Invoices to CSV — download your invoice list, including client, amount, status, and dates, to bring into Xero, QuickBooks, or any other accounting tool. Available on all plans</li>
						<li>Purchase Order (PO) numbers — add a client's PO number to a proposal any time after it's sent, and it's automatically applied to every invoice generated from that proposal, including ones already sent. Invoices can also be given a PO number directly, with suggestions drawn from that client's recent PO numbers. Available on all plans</li>
						<li>Proposal deposits now automatically generate a matching, already-paid Invoice record for accurate bookkeeping and CSV export, without changing how the client pays. When a proposal or project is marked complete, the remaining balance is now billed as a real payable invoice instead of a link that could point nowhere (Pro &amp; Agency)</li>
					</ul>

					<h3>Improved</h3>
					<ul>
						<li>Agency plan team seats increased from 5 to 10</li>
					</ul>

					<h3>Fixes</h3>
					<ul>
						<li>A daily background sync could report a blank account email to the AI relay service in certain non-interactive contexts, leaving some entries in the relay's admin view unlabelled. Corrected to always read the actual connected licence account</li>
						<li>Popups (Import Clients, and the invoice/proposal quick-edit modals) could render clipped or fail to cover the full admin page in some layouts</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.3.1</h2>
					<span class="changelog-entry__date">September 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>Lead Capture — embed a <code>[clientoctopus_lead_form]</code> shortcode on any page to collect inquiries directly into Client Octopus instead of a separate form plugin. Choose which fields to show and require, customise labels, and add a consent line. Available on all plans</li>
						<li>Leads admin screen — view, filter by status, mark as contacted, archive, or convert a lead straight into a client record with one click</li>
						<li>A <code>lead.captured</code> webhook event for connecting new leads to your CRM, Zapier, or Slack (Pro &amp; Agency)</li>
						<li>Optional Cloudflare Turnstile CAPTCHA and configurable submission-rate limits to help prevent automated spam on the lead capture form</li>
						<li>Optional automatic reply email to anyone who submits the lead capture form, which can include a "Pick a Time to Talk" link to your Booking Page when Booking is enabled</li>
						<li>Call Booking (Pro &amp; Agency) — add the <code>[clientoctopus_booking_form]</code> shortcode to a page and let leads and clients book a call directly, based on your configured weekly availability, buffer time, minimum notice, and maximum booking window</li>
						<li>Bookings admin screen — view, search, and cancel booked calls</li>
						<li>Booking confirmation and 1-hour reminder emails, with a calendar invite (.ics) attachment and a one-click "Add to Google Calendar" link</li>
						<li>Calendar Sync (Pro &amp; Agency) — connect Google Calendar, Microsoft 365/Outlook, or Apple iCloud in Settings. Existing events on any connected calendar automatically block matching slots in your booking availability, shown with their real event title</li>
						<li>Confirmed bookings are automatically pushed out to every connected calendar as a real event, including your configured meeting link</li>
						<li>"Sync now" and "Sync existing bookings" buttons in Settings, and an Apple iCloud calendar picker when more than one calendar is found on the connected account</li>
					</ul>

					<h3>Improved</h3>
					<ul>
						<li>The Settings page is now organised into tabs (Branding, Payments, Leads, Booking, Automations, Advanced) instead of one long scrolling page</li>
						<li>Various security hardening across client data access, file handling, and API rate limiting</li>
					</ul>

					<h3>Fixes</h3>
					<ul>
						<li>A recurring invoice profile with no payment method on file would previously regenerate unpaid invoices indefinitely with no notification — it now correctly pauses and notifies the owner after repeated attempts, same as a real card decline</li>
						<li>Testimonial request emails were never sent for clients on recurring/retainer billing, even once they were fully paid up</li>
						<li>The "View Project" link in the project-completion email pointed at the portal's login page instead of the client's actual invoices</li>
						<li>A completed project's status could still be freely changed back to Active or On Hold, and completing a project gave no indication if the client still had an active recurring billing profile attached — completing a project now offers to pause any active recurring profile for that client, and a fully-settled completed project is locked from further status changes</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.2.0</h2>
					<span class="changelog-entry__date">August 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>Package Selector pricing mode for proposals — toggle between Flat Pricing and Package Selector when building a proposal; define unlimited pricing tiers (each with its own independent line items) plus optional add-ons. The client picks a tier, toggles any add-ons, and sees the total recalculate live before accepting</li>
						<li>Recurring Billing for proposals — toggle a proposal to Recurring billing instead of one-off/deposit pricing, set the frequency, start date, and end condition, and Client Octopus automatically creates a real Recurring Invoice profile the moment the client accepts, fully editable afterward. Recurring proposals never take a deposit or direct payment; billing runs exclusively through the generated invoice</li>
						<li>Auto-charge for recurring invoices (Pro &amp; Agency) — opt a recurring profile into automatically charging the client's saved Stripe or PayPal payment method each cycle instead of sending a "Pay Now" link. The first invoice is still paid manually, which securely saves the payment method for reuse. A failed charge is retried automatically with the client notified each time, then the profile pauses itself for you to follow up — it resumes automatically once payment succeeds again</li>
						<li>Payment failure notifications — you and the client are now both emailed when a payment attempt on an invoice or proposal is declined, expired, cancelled, or needs additional verification from the client's bank</li>
					</ul>

					<h3>Improved</h3>
					<ul>
						<li>The Pricing block in the proposal editor can now be reordered like any other section, and renders on the client-facing proposal wherever it's placed instead of always appearing last</li>
						<li>The Marketing Campaign proposal template is now available on every plan (previously Pro-only)</li>
						<li>The proposal expiry date is now a required field with no pre-filled default, closing a gap where a blank date could silently skip the "expiring soon" reminder</li>
						<li>Uninstall data protection — Settings &rarr; Danger Zone now has a "Delete all Client Octopus data when this plugin is deleted" checkbox, off by default. Deleting the plugin now only removes the code — your proposals, clients, projects, and invoices survive and are there again on reinstall — unless you explicitly opt into a full wipe</li>
					</ul>

					<h3>Fixes</h3>
					<ul>
						<li>Inconsistent admin form field styling caused by WordPress's default styles overriding the plugin's design</li>
						<li>Inconsistent field heights for dropdowns in the proposal wizard and recurring invoice editor</li>
						<li>Recurring profiles with a future start date billing immediately instead of waiting</li>
						<li>The payment confirmation popup sometimes showing the full total instead of the actual deposit/balance being charged</li>
						<li>A cosmetic JavaScript error that could appear after successfully sending or duplicating a proposal</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.1.3</h2>
					<span class="changelog-entry__date">August 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>Recurring Invoices — set up a profile for a client (weekly, monthly, quarterly, or yearly) and Client Octopus automatically generates and sends a fresh invoice on schedule; clients still pay each one manually via the existing Pay Now flow</li>
						<li>PayPal as an alternate payment provider (Pro &amp; Agency) — choose either Stripe or PayPal as your active gateway; clients always see a single "Pay Now" button that routes to whichever gateway is configured, on both proposals and standalone invoices</li>
						<li>"+ Add New Client" button in the Invoices and Recurring Invoices client picker for adding a client without leaving the form</li>
						<li>Pagination on the Proposals, Projects, Invoices, Recurring Invoices, and Clients admin screens</li>
					</ul>

					<h3>Improved</h3>
					<ul>
						<li>Client search — in the client picker and the main Clients screen — now correctly filters by name, email, or company instead of always showing the full list</li>
						<li>Faster plugin activation, particularly on sites that have been through several updates</li>
					</ul>

					<h3>Fixes</h3>
					<ul>
						<li>Webhook "Copy" buttons in Settings could silently fail to copy on non-HTTPS local development sites; now falls back to a compatible copy method</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.1.2</h2>
					<span class="changelog-entry__date">August 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>Portal Button Colour setting — buttons across the client portal and public proposal/invoice/payment pages can use a dedicated colour distinct from the Brand Colour, with automatically chosen contrast-safe text</li>
						<li>Login Background Image setting — upload a background image for the client portal login screen; the login card automatically becomes a frosted glass panel with the logo moved inside it for legibility over a photo</li>
						<li>Print / Save as PDF button on the client-facing invoice page</li>
					</ul>

					<h3>Improved</h3>
					<ul>
						<li>Client portal now uses a consistent font across every screen, and generic coloured left-border accents have been removed from cards, navigation, and headings across the portal and admin in favour of cleaner treatments</li>
						<li>Admin Proposals, Invoices, and Projects screens now share consistent filter tabs, empty states, table layout, and horizontal scrolling on smaller screens</li>
						<li>Clicking an invoice in the portal's Payment History now opens it in a new tab instead of navigating away from the page</li>
						<li>Client invoice page redesigned to match the payment receipt's look, with a branded header band and a new footer message</li>
						<li>Pricing and line-item tables on proposals, receipts, and invoices now share the same styling for full visual consistency</li>
					</ul>

					<h3>Fixes</h3>
					<ul>
						<li>Proposal and invoice total amounts could become unreadable when a tenant's Brand Colour was too light — these now automatically fall back to a readable colour</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.1.1</h2>
					<span class="changelog-entry__date">August 2026</span>
					<span class="badge badge--release">Update</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>Client portal Invoices tab — authenticated clients can view all their sent, paid, and overdue invoices with status badges, amounts, and a direct link to the invoice page</li>
						<li>Invoice payments in portal Payment History — paid invoices now appear in a dedicated Invoice Payments table alongside proposal payments</li>
					</ul>

					<h3>Fixes</h3>
					<ul>
						<li>Invoice status not updating after Stripe payment — the invoice success page now triggers the paid status write-through immediately on return from Stripe Checkout</li>
						<li>Invoice client name showing as "—" in the admin invoices list — the query now joins the clients table correctly</li>
						<li>Re-send option for sent and overdue invoices — invoices can now be re-sent without being restricted to draft status only</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.1.0</h2>
					<span class="changelog-entry__date">August 2026</span>
					<span class="badge badge--release">New Feature</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>New</h3>
					<ul>
						<li>Standalone invoices — create auto-numbered invoices (INV-0001…), assign clients, add line items, discounts, and VAT, then send to clients via email. Client-facing invoice page supports browser printing to a clean A4 layout</li>
						<li>Stripe "Pay Now" button on client-facing invoices (Pro) — Stripe Checkout is created on demand; invoice auto-marks as paid via webhook</li>
						<li>E-signature on proposal acceptance — clients type their full legal name and confirm a checkbox in a signing modal; the signed certificate is recorded on the proposal and visible in the admin</li>
						<li>Automated proposal reminder emails — three configurable triggers: proposal not viewed, not accepted, and expiring soon. Cron-based, runs daily</li>
						<li>Expanded outbound webhook events — 12+ events now covering the full proposal and invoice lifecycle, including invoice.sent, invoice.paid, invoice.overdue, and invoice.cancelled</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.0.1</h2>
					<span class="changelog-entry__date">July 2026</span>
					<span class="badge badge--release">Bug Fix</span>
				</div>
				<div class="stack changelog-entry__body">
					<h3>Fixes</h3>
					<ul>
						<li>Onboarding wizard failed on servers that redirect URLs to add a trailing slash, causing POST requests to be converted to GET requests</li>
					</ul>
				</div>
			</div>

			<div class="changelog-entry animated-up">
				<div class="changelog-entry__header">
					<h2 class="changelog-entry__version">1.0.0</h2>
					<span class="changelog-entry__date">May 2026</span>
					<span class="badge badge--release">Initial Release</span>
				</div>
				<div class="stack changelog-entry__body">
					<p>First public release of Client Octopus — the client OS for WordPress freelancers.</p>

					<h3>Features</h3>
					<ul>
						<li>Proposal builder with reusable section library, line-item pricing, and e-signature</li>
						<li>Stripe integration — deposits on signature, milestones, recurring retainers</li>
						<li>White-labelled client portal hosted on your own domain</li>
						<li>Task lists with client approvals and threaded messaging</li>
						<li>1 GB file uploads per project (Agency tier)</li>
						<li>Client database — capture details once, reuse across projects</li>
						<li>AI proposal drafting and thread summarisation (optional, off by default)</li>
						<li>Auto-reminders for overdue invoices</li>
						<li>VAT-compliant invoice templates for EU and UK</li>
						<li>Per-client currency, language, and tax rate settings</li>
						<li>CSV importers for clients, projects, and invoices</li>
						<li>Migration guides for Dubsado, HoneyBook, FreshBooks, and QuickBooks</li>
						<li>Elementor, Divi, Bricks, and ACF compatibility</li>
						<li>Free plan: unlimited proposals, 1 seat, no Stripe or portal</li>
						<li>Pro plan: unlimited proposals, Stripe, view-only portal, 100 AI requests/month</li>
						<li>Agency plan: 5 team seats, full portal, projects, messaging, 500 AI requests/month</li>
					</ul>
				</div>
			</div>

		</div>
	</div>

</article>

<?php get_footer(); ?>
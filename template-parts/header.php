<?php

/**
 * Header for the site.
 */

global $meta;

?>
<!DOCTYPE html>
<html class="no-js" lang="en-gb">

<head>
	<!-- Swap no-js → js synchronously so CSS can pre-hide animated elements before first paint -->
	<script>
		document.documentElement.classList.replace('no-js', 'js');
	</script>
	<?php $DOMAIN = 'clientoctopus.com';
	$re = "/^(?:www\.)?" . str_replace('.', "\.", $DOMAIN) . "$/"; // escape dots
	$IS_LIVE = preg_match($re, $_SERVER['SERVER_NAME']);
	?>
	<?php if ($IS_LIVE) { ?>
		<script src="https://checkout.freemius.com/js/v1/" async></script>
		<script src="https://cdn.cookiehub.eu/c2/beb87917.js" defer></script>
		<script type="text/javascript">
			window.dataLayer = window.dataLayer || [];

			function gtag() {
				dataLayer.push(arguments);
			}
			gtag('consent', 'default', {
				'security_storage': 'granted',
				'functionality_storage': 'denied',
				'personalization_storage': 'denied',
				'ad_storage': 'denied',
				'ad_user_data': 'denied',
				'ad_personalization': 'denied',
				'analytics_storage': 'denied',
				'wait_for_update': 500
			});
			document.addEventListener("DOMContentLoaded", function(event) {
				var cpm = {};
				window.cookiehub.load(cpm);
			});
		</script>
	<?php } ?>

	<?php if (isset($meta->noindex) && $meta->noindex) : ?>
		<meta name="robots" content="noindex">
	<?php else : ?>
		<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
	<?php endif; ?>

	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title><?php echo $meta->title; ?></title>
	<meta name="description" content="<?php echo $meta->description; ?>">
	<link rel="canonical" href="https://clientoctopus.com<?php echo ($meta->slug === 'home') ? '/' : '/' . $meta->slug; ?>">

	<!-- Start Favicons -->
	<link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
	<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
	<link rel="shortcut icon" href="/favicon.ico" />
	<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
	<meta name="apple-mobile-web-app-title" content="Client Octopus" />
	<link rel="manifest" href="/site.webmanifest" />
	<!-- End Favicons -->

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap">
	<?php if ($meta->slug === 'home') : ?>
		<link rel="preload" as="image"
		      href="/static/images/screenshots/admin-plan-usage.jpg?v=5"
		      imagesrcset="/static/images/screenshots/admin-plan-usage-800.jpg?v=5 800w, /static/images/screenshots/admin-plan-usage.jpg?v=5 2400w"
		      imagesizes="(max-width: 768px) 100vw, 900px"
		      fetchpriority="high">
	<?php elseif ($meta->slug === 'how-it-works') : ?>
		<link rel="preload" as="image"
		      href="/static/images/screenshots/proposal-template-wizard.jpg?v=1"
		      imagesrcset="/static/images/screenshots/proposal-template-wizard-800.jpg 782w, /static/images/screenshots/proposal-template-wizard.jpg 1675w"
		      imagesizes="(max-width: 768px) 100vw, 900px"
		      fetchpriority="high">
	<?php endif; ?>

	<link rel="stylesheet" type="text/css" href="/<?php echo get_revision('screen.css'); ?>">
	<link rel="stylesheet" type="text/css" href="/<?php echo get_revision('print.css'); ?>" media="print">

	<script type="text/javascript" src="/<?php echo get_revision('header.js'); ?>"></script>
	<?php if ($IS_LIVE) { ?>
		<!-- Google tag (gtag.js) -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=G-1XCTJF04WL"></script>
		<script>
			window.dataLayer = window.dataLayer || [];

			function gtag() {
				dataLayer.push(arguments);
			}
			gtag('js', new Date());

			gtag('config', 'G-1XCTJF04WL');
		</script>
	<?php } ?>
</head>
<?php
$is_single_page = strpos($meta->slug, 'news/') === 0;
?>

<body class="page page-<?php echo $meta->slug; ?> <?php echo $is_single_page ? 'page-news-single' : ''; ?>" id="top">
	<a href="#maincontent" class="skip-link">Skip to main content</a>

	<?php // Load all SVG icons as hidden spritesheet 
	?>
	<div hidden>
		<?php include_asset('static/icons.svg'); ?>
	</div>

	<header class="site-header js-site-header" role="banner" id="js-site-header">
		<div class="site-header__inner">
			<div class="container">

				<div class="site-header__bar">
					<a href="/" class="site-logo" aria-label="Client Octopus home">
						<?php include_asset('static/logo-inline.svg'); ?>
					</a>

					<!-- Desktop nav — hidden on mobile -->
					<nav class="site-nav--desktop" aria-label="Main navigation">
						<ul class="site-menu">
							<li><a class="site-menu__link<?php echo $meta->slug === 'how-it-works' ? ' is-active' : ''; ?>" href="/how-it-works">How it works</a></li>
							<li><a class="site-menu__link<?php echo $meta->slug === 'pricing' ? ' is-active' : ''; ?>" href="/pricing">Pricing</a></li>
							<li><a class="site-menu__link" href="/#faq">FAQ</a></li>
							<li><a class="site-menu__link<?php echo $meta->slug === 'whats-next' ? ' is-active' : ''; ?>" href="/whats-next">What's next</a></li>
							<li><a class="site-menu__link<?php echo $meta->slug === 'docs' ? ' is-active' : ''; ?>" href="/docs">Docs</a></li>
							<li><a class="site-menu__link<?php echo $meta->slug === 'changelog' ? ' is-active' : ''; ?>" href="/changelog">Changelog</a></li>
							<li><a class="button button--nav" href="/pricing">Get Started</a></li>
						</ul>
					</nav>

					<button class="hamburger" aria-label="Toggle navigation" aria-expanded="false" id="js-hamburger">
						<span class="hamburger__line"></span>
						<span class="hamburger__line"></span>
						<span class="hamburger__line"></span>
					</button>
				</div>

			</div>
		</div>
	</header> <!-- /.site-header -->

	<!-- Mobile nav overlay — outside the header so it has its own stacking context -->
	<nav class="site-nav--mobile" id="js-mobile-nav" aria-label="Mobile navigation" aria-hidden="true">
		<ul class="site-menu">
			<li><a class="site-menu__link<?php echo $meta->slug === 'how-it-works' ? ' is-active' : ''; ?>" href="/how-it-works">How it works</a></li>
			<li><a class="site-menu__link" href="/#features">Features</a></li>
			<li><a class="site-menu__link<?php echo $meta->slug === 'pricing' ? ' is-active' : ''; ?>" href="/pricing">Pricing</a></li>
			<li><a class="site-menu__link" href="/#faq">FAQ</a></li>
			<li><a class="site-menu__link<?php echo $meta->slug === 'whats-next' ? ' is-active' : ''; ?>" href="/whats-next">What's next</a></li>
			<li><a class="site-menu__link<?php echo $meta->slug === 'docs' ? ' is-active' : ''; ?>" href="/docs">Docs</a></li>
			<li><a class="site-menu__link<?php echo $meta->slug === 'changelog' ? ' is-active' : ''; ?>" href="/changelog">Changelog</a></li>
		</ul>
		<a class="button button--nav" href="/pricing">Get Started</a>
	</nav>

	<main id="maincontent" class="site-main" role="main">
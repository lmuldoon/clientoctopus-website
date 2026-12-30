<?php

/**
 * The footer of the site.
 */

global $meta;

?>

</main> <!-- /.site-main -->

	<footer class="site-footer" role="contentinfo">
		<div class="container">
			<?php $co_footer_cols = 4 + ( co_pages_of_type( 'audience' ) ? 1 : 0 ); ?>
			<div class="site-footer__inner animated-up" style="--footer-cols: <?php echo (int) $co_footer_cols; ?>">

				<div class="site-footer__brand">
					<a href="/" aria-label="Client Octopus home">
						<?php include_asset('static/logo.svg'); ?>
					</a>
					<p class="site-footer__tagline">The client OS for WordPress freelancers.</p>

					<div class="site-footer__socials">
						<a href="https://www.instagram.com/clientoctopus/" target="_blank" rel="noopener noreferrer" aria-label="Client Octopus on Instagram" class="site-footer__social-link">
							<iconify-icon icon="lucide:instagram" width="20" height="20"></iconify-icon>
						</a>
						<a href="https://www.facebook.com/profile.php?id=61592767085738" target="_blank" rel="noopener noreferrer" aria-label="Client Octopus on Facebook" class="site-footer__social-link">
							<iconify-icon icon="lucide:facebook" width="20" height="20"></iconify-icon>
						</a>
						<a href="https://www.linkedin.com/company/clientoctopus/" target="_blank" rel="noopener noreferrer" aria-label="Client Octopus on LinkedIn" class="site-footer__social-link">
							<iconify-icon icon="lucide:linkedin" width="20" height="20"></iconify-icon>
						</a>
					</div>
				</div>

				<?php
				// Feature, comparison and audience links come from the page map
				// (includes/sitePages.php), so a new page appears here once it exists.
				$co_features  = co_pages_of_type( 'feature' );
				$co_compare   = array_slice( co_pages_of_type( 'compare' ), 0, 7, true ); // hub, roundup and the first five vs pages; the rest are one click away on /alternatives
				$co_audiences = co_pages_of_type( 'audience' );
				$co_footer_link = static function ( $slug, $page ) {
					// "Client Octopus vs Dubsado" reads as "vs Dubsado" in a column titled Compare.
					$label = preg_replace( '/^Client Octopus /', '', $page['title'] );
					echo '<li><a href="/' . htmlspecialchars( $slug ) . '">' . htmlspecialchars( $label ) . '</a></li>';
				};
				?>

				<div class="site-footer__col">
					<span class="site-footer__col-title">Product</span>
					<ul>
						<li><a href="/how-it-works">How it works</a></li>
						<li><a href="/pricing">Pricing</a></li>
						<li><a href="/whats-next">What's next</a></li>
						<li><a href="/changelog">Changelog</a></li>
					</ul>
				</div>

				<div class="site-footer__col">
					<span class="site-footer__col-title">Features</span>
					<ul>
						<?php foreach ( $co_features as $co_slug => $co_page ) { $co_footer_link( $co_slug, $co_page ); } ?>
					</ul>
				</div>

				<div class="site-footer__col">
					<span class="site-footer__col-title">Compare</span>
					<ul>
						<?php foreach ( $co_compare as $co_slug => $co_page ) { $co_footer_link( $co_slug, $co_page ); } ?>
					</ul>
				</div>

				<?php if ( $co_audiences ) : ?>
				<div class="site-footer__col">
					<span class="site-footer__col-title">Who it&rsquo;s for</span>
					<ul>
						<?php foreach ( $co_audiences as $co_slug => $co_page ) { $co_footer_link( $co_slug, $co_page ); } ?>
					</ul>
				</div>
				<?php endif; ?>

				<div class="site-footer__col">
					<span class="site-footer__col-title">Resources</span>
					<ul>
						<li><a href="/docs">Documentation</a></li>
						<?php if ( co_page_exists( 'templates' ) ) : ?>
							<li><a href="/templates">Free templates</a></li>
						<?php endif; ?>
						<?php foreach ( co_pages_of_type( 'guide', [ 'docs' ] ) as $co_slug => $co_page ) { $co_footer_link( $co_slug, $co_page ); } ?>
						<li><a href="/#faq">FAQ</a></li>
						<li><a href="https://customers.freemius.com/store/13667" target="_blank" rel="noopener">Manage licence</a></li>
						<li><a href="/terms-privacy">Terms &amp; Privacy</a></li>
					</ul>
				</div>

			</div>

			<div class="site-footer__bottom">
				<p class="site-footer__copy">&copy; <?php echo date('Y'); ?> <a href="https://codievolt.com" target="_blank" rel="noopener">Codievolt</a>. All rights reserved.</p>
				<div class="site-footer__badges">
					<a href="https://www.saashub.com/client-octopus?utm_source=badge&utm_campaign=badge&utm_content=client-octopus&badge_variant=color&badge_kind=approved" target="_blank" rel="noopener noreferrer"><img src="https://cdn-b.saashub.com/img/badges/approved-color.png?v=1" alt="Client Octopus badge" loading="lazy" /></a>
					<a href="https://saasbrowser.com/en/saas/1522866/client-octopus" target="_blank" rel="nofollow noopener"><img src="https://static-files.saasbrowser.com/saas-browser-badge-17.svg" alt="Client Octopus - software directory" width="200" loading="lazy" /></a>
				</div>
			</div>
		</div>
	</footer> <!-- /.site-footer -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<script src="/<?php echo get_revision('footer.js'); ?>"></script>
</body>

</html>

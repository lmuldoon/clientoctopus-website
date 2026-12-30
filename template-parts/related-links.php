<?php

/**
 * "Keep exploring": links to the pages related to this one.
 *
 * Built from co_pages() in includes/sitePages.php, so the links stay right as
 * pages are added. Pages without a template yet are left out automatically.
 * Renders nothing when a page has no live related pages.
 */

global $meta;

$co_related = co_related_pages( (string) $meta->slug );

if ( ! $co_related ) {
	return;
}

?>
<section class="section related-links" aria-labelledby="related-links-heading">
	<div class="container animated-up">
		<p class="section-eyebrow">Keep exploring</p>
		<h2 class="section-heading" id="related-links-heading">Related to this page</h2>

		<ul class="related-links__grid">
			<?php foreach ( $co_related as $co_slug => $co_page ) : ?>
				<li>
					<a class="related-link related-link--<?php echo htmlspecialchars( $co_page['type'] ); ?>" href="/<?php echo htmlspecialchars( $co_slug ); ?>">
						<span class="related-link__type"><?php echo htmlspecialchars( co_page_type_label( $co_page['type'] ) ); ?></span>
						<span class="related-link__title"><?php echo htmlspecialchars( $co_page['title'] ); ?><span class="related-link__arrow" aria-hidden="true"><iconify-icon icon="lucide:arrow-right" width="16" height="16"></iconify-icon></span></span>
						<span class="related-link__summary"><?php echo htmlspecialchars( $co_page['summary'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php
/**
 * Title: Newsletter
 * Slug: awards-core-studio/newsletter
 * Categories: awards-core-studio, call-to-action
 * Description: An invitation to subscribe to the newsletter.
 *
 * @package AwardsCoreStudio
 */

?>
<!-- wp:group {"className":"is-style-acs-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-acs-card" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:paragraph {"className":"is-style-acs-label"} -->
	<p class="is-style-acs-label"><?php echo esc_html__( 'Newsletter', 'awards-core-studio' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Stay in touch', 'awards-core-studio' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p><?php echo esc_html__( 'News about the awards, the finalists and the ceremony, straight to your inbox.', 'awards-core-studio' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:buttons -->
	<div class="wp-block-buttons"><!-- wp:button -->
	<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Subscribe', 'awards-core-studio' ); ?></a></div>
	<!-- /wp:button --></div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

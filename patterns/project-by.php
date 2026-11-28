<?php
/**
 * Title: A project by
 * Slug: awards-core-studio/project-by
 * Categories: awards-core-studio, about
 * Description: Who organises the awards, with their details.
 *
 * @package AwardsCoreStudio
 */

?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:paragraph {"className":"is-style-acs-label"} -->
	<p class="is-style-acs-label"><?php echo esc_html__( 'A project by', 'awards-core-studio' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:awards-core/organizer {"fontSize":"large"} /-->
</div>
<!-- /wp:group -->

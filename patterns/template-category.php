<?php
/**
 * Title: Category history
 * Slug: awards-core-studio/template-category
 * Inserter: no
 *
 * @package AwardsCoreStudio
 */

?>
<!-- wp:group {"tagName":"main","layout":{"type":"constrained"}} -->
<main class="wp-block-group">
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:paragraph {"className":"is-style-acs-label"} -->
<p class="is-style-acs-label"><?php echo esc_html__( 'Category', 'awards-core-studio' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:post-title {"level":1,"fontSize":"xx-large"} /-->
<!-- wp:post-excerpt {"fontSize":"large"} /-->
<!-- wp:post-content {"layout":{"type":"constrained"}} /-->
<!-- wp:group {"className":"acs-coming","layout":{"type":"constrained"}} -->
<div class="wp-block-group acs-coming"><!-- wp:paragraph -->
<p><?php echo esc_html( sprintf( /* translators: %s: name of a block */ __( 'Coming in a later version: %s', 'awards-core-studio' ), __( 'Winners over the years', 'awards-core-studio' ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</main>
<!-- /wp:group -->

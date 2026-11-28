<?php
/**
 * Title: Edition page
 * Slug: awards-core-studio/template-edition
 * Inserter: no
 *
 * @package AwardsCoreStudio
 */

?>
<!-- wp:group {"tagName":"main","layout":{"type":"constrained"}} -->
<main class="wp-block-group">
<!-- wp:cover {"useFeaturedImage":true,"dimRatio":90,"overlayColor":"foreground","minHeight":480,"isUserOverlayColor":true,"className":"acs-hero","align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull acs-hero" style="min-height:480px"><span aria-hidden="true" class="wp-block-cover__background has-foreground-background-color has-background-dim-90 has-background-dim"></span><div class="wp-block-cover__inner-container">
<!-- wp:paragraph {"className":"is-style-acs-label","textColor":"background"} -->
<p class="is-style-acs-label has-background-color has-text-color"><?php echo esc_html__( 'Edition', 'awards-core-studio' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:post-title {"level":1,"textColor":"background","fontSize":"display"} /-->
<!-- wp:post-excerpt {"textColor":"background","fontSize":"large"} /-->
</div></div>
<!-- /wp:cover -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:awards-core/vote-button /-->
<!-- wp:post-content {"layout":{"type":"constrained"}} /-->
<!-- wp:group {"className":"acs-coming","layout":{"type":"constrained"}} -->
<div class="wp-block-group acs-coming"><!-- wp:paragraph -->
<p><?php echo esc_html( sprintf( /* translators: %s: name of a block */ __( 'Coming in a later version: %s', 'awards-core-studio' ), __( 'Phases and dates', 'awards-core-studio' ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"acs-coming","layout":{"type":"constrained"}} -->
<div class="wp-block-group acs-coming"><!-- wp:paragraph -->
<p><?php echo esc_html( sprintf( /* translators: %s: name of a block */ __( 'Coming in a later version: %s', 'awards-core-studio' ), __( 'Categories, finalists and winners', 'awards-core-studio' ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"acs-coming","layout":{"type":"constrained"}} -->
<div class="wp-block-group acs-coming"><!-- wp:paragraph -->
<p><?php echo esc_html( sprintf( /* translators: %s: name of a block */ __( 'Coming in a later version: %s', 'awards-core-studio' ), __( 'Award ceremony', 'awards-core-studio' ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"acs-coming","layout":{"type":"constrained"}} -->
<div class="wp-block-group acs-coming"><!-- wp:paragraph -->
<p><?php echo esc_html( sprintf( /* translators: %s: name of a block */ __( 'Coming in a later version: %s', 'awards-core-studio' ), __( 'Partners', 'awards-core-studio' ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</main>
<!-- /wp:group -->

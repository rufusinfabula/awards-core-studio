<?php
/**
 * Title: Award page
 * Slug: awards-core-studio/template-award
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
<p class="is-style-acs-label has-background-color has-text-color"><?php echo esc_html__( 'Award', 'awards-core-studio' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:post-title {"level":1,"textColor":"background","fontSize":"display"} /-->
<!-- wp:post-excerpt {"textColor":"background","fontSize":"large"} /-->
</div></div>
<!-- /wp:cover -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:post-content {"layout":{"type":"constrained"}} /-->
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Editions', 'awards-core-studio' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:awards-core/editions {"align":"wide"} /-->
<!-- wp:heading {"level":2,"anchor":"hall-of-fame"} -->
<h2 class="wp-block-heading" id="hall-of-fame"><?php echo esc_html__( 'Hall of fame', 'awards-core-studio' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:awards-core/hall-of-fame {"align":"wide"} /-->
</div>
<!-- /wp:group -->
</main>
<!-- /wp:group -->

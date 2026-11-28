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
<!-- wp:post-content {"layout":{"type":"constrained"}} /-->

<!-- wp:awards-core/edition-state {"states":["announced","running"],"align":"wide"} -->
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Phases and dates', 'awards-core-studio' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:awards-core/phases {"align":"wide"} /-->
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Categories', 'awards-core-studio' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:awards-core/categories {"align":"wide"} /-->
<!-- /wp:awards-core/edition-state -->

<!-- wp:awards-core/edition-state {"states":["closed"],"align":"wide"} -->
<!-- wp:awards-core/winners {"showHeading":false,"align":"wide"} /-->
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'All the categories', 'awards-core-studio' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:awards-core/categories {"align":"wide"} /-->
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Phases', 'awards-core-studio' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:awards-core/phases {"align":"wide"} /-->
<!-- /wp:awards-core/edition-state -->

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

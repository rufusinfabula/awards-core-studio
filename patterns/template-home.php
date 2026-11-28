<?php
/**
 * Title: Home page
 * Slug: awards-core-studio/template-home
 * Inserter: no
 *
 * @package AwardsCoreStudio
 */

?>
<!-- wp:group {"tagName":"main","layout":{"type":"constrained"}} -->
<main class="wp-block-group">
<!-- wp:cover {"dimRatio":100,"overlayColor":"surface","minHeight":420,"isUserOverlayColor":true,"isDark":false,"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-light" style="min-height:420px"><span aria-hidden="true" class="wp-block-cover__background has-surface-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container">
<!-- wp:site-title {"level":1,"textAlign":"center","textColor":"foreground","fontSize":"display"} /-->
<!-- wp:site-tagline {"textAlign":"center","textColor":"foreground","fontSize":"large"} /-->
<!-- wp:group {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:awards-core/vote-button /--></div>
<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:group {"className":"acs-coming","layout":{"type":"constrained"}} -->
<div class="wp-block-group acs-coming"><!-- wp:paragraph -->
<p><?php echo esc_html( sprintf( /* translators: %s: name of a block */ __( 'Coming in a later version: %s', 'awards-core-studio' ), __( 'Current edition: phase, dates and categories', 'awards-core-studio' ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"acs-coming","layout":{"type":"constrained"}} -->
<div class="wp-block-group acs-coming"><!-- wp:paragraph -->
<p><?php echo esc_html( sprintf( /* translators: %s: name of a block */ __( 'Coming in a later version: %s', 'awards-core-studio' ), __( 'Latest winners', 'awards-core-studio' ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Our awards', 'awards-core-studio' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:query {"queryId":11,"query":{"perPage":12,"postType":"awards_award","order":"asc","orderBy":"title","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"is-style-acs-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-acs-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","scale":"contain","width":"96px"} /-->
<!-- wp:post-title {"isLink":true,"fontSize":"large"} /-->
<!-- wp:post-excerpt {"moreText":""} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
</main>
<!-- /wp:group -->

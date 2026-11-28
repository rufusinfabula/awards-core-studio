<?php
/**
 * Title: Page not found
 * Slug: awards-core-studio/template-404
 * Inserter: no
 *
 * @package AwardsCoreStudio
 */

?>
<!-- wp:group {"tagName":"main","layout":{"type":"constrained"}} -->
<main class="wp-block-group">
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading {"level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-xx-large-font-size"><?php echo esc_html__( 'Page not found', 'awards-core-studio' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'The page you are looking for does not exist or has moved. Try a search.', 'awards-core-studio' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'awards-core-studio' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr__( 'Search', 'awards-core-studio' ); ?>"} /-->
</div>
<!-- /wp:group -->
</main>
<!-- /wp:group -->

<?php
/**
 * Title: Search results
 * Slug: awards-core-studio/template-search
 * Inserter: no
 *
 * @package AwardsCoreStudio
 */

?>
<!-- wp:group {"tagName":"main","layout":{"type":"constrained"}} -->
<main class="wp-block-group">
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:query-title {"type":"search"} /-->
<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'awards-core-studio' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr__( 'Search', 'awards-core-studio' ); ?>"} /-->
<!-- wp:query {"queryId":13,"query":{"inherit":true}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<!-- wp:post-title {"isLink":true,"fontSize":"large"} /-->
<!-- wp:post-excerpt /-->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /--><!-- wp:query-pagination-numbers /--><!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results --><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Nothing found. Try other words.', 'awards-core-studio' ); ?></p>
<!-- /wp:paragraph --><!-- /wp:query-no-results --></div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
</main>
<!-- /wp:group -->

<?php
/**
 * Title: Call to vote
 * Slug: awards-core-studio/cta-vote
 * Categories: awards-core-studio, call-to-action
 * Description: A band inviting visitors to vote, with the button of the phase open now.
 *
 * @package AwardsCoreStudio
 */

?>
<!-- wp:group {"align":"full","backgroundColor":"primary","textColor":"background","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-color has-primary-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"textAlign":"center","fontSize":"xx-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php echo esc_html__( 'Your vote counts', 'awards-core-studio' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
	<p class="has-text-align-center has-large-font-size"><?php echo esc_html__( 'Choose the people and organisations that make a difference, and invite your friends to do the same.', 'awards-core-studio' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:group {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-group"><!-- wp:awards-core/vote-button /--></div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

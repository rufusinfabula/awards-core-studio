<?php
/**
 * Title: Footer
 * Slug: awards-core-studio/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package AwardsCoreStudio
 */

?>
<!-- wp:group {"className":"acs-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group acs-footer" style="margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column {"width":"40%"} -->
		<div class="wp-block-column" style="flex-basis:40%">
			<!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"1.5rem"}}} /-->
			<!-- wp:site-tagline {"style":{"typography":{"fontSize":"var:preset|font-size|small"}}} /-->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"className":"is-style-acs-label"} -->
			<p class="is-style-acs-label"><?php echo esc_html__( 'Organized by', 'awards-core-studio' ); ?></p>
			<!-- /wp:paragraph -->
			<?php if ( awards_core_studio_has_engine() ) : ?>
			<!-- wp:awards-core/organizer /-->
			<?php endif; ?>
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:separator {"className":"is-style-wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|30"}}}} -->
	<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--30)"/>
	<!-- /wp:separator -->

	<!-- wp:group {"className":"acs-footer__links","layout":{"type":"flex","flexWrap":"wrap"}} -->
	<div class="wp-block-group acs-footer__links">
		<!-- wp:paragraph -->
		<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
		<!-- /wp:paragraph -->
		<?php if ( get_privacy_policy_url() ) : ?>
		<!-- wp:paragraph -->
		<p><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php echo esc_html__( 'Privacy Policy', 'awards-core-studio' ); ?></a></p>
		<!-- /wp:paragraph -->
		<?php endif; ?>
		<!-- wp:paragraph -->
		<p><a href="#cookie-settings"><?php echo esc_html__( 'Cookie preferences', 'awards-core-studio' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

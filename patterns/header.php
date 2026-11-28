<?php
/**
 * Title: Header
 * Slug: awards-core-studio/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package AwardsCoreStudio
 */

?>
<!-- wp:group {"tagName":"div","className":"acs-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group acs-header" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group">
		<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:site-logo {"width":56} /-->
			<!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"1.25rem"}}} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"acs-header__actions","layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group acs-header__actions">
			<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right"}} /-->
			<?php if ( awards_core_studio_has_engine() ) : ?>
			<!-- wp:awards-core/vote-button /-->
			<?php endif; ?>
			<!-- wp:html -->
			<button type="button" class="acs-scheme-toggle" aria-pressed="false" aria-label="<?php echo esc_attr__( 'Dark mode', 'awards-core-studio' ); ?>" title="<?php echo esc_attr__( 'Light or dark', 'awards-core-studio' ); ?>">
				<svg class="acs-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/></svg>
				<svg class="acs-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
			</button>
			<!-- /wp:html -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

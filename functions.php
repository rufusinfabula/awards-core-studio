<?php
/**
 * Awards Core Studio functions.
 *
 * @package AwardsCoreStudio
 */

defined( 'ABSPATH' ) || exit;

define( 'AWARDS_CORE_STUDIO_VERSION', wp_get_theme( 'awards-core-studio' )->get( 'Version' ) );

/**
 * Theme setup: translations and editor styles.
 */
add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'awards-core-studio', get_template_directory() . '/languages' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'style.css' );
	}
);

/**
 * Mode the site opens in, chosen by the administrator (Appearance → Light / dark): light or dark.
 */
function awards_core_studio_default_scheme(): string {
	return 'dark' === get_theme_mod( 'acs_default_scheme', 'light' ) ? 'dark' : 'light';
}

/**
 * Light or dark before the first paint: the mode chosen by the administrator, unless the
 * visitor has switched with the sun/moon button (sessionStorage, kept while browsing).
 */
add_action(
	'wp_head',
	function () {
		$default = awards_core_studio_default_scheme();
		printf(
			"<script>(function(d){var s=null;try{s=window.sessionStorage.getItem('acsScheme')}catch(e){}document.documentElement.dataset.scheme=(s==='dark'||s==='light')?s:d})(%s)</script>\n",
			wp_json_encode( $default )
		);
	},
	0
);

/**
 * Appearance → Light / dark: the mode the site opens in.
 */
add_action(
	'admin_menu',
	function () {
		add_theme_page(
			__( 'Light / dark', 'awards-core-studio' ),
			__( 'Light / dark', 'awards-core-studio' ),
			'edit_theme_options',
			'acs-scheme',
			'awards_core_studio_scheme_page'
		);
	}
);

/**
 * The Light / dark page.
 */
function awards_core_studio_scheme_page(): void {
	if ( isset( $_POST['acs_default_scheme'] ) && check_admin_referer( 'acs_scheme' ) && current_user_can( 'edit_theme_options' ) ) {
		set_theme_mod( 'acs_default_scheme', 'dark' === $_POST['acs_default_scheme'] ? 'dark' : 'light' );
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Saved.', 'awards-core-studio' ) . '</p></div>';
	}
	$current = awards_core_studio_default_scheme();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Light / dark', 'awards-core-studio' ); ?></h1>
		<p><?php esc_html_e( 'Every style variation has a light and a dark version. Choose the one the site opens in: visitors can always switch with the sun/moon button in the header, and their choice is kept while they browse.', 'awards-core-studio' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'acs_scheme' ); ?>
			<fieldset>
				<legend class="screen-reader-text"><?php esc_html_e( 'The site opens in', 'awards-core-studio' ); ?></legend>
				<p><label><input type="radio" name="acs_default_scheme" value="light" <?php checked( $current, 'light' ); ?>> <?php esc_html_e( 'Light', 'awards-core-studio' ); ?></label></p>
				<p><label><input type="radio" name="acs_default_scheme" value="dark" <?php checked( $current, 'dark' ); ?>> <?php esc_html_e( 'Dark', 'awards-core-studio' ); ?></label></p>
			</fieldset>
			<?php submit_button(); ?>
		</form>
		<p class="description"><?php esc_html_e( 'Colours, fonts and the style variation are chosen in Appearance → Editor → Styles.', 'awards-core-studio' ); ?></p>
	</div>
	<?php
}

/**
 * Front-end assets. Version + file time: browsers fetch them again whenever they change.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$dir = get_template_directory();
		wp_enqueue_style( 'awards-core-studio', get_stylesheet_uri(), array(), AWARDS_CORE_STUDIO_VERSION . '.' . filemtime( $dir . '/style.css' ) );
		wp_enqueue_script(
			'awards-core-studio',
			get_template_directory_uri() . '/assets/js/theme.js',
			array(),
			AWARDS_CORE_STUDIO_VERSION . '.' . filemtime( $dir . '/assets/js/theme.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
);

/**
 * Pattern category and block styles of the theme.
 */
add_action(
	'init',
	function () {
		register_block_pattern_category( 'awards-core-studio', array( 'label' => __( 'Awards', 'awards-core-studio' ) ) );
		register_block_style(
			'core/group',
			array(
				'name'  => 'acs-card',
				'label' => __( 'Card', 'awards-core-studio' ),
			)
		);
		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'acs-label',
				'label' => __( 'Label', 'awards-core-studio' ),
			)
		);
		register_block_style(
			'core/post-featured-image',
			array(
				'name'  => 'acs-logo',
				'label' => __( 'Logo', 'awards-core-studio' ),
			)
		);
	}
);

/**
 * Whether Awards Core Engine is active.
 */
function awards_core_studio_has_engine(): bool {
	return defined( 'AWARDS_CORE_VERSION' );
}

/**
 * Themes cannot declare required plugins: remind administrators that the theme
 * is made for Awards Core Engine.
 */
add_action(
	'admin_notices',
	function () {
		if ( awards_core_studio_has_engine() || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__( 'Awards Core Studio is made for the Awards Core Engine plugin, which adds awards, editions, categories and their blocks. Install and activate it to use the theme fully.', 'awards-core-studio' )
		);
	}
);

/**
 * Placeholders of the blocks coming in a later version: visible to editors only.
 */
add_filter(
	'render_block',
	function ( $content, $block ) {
		if ( ! empty( $block['attrs']['className'] ) && str_contains( $block['attrs']['className'], 'acs-coming' ) && ! current_user_can( 'edit_posts' ) ) {
			return '';
		}
		return $content;
	},
	10,
	2
);

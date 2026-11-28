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
 * Front-end stylesheet. Version + file time: browsers fetch it again whenever it changes.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style(
			'awards-core-studio',
			get_stylesheet_uri(),
			array(),
			AWARDS_CORE_STUDIO_VERSION . '.' . filemtime( get_template_directory() . '/style.css' )
		);
	}
);

/**
 * Themes cannot declare required plugins: remind administrators that the theme
 * is made for Awards Core Engine.
 */
add_action(
	'admin_notices',
	function () {
		if ( defined( 'AWARDS_CORE_VERSION' ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__( 'Awards Core Studio is made for the Awards Core Engine plugin, which adds awards, editions, categories and their blocks. Install and activate it to use the theme fully.', 'awards-core-studio' )
		);
	}
);

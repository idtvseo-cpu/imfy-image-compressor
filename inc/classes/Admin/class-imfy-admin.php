<?php
/**
 * Class handles Admin Interface and Settings.
 */
class Imfy_Admin {

	/**
	 * Init hooks.
	 */
	public function init() {
		add_action( 'admin_menu', [ $this, 'add_menu_page' ] );
		add_action( 'admin_init', [ $this, 'register_settings' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
	}

	/**
	 * Add Admin Menu.
	 */
	public function add_menu_page() {
		add_options_page(
			'Imfy Compressor',
			'Imfy Compressor',
			'manage_options',
			'imfy-compressor',
			[ $this, 'render_page' ]
		);
	}

	/**
	 * Enqueue Admin Assets.
	 */
	public function enqueue_assets( $hook ) {
		// Only load on our settings page
		if ( 'settings_page_imfy-compressor' !== $hook ) {
			return;
		}
		
		wp_enqueue_style( 'imfy-admin', IMFY_PLUGIN_URL . 'assets/css/admin.css', [], IMFY_VERSION );
	}

	/**
	 * Register Settings.
	 */
	public function register_settings() {
		// Group
		$group = 'imfy_options_group';

		register_setting( $group, 'imfy_enable_resize', [
			'type' => 'boolean',
			'default' => false,
			'sanitize_callback' => 'rest_sanitize_boolean',
		] );

		register_setting( $group, 'imfy_max_width', [
			'type' => 'integer',
			'default' => 1400,
			'sanitize_callback' => 'absint',
		] );

		register_setting( $group, 'imfy_quality', [
			'type' => 'integer',
			'default' => 82,
			'sanitize_callback' => 'absint',
		] );

		register_setting( $group, 'imfy_convert_webp', [
			'type' => 'boolean',
			'default' => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
		] );

		register_setting( $group, 'imfy_serve_webp', [
			'type' => 'boolean',
			'default' => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
		] );
	}

	/**
	 * Render Settings Page.
	 */
	public function render_page() {
		// Load View
		include IMFY_PLUGIN_DIR . 'inc/views/admin-page.php';
	}
}

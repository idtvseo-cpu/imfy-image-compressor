<?php
/**
 * Plugin Name: Imfy Image Compressor
 * Plugin URI:  https://github.com/ranjan/imfy-image-compressor
 * Description: Automatically resize, compress, and convert images to WebP. Includes SEO renaming and responsive WebP display.
 * Version:     3.3.0
 * Author:      Ranjan
 * Author URI:  https://profiles.wordpress.org/ranjan
 * License:     GPL-2.0+
 * Text Domain: imfy-compressor
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Constants.
define( 'IMFY_VERSION', '3.2.0' );
define( 'IMFY_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'IMFY_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Includes
// We could use an autoloader here, but for clarity and speed we'll just require nicely.

// Core Engine
require_once IMFY_PLUGIN_DIR . 'inc/classes/Engine/class-imfy-engine.php';
require_once IMFY_PLUGIN_DIR . 'inc/classes/Engine/class-imfy-manager.php';
require_once IMFY_PLUGIN_DIR . 'inc/classes/Engine/class-imfy-seo.php';

// Frontend
require_once IMFY_PLUGIN_DIR . 'inc/classes/Frontend/class-imfy-display.php';

// Admin
if ( is_admin() ) {
	require_once IMFY_PLUGIN_DIR . 'inc/classes/Admin/class-imfy-admin.php';
}

/**
 * Initialize Plugin.
 */
function imfy_init() {
	// 1. Admin Settings
	if ( is_admin() && class_exists( 'Imfy_Admin' ) ) {
		$admin = new Imfy_Admin();
		$admin->init();
	}

	// 2. SEO (Renaming, Alt Text)
	if ( class_exists( 'Imfy_SEO' ) ) {
		$seo = new Imfy_SEO();
		$seo->init();
	}

	// 3. Manager (Upload interception)
	if ( class_exists( 'Imfy_Manager' ) ) {
		$manager = new Imfy_Manager();
		$manager->init();
	}

	// 4. Frontend Display
	if ( class_exists( 'Imfy_Display' ) ) {
		$display = new Imfy_Display();
		$display->init();
	}
}
add_action( 'plugins_loaded', 'imfy_init' );

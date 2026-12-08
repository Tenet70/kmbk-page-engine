<?php
/**
 * Plugin Name:       KMBK Page Engine
 * Plugin URI:        https://github.com/Tenet70/kmbk-page-engine
 * Description:       An open, fast, easy-to-use visual page builder with clean drag-and-drop layouts, inline text editing, responsive Desktop/Tablet/Phone controls, Brand Styles, Page History, and smooth animations.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            KMBK Page Engine
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       kmbk-page-engine
 *
 * @package KMBKPageEngine
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KMBK_PAGE_ENGINE_VERSION', '1.0.0' );
define( 'KMBK_PAGE_ENGINE_FILE', __FILE__ );
define( 'KMBK_PAGE_ENGINE_PATH', plugin_dir_path( __FILE__ ) );
define( 'KMBK_PAGE_ENGINE_URL', plugin_dir_url( __FILE__ ) );
define( 'KMBK_PAGE_ENGINE_BASENAME', plugin_basename( __FILE__ ) );

define( 'KMBK_PAGE_ENGINE_META_ENABLED', '_kmbk_page_engine_enabled' );
define( 'KMBK_PAGE_ENGINE_META_DATA', '_kmbk_page_engine_data' );
define( 'KMBK_PAGE_ENGINE_META_REVISIONS', '_kmbk_page_engine_revisions' );
define( 'KMBK_PAGE_ENGINE_OPTION_KEY', 'kmbk_page_engine_settings' );
define( 'KMBK_PAGE_ENGINE_DESIGN_KEY', 'kmbk_page_engine_brand_styles' );

require_once KMBK_PAGE_ENGINE_PATH . 'src/Autoloader.php';
\KMBKPageEngine\Autoloader::register();

/**
 * Return the singleton KMBK Page Engine plugin instance.
 */
function kmbk_page_engine(): \KMBKPageEngine\Plugin {
	return \KMBKPageEngine\Plugin::instance();
}

add_action(
	'plugins_loaded',
	static function (): void {
		kmbk_page_engine()->boot();
	}
);

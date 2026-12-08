<?php
/**
 * Plugin Name:       PageCraft
 * Plugin URI:        https://github.com/Tenet70/pagecraft
 * Description:       An open, fast, easy-to-use visual page builder with clean drag-and-drop layouts, inline text editing, responsive Desktop/Tablet/Phone controls, Brand Styles, Page History, and smooth animations.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            PageCraft
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       pagecraft
 *
 * @package PageCraft
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PAGECRAFT_VERSION', '1.0.0' );
define( 'PAGECRAFT_FILE', __FILE__ );
define( 'PAGECRAFT_PATH', plugin_dir_path( __FILE__ ) );
define( 'PAGECRAFT_URL', plugin_dir_url( __FILE__ ) );
define( 'PAGECRAFT_BASENAME', plugin_basename( __FILE__ ) );

define( 'PAGECRAFT_META_ENABLED', '_pagecraft_enabled' );
define( 'PAGECRAFT_META_DATA', '_pagecraft_data' );
define( 'PAGECRAFT_META_REVISIONS', '_pagecraft_revisions' );
define( 'PAGECRAFT_OPTION_KEY', 'pagecraft_settings' );
define( 'PAGECRAFT_DESIGN_KEY', 'pagecraft_brand_styles' );

require_once PAGECRAFT_PATH . 'src/Autoloader.php';
\PageCraft\Autoloader::register();

/**
 * Return the singleton PageCraft plugin instance.
 */
function pagecraft(): \PageCraft\Plugin {
	return \PageCraft\Plugin::instance();
}

add_action(
	'plugins_loaded',
	static function (): void {
		pagecraft()->boot();
	}
);

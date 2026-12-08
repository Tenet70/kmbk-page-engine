<?php
/**
 * Clean uninstall for PageCraft.
 *
 * @package PageCraft
 */

declare(strict_types=1);

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'pagecraft_settings' );
delete_option( 'pagecraft_brand_styles' );

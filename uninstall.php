<?php
/**
 * Clean uninstall for KMBK Page Engine.
 *
 * @package KMBKPageEngine
 */

declare(strict_types=1);

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'kmbk_page_engine_settings' );
delete_option( 'kmbk_page_engine_brand_styles' );
delete_option( 'kmbk_page_engine_pagecraft_migrated' );

<?php
/**
 * KMBK Page Engine Main Plugin Orchestrator.
 *
 * @package KMBKPageEngine
 */

declare(strict_types=1);

namespace KMBKPageEngine;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin {

	private static ?Plugin $instance = null;
	private bool $booted             = false;

	public Settings $settings;
	public Builder $builder;
	public Renderer $renderer;
	public MediaAjax $media;

	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {}

	public function boot(): void {
		if ( $this->booted ) {
			return;
		}
		$this->booted = true;

		$this->maybe_migrate_legacy_meta();

		$this->settings = new Settings();
		$this->builder  = new Builder();
		$this->renderer = new Renderer();
		$this->media    = new MediaAjax();

		$this->settings->register_hooks();
		$this->builder->register_hooks();
		$this->renderer->register_hooks();
		$this->media->register_hooks();

		if ( is_admin() ) {
			add_action( 'admin_notices', array( $this, 'maybe_warn_legacy_plugin' ) );
		}

		do_action( 'kmbk_page_engine_loaded', $this );
	}

	/**
	 * One-time seamless migration of legacy _pagecraft_* post meta & options to KMBK Page Engine keys.
	 */
	private function maybe_migrate_legacy_meta(): void {
		if ( get_option( 'kmbk_page_engine_legacy_migrated', '' ) === '1' ) {
			return;
		}
		global $wpdb;
		$pairs = array(
			'_pagecraft_enabled'   => KMBK_PAGE_ENGINE_META_ENABLED,
			'_pagecraft_data'      => KMBK_PAGE_ENGINE_META_DATA,
			'_pagecraft_revisions' => KMBK_PAGE_ENGINE_META_REVISIONS,
		);
		foreach ( $pairs as $old_key => $new_key ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			$rows = $wpdb->get_results( $wpdb->prepare( "SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = %s", $old_key ), ARRAY_A );
			if ( is_array( $rows ) ) {
				foreach ( $rows as $row ) {
					$pid = (int) $row['post_id'];
					if ( '' === (string) get_post_meta( $pid, $new_key, true ) ) {
						update_post_meta( $pid, $new_key, $row['meta_value'] );
					}
				}
			}
		}
		update_option( 'kmbk_page_engine_legacy_migrated', '1', false );
	}

	/**
	 * Warn administrators if the old pre-rename PageCraft plugin is still active alongside KMBK Page Engine.
	 */
	public function maybe_warn_legacy_plugin(): void {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		$active = (array) get_option( 'active_plugins', array() );
		foreach ( $active as $pf ) {
			if ( false !== stripos( (string) $pf, 'pagecraft' ) ) {
				echo '<div class="notice notice-warning"><p>';
				echo wp_kses_post(
					__( '<strong>KMBK Page Engine:</strong> An older legacy <em>PageCraft</em> plugin is still active and adds duplicate "Edit with PageCraft" links. Your layouts have been migrated automatically — you can safely deactivate the old PageCraft plugin under <strong>Plugins</strong>.', 'kmbk-page-engine' )
				);
				echo '</p></div>';
				break;
			}
		}
	}

	public function is_pro(): bool {
		return (bool) apply_filters( 'kmbk_page_engine_is_pro_active', false );
	}

	public function has_feature( string $feature ): bool {
		return (bool) apply_filters( 'kmbk_page_engine_has_feature', false, sanitize_key( $feature ) );
	}
}

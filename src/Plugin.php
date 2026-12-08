<?php
/**
 * PageCraft Main Plugin Orchestrator.
 *
 * @package PageCraft
 */

declare(strict_types=1);

namespace PageCraft;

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

		$this->settings = new Settings();
		$this->builder  = new Builder();
		$this->renderer = new Renderer();
		$this->media    = new MediaAjax();

		$this->settings->register_hooks();
		$this->builder->register_hooks();
		$this->renderer->register_hooks();
		$this->media->register_hooks();

		do_action( 'pagecraft_loaded', $this );
	}

	public function is_pro(): bool {
		return (bool) apply_filters( 'pagecraft_is_pro_active', false );
	}

	public function has_feature( string $feature ): bool {
		return (bool) apply_filters( 'pagecraft_has_feature', false, sanitize_key( $feature ) );
	}
}

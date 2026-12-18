<?php
/**
 * Frontend HTML & Scoped Responsive CSS Renderer for KMBK Page Engine v1.1.0.
 *
 * Supports TRBL box-model spacing, rich typography, gradients/overlays/video backgrounds,
 * 24-icon SVG library, conditional asset loading, local GDPR Google Fonts, and 26 native Free blocks.
 *
 * @package KMBKPageEngine
 */

declare(strict_types=1);

namespace KMBKPageEngine;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Renderer {

	/**
	 * Built-in 24 crisp inline SVG icon paths (24x24 Lucide-style stroke icons).
	 *
	 * @return array<string, string>
	 */
	public static function svg_icon_paths(): array {
		return array(
			'check'        => '<polyline points="20 6 9 17 4 12"/>',
			'star'         => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
			'bolt'         => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
			'shield'       => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
			'rocket'       => '<path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/>',
			'heart'        => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
			'globe'        => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
			'mail'         => '<rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/>',
			'phone'        => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 3.1 5.2 2 2 0 0 1 5.1 3h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.8a2 2 0 0 1-.4 2.1L9.1 10.9a16 16 0 0 0 4 4l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
			'map-pin'      => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
			'clock'        => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
			'award'        => '<circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/>',
			'layers'       => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
			'code'         => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
			'users'        => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
			'trending-up'  => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
			'lock'         => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
			'sparkles'     => '<path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z"/>',
			'camera'       => '<path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>',
			'shopping-bag' => '<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
			'calendar'     => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
			'message'      => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
			'play'         => '<polygon points="5 3 19 12 5 21 5 3"/>',
			'arrow-right'  => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
		);
	}

	public static function render_svg_icon( string $name, int $size = 22, string $color = 'currentColor' ): string {
		$paths = self::svg_icon_paths();
		$inner = $paths[ sanitize_key( $name ) ] ?? $paths['sparkles'];
		return sprintf(
			'<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="%2$s" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%3$s</svg>',
			max( 12, min( 96, $size ) ),
			esc_attr( $color ),
			$inner
		);
	}

	public function register_hooks(): void {
		add_filter( 'the_content', array( $this, 'filter_content' ), 20 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
		add_action( 'wp_footer', array( $this, 'render_reading_progress_markup' ) );
	}

	/**
	 * Determine whether the current frontend request needs Page Engine CSS/JS.
	 */
	private function should_load_frontend_assets(): bool {
		$opts = Settings::get_options();
		if ( '1' !== (string) ( $opts['conditional_assets'] ?? '1' ) ) {
			return true;
		}
		if ( (bool) apply_filters( 'kmbk_page_engine_has_global_assets', false ) ) {
			return true;
		}
		if ( is_singular() ) {
			$post_id = get_the_ID();
			if ( $post_id && '1' === get_post_meta( $post_id, KMBK_PAGE_ENGINE_META_ENABLED, true ) ) {
				return true;
			}
		}
		return false;
	}

	public static function build_brand_styles_css(): string {
		$ds   = Settings::get_brand_styles();
		$opts = Settings::get_options();

		$vars   = array();
		$vars[] = '--kmbkpe-container-width: ' . absint( $opts['container_width'] ) . 'px;';
		$vars[] = '--kmbkpe-primary: ' . esc_attr( (string) $opts['primary_color'] ) . ';';

		if ( ! empty( $ds['colors'] ) && is_array( $ds['colors'] ) ) {
			foreach ( $ds['colors'] as $c ) {
				if ( ! empty( $c['var'] ) && ! empty( $c['value'] ) ) {
					$vars[] = sanitize_text_field( (string) $c['var'] ) . ': ' . sanitize_text_field( (string) $c['value'] ) . ';';
				}
			}
		}
		if ( ! empty( $ds['variables'] ) && is_array( $ds['variables'] ) ) {
			foreach ( $ds['variables'] as $v ) {
				if ( ! empty( $v['name'] ) && isset( $v['value'] ) ) {
					$vars[] = sanitize_text_field( (string) $v['name'] ) . ': ' . sanitize_text_field( (string) $v['value'] ) . ';';
				}
			}
		}

		$classes_css = array();
		if ( ! empty( $ds['typography'] ) && is_array( $ds['typography'] ) ) {
			foreach ( $ds['typography'] as $style ) {
				if ( empty( $style['slug'] ) ) {
					continue;
				}
				$slug       = sanitize_title( (string) $style['slug'] );
				$size       = max( 10, min( 96, absint( $style['size'] ?? 16 ) ) );
				$line_height = max( 1, min( 3, (float) ( $style['line_height'] ?? 1.5 ) ) );
				$weight     = in_array( (int) ( $style['weight'] ?? 400 ), array( 300, 400, 500, 600, 700, 800 ), true ) ? (int) $style['weight'] : 400;
				$vars[]     = '--kmbkpe-type-' . $slug . '-size: ' . $size . 'px;';
				$vars[]     = '--kmbkpe-type-' . $slug . '-line-height: ' . $line_height . ';';
				$vars[]     = '--kmbkpe-type-' . $slug . '-weight: ' . $weight . ';';
				$classes_css[] = '.kmbkpe-type-' . $slug . ', .kmbkpe-type-' . $slug . ' * { font-size: var(--kmbkpe-type-' . $slug . '-size) !important; line-height: var(--kmbkpe-type-' . $slug . '-line-height) !important; font-weight: var(--kmbkpe-type-' . $slug . '-weight) !important; }';
			}
		}
		if ( ! empty( $ds['spacing'] ) && is_array( $ds['spacing'] ) ) {
			foreach ( $ds['spacing'] as $space ) {
				if ( empty( $space['slug'] ) ) {
					continue;
				}
				$slug          = sanitize_title( (string) $space['slug'] );
				$size          = max( 0, min( 256, absint( $space['size'] ?? 16 ) ) );
				$vars[]        = '--kmbkpe-space-token-' . $slug . ': ' . $size . 'px;';
				$classes_css[] = '.kmbkpe-space-token-' . $slug . ' { padding: var(--kmbkpe-space-token-' . $slug . ') !important; }';
			}
		}
		if ( ! empty( $ds['classes'] ) && is_array( $ds['classes'] ) ) {
			foreach ( $ds['classes'] as $cl ) {
				if ( ! empty( $cl['name'] ) && ! empty( $cl['css'] ) ) {
					$cname         = sanitize_html_class( (string) $cl['name'] );
					$classes_css[] = '.' . $cname . ' { ' . self::sanitize_css_block( (string) $cl['css'] ) . ' }';
				}
			}
		}

		$out  = "@layer kmbkpe-base, kmbkpe-design, kmbkpe-custom;\n";
		$out .= "@layer kmbkpe-design {\n:root {\n  " . implode( "\n  ", $vars ) . "\n}\n" . implode( "\n", $classes_css ) . "\n}";
		return $out;
	}

	public function enqueue_frontend_assets(): void {
		if ( ! $this->should_load_frontend_assets() ) {
			return;
		}

		$opts = Settings::get_options();
		$ds   = Settings::get_brand_styles();

		if ( ! empty( $ds['google_fonts'] ) ) {
			$font_spec = trim( (string) $ds['google_fonts'] );
			$font_url  = '';
			if ( '1' === (string) ( $opts['local_google_fonts'] ?? '0' ) ) {
				$font_url = Settings::get_local_google_fonts_url( $font_spec );
			}
			if ( '' === $font_url ) {
				$font_q   = rawurlencode( $font_spec );
				$font_q   = str_replace( array( '%3A', '%3B', '%40' ), array( ':', ';', '@' ), $font_q );
				$font_url = 'https://fonts.googleapis.com/css2?family=' . $font_q . '&display=swap';
			}
			wp_enqueue_style( 'kmbk-page-engine-google-fonts', $font_url, array(), KMBK_PAGE_ENGINE_VERSION );
		}

		$ver_fe_css = (string) ( @filemtime( KMBK_PAGE_ENGINE_PATH . 'assets/css/frontend.css' ) ?: KMBK_PAGE_ENGINE_VERSION );
		wp_enqueue_style( 'kmbk-page-engine-frontend', KMBK_PAGE_ENGINE_URL . 'assets/css/frontend.css', array(), $ver_fe_css );

		$inline_parts   = array();
		$inline_parts[] = self::build_brand_styles_css();

		$extra_global_css = (string) apply_filters( 'kmbk_page_engine_global_css', '' );
		if ( '' !== $extra_global_css ) {
			$inline_parts[] = "@layer kmbkpe-custom {\n" . self::sanitize_css_block( $extra_global_css ) . "\n}";
		}

		if ( is_singular() ) {
			$post_id = get_the_ID();
			if ( $post_id && '1' === get_post_meta( $post_id, KMBK_PAGE_ENGINE_META_ENABLED, true ) ) {
				$tree = json_decode( (string) get_post_meta( $post_id, KMBK_PAGE_ENGINE_META_DATA, true ), true );
				if ( is_array( $tree ) ) {
					$css = self::collect_all_page_css( $tree );
					if ( '' !== $css ) {
						$inline_parts[] = "@layer kmbkpe-custom {\n" . $css . "\n}";
					}
				}
			}
		}

		wp_add_inline_style( 'kmbk-page-engine-frontend', implode( "\n\n", $inline_parts ) );

		// Always enqueue frontend.js when Page Engine is active so interactive widgets (menus, tabs, accordions, sliders, galleries, video) never break when animations are disabled.
		$ver_fe_js = (string) ( @filemtime( KMBK_PAGE_ENGINE_PATH . 'assets/js/frontend.js' ) ?: KMBK_PAGE_ENGINE_VERSION );
		wp_enqueue_script( 'kmbk-page-engine-frontend', KMBK_PAGE_ENGINE_URL . 'assets/js/frontend.js', array(), $ver_fe_js, true );
		wp_localize_script(
			'kmbk-page-engine-frontend',
			'KMBK_PAGE_ENGINE_FRONT',
			(array) apply_filters(
				'kmbk_page_engine_frontend_script_data',
				array(
					'ajaxUrl'           => admin_url( 'admin-ajax.php' ),
					'animationsEnabled' => '1' === (string) $opts['enable_animations'],
				)
			)
		);

		do_action( 'kmbk_page_engine_frontend_enqueue_assets' );
	}

	public function render_reading_progress_markup(): void {
		if ( ! is_singular() ) {
			return;
		}
		$post_id = get_the_ID();
		if ( ! $post_id || '1' !== get_post_meta( $post_id, KMBK_PAGE_ENGINE_META_ENABLED, true ) ) {
			return;
		}
		$opts = Settings::get_options();
		if ( 'top-bar' === $opts['scroll_progress'] ) {
			echo '<div class="kmbkpe-progress-bar-wrap" aria-hidden="true"><div class="kmbkpe-progress-bar-fill" id="kmbkpe-progress-bar-fill"></div></div>';
		} elseif ( 'circle' === $opts['scroll_progress'] ) {
			echo '<div class="kmbkpe-progress-circle" id="kmbkpe-progress-circle" aria-hidden="true"><svg viewBox="0 0 44 44"><circle class="kmbkpe-pc-bg" cx="22" cy="22" r="18"></circle><circle class="kmbkpe-pc-fg" cx="22" cy="22" r="18"></circle></svg><span class="kmbkpe-pc-pct">0%</span></div>';
		}
	}

	public static function sanitize_css_block( string $css ): string {
		$css = (string) preg_replace( '#</?style[^>]*>#i', '', $css );
		$css = (string) preg_replace( '#</?script[^>]*>#i', '', $css );
		return trim( $css );
	}

	/**
	 * Safely format a CSS length value (supports plain integers -> px, or explicit px/rem/em/%/vw/vh/clamp).
	 */
	private static function css_len( $val, string $fallback = '0px' ): string {
		if ( null === $val || '' === $val ) {
			return $fallback;
		}
		$str = trim( (string) $val );
		if ( is_numeric( $str ) ) {
			return $str . 'px';
		}
		if ( preg_match( '/^-?\d*\.?\d+(px|%|rem|em|vw|vh|ch)$|^auto$|^clamp\([^;{}]+\)$/i', $str ) ) {
			return $str;
		}
		return $fallback;
	}

	/**
	 * Compute TRBL padding or margin CSS declaration while keeping 100% backward compatibility with legacy uniform numbers.
	 *
	 * @param array<string, mixed> $node    Node data.
	 * @param string               $prop    'padding' or 'margin'.
	 * @param int                  $default Default numeric fallback.
	 */
	private static function build_box_spacing( array $node, string $prop, int $default = 0 ): string {
		$t = $node[ $prop . 'Top' ] ?? null;
		$r = $node[ $prop . 'Right' ] ?? null;
		$b = $node[ $prop . 'Bottom' ] ?? null;
		$l = $node[ $prop . 'Left' ] ?? null;

		if ( null !== $t || null !== $r || null !== $b || null !== $l ) {
			$u   = isset( $node[ $prop ] ) ? intval( $node[ $prop ] ) : $default;
			$fb  = $u . 'px';
			$fbh = 'margin' === $prop ? '0px' : $fb;
			return sprintf(
				'%s: %s %s %s %s;',
				$prop,
				self::css_len( $t, $fb ),
				self::css_len( $r, $fbh ),
				self::css_len( $b, $fb ),
				self::css_len( $l, $fbh )
			);
		}

		$u = isset( $node[ $prop ] ) ? intval( $node[ $prop ] ) : $default;
		if ( 'margin' === $prop ) {
			return "margin: {$u}px 0;";
		}
		return "padding: {$u}px;";
	}

	/**
	 * Build typography inline CSS string from optional rich typography attributes.
	 *
	 * @param array<string, mixed> $el Node data.
	 */
	private static function build_typo_css( array $el ): string {
		$css = '';
		if ( ! empty( $el['fontFamily'] ) ) {
			$ff = preg_replace( '/[^a-zA-Z0-9,\s\-"\']/', '', (string) $el['fontFamily'] );
			if ( '' !== $ff ) {
				$css .= ' font-family:' . esc_attr( $ff ) . ';';
			}
		}
		if ( ! empty( $el['fontWeight'] ) ) {
			$fw = intval( $el['fontWeight'] );
			if ( $fw >= 100 && $fw <= 900 ) {
				$css .= ' font-weight:' . $fw . ';';
			}
		}
		if ( ! empty( $el['lineHeight'] ) ) {
			$lh = (float) $el['lineHeight'];
			if ( $lh >= 0.8 && $lh <= 3.0 ) {
				$css .= ' line-height:' . $lh . ';';
			}
		}
		if ( isset( $el['letterSpacing'] ) && '' !== $el['letterSpacing'] ) {
			$ls = (float) $el['letterSpacing'];
			$css .= ' letter-spacing:' . $ls . 'px;';
		}
		if ( ! empty( $el['textTransform'] ) && in_array( $el['textTransform'], array( 'none', 'uppercase', 'lowercase', 'capitalize' ), true ) ) {
			$css .= ' text-transform:' . esc_attr( (string) $el['textTransform'] ) . ';';
		}
		if ( ! empty( $el['maxWidth'] ) ) {
			$mw = self::css_len( $el['maxWidth'], '' );
			if ( '' !== $mw ) {
				$css .= ' max-width:' . esc_attr( $mw ) . ';';
				if ( 'center' === (string) ( $el['align'] ?? '' ) ) {
					$css .= ' margin-left:auto; margin-right:auto;';
				}
			}
		}
		return $css;
	}

	/**
	 * @param array<int, mixed>  $nodes        Node list.
	 * @param array<int, string> $base_rules   Base CSS rules.
	 * @param array<int, string> $tablet_rules Tablet breakpoint rules.
	 * @param array<int, string> $mobile_rules Mobile breakpoint rules.
	 */
	private static function collect_node_css_recursive( array $nodes, array &$base_rules, array &$tablet_rules, array &$mobile_rules ): void {
		foreach ( $nodes as $node ) {
			if ( ! is_array( $node ) ) {
				continue;
			}
			$nid = isset( $node['id'] ) ? sanitize_html_class( (string) $node['id'] ) : '';
			if ( '' !== $nid ) {
				if ( ! empty( $node['customCss'] ) ) {
					$clean = self::sanitize_css_block( (string) $node['customCss'] );
					if ( '' !== $clean ) {
						$base_rules[] = str_replace( 'selector', '#' . $nid, $clean );
					}
				}
				if ( ! empty( $node['states'] ) && is_array( $node['states'] ) ) {
					foreach ( array( 'hover', 'focus' ) as $st ) {
						if ( empty( $node['states'][ $st ] ) || ! is_array( $node['states'][ $st ] ) ) {
							continue;
						}
						$s     = $node['states'][ $st ];
						$decls = array();
						if ( ! empty( $s['bg'] ) ) {
							$decls[] = 'background-color: ' . esc_attr( (string) $s['bg'] ) . ' !important;';
						}
						if ( ! empty( $s['color'] ) ) {
							$decls[] = 'color: ' . esc_attr( (string) $s['color'] ) . ' !important;';
						}
						if ( ! empty( $s['borderColor'] ) ) {
							$decls[] = 'border-color: ' . esc_attr( (string) $s['borderColor'] ) . ' !important;';
						}
						if ( isset( $s['opacity'] ) && '' !== $s['opacity'] && 1.0 !== (float) $s['opacity'] ) {
							$decls[] = 'opacity: ' . max( 0.0, min( 1.0, (float) $s['opacity'] ) ) . ' !important;';
						}
						$transforms = array();
						if ( ! empty( $s['scale'] ) && 1.0 !== (float) $s['scale'] ) {
							$transforms[] = 'scale(' . (float) $s['scale'] . ')';
						}
						if ( ! empty( $s['translateY'] ) ) {
							$transforms[] = 'translateY(' . intval( $s['translateY'] ) . 'px)';
						}
						if ( ! empty( $transforms ) ) {
							$decls[] = 'transform: ' . implode( ' ', $transforms ) . ' !important;';
						}
						if ( ! empty( $s['shadow'] ) && 'none' !== $s['shadow'] ) {
							$decls[] = 'box-shadow: 0 18px 36px rgba(15,23,42,0.16) !important;';
						}
						if ( ! empty( $decls ) ) {
							$base_rules[] = '#' . $nid . ':' . $st . ' { transition: all 0.22s ease; ' . implode( ' ', $decls ) . ' }';
						}
					}
				}
				if ( ! empty( $node['responsive'] ) && is_array( $node['responsive'] ) ) {
					foreach ( array( 'tablet', 'mobile' ) as $bp ) {
						if ( empty( $node['responsive'][ $bp ] ) || ! is_array( $node['responsive'][ $bp ] ) ) {
							continue;
						}
						$r    = $node['responsive'][ $bp ];
						$rule = array();
						if ( isset( $r['padding'] ) && '' !== $r['padding'] ) {
							$rule[] = 'padding: ' . intval( $r['padding'] ) . 'px !important;';
						}
						if ( isset( $r['margin'] ) && '' !== $r['margin'] ) {
							$rule[] = 'margin: ' . intval( $r['margin'] ) . 'px 0 !important;';
						}
						if ( isset( $r['fontSize'] ) && '' !== $r['fontSize'] ) {
							$rule[] = 'font-size: ' . intval( $r['fontSize'] ) . 'px !important;';
						}
						if ( ! empty( $r['align'] ) ) {
							$rule[] = 'text-align: ' . esc_attr( (string) $r['align'] ) . ' !important;';
						}
						if ( ! empty( $r['hide'] ) ) {
							$rule[] = 'display: none !important;';
						}
						if ( ! empty( $rule ) ) {
							$line = '#' . $nid . ' { ' . implode( ' ', $rule ) . ' }';
							if ( 'tablet' === $bp ) {
								$tablet_rules[] = $line;
							} else {
								$mobile_rules[] = $line;
							}
						}
						if ( isset( $r['columns'] ) && '' !== $r['columns'] ) {
							$col_line = '#' . $nid . ' > .kmbkpe-section-inner, #' . $nid . '.kmbkpe-container-node { grid-template-columns: repeat(' . max( 1, intval( $r['columns'] ) ) . ', minmax(0, 1fr)) !important; }';
							if ( 'tablet' === $bp ) {
								$tablet_rules[] = $col_line;
							} else {
								$mobile_rules[] = $col_line;
							}
						}
						if ( isset( $r['gap'] ) && '' !== $r['gap'] ) {
							$gap_line = '#' . $nid . ' > .kmbkpe-section-inner, #' . $nid . '.kmbkpe-container-node { gap: ' . intval( $r['gap'] ) . 'px !important; }';
							if ( 'tablet' === $bp ) {
								$tablet_rules[] = $gap_line;
							} else {
								$mobile_rules[] = $gap_line;
							}
						}
					}
				}
			}
			if ( ! empty( $node['children'] ) && is_array( $node['children'] ) ) {
				self::collect_node_css_recursive( $node['children'], $base_rules, $tablet_rules, $mobile_rules );
			}
		}
	}

	/**
	 * @param array<int, mixed> $tree Page tree.
	 */
	public static function collect_all_page_css( array $tree ): string {
		$base   = array();
		$tablet = array();
		$mobile = array();
		self::collect_node_css_recursive( $tree, $base, $tablet, $mobile );
		$out = implode( "\n", $base );
		if ( ! empty( $tablet ) ) {
			$out .= "\n@media (max-width: 1024px) {\n  " . implode( "\n  ", $tablet ) . "\n}";
		}
		if ( ! empty( $mobile ) ) {
			$out .= "\n@media (max-width: 782px) {\n  " . implode( "\n  ", $mobile ) . "\n}";
		}
		return trim( $out );
	}

	public function filter_content( string $content ): string {
		if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		$post_id = get_the_ID();
		if ( ! $post_id || '1' !== get_post_meta( $post_id, KMBK_PAGE_ENGINE_META_ENABLED, true ) ) {
			return $content;
		}
		$tree = json_decode( (string) get_post_meta( $post_id, KMBK_PAGE_ENGINE_META_DATA, true ), true );
		if ( ! is_array( $tree ) ) {
			return $content;
		}
		return self::render_tree_html( $tree, (int) $post_id );
	}

	/**
	 * @param array<string, mixed> $item Node data.
	 * @return array{class: string, attrs: string, style: string}
	 */
	public static function build_motion_attrs( array $item ): array {
		$classes = array();
		$attrs   = '';
		$styles  = array();

		$entrance = isset( $item['entrance'] ) ? sanitize_key( (string) $item['entrance'] ) : 'none';
		if ( '' !== $entrance && 'none' !== $entrance ) {
			$classes[] = 'kmbkpe-reveal';
			$classes[] = 'kmbkpe-reveal-' . $entrance;
			$attrs    .= ' data-kmbkpe-reveal="' . esc_attr( $entrance ) . '"';
			if ( ! empty( $item['entranceDelay'] ) ) {
				$attrs .= ' data-kmbkpe-delay="' . max( 0, min( 5000, intval( $item['entranceDelay'] ) ) ) . '"';
			}
			if ( ! empty( $item['entranceDuration'] ) ) {
				$dur      = max( 100, min( 5000, intval( $item['entranceDuration'] ) ) );
				$styles[] = '--kmbkpe-anim-dur:' . $dur . 'ms;';
			}
			$easing_map = array(
				'smooth'      => 'cubic-bezier(0.22,1,0.36,1)',
				'ease-out'    => 'cubic-bezier(0,0,0.2,1)',
				'ease-in-out' => 'cubic-bezier(0.4,0,0.2,1)',
				'linear'      => 'linear',
				'snappy'      => 'cubic-bezier(0.16,1,0.3,1)',
				'bounce'      => 'cubic-bezier(0.34,1.56,0.64,1)',
			);
			$easing_key = isset( $item['entranceEasing'] ) ? sanitize_key( (string) $item['entranceEasing'] ) : '';
			if ( '' !== $easing_key && isset( $easing_map[ $easing_key ] ) ) {
				$styles[] = '--kmbkpe-anim-ease:' . $easing_map[ $easing_key ] . ';';
			}
			$dist = ! empty( $item['entranceDistance'] ) ? max( 4, min( 200, intval( $item['entranceDistance'] ) ) ) : 26;
			if ( ! empty( $item['entranceDistance'] ) ) {
				$styles[] = '--kmbkpe-anim-dist:' . $dist . 'px;';
			}
			$dir = isset( $item['entranceDirection'] ) ? sanitize_key( (string) $item['entranceDirection'] ) : '';
			if ( 'up' === $dir ) {
				$styles[] = '--kmbkpe-anim-x:0px;--kmbkpe-anim-y:' . $dist . 'px;';
			} elseif ( 'down' === $dir ) {
				$styles[] = '--kmbkpe-anim-x:0px;--kmbkpe-anim-y:-' . $dist . 'px;';
			} elseif ( 'left' === $dir ) {
				$styles[] = '--kmbkpe-anim-x:' . $dist . 'px;--kmbkpe-anim-y:0px;';
			} elseif ( 'right' === $dir ) {
				$styles[] = '--kmbkpe-anim-x:-' . $dist . 'px;--kmbkpe-anim-y:0px;';
			}
		}

		$scroll_fx = isset( $item['scrollFx'] ) ? sanitize_key( (string) $item['scrollFx'] ) : 'none';
		if ( '' !== $scroll_fx && 'none' !== $scroll_fx ) {
			$classes[] = 'kmbkpe-scroll-fx';
			$speed     = isset( $item['scrollSpeed'] ) ? (float) $item['scrollSpeed'] : 0.35;
			$attrs    .= ' data-kmbkpe-scroll="' . esc_attr( $scroll_fx ) . '" data-kmbkpe-speed="' . esc_attr( (string) $speed ) . '"';
		}

		$hover_fx = isset( $item['hoverFx'] ) ? sanitize_key( (string) $item['hoverFx'] ) : 'none';
		if ( '' !== $hover_fx && 'none' !== $hover_fx ) {
			$classes[] = 'kmbkpe-hfx-' . $hover_fx;
			if ( in_array( $hover_fx, array( 'magnetic', 'tilt-3d', 'spotlight' ), true ) ) {
				$attrs .= ' data-kmbkpe-hover="' . esc_attr( $hover_fx ) . '"';
			}
		}

		$itrig = isset( $item['intTrigger'] ) ? sanitize_key( (string) $item['intTrigger'] ) : 'none';
		$iact  = isset( $item['intAction'] ) ? sanitize_key( (string) $item['intAction'] ) : 'none';
		if ( '' !== $itrig && 'none' !== $itrig && '' !== $iact && 'none' !== $iact ) {
			$attrs .= ' data-kmbkpe-trigger="' . esc_attr( $itrig ) . '" data-kmbkpe-action="' . esc_attr( $iact ) . '"';
			if ( ! empty( $item['intTarget'] ) ) {
				$attrs .= ' data-kmbkpe-target="' . esc_attr( (string) $item['intTarget'] ) . '"';
			}
			if ( ! empty( $item['intValue'] ) ) {
				$attrs .= ' data-kmbkpe-value="' . esc_attr( (string) $item['intValue'] ) . '"';
			}
		}

		if ( ! empty( $item['glass'] ) ) {
			$classes[] = 'kmbkpe-glass';
		}
		if ( ! empty( $item['aurora'] ) ) {
			$classes[] = 'kmbkpe-aurora';
		}
		if ( ! empty( $item['noise'] ) ) {
			$classes[] = 'kmbkpe-noise';
		}
		if ( ! empty( $item['ambientFloat'] ) ) {
			$classes[] = 'kmbkpe-float';
		}
		if ( ! empty( $item['gradientRing'] ) ) {
			$classes[] = 'kmbkpe-gradient-ring';
		}
		if ( ! empty( $item['staggerChildren'] ) ) {
			$classes[]    = 'kmbkpe-stagger-parent';
			$stagger_step = ! empty( $item['staggerStep'] ) ? max( 20, min( 1000, intval( $item['staggerStep'] ) ) ) : 80;
			$attrs       .= ' data-kmbkpe-stagger="' . $stagger_step . '"';
		}
		if ( ! empty( $item['stickyStack'] ) ) {
			$classes[] = 'kmbkpe-sticky-card';
		}
		if ( ! empty( $item['blendMode'] ) && 'normal' !== $item['blendMode'] ) {
			$classes[] = 'kmbkpe-blend-' . sanitize_key( (string) $item['blendMode'] );
		}
		if ( ! empty( $item['shadow'] ) && 'none' !== $item['shadow'] ) {
			$classes[] = 'kmbkpe-shadow-' . sanitize_key( (string) $item['shadow'] );
		}
		if ( ! empty( $item['hideOnDesktop'] ) ) {
			$classes[] = 'kmbkpe-hide-desktop';
		}
		if ( ! empty( $item['hideOnTablet'] ) ) {
			$classes[] = 'kmbkpe-hide-tablet';
		}
		if ( ! empty( $item['hideOnMobile'] ) ) {
			$classes[] = 'kmbkpe-hide-mobile';
		}
		if ( ! empty( $item['mobileReverse'] ) ) {
			$classes[] = 'kmbkpe-mobile-reverse';
		}

		return array(
			'class' => implode( ' ', array_filter( $classes ) ),
			'attrs' => $attrs,
			'style' => implode( ' ', $styles ),
		);
	}

	private static function render_shape_divider( string $shape, string $position, string $color ): string {
		if ( '' === $shape || 'none' === $shape ) {
			return '';
		}
		$color = esc_attr( '' !== $color ? $color : '#ffffff' );
		$pos   = 'top' === $position ? 'top' : 'bottom';
		$paths = array(
			'wave'  => '<path d="M0,32 C320,110 720,-20 1200,56 L1200,120 L0,120 Z" fill="' . $color . '"></path>',
			'slant' => '<polygon points="0,120 1200,10 1200,120" fill="' . $color . '"></polygon>',
			'curve' => '<path d="M0,120 Q600,0 1200,120 Z" fill="' . $color . '"></path>',
			'peaks' => '<polygon points="0,120 200,25 420,95 680,15 940,90 1200,30 1200,120" fill="' . $color . '"></polygon>',
		);
		return isset( $paths[ $shape ] ) ? '<div class="kmbkpe-shape-divider kmbkpe-shape-' . $pos . '" aria-hidden="true"><svg viewBox="0 0 1200 120" preserveAspectRatio="none">' . $paths[ $shape ] . '</svg></div>' : '';
	}

	/**
	 * Parse text/URLs with optional Pro dynamic smart tags filter.
	 */
	public static function parse_text( string $text, int $post_id = 0 ): string {
		$pid = $post_id > 0 ? $post_id : (int) get_the_ID();
		return (string) apply_filters( 'kmbk_page_engine_parse_text', $text, $pid );
	}

	/**
	 * Render an entire KMBK Page Engine layout tree to clean HTML.
	 *
	 * @param array<int, mixed> $tree    Section tree.
	 * @param int               $post_id Owning post or template ID.
	 */
	public static function render_tree_html( array $tree, int $post_id = 0 ): string {
		if ( empty( $tree ) ) {
			return '';
		}
		$pid  = $post_id > 0 ? $post_id : (int) get_the_ID();
		$opts = Settings::get_options();
		$html = '<div class="kmbkpe-rendered-container">';

		foreach ( $tree as $section ) {
			if ( ! is_array( $section ) || ! apply_filters( 'kmbk_page_engine_should_render_node', true, $section ) ) {
				continue;
			}
			$sec_id     = isset( $section['id'] ) ? esc_attr( sanitize_html_class( (string) $section['id'] ) ) : '';
			$bg         = isset( $section['bg'] ) ? esc_attr( (string) $section['bg'] ) : '#ffffff';
			$bg_grad    = isset( $section['bgGradient'] ) ? trim( (string) $section['bgGradient'] ) : '';
			$bg_image   = ! empty( $section['bgImage'] ) ? esc_url( self::parse_text( (string) $section['bgImage'], $pid ) ) : '';
			$bg_video   = ! empty( $section['bgVideo'] ) ? esc_url( (string) $section['bgVideo'] ) : '';
			$bg_overlay = isset( $section['bgOverlay'] ) ? esc_attr( (string) $section['bgOverlay'] ) : '';
			$bg_ov_op   = isset( $section['bgOverlayOpacity'] ) ? max( 0.0, min( 1.0, (float) $section['bgOverlayOpacity'] ) ) : 0.45;
			$ken_burns  = ! empty( $section['kenBurns'] ) && '' !== $bg_image;
			$radius     = isset( $section['radius'] ) ? intval( $section['radius'] ) : 0;
			$border_w   = isset( $section['borderWidth'] ) ? intval( $section['borderWidth'] ) : 0;
			$border_col = isset( $section['borderColor'] ) ? esc_attr( (string) $section['borderColor'] ) : '#e2e8f0';
			$opacity    = isset( $section['opacity'] ) ? (float) $section['opacity'] : 1.0;
			$width_mode = isset( $section['widthMode'] ) ? esc_attr( (string) $section['widthMode'] ) : 'boxed';
			$v_align    = isset( $section['valign'] ) ? esc_attr( (string) $section['valign'] ) : 'stretch';
			$j_content  = isset( $section['justifyContent'] ) ? esc_attr( (string) $section['justifyContent'] ) : '';
			$layout     = isset( $section['layout'] ) ? esc_attr( (string) $section['layout'] ) : 'block';
			$cols       = isset( $section['columns'] ) ? max( 1, intval( $section['columns'] ) ) : 1;
			$grid_tpl   = isset( $section['gridTemplate'] ) ? trim( (string) $section['gridTemplate'] ) : '';
			$gap        = isset( $section['gap'] ) ? intval( $section['gap'] ) : 24;
			$min_h      = ! empty( $section['minHeight'] ) ? self::css_len( $section['minHeight'], '' ) : '';
			$z_index    = isset( $section['zIndex'] ) && '' !== $section['zIndex'] ? intval( $section['zIndex'] ) : null;
			$position   = isset( $section['position'] ) && in_array( $section['position'], array( 'relative', 'sticky' ), true ) ? (string) $section['position'] : '';
			$cls_attr   = ! empty( $section['customClass'] ) ? ' ' . esc_attr( (string) $section['customClass'] ) : '';

			$motion      = self::build_motion_attrs( $section );
			$motion_cls  = '' !== $motion['class'] ? ' ' . $motion['class'] : '';
			$outer_style = self::build_box_spacing( $section, 'padding', intval( $opts['default_padding'] ) )
				. ' ' . self::build_box_spacing( $section, 'margin', 0 )
				. " background-color: {$bg}; border-radius: {$radius}px; opacity: {$opacity};";
			if ( '' !== $motion['style'] ) {
				$outer_style .= ' ' . $motion['style'];
			}

			if ( $border_w > 0 ) {
				$outer_style .= " border: {$border_w}px solid {$border_col};";
			}
			if ( '' !== $min_h ) {
				$outer_style .= ' min-height: ' . esc_attr( $min_h ) . '; display: flex; flex-direction: column; justify-content: center;';
			}
			if ( null !== $z_index ) {
				$outer_style .= " z-index: {$z_index};";
			}
			if ( 'sticky' === $position ) {
				$outer_style .= ' position: sticky; top: 0;';
			}
			if ( '' !== $bg_grad && preg_match( '/^(linear|radial|conic)-gradient\([^;{}]+\)$/i', $bg_grad ) ) {
				$outer_style .= ' background-image: ' . esc_attr( $bg_grad ) . ';';
			} elseif ( '' !== $bg_image && ! $ken_burns ) {
				$outer_style .= " background-image: url('{$bg_image}'); background-size: cover; background-position: center;";
			}

			$inner_style = 'position: relative; z-index: 2; width: 100%;';
			if ( 'boxed' === $width_mode ) {
				$inner_style .= ' max-width: var(--kmbkpe-container-width, ' . absint( $opts['container_width'] ) . 'px); margin-left: auto; margin-right: auto;';
			}
			if ( 'grid' === $layout ) {
				$tpl_str      = ( '' !== $grid_tpl && preg_match( '/^[0-9a-zA-Z\s\.%\(\),\-]+$/', $grid_tpl ) ) ? $grid_tpl : "repeat({$cols}, minmax(0, 1fr))";
				$inner_style .= " display: grid; grid-template-columns: {$tpl_str}; gap: {$gap}px; align-items: {$v_align};";
			} elseif ( 'flex-row' === $layout ) {
				$inner_style .= " display: flex; flex-direction: row; flex-wrap: wrap; gap: {$gap}px; align-items: {$v_align};";
				if ( '' !== $j_content ) {
					$inner_style .= " justify-content: {$j_content};";
				}
			} elseif ( 'flex-col' === $layout ) {
				$inner_style .= " display: flex; flex-direction: column; gap: {$gap}px;";
			}

			$html .= sprintf( '<section id="%s" class="kmbkpe-section kmbkpe-layout-%s%s%s" style="%s"%s>', $sec_id, $layout, $motion_cls, $cls_attr, esc_attr( $outer_style ), $motion['attrs'] );
			if ( '' !== $bg_video ) {
				$html .= '<video class="kmbkpe-bg-video" autoplay muted loop playsinline aria-hidden="true"><source src="' . $bg_video . '" type="video/mp4" /></video>';
			} elseif ( $ken_burns ) {
				$html .= '<div class="kmbkpe-ken-burns-bg" style="background-image:url(\'' . $bg_image . '\');" aria-hidden="true"></div>';
			}
			if ( '' !== $bg_overlay ) {
				$html .= '<div class="kmbkpe-bg-overlay" style="background:' . $bg_overlay . ';opacity:' . esc_attr( (string) $bg_ov_op ) . ';" aria-hidden="true"></div>';
			}
			if ( ! empty( $section['shapeTop'] ) && 'none' !== $section['shapeTop'] ) {
				$html .= self::render_shape_divider( (string) $section['shapeTop'], 'top', (string) ( $section['shapeTopColor'] ?? '#ffffff' ) );
			}

			$html .= sprintf( '<div class="kmbkpe-section-inner kmbkpe-layout-%s" style="%s">', $layout, esc_attr( $inner_style ) );
			if ( ! empty( $section['children'] ) && is_array( $section['children'] ) ) {
				foreach ( $section['children'] as $el ) {
					if ( is_array( $el ) && apply_filters( 'kmbk_page_engine_should_render_node', true, $el ) ) {
						$html .= self::render_node_html( $el, $pid );
					}
				}
			}
			$html .= '</div>';

			if ( ! empty( $section['shapeBottom'] ) && 'none' !== $section['shapeBottom'] ) {
				$html .= self::render_shape_divider( (string) $section['shapeBottom'], 'bottom', (string) ( $section['shapeBottomColor'] ?? '#ffffff' ) );
			}
			$html .= '</section>';
		}

		$html .= '</div>';
		return $html;
	}

	/**
	 * @param array<string, mixed> $el      Element node.
	 * @param int                  $post_id Owning post/template ID.
	 */
	public static function render_node_html( array $el, int $post_id = 0 ): string {
		$pid        = $post_id > 0 ? $post_id : (int) get_the_ID();
		$opts       = Settings::get_options();
		$lazy_attr  = '1' === (string) $opts['enable_lazy_load'] ? ' loading="lazy"' : '';
		$type       = isset( $el['type'] ) ? sanitize_key( (string) $el['type'] ) : '';
		$el_id      = isset( $el['id'] ) ? esc_attr( sanitize_html_class( (string) $el['id'] ) ) : '';
		$cls_attr   = ! empty( $el['customClass'] ) ? ' ' . esc_attr( (string) $el['customClass'] ) : '';
		$wrap_st    = self::build_box_spacing( $el, 'padding', 0 ) . ' ' . self::build_box_spacing( $el, 'margin', 0 );
		$motion     = self::build_motion_attrs( $el );
		$motion_cls = '' !== $motion['class'] ? ' ' . $motion['class'] : '';
		if ( '' !== $motion['style'] ) {
			$wrap_st = trim( $wrap_st . ' ' . $motion['style'] );
		}
		$text_fx    = isset( $el['textFx'] ) ? sanitize_key( (string) $el['textFx'] ) : 'none';
		$text_cls   = ( '' !== $text_fx && 'none' !== $text_fx ) ? ' kmbkpe-tfx-' . $text_fx : '';
		$text_attr  = in_array( $text_fx, array( 'split-words', 'split-chars', 'masked-line' ), true ) ? ' data-kmbkpe-textfx="' . esc_attr( $text_fx ) . '"' : '';
		$typo_css   = self::build_typo_css( $el );

		// Allow KMBK Page Engine Pro (or third-party add-ons) to render custom block types cleanly.
		$custom = (string) apply_filters(
			'kmbk_page_engine_render_custom_element',
			'',
			$el,
			array(
				'id'         => $el_id,
				'post_id'    => $pid,
				'motion_cls' => $motion_cls,
				'cls_attr'   => $cls_attr,
				'wrap_st'    => $wrap_st,
				'motion'     => $motion,
				'lazy_attr'  => $lazy_attr,
				'text_cls'   => $text_cls,
				'typo_css'   => $typo_css,
			)
		);
		if ( '' !== $custom ) {
			return $custom;
		}

		switch ( $type ) {
			case 'container':
				$layout   = isset( $el['layout'] ) ? esc_attr( (string) $el['layout'] ) : 'flex-col';
				$cols     = isset( $el['columns'] ) ? max( 1, intval( $el['columns'] ) ) : 2;
				$grid_tpl = isset( $el['gridTemplate'] ) ? trim( (string) $el['gridTemplate'] ) : '';
				$gap      = isset( $el['gap'] ) ? intval( $el['gap'] ) : 16;
				$bg       = isset( $el['bg'] ) ? esc_attr( (string) $el['bg'] ) : 'transparent';
				$bg_grad  = isset( $el['bgGradient'] ) ? trim( (string) $el['bgGradient'] ) : '';
				$rad      = isset( $el['radius'] ) ? intval( $el['radius'] ) : 12;
				$bw       = isset( $el['borderWidth'] ) ? intval( $el['borderWidth'] ) : 0;
				$bc       = isset( $el['borderColor'] ) ? esc_attr( (string) $el['borderColor'] ) : '#e2e8f0';
				$jc       = isset( $el['justifyContent'] ) ? esc_attr( (string) $el['justifyContent'] ) : '';
				$st       = $wrap_st . " background-color:{$bg}; border-radius:{$rad}px;";
				if ( $bw > 0 ) {
					$st .= " border:{$bw}px solid {$bc};";
				}
				if ( '' !== $bg_grad && preg_match( '/^(linear|radial|conic)-gradient\([^;{}]+\)$/i', $bg_grad ) ) {
					$st .= ' background-image:' . esc_attr( $bg_grad ) . ';';
				}
				if ( 'grid' === $layout ) {
					$tpl_str = ( '' !== $grid_tpl && preg_match( '/^[0-9a-zA-Z\s\.%\(\),\-]+$/', $grid_tpl ) ) ? $grid_tpl : "repeat({$cols}, minmax(0,1fr))";
					$st     .= " display:grid; grid-template-columns:{$tpl_str}; gap:{$gap}px;";
				} elseif ( 'flex-row' === $layout ) {
					$st .= " display:flex; flex-direction:row; flex-wrap:wrap; gap:{$gap}px;";
					if ( '' !== $jc ) {
						$st .= " justify-content:{$jc};";
					}
				} elseif ( 'flex-col' === $layout ) {
					$st .= " display:flex; flex-direction:column; gap:{$gap}px;";
				}
				$inner = '';
				if ( ! empty( $el['children'] ) && is_array( $el['children'] ) ) {
					foreach ( $el['children'] as $child ) {
						if ( is_array( $child ) && apply_filters( 'kmbk_page_engine_should_render_node', true, $child ) ) {
							$inner .= self::render_node_html( $child, $pid );
						}
					}
				}
				return sprintf( '<div id="%1$s" class="kmbkpe-container-node kmbkpe-layout-%2$s%3$s%4$s" style="%5$s"%6$s>%7$s</div>', $el_id, $layout, $motion_cls, $cls_attr, esc_attr( $st ), $motion['attrs'], $inner );

			case 'nav-menu':
				$menu_slug = isset( $el['menuSlug'] ) ? sanitize_text_field( (string) $el['menuSlug'] ) : '';
				$links_raw = isset( $el['customLinks'] ) ? (string) $el['customLinks'] : "Home | /\nAbout | /about\nContact | /contact";
				$color     = isset( $el['color'] ) ? esc_attr( (string) $el['color'] ) : '#0f172a';
				$items_h   = '';
				$wp_items  = '' !== $menu_slug ? wp_get_nav_menu_items( $menu_slug ) : false;
				if ( is_array( $wp_items ) && ! empty( $wp_items ) ) {
					foreach ( $wp_items as $mi ) {
						$items_h .= '<a class="kmbkpe-nav-link" href="' . esc_url( $mi->url ) . '" style="color:' . $color . ';">' . esc_html( $mi->title ) . '</a>';
					}
				} else {
					foreach ( array_filter( array_map( 'trim', (array) preg_split( '/\r\n|\r|\n/', $links_raw ) ) ) as $line ) {
						$p        = explode( '|', $line, 2 );
						$items_h .= '<a class="kmbkpe-nav-link" href="' . esc_url( isset( $p[1] ) ? trim( $p[1] ) : '#' ) . '" style="color:' . $color . ';">' . esc_html( trim( $p[0] ) ) . '</a>';
					}
				}
				$nav_html = '<nav class="kmbkpe-nav-menu" aria-label="' . esc_attr__( 'Site Navigation', 'kmbk-page-engine' ) . '"><button type="button" class="kmbkpe-nav-burger" aria-expanded="false" aria-label="' . esc_attr__( 'Toggle Menu', 'kmbk-page-engine' ) . '">&#9776;</button><div class="kmbkpe-nav-links">' . $items_h . '</div></nav>';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s>%6$s</div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $nav_html );

			case 'heading':
				$allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' );
				$tag          = isset( $el['tag'] ) && in_array( $el['tag'], $allowed_tags, true ) ? $el['tag'] : 'h2';
				$text         = isset( $el['text'] ) ? esc_html( self::parse_text( (string) $el['text'], $pid ) ) : '';
				$color        = isset( $el['color'] ) ? esc_attr( (string) $el['color'] ) : '#0f172a';
				$size         = isset( $el['fontSize'] ) ? intval( $el['fontSize'] ) : 34;
				$align        = isset( $el['align'] ) ? esc_attr( (string) $el['align'] ) : 'left';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s><%6$s class="kmbkpe-heading%7$s" style="color:%8$s; font-size:%9$dpx; text-align:%10$s;%11$s"%12$s>%13$s</%6$s></div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $tag, $text_cls, $color, $size, $align, $typo_css, $text_attr, $text );

			case 'text':
				$content = isset( $el['text'] ) ? wp_kses_post( self::parse_text( (string) $el['text'], $pid ) ) : '';
				$color   = isset( $el['color'] ) ? esc_attr( (string) $el['color'] ) : '#475569';
				$size    = isset( $el['fontSize'] ) ? intval( $el['fontSize'] ) : 16;
				$align   = isset( $el['align'] ) ? esc_attr( (string) $el['align'] ) : 'left';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s><div class="kmbkpe-text%6$s" style="color:%7$s; font-size:%8$dpx; text-align:%9$s; line-height:1.7;%10$s"%11$s>%12$s</div></div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $text_cls, $color, $size, $align, $typo_css, $text_attr, $content );

			case 'button':
				$text     = isset( $el['text'] ) ? esc_html( self::parse_text( (string) $el['text'], $pid ) ) : __( 'Get Started', 'kmbk-page-engine' );
				$url      = isset( $el['url'] ) ? esc_url( self::parse_text( (string) $el['url'], $pid ) ) : '#';
				$target   = ! empty( $el['newTab'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
				$bg       = isset( $el['bg'] ) ? esc_attr( (string) $el['bg'] ) : '#4f46e5';
				$c        = isset( $el['color'] ) ? esc_attr( (string) $el['color'] ) : '#ffffff';
				$rad      = isset( $el['radius'] ) ? intval( $el['radius'] ) : 10;
				$size     = isset( $el['fontSize'] ) ? intval( $el['fontSize'] ) : 15;
				$align    = isset( $el['align'] ) ? esc_attr( (string) $el['align'] ) : 'left';
				$btn_fill = isset( $el['btnFill'] ) ? sanitize_key( (string) $el['btnFill'] ) : 'none';
				$icon_nud = ! empty( $el['iconNudge'] ) ? ' kmbkpe-btn-nudge' : '';
				$fill_cls = ( '' !== $btn_fill && 'none' !== $btn_fill ) ? ' kmbkpe-btn-fill-' . $btn_fill : '';
				$arrow    = ! empty( $el['iconNudge'] ) ? ' <span class="kmbkpe-btn-arrow" aria-hidden="true">&rarr;</span>' : '';
				return sprintf( '<div id="%1$s" class="kmbkpe-btn-wrap%2$s%3$s" style="%4$s text-align:%5$s;"%6$s><a href="%7$s"%8$s class="kmbkpe-button%9$s%10$s" style="--kmbkpe-btn-bg:%11$s; background-color:%11$s; color:%12$s; font-size:%13$dpx; border-radius:%14$dpx; padding:12px 24px; text-decoration:none; display:inline-flex; align-items:center; gap:6px; font-weight:600;%15$s"><span>%16$s</span>%17$s</a></div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $align, $motion['attrs'], $url, $target, $fill_cls, $icon_nud, $bg, $c, $size, $rad, $typo_css, $text, $arrow );

			case 'icon-box':
				$icon_name = isset( $el['iconName'] ) ? sanitize_key( (string) $el['iconName'] ) : 'sparkles';
				$accent    = isset( $el['accentColor'] ) ? esc_attr( (string) $el['accentColor'] ) : '#4f46e5';
				$bg        = isset( $el['bg'] ) ? esc_attr( (string) $el['bg'] ) : '#ffffff';
				$color     = isset( $el['color'] ) ? esc_attr( (string) $el['color'] ) : '#0f172a';
				$rad       = isset( $el['radius'] ) ? intval( $el['radius'] ) : 14;
				$align     = isset( $el['align'] ) ? esc_attr( (string) $el['align'] ) : 'left';
				$title     = esc_html( self::parse_text( (string) ( $el['title'] ?? __( 'Fast Performance', 'kmbk-page-engine' ) ), $pid ) );
				$body      = wp_kses_post( self::parse_text( (string) ( $el['body'] ?? __( 'Highlight a key benefit with a crisp inline SVG icon.', 'kmbk-page-engine' ) ), $pid ) );
				$svg       = self::render_svg_icon( $icon_name, max( 18, intval( $el['iconSize'] ?? 24 ) ), $accent );
				$box_html  = '<div class="kmbkpe-icon-box" style="background:' . $bg . ';color:' . $color . ';border-radius:' . $rad . 'px;text-align:' . $align . ';"><div class="kmbkpe-icon-badge" style="color:' . $accent . ';background:' . $accent . '1a;">' . $svg . '</div><h3 class="kmbkpe-icon-title">' . $title . '</h3><div class="kmbkpe-icon-body">' . $body . '</div></div>';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s>%6$s</div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $box_html );

			case 'icon-list':
				$lines  = array_values( array_filter( array_map( 'trim', (array) preg_split( '/\r\n|\r|\n/', (string) ( $el['items'] ?? "Fast & responsive layouts | check\nClean semantic HTML | check\nZero monthly SaaS fees | check" ) ) ) ) );
				$accent = isset( $el['accentColor'] ) ? esc_attr( (string) $el['accentColor'] ) : '#10b981';
				$color  = isset( $el['color'] ) ? esc_attr( (string) $el['color'] ) : '#334155';
				$size   = isset( $el['fontSize'] ) ? intval( $el['fontSize'] ) : 15;
				$ul     = '<ul class="kmbkpe-icon-list" style="color:' . $color . ';font-size:' . $size . 'px;">';
				foreach ( $lines as $l ) {
					$p   = array_map( 'trim', explode( '|', $l, 2 ) );
					$ico = isset( $p[1] ) && '' !== $p[1] ? $p[1] : 'check';
					$ul .= '<li><span class="kmbkpe-il-ico">' . self::render_svg_icon( $ico, 18, $accent ) . '</span><span>' . esc_html( self::parse_text( $p[0], $pid ) ) . '</span></li>';
				}
				$ul .= '</ul>';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s>%6$s</div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $ul );

			case 'pricing-table':
				$badge     = esc_html( (string) ( $el['badge'] ?? '' ) );
				$title     = esc_html( self::parse_text( (string) ( $el['title'] ?? __( 'Pro Plan', 'kmbk-page-engine' ) ), $pid ) );
				$price_m   = esc_html( (string) ( $el['price'] ?? '$29' ) );
				$price_y   = esc_html( (string) ( $el['yearlyPrice'] ?? '' ) );
				$period    = esc_html( (string) ( $el['period'] ?? '/ month' ) );
				$btn_text  = esc_html( (string) ( $el['buttonText'] ?? __( 'Choose Plan', 'kmbk-page-engine' ) ) );
				$btn_url   = esc_url( self::parse_text( (string) ( $el['buttonUrl'] ?? '#' ), $pid ) );
				$accent    = esc_attr( (string) ( $el['accentColor'] ?? '#4f46e5' ) );
				$bg        = esc_attr( (string) ( $el['bg'] ?? '#ffffff' ) );
				$color     = esc_attr( (string) ( $el['color'] ?? '#0f172a' ) );
				$featured  = ! empty( $el['featured'] ) ? ' is-featured' : '';
				$feats_raw = (string) ( $el['features'] ?? "Unlimited pages\nPriority support\nAutomatic updates" );
				$feats     = array_values( array_filter( array_map( 'trim', (array) preg_split( '/\r\n|\r|\n/', $feats_raw ) ) ) );

				$card  = '<div class="kmbkpe-pricing-card' . $featured . '" style="background:' . $bg . ';color:' . $color . ';--kmbkpe-accent:' . $accent . ';">';
				if ( '' !== $badge ) {
					$card .= '<span class="kmbkpe-pricing-badge" style="background:' . $accent . ';">' . $badge . '</span>';
				}
				$card .= '<h3 class="kmbkpe-pricing-title">' . $title . '</h3>';
				if ( '' !== $price_y ) {
					$card .= '<div class="kmbkpe-pricing-toggle"><button type="button" class="is-active" data-billing="monthly">' . esc_html__( 'Monthly', 'kmbk-page-engine' ) . '</button><button type="button" data-billing="yearly">' . esc_html__( 'Yearly', 'kmbk-page-engine' ) . '</button></div>';
				}
				$card .= '<div class="kmbkpe-pricing-price"><strong data-monthly="' . $price_m . '" data-yearly="' . ( '' !== $price_y ? $price_y : $price_m ) . '">' . $price_m . '</strong><span>' . $period . '</span></div>';
				$card .= '<ul class="kmbkpe-pricing-features">';
				foreach ( $feats as $f ) {
					$card .= '<li>' . self::render_svg_icon( 'check', 16, $accent ) . '<span>' . esc_html( $f ) . '</span></li>';
				}
				$card .= '</ul>';
				$card .= '<a class="kmbkpe-pricing-cta" href="' . $btn_url . '" style="background:' . $accent . ';">' . $btn_text . '</a></div>';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s>%6$s</div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $card );

			case 'testimonial':
				$quote  = wp_kses_post( self::parse_text( (string) ( $el['quote'] ?? __( 'KMBK Page Engine cut our page load time in half and made editing effortless.', 'kmbk-page-engine' ) ), $pid ) );
				$author = esc_html( self::parse_text( (string) ( $el['author'] ?? 'Alex Rivera' ), $pid ) );
				$role   = esc_html( self::parse_text( (string) ( $el['role'] ?? 'Founder, Studio North' ), $pid ) );
				$avatar = ! empty( $el['avatar'] ) ? esc_url( self::parse_text( (string) $el['avatar'], $pid ) ) : '';
				$stars  = max( 0, min( 5, intval( $el['rating'] ?? 5 ) ) );
				$bg     = esc_attr( (string) ( $el['bg'] ?? '#ffffff' ) );
				$color  = esc_attr( (string) ( $el['color'] ?? '#0f172a' ) );

				$stars_h = '';
				if ( $stars > 0 ) {
					$stars_h = '<div class="kmbkpe-testi-stars" aria-label="' . esc_attr( $stars . ' out of 5 stars' ) . '">' . str_repeat( '&#9733;', $stars ) . str_repeat( '&#9734;', 5 - $stars ) . '</div>';
				}
				$av_h = '' !== $avatar ? '<img class="kmbkpe-testi-avatar" src="' . $avatar . '" alt="' . $author . '"' . $lazy_attr . ' />' : '';
				$html_t = '<blockquote class="kmbkpe-testimonial" style="background:' . $bg . ';color:' . $color . ';">' . $stars_h . '<p class="kmbkpe-testi-quote">&ldquo;' . $quote . '&rdquo;</p><footer class="kmbkpe-testi-foot">' . $av_h . '<div><strong>' . $author . '</strong><span>' . $role . '</span></div></footer></blockquote>';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s>%6$s</div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $html_t );

			case 'progress-bar':
				$label  = esc_html( self::parse_text( (string) ( $el['label'] ?? __( 'Performance Score', 'kmbk-page-engine' ) ), $pid ) );
				$pct    = max( 0, min( 100, intval( $el['percent'] ?? 92 ) ) );
				$accent = esc_attr( (string) ( $el['accentColor'] ?? '#4f46e5' ) );
				$bar_h  = '<div class="kmbkpe-skill-bar" data-kmbkpe-skill="' . $pct . '"><div class="kmbkpe-skill-head"><span>' . $label . '</span><strong>' . $pct . '%</strong></div><div class="kmbkpe-skill-track"><div class="kmbkpe-skill-fill" style="width:' . $pct . '%;background:' . $accent . ';"></div></div></div>';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s>%6$s</div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $bar_h );

			case 'social-links':
				$mode  = isset( $el['mode'] ) && 'share' === $el['mode'] ? 'share' : 'follow';
				$align = esc_attr( (string) ( $el['align'] ?? 'left' ) );
				$bg    = esc_attr( (string) ( $el['bg'] ?? '#0f172a' ) );
				$color = esc_attr( (string) ( $el['color'] ?? '#ffffff' ) );
				if ( 'share' === $mode ) {
					$cur_u = rawurlencode( (string) ( get_permalink( $pid ) ?: home_url( '/' ) ) );
					$cur_t = rawurlencode( (string) ( get_the_title( $pid ) ?: get_bloginfo( 'name' ) ) );
					$links = array(
						array( 'X / Twitter', 'https://twitter.com/intent/tweet?url=' . $cur_u . '&text=' . $cur_t ),
						array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $cur_u ),
						array( 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $cur_u ),
						array( 'Email', 'mailto:?subject=' . $cur_t . '&body=' . $cur_u ),
					);
				} else {
					$raw   = (string) ( $el['items'] ?? "X / Twitter | https://x.com\nInstagram | https://instagram.com\nLinkedIn | https://linkedin.com\nYouTube | https://youtube.com" );
					$links = array();
					foreach ( array_filter( array_map( 'trim', (array) preg_split( '/\r\n|\r|\n/', $raw ) ) ) as $l ) {
						$p       = array_map( 'trim', explode( '|', $l, 2 ) );
						$links[] = array( $p[0], $p[1] ?? '#' );
					}
				}
				$sh = '<div class="kmbkpe-social-row" style="justify-content:' . ( 'center' === $align ? 'center' : ( 'right' === $align ? 'flex-end' : 'flex-start' ) ) . ';">';
				foreach ( $links as $lk ) {
					$sh .= '<a class="kmbkpe-social-pill" href="' . esc_url( $lk[1] ) . '" target="_blank" rel="noopener noreferrer" style="background:' . $bg . ';color:' . $color . ';">' . esc_html( $lk[0] ) . '</a>';
				}
				if ( 'share' === $mode ) {
					$sh .= '<button type="button" class="kmbkpe-social-pill" data-kmbkpe-copy-url="1" style="background:' . $bg . ';color:' . $color . ';">' . esc_html__( 'Copy Link', 'kmbk-page-engine' ) . '</button>';
				}
				$sh .= '</div>';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s>%6$s</div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $sh );

			case 'toc':
				$title = esc_html( (string) ( $el['title'] ?? __( 'On This Page', 'kmbk-page-engine' ) ) );
				$bg    = esc_attr( (string) ( $el['bg'] ?? '#f8fafc' ) );
				$toc   = '<nav class="kmbkpe-toc" data-kmbkpe-toc="1" style="background:' . $bg . ';" aria-label="' . $title . '"><strong>' . $title . '</strong><ul class="kmbkpe-toc-list"></ul></nav>';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s>%6$s</div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $toc );

			case 'video':
				$v_url  = trim( (string) ( $el['videoUrl'] ?? '' ) );
				$poster = ! empty( $el['poster'] ) ? esc_url( (string) $el['poster'] ) : '';
				$ratio  = in_array( $el['aspectRatio'] ?? '16/9', array( '16/9', '4/3', '1/1', '9/16' ), true ) ? (string) $el['aspectRatio'] : '16/9';
				$rad    = intval( $el['radius'] ?? 14 );
				$embed  = self::resolve_video_embed( $v_url, $poster, ! empty( $el['autoplay'] ), ! empty( $el['loop'] ) );
				$vh     = '<div class="kmbkpe-video-box" style="aspect-ratio:' . esc_attr( $ratio ) . ';border-radius:' . $rad . 'px;">' . $embed . '</div>';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s>%6$s</div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $vh );

			case 'gallery':
				$lines = array_values( array_filter( array_map( 'trim', (array) preg_split( '/\r\n|\r|\n/', (string) ( $el['images'] ?? '' ) ) ) ) );
				if ( empty( $lines ) ) {
					$lines = array( KMBK_PAGE_ENGINE_URL . 'assets/img/placeholder.svg | Gallery Photo' );
				}
				$cols  = max( 1, min( 6, intval( $el['columns'] ?? 3 ) ) );
				$gap   = max( 0, intval( $el['gap'] ?? 14 ) );
				$rad   = intval( $el['radius'] ?? 12 );
				$gh    = '<div class="kmbkpe-gallery-grid" data-kmbkpe-gallery="1" style="grid-template-columns:repeat(' . $cols . ',minmax(0,1fr));gap:' . $gap . 'px;">';
				foreach ( $lines as $idx => $line ) {
					$p   = array_map( 'trim', explode( '|', $line, 2 ) );
					$cap = isset( $p[1] ) ? esc_attr( $p[1] ) : '';
					$gh .= '<figure class="kmbkpe-gallery-item" data-kmbkpe-lightbox="1" data-gallery-idx="' . $idx . '" style="border-radius:' . $rad . 'px;"><img src="' . esc_url( $p[0] ) . '" alt="' . $cap . '"' . $lazy_attr . ' />' . ( '' !== $cap ? '<figcaption>' . esc_html( $p[1] ) . '</figcaption>' : '' ) . '</figure>';
				}
				$gh .= '</div>';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s>%6$s</div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $gh );

			case 'image':
				$raw_src  = ! empty( $el['src'] ) ? self::parse_text( (string) $el['src'], $pid ) : '';
				$src      = '' !== trim( $raw_src ) ? esc_url( $raw_src ) : esc_url( KMBK_PAGE_ENGINE_URL . 'assets/img/placeholder.svg' );
				$hover_im = ! empty( $el['hoverSrc'] ) ? esc_url( self::parse_text( (string) $el['hoverSrc'], $pid ) ) : '';
				$alt      = isset( $el['alt'] ) ? esc_attr( self::parse_text( (string) $el['alt'], $pid ) ) : __( 'Image', 'kmbk-page-engine' );
				$rad      = isset( $el['radius'] ) ? intval( $el['radius'] ) : 12;
				$align    = isset( $el['align'] ) ? esc_attr( (string) $el['align'] ) : 'left';
				$mask     = isset( $el['mask'] ) ? sanitize_key( (string) $el['mask'] ) : 'none';
				$mask_cls = ( '' !== $mask && 'none' !== $mask ) ? ' kmbkpe-mask-' . $mask : '';
				$lb_attr  = ! empty( $el['lightbox'] ) ? ' data-kmbkpe-lightbox="1"' : '';
				$blur_cls = ! empty( $el['blurUp'] ) ? ' kmbkpe-blur-up' : '';
				$swap_img = '' !== $hover_im ? '<img class="kmbkpe-img-hover-swap" src="' . $hover_im . '" alt="' . $alt . '"' . $lazy_attr . ' />' : '';
				$swap_cls = '' !== $hover_im ? ' kmbkpe-has-swap' : '';
				return sprintf( '<div id="%1$s" class="kmbkpe-image-wrap%2$s%3$s" style="%4$s text-align:%5$s;"%6$s><div class="kmbkpe-img-frame%7$s%8$s" style="border-radius:%9$dpx;"%10$s><img class="kmbkpe-img-main%11$s" src="%12$s" alt="%13$s"%14$s />%15$s</div></div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $align, $motion['attrs'], $mask_cls, $swap_cls, $rad, $lb_attr, $blur_cls, $src, $alt, $lazy_attr, $swap_img );

			case 'image-slider':
				$lines = array_values( array_filter( array_map( 'trim', (array) preg_split( '/\r\n|\r|\n/', (string) ( $el['slides'] ?? '' ) ) ) ) );
				if ( empty( $lines ) ) {
					$lines = array( KMBK_PAGE_ENGINE_URL . 'assets/img/placeholder.svg | Sample Slide' );
				}
				$height = isset( $el['height'] ) ? max( 160, intval( $el['height'] ) ) : 380;
				$rad    = isset( $el['radius'] ) ? intval( $el['radius'] ) : 14;
				$auto   = ! empty( $el['autoplay'] ) ? '1' : '0';
				$intv   = isset( $el['interval'] ) ? max( 1500, intval( $el['interval'] ) ) : 4000;
				$sh     = '';
				$dh     = '';
				foreach ( $lines as $idx => $line ) {
					$p   = explode( '|', $line, 2 );
					$act = 0 === $idx ? ' is-active' : '';
					$cap = isset( $p[1] ) ? esc_html( trim( $p[1] ) ) : '';
					$sh .= '<div class="kmbkpe-slide' . $act . '" style="height:' . $height . 'px;"><img src="' . esc_url( trim( $p[0] ) ) . '" alt="' . $cap . '"' . $lazy_attr . ' />' . ( '' !== $cap ? '<div class="kmbkpe-slide-caption">' . $cap . '</div>' : '' ) . '</div>';
					$dh .= '<button type="button" class="kmbkpe-slider-dot' . $act . '" data-index="' . $idx . '"></button>';
				}
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s><div class="kmbkpe-slider" data-autoplay="%6$s" data-interval="%7$d" style="border-radius:%8$dpx;"><div class="kmbkpe-slides-track">%9$s</div><button type="button" class="kmbkpe-slider-prev" aria-label="Previous">&#10094;</button><button type="button" class="kmbkpe-slider-next" aria-label="Next">&#10095;</button><div class="kmbkpe-slider-dots">%10$s</div></div></div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $auto, $intv, $rad, $sh, $dh );

			case 'tabs':
				$lines = array_values( array_filter( array_map( 'trim', (array) preg_split( '/\r\n|\r|\n/', (string) ( $el['items'] ?? "Overview | Add your first tab description here.\nDetails | Add additional details in this second tab." ) ) ) ) );
				$nav   = '<div class="kmbkpe-tabs-nav">';
				$panes = '<div class="kmbkpe-tabs-panes">';
				foreach ( $lines as $i => $line ) {
					$p      = explode( '|', $line, 2 );
					$act    = 0 === $i ? ' is-active' : '';
					$nav   .= '<button type="button" class="kmbkpe-tab-btn' . $act . '" data-tab="' . $i . '">' . esc_html( trim( $p[0] ) ) . '</button>';
					$panes .= '<div class="kmbkpe-tab-pane' . $act . '" data-tab="' . $i . '">' . wp_kses_post( isset( $p[1] ) ? trim( $p[1] ) : '' ) . '</div>';
				}
				$nav   .= '</div>';
				$panes .= '</div>';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s><div class="kmbkpe-tabs">%6$s%7$s</div></div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $nav, $panes );

			case 'accordion':
				$lines = array_values( array_filter( array_map( 'trim', (array) preg_split( '/\r\n|\r|\n/', (string) ( $el['items'] ?? "How does this work? | Click any question to expand the answer.\nCan I customize the colors? | Yes — open the Design tab on the left." ) ) ) ) );
				$acc   = '<div class="kmbkpe-accordion">';
				foreach ( $lines as $idx => $line ) {
					$p    = explode( '|', $line, 2 );
					$acc .= '<div class="kmbkpe-acc-item' . ( 0 === $idx ? ' is-open' : '' ) . '" style="background:' . esc_attr( (string) ( $el['bg'] ?? '#ffffff' ) ) . '; color:' . esc_attr( (string) ( $el['color'] ?? '#0f172a' ) ) . ';"><button type="button" class="kmbkpe-acc-trigger"><span>' . esc_html( trim( $p[0] ) ) . '</span><span class="kmbkpe-acc-icon">+</span></button><div class="kmbkpe-acc-panel"><div class="kmbkpe-acc-panel-inner">' . wp_kses_post( isset( $p[1] ) ? trim( $p[1] ) : '' ) . '</div></div></div>';
				}
				$acc .= '</div>';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s>%6$s</div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $acc );

			case 'map':
				$lat  = isset( $el['lat'] ) ? (float) $el['lat'] : 49.0333;
				$lng  = isset( $el['lng'] ) ? (float) $el['lng'] : -118.4400;
				$h    = isset( $el['height'] ) ? max( 180, intval( $el['height'] ) ) : 340;
				$bbox = sprintf( '%F,%F,%F,%F', $lng - 0.03, $lat - 0.02, $lng + 0.03, $lat + 0.02 );
				$src  = 'https://www.openstreetmap.org/export/embed.html?bbox=' . rawurlencode( $bbox ) . '&layer=mapnik&marker=' . rawurlencode( $lat . ',' . $lng );
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s><iframe class="kmbkpe-map-frame" title="%8$s" src="%6$s" style="width:100%%;height:%7$dpx;border:0;border-radius:12px;" loading="lazy"></iframe></div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], esc_url( $src ), $h, esc_attr__( 'Map showing this location', 'kmbk-page-engine' ) );

			case 'file-download':
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s><a class="kmbkpe-download-btn" href="%6$s" download><span>&#11015; %7$s</span></a></div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], esc_url( (string) ( $el['fileUrl'] ?? '#' ) ), esc_html( (string) ( $el['label'] ?? __( 'Download File', 'kmbk-page-engine' ) ) ) );

			case 'shortcode':
				$sc_raw = isset( $el['shortcode'] ) ? trim( (string) $el['shortcode'] ) : '';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap kmbkpe-shortcode-wrap%2$s%3$s" style="%4$s"%5$s>%6$s</div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], '' !== $sc_raw ? do_shortcode( $sc_raw ) : '' );

			case 'custom-code':
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap kmbkpe-custom-html-wrap%2$s%3$s" style="%4$s"%5$s>%6$s</div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], wp_kses_post( (string) ( $el['code'] ?? '' ) ) );

			case 'divider':
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s><hr class="kmbkpe-divider" style="border:0; border-top:%6$dpx %7$s %8$s; margin:12px 0;" /></div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], max( 1, intval( $el['thickness'] ?? 1 ) ), esc_attr( (string) ( $el['lineStyle'] ?? 'solid' ) ), esc_attr( (string) ( $el['color'] ?? '#e2e8f0' ) ) );

			case 'spacer':
				return sprintf( '<div id="%1$s" class="kmbkpe-spacer%2$s%3$s" style="%4$s height:%5$dpx;"%6$s></div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), intval( $el['height'] ?? 40 ), $motion['attrs'] );

			default:
				return '';
		}
	}

	/**
	 * Build a YouTube/Vimeo lazy facade or HTML5 MP4 video embed.
	 */
	private static function resolve_video_embed( string $url, string $poster, bool $autoplay, bool $loop ): string {
		if ( '' === $url ) {
			return '<div class="kmbkpe-video-placeholder">' . esc_html__( 'Add a YouTube, Vimeo, or MP4 URL in Content settings.', 'kmbk-page-engine' ) . '</div>';
		}

		// YouTube detection (supports youtube.com/watch?v=, youtu.be/, youtube.com/shorts/).
		if ( preg_match( '/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $m ) ) {
			$yt_id     = $m[1];
			$embed_url = 'https://www.youtube-nocookie.com/embed/' . $yt_id . '?autoplay=1&rel=0' . ( $loop ? '&loop=1&playlist=' . $yt_id : '' );
			$thumb     = '' !== $poster ? $poster : 'https://i.ytimg.com/vi/' . $yt_id . '/hqdefault.jpg';
			return '<div class="kmbkpe-video-facade" data-embed-url="' . esc_url( $embed_url ) . '" data-title="' . esc_attr__( 'Video player', 'kmbk-page-engine' ) . '" style="background-image:url(\'' . esc_url( $thumb ) . '\');"><button type="button" class="kmbkpe-video-play" aria-label="' . esc_attr__( 'Play Video', 'kmbk-page-engine' ) . '">' . self::render_svg_icon( 'play', 28, '#ffffff' ) . '</button></div>';
		}

		// Vimeo detection.
		if ( preg_match( '/vimeo\.com\/(?:video\/)?(\d+)/', $url, $m ) ) {
			$embed_url = 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1' . ( $loop ? '&loop=1' : '' );
			if ( '' !== $poster ) {
				return '<div class="kmbkpe-video-facade" data-embed-url="' . esc_url( $embed_url ) . '" data-title="' . esc_attr__( 'Video player', 'kmbk-page-engine' ) . '" style="background-image:url(\'' . esc_url( $poster ) . '\');"><button type="button" class="kmbkpe-video-play" aria-label="' . esc_attr__( 'Play Video', 'kmbk-page-engine' ) . '">' . self::render_svg_icon( 'play', 28, '#ffffff' ) . '</button></div>';
			}
			return '<iframe title="' . esc_attr__( 'Vimeo video player', 'kmbk-page-engine' ) . '" src="' . esc_url( 'https://player.vimeo.com/video/' . $m[1] ) . '" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen loading="lazy"></iframe>';
		}

		// Self-hosted MP4/WebM.
		$attrs = 'controls playsinline' . ( $autoplay ? ' autoplay muted' : '' ) . ( $loop ? ' loop' : '' ) . ( '' !== $poster ? ' poster="' . esc_url( $poster ) . '"' : '' );
		return '<video ' . $attrs . '><source src="' . esc_url( $url ) . '" /></video>';
	}
}

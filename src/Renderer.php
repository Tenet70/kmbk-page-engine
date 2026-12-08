<?php
/**
 * Frontend HTML & Scoped Responsive CSS Renderer for KMBK Page Engine.
 *
 * @package KMBKPageEngine
 */

declare(strict_types=1);

namespace KMBKPageEngine;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Renderer {

	public function register_hooks(): void {
		add_filter( 'the_content', array( $this, 'filter_content' ), 20 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
		add_action( 'wp_footer', array( $this, 'render_reading_progress_markup' ) );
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
		$opts = Settings::get_options();
		$ds   = Settings::get_brand_styles();

		if ( ! empty( $ds['google_fonts'] ) ) {
			$font_q = rawurlencode( trim( (string) $ds['google_fonts'] ) );
			$font_q = str_replace( array( '%3A', '%3B', '%40' ), array( ':', ';', '@' ), $font_q );
			wp_enqueue_style(
				'kmbk-page-engine-google-fonts',
				'https://fonts.googleapis.com/css2?family=' . $font_q . '&display=swap',
				array(),
				KMBK_PAGE_ENGINE_VERSION
			);
		}

		wp_enqueue_style( 'kmbk-page-engine-frontend', KMBK_PAGE_ENGINE_URL . 'assets/css/frontend.css', array(), KMBK_PAGE_ENGINE_VERSION );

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

		if ( '1' === (string) $opts['enable_animations'] ) {
			wp_enqueue_script( 'kmbk-page-engine-frontend', KMBK_PAGE_ENGINE_URL . 'assets/js/frontend.js', array(), KMBK_PAGE_ENGINE_VERSION, true );
			wp_localize_script(
				'kmbk-page-engine-frontend',
				'KMBK_PAGE_ENGINE_FRONT',
				(array) apply_filters(
					'kmbk_page_engine_frontend_script_data',
					array(
						'ajaxUrl' => admin_url( 'admin-ajax.php' ),
					)
				)
			);
		}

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
						if ( ! empty( $s['scale'] ) && 1.0 !== (float) $s['scale'] ) {
							$decls[] = 'transform: scale(' . (float) $s['scale'] . ') !important;';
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
		if ( ! is_singular() ) {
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
		return self::render_tree_html( $tree );
	}

	/**
	 * @param array<string, mixed> $item Node data.
	 * @return array{class: string, attrs: string}
	 */
	public static function build_motion_attrs( array $item ): array {
		$classes = array();
		$attrs   = '';

		$entrance = isset( $item['entrance'] ) ? sanitize_key( (string) $item['entrance'] ) : 'none';
		if ( '' !== $entrance && 'none' !== $entrance ) {
			$classes[] = 'kmbkpe-reveal';
			$classes[] = 'kmbkpe-reveal-' . $entrance;
			$attrs    .= ' data-kmbkpe-reveal="' . esc_attr( $entrance ) . '"';
			if ( ! empty( $item['entranceDelay'] ) ) {
				$attrs .= ' data-kmbkpe-delay="' . intval( $item['entranceDelay'] ) . '"';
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
			$classes[] = 'kmbkpe-stagger-parent';
			$attrs    .= ' data-kmbkpe-stagger="80"';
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

		return array(
			'class' => implode( ' ', array_filter( $classes ) ),
			'attrs' => $attrs,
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
	 * Parse text with optional Pro dynamic smart tags filter.
	 */
	public static function parse_text( string $text ): string {
		return (string) apply_filters( 'kmbk_page_engine_parse_text', $text, (int) get_the_ID() );
	}

	/**
	 * Render an entire KMBK Page Engine layout tree to clean HTML.
	 *
	 * @param array<int, mixed> $tree Section tree.
	 */
	public static function render_tree_html( array $tree ): string {
		if ( empty( $tree ) ) {
			return '';
		}
		$opts = Settings::get_options();
		$html = '<div class="kmbkpe-rendered-container">';

		foreach ( $tree as $section ) {
			if ( ! is_array( $section ) || ! apply_filters( 'kmbk_page_engine_should_render_node', true, $section ) ) {
				continue;
			}
			$sec_id     = isset( $section['id'] ) ? esc_attr( sanitize_html_class( (string) $section['id'] ) ) : '';
			$padding    = isset( $section['padding'] ) ? intval( $section['padding'] ) : intval( $opts['default_padding'] );
			$margin     = isset( $section['margin'] ) ? intval( $section['margin'] ) : 0;
			$bg         = isset( $section['bg'] ) ? esc_attr( (string) $section['bg'] ) : '#ffffff';
			$bg_image   = isset( $section['bgImage'] ) ? esc_url( (string) $section['bgImage'] ) : '';
			$ken_burns  = ! empty( $section['kenBurns'] ) && '' !== $bg_image;
			$radius     = isset( $section['radius'] ) ? intval( $section['radius'] ) : 0;
			$border_w   = isset( $section['borderWidth'] ) ? intval( $section['borderWidth'] ) : 0;
			$border_col = isset( $section['borderColor'] ) ? esc_attr( (string) $section['borderColor'] ) : '#e2e8f0';
			$opacity    = isset( $section['opacity'] ) ? (float) $section['opacity'] : 1.0;
			$width_mode = isset( $section['widthMode'] ) ? esc_attr( (string) $section['widthMode'] ) : 'boxed';
			$v_align    = isset( $section['valign'] ) ? esc_attr( (string) $section['valign'] ) : 'stretch';
			$layout     = isset( $section['layout'] ) ? esc_attr( (string) $section['layout'] ) : 'block';
			$cols       = isset( $section['columns'] ) ? max( 1, intval( $section['columns'] ) ) : 1;
			$gap        = isset( $section['gap'] ) ? intval( $section['gap'] ) : 24;
			$hide_mob   = ! empty( $section['hideOnMobile'] ) ? ' kmbkpe-hide-mobile' : '';
			$cls_attr   = ! empty( $section['customClass'] ) ? ' ' . esc_attr( (string) $section['customClass'] ) : '';

			$motion      = self::build_motion_attrs( $section );
			$motion_cls  = '' !== $motion['class'] ? ' ' . $motion['class'] : '';
			$outer_style = "padding: {$padding}px; margin-top: {$margin}px; margin-bottom: {$margin}px; background-color: {$bg}; border-radius: {$radius}px; opacity: {$opacity};";
			if ( $border_w > 0 ) {
				$outer_style .= " border: {$border_w}px solid {$border_col};";
			}
			if ( '' !== $bg_image && ! $ken_burns ) {
				$outer_style .= " background-image: url('{$bg_image}'); background-size: cover; background-position: center;";
			}

			$inner_style = 'position: relative; z-index: 2;';
			if ( 'boxed' === $width_mode ) {
				$inner_style .= ' max-width: var(--kmbkpe-container-width, ' . absint( $opts['container_width'] ) . 'px); margin-left: auto; margin-right: auto;';
			}
			if ( 'grid' === $layout ) {
				$inner_style .= " display: grid; grid-template-columns: repeat({$cols}, minmax(0, 1fr)); gap: {$gap}px; align-items: {$v_align};";
			} elseif ( 'flex-row' === $layout ) {
				$inner_style .= " display: flex; flex-direction: row; flex-wrap: wrap; gap: {$gap}px; align-items: {$v_align};";
			} elseif ( 'flex-col' === $layout ) {
				$inner_style .= " display: flex; flex-direction: column; gap: {$gap}px;";
			}

			$html .= sprintf( '<section id="%s" class="kmbkpe-section kmbkpe-layout-%s%s%s%s" style="%s"%s>', $sec_id, $layout, $hide_mob, $motion_cls, $cls_attr, esc_attr( $outer_style ), $motion['attrs'] );
			if ( $ken_burns ) {
				$html .= '<div class="kmbkpe-ken-burns-bg" style="background-image:url(\'' . $bg_image . '\');" aria-hidden="true"></div>';
			}
			if ( ! empty( $section['shapeTop'] ) && 'none' !== $section['shapeTop'] ) {
				$html .= self::render_shape_divider( (string) $section['shapeTop'], 'top', (string) ( $section['shapeTopColor'] ?? '#ffffff' ) );
			}

			$html .= sprintf( '<div class="kmbkpe-section-inner kmbkpe-layout-%s" style="%s">', $layout, esc_attr( $inner_style ) );
			if ( ! empty( $section['children'] ) && is_array( $section['children'] ) ) {
				foreach ( $section['children'] as $el ) {
					if ( is_array( $el ) && apply_filters( 'kmbk_page_engine_should_render_node', true, $el ) ) {
						$html .= self::render_node_html( $el );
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
	 * @param array<string, mixed> $el Element node.
	 */
	public static function render_node_html( array $el ): string {
		$opts       = Settings::get_options();
		$lazy_attr  = '1' === (string) $opts['enable_lazy_load'] ? ' loading="lazy"' : '';
		$type       = isset( $el['type'] ) ? sanitize_key( (string) $el['type'] ) : '';
		$el_id      = isset( $el['id'] ) ? esc_attr( sanitize_html_class( (string) $el['id'] ) ) : '';
		$cls_attr   = ! empty( $el['customClass'] ) ? ' ' . esc_attr( (string) $el['customClass'] ) : '';
		$pad        = isset( $el['padding'] ) ? intval( $el['padding'] ) : 0;
		$mar        = isset( $el['margin'] ) ? intval( $el['margin'] ) : 0;
		$wrap_st    = "padding: {$pad}px; margin: {$mar}px 0;";
		$motion     = self::build_motion_attrs( $el );
		$motion_cls = '' !== $motion['class'] ? ' ' . $motion['class'] : '';
		$text_fx    = isset( $el['textFx'] ) ? sanitize_key( (string) $el['textFx'] ) : 'none';
		$text_cls   = ( '' !== $text_fx && 'none' !== $text_fx ) ? ' kmbkpe-tfx-' . $text_fx : '';
		$text_attr  = in_array( $text_fx, array( 'split-words', 'split-chars', 'masked-line' ), true ) ? ' data-kmbkpe-textfx="' . esc_attr( $text_fx ) . '"' : '';

		// Allow KMBK Page Engine Pro (or third-party add-ons) to render custom block types cleanly.
		$custom = (string) apply_filters(
			'kmbk_page_engine_render_custom_element',
			'',
			$el,
			array(
				'id'         => $el_id,
				'motion_cls' => $motion_cls,
				'cls_attr'   => $cls_attr,
				'wrap_st'    => $wrap_st,
				'motion'     => $motion,
				'lazy_attr'  => $lazy_attr,
				'text_cls'   => $text_cls,
			)
		);
		if ( '' !== $custom ) {
			return $custom;
		}

		switch ( $type ) {
			case 'container':
				$layout = isset( $el['layout'] ) ? esc_attr( (string) $el['layout'] ) : 'flex-col';
				$cols   = isset( $el['columns'] ) ? max( 1, intval( $el['columns'] ) ) : 2;
				$gap    = isset( $el['gap'] ) ? intval( $el['gap'] ) : 16;
				$bg     = isset( $el['bg'] ) ? esc_attr( (string) $el['bg'] ) : 'transparent';
				$rad    = isset( $el['radius'] ) ? intval( $el['radius'] ) : 12;
				$st     = "padding:{$pad}px; margin:{$mar}px 0; background:{$bg}; border-radius:{$rad}px;";
				if ( 'grid' === $layout ) {
					$st .= " display:grid; grid-template-columns:repeat({$cols}, minmax(0,1fr)); gap:{$gap}px;";
				} elseif ( 'flex-row' === $layout ) {
					$st .= " display:flex; flex-direction:row; flex-wrap:wrap; gap:{$gap}px;";
				} elseif ( 'flex-col' === $layout ) {
					$st .= " display:flex; flex-direction:column; gap:{$gap}px;";
				}
				$inner = '';
				if ( ! empty( $el['children'] ) && is_array( $el['children'] ) ) {
					foreach ( $el['children'] as $child ) {
						if ( is_array( $child ) && apply_filters( 'kmbk_page_engine_should_render_node', true, $child ) ) {
							$inner .= self::render_node_html( $child );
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
				$nav_html = '<nav class="kmbkpe-nav-menu" aria-label="' . esc_attr__( 'Site Navigation', 'kmbk-page-engine' ) . '"><button type="button" class="kmbkpe-nav-burger" aria-label="' . esc_attr__( 'Toggle Menu', 'kmbk-page-engine' ) . '">&#9776;</button><div class="kmbkpe-nav-links">' . $items_h . '</div></nav>';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s>%6$s</div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $nav_html );

			case 'heading':
				$allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' );
				$tag          = isset( $el['tag'] ) && in_array( $el['tag'], $allowed_tags, true ) ? $el['tag'] : 'h2';
				$text         = isset( $el['text'] ) ? esc_html( self::parse_text( (string) $el['text'] ) ) : '';
				$color        = isset( $el['color'] ) ? esc_attr( (string) $el['color'] ) : '#0f172a';
				$size         = isset( $el['fontSize'] ) ? intval( $el['fontSize'] ) : 34;
				$align        = isset( $el['align'] ) ? esc_attr( (string) $el['align'] ) : 'left';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s><%6$s class="kmbkpe-heading%7$s" style="color:%8$s; font-size:%9$dpx; text-align:%10$s;"%11$s>%12$s</%6$s></div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $tag, $text_cls, $color, $size, $align, $text_attr, $text );

			case 'text':
				$content = isset( $el['text'] ) ? wp_kses_post( self::parse_text( (string) $el['text'] ) ) : '';
				$color   = isset( $el['color'] ) ? esc_attr( (string) $el['color'] ) : '#475569';
				$size    = isset( $el['fontSize'] ) ? intval( $el['fontSize'] ) : 16;
				$align   = isset( $el['align'] ) ? esc_attr( (string) $el['align'] ) : 'left';
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s><div class="kmbkpe-text%6$s" style="color:%7$s; font-size:%8$dpx; text-align:%9$s; line-height:1.7;"%10$s>%11$s</div></div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], $text_cls, $color, $size, $align, $text_attr, $content );

			case 'button':
				$text     = isset( $el['text'] ) ? esc_html( self::parse_text( (string) $el['text'] ) ) : __( 'Get Started', 'kmbk-page-engine' );
				$url      = isset( $el['url'] ) ? esc_url( (string) $el['url'] ) : '#';
				$bg       = isset( $el['bg'] ) ? esc_attr( (string) $el['bg'] ) : '#4f46e5';
				$c        = isset( $el['color'] ) ? esc_attr( (string) $el['color'] ) : '#ffffff';
				$rad      = isset( $el['radius'] ) ? intval( $el['radius'] ) : 10;
				$size     = isset( $el['fontSize'] ) ? intval( $el['fontSize'] ) : 15;
				$align    = isset( $el['align'] ) ? esc_attr( (string) $el['align'] ) : 'left';
				$btn_fill = isset( $el['btnFill'] ) ? sanitize_key( (string) $el['btnFill'] ) : 'none';
				$icon_nud = ! empty( $el['iconNudge'] ) ? ' kmbkpe-btn-nudge' : '';
				$fill_cls = ( '' !== $btn_fill && 'none' !== $btn_fill ) ? ' kmbkpe-btn-fill-' . $btn_fill : '';
				$arrow    = ! empty( $el['iconNudge'] ) ? ' <span class="kmbkpe-btn-arrow" aria-hidden="true">&rarr;</span>' : '';
				return sprintf( '<div id="%1$s" class="kmbkpe-btn-wrap%2$s%3$s" style="%4$s text-align:%5$s;"%6$s><a href="%7$s" class="kmbkpe-button%8$s%9$s" style="--kmbkpe-btn-bg:%10$s; background-color:%10$s; color:%11$s; font-size:%12$dpx; border-radius:%13$dpx; padding:12px 24px; text-decoration:none; display:inline-flex; align-items:center; gap:6px; font-weight:600;"><span>%14$s</span>%15$s</a></div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $align, $motion['attrs'], $url, $fill_cls, $icon_nud, $bg, $c, $size, $rad, $text, $arrow );

			case 'image':
				$src      = ! empty( $el['src'] ) ? esc_url( (string) $el['src'] ) : esc_url( KMBK_PAGE_ENGINE_URL . 'assets/img/placeholder.svg' );
				$hover_im = ! empty( $el['hoverSrc'] ) ? esc_url( (string) $el['hoverSrc'] ) : '';
				$alt      = isset( $el['alt'] ) ? esc_attr( (string) $el['alt'] ) : __( 'Image', 'kmbk-page-engine' );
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
				return sprintf( '<div id="%1$s" class="kmbkpe-el-wrap%2$s%3$s" style="%4$s"%5$s><iframe class="kmbkpe-map-frame" src="%6$s" style="width:100%%;height:%7$dpx;border:0;border-radius:12px;" loading="lazy"></iframe></div>', $el_id, $motion_cls, $cls_attr, esc_attr( $wrap_st ), $motion['attrs'], esc_url( $src ), $h );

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
}

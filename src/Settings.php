<?php
/**
 * KMBK Page Engine Settings, Brand Styles & GDPR Local Google Fonts Manager.
 *
 * @package KMBKPageEngine
 */

declare(strict_types=1);

namespace KMBKPageEngine;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Settings {

	public function register_hooks(): void {
		add_action( 'admin_menu', array( $this, 'register_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'init', array( $this, 'apply_speed_options' ) );
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function get_defaults(): array {
		return array(
			'post_types'         => array( 'page', 'post' ),
			'access_capability'  => 'edit_posts',
			'container_width'    => 1160,
			'default_padding'    => 48,
			'primary_color'      => '#4f46e5',
			'scroll_progress'    => 'none',
			'enable_animations'  => '1',
			'enable_lazy_load'   => '1',
			'conditional_assets' => '1',
			'local_google_fonts' => '0',
			'disable_emojis'     => '0',
			'disable_embeds'     => '0',
			'sync_post_content'  => '1',
		);
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function get_brand_defaults(): array {
		return array(
			'colors'       => array(
				array( 'name' => 'Brand Accent', 'var' => '--kmbkpe-primary', 'value' => '#4f46e5' ),
				array( 'name' => 'Secondary', 'var' => '--kmbkpe-secondary', 'value' => '#0ea5e9' ),
				array( 'name' => 'Heading Ink', 'var' => '--kmbkpe-dark', 'value' => '#0f172a' ),
				array( 'name' => 'Body Text', 'var' => '--kmbkpe-muted', 'value' => '#475569' ),
				array( 'name' => 'Soft Surface', 'var' => '--kmbkpe-surface', 'value' => '#f8fafc' ),
			),
			'variables'    => array(
				array( 'name' => '--kmbkpe-radius', 'value' => '14px' ),
				array( 'name' => '--kmbkpe-space-md', 'value' => 'clamp(1.25rem, 3vw, 2.5rem)' ),
				array( 'name' => '--kmbkpe-font-display', 'value' => 'clamp(1.85rem, 4vw, 3.25rem)' ),
			),
			'typography'   => array(
				array( 'name' => 'Body', 'slug' => 'body', 'size' => 16, 'line_height' => 1.7, 'weight' => 400 ),
				array( 'name' => 'Heading', 'slug' => 'heading', 'size' => 40, 'line_height' => 1.15, 'weight' => 700 ),
			),
			'spacing'      => array(
				array( 'name' => 'Extra small', 'slug' => 'xs', 'size' => 8 ),
				array( 'name' => 'Small', 'slug' => 'sm', 'size' => 12 ),
				array( 'name' => 'Medium', 'slug' => 'md', 'size' => 16 ),
				array( 'name' => 'Large', 'slug' => 'lg', 'size' => 24 ),
				array( 'name' => 'Extra large', 'slug' => 'xl', 'size' => 40 ),
			),
			'classes'      => array(
				array( 'name' => 'kmbkpe-card-elevated', 'css' => 'border-radius: 16px; box-shadow: 0 12px 32px rgba(15,23,42,0.08); padding: 28px; background: #ffffff;' ),
				array( 'name' => 'kmbkpe-pill-badge', 'css' => 'display: inline-block; padding: 5px 14px; border-radius: 999px; font-weight: 600; font-size: 12px;' ),
				array( 'name' => 'kmbkpe-glass-panel', 'css' => 'background: rgba(255,255,255,0.72); backdrop-filter: blur(14px); border: 1px solid rgba(15,23,42,0.08); border-radius: 16px;' ),
			),
			'google_fonts' => 'Inter:wght@400;500;600;700;800',
		);
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function get_brand_styles(): array {
		$saved = get_option( KMBK_PAGE_ENGINE_DESIGN_KEY, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return self::sanitize_brand_styles( wp_parse_args( $saved, self::get_brand_defaults() ) );
	}

	/**
	 * Sanitize the shared design system before saving it or using it to generate CSS.
	 *
	 * @param mixed $input Submitted or stored design data.
	 * @return array<string, mixed>
	 */
	public static function sanitize_brand_styles( $input ): array {
		$input    = is_array( $input ) ? $input : array();
		$defaults = self::get_brand_defaults();
		$clean    = array(
			'colors'       => array(),
			'variables'    => array(),
			'typography'   => array(),
			'spacing'      => array(),
			'classes'      => array(),
			'google_fonts' => '',
		);

		$seen = array();
		$rows = isset( $input['colors'] ) && is_array( $input['colors'] ) ? array_slice( $input['colors'], 0, 40 ) : $defaults['colors'];
		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$name  = isset( $row['name'] ) ? sanitize_text_field( (string) $row['name'] ) : '';
			$var   = isset( $row['var'] ) ? trim( (string) $row['var'] ) : '';
			$value = isset( $row['value'] ) ? sanitize_hex_color( (string) $row['value'] ) : '';
			if ( '' === $name || ! preg_match( '/^--[a-zA-Z][a-zA-Z0-9_-]{0,62}$/', $var ) || empty( $value ) || isset( $seen[ $var ] ) ) {
				continue;
			}
			$seen[ $var ]        = true;
			$clean['colors'][] = array(
				'name'  => substr( $name, 0, 60 ),
				'var'   => $var,
				'value' => $value,
			);
		}

		$rows = isset( $input['variables'] ) && is_array( $input['variables'] ) ? array_slice( $input['variables'], 0, 40 ) : $defaults['variables'];
		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$name  = isset( $row['name'] ) ? trim( (string) $row['name'] ) : '';
			$value = isset( $row['value'] ) ? trim( sanitize_text_field( (string) $row['value'] ) ) : '';
			if ( ! preg_match( '/^--[a-zA-Z][a-zA-Z0-9_-]{0,62}$/', $name )
				|| '' === $value
				|| strlen( $value ) > 160
				|| preg_match( '/[;{}<>\\\\]|url\s*\(|expression\s*\(/i', $value )
				|| ! preg_match( '/^[a-zA-Z0-9#(),.%+\-\/\s]*$/', $value )
				|| isset( $seen[ $name ] )
			) {
				continue;
			}
			$seen[ $name ]           = true;
			$clean['variables'][] = array(
				'name'  => $name,
				'value' => $value,
			);
		}

		$used_slugs = array();
		$rows       = isset( $input['typography'] ) && is_array( $input['typography'] ) ? array_slice( $input['typography'], 0, 20 ) : $defaults['typography'];
		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$name = isset( $row['name'] ) ? sanitize_text_field( (string) $row['name'] ) : '';
			$slug = isset( $row['slug'] ) ? sanitize_title( (string) $row['slug'] ) : sanitize_title( $name );
			if ( '' === $name || '' === $slug || isset( $used_slugs[ $slug ] ) ) {
				continue;
			}
			$used_slugs[ $slug ]       = true;
			$weight                    = isset( $row['weight'] ) ? absint( $row['weight'] ) : 400;
			$clean['typography'][] = array(
				'name'        => substr( $name, 0, 60 ),
				'slug'        => substr( $slug, 0, 40 ),
				'size'        => isset( $row['size'] ) ? max( 10, min( 96, absint( $row['size'] ) ) ) : 16,
				'line_height' => isset( $row['line_height'] ) ? max( 1, min( 3, (float) $row['line_height'] ) ) : 1.5,
				'weight'      => in_array( $weight, array( 300, 400, 500, 600, 700, 800 ), true ) ? $weight : 400,
			);
		}

		$used_slugs = array();
		$rows       = isset( $input['spacing'] ) && is_array( $input['spacing'] ) ? array_slice( $input['spacing'], 0, 20 ) : $defaults['spacing'];
		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$name = isset( $row['name'] ) ? sanitize_text_field( (string) $row['name'] ) : '';
			$slug = isset( $row['slug'] ) ? sanitize_title( (string) $row['slug'] ) : sanitize_title( $name );
			if ( '' === $name || '' === $slug || isset( $used_slugs[ $slug ] ) ) {
				continue;
			}
			$used_slugs[ $slug ]  = true;
			$clean['spacing'][] = array(
				'name' => substr( $name, 0, 60 ),
				'slug' => substr( $slug, 0, 40 ),
				'size' => isset( $row['size'] ) ? max( 0, min( 256, absint( $row['size'] ) ) ) : 16,
			);
		}

		$rows = isset( $input['classes'] ) && is_array( $input['classes'] ) ? array_slice( $input['classes'], 0, 40 ) : $defaults['classes'];
		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$name = isset( $row['name'] ) ? sanitize_html_class( (string) $row['name'] ) : '';
			$css  = isset( $row['css'] ) ? sanitize_textarea_field( (string) $row['css'] ) : '';
			if ( '' !== $name && '' !== $css ) {
				$clean['classes'][] = array(
					'name' => substr( $name, 0, 60 ),
					'css'  => substr( $css, 0, 2000 ),
				);
			}
		}

		$fonts                   = isset( $input['google_fonts'] ) ? sanitize_text_field( (string) $input['google_fonts'] ) : (string) $defaults['google_fonts'];
		$clean['google_fonts'] = substr( (string) preg_replace( '/[^A-Za-z0-9+,:;@ .\-]/', '', $fonts ), 0, 180 );

		return $clean;
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function get_options(): array {
		$saved = get_option( KMBK_PAGE_ENGINE_OPTION_KEY, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return wp_parse_args( $saved, self::get_defaults() );
	}

	public static function current_user_can_build(): bool {
		$opts = self::get_options();
		$cap  = ! empty( $opts['access_capability'] ) ? (string) $opts['access_capability'] : 'edit_posts';
		return current_user_can( $cap );
	}

	/**
	 * Download and self-host Google Fonts CSS + woff2 files locally in wp-content/uploads/kmbk-page-engine/fonts/ for GDPR & speed.
	 */
	public static function get_local_google_fonts_url( string $font_spec ): string {
		$font_spec = trim( $font_spec );
		if ( '' === $font_spec ) {
			return '';
		}
		$uploads = wp_upload_dir();
		$dir     = trailingslashit( $uploads['basedir'] ) . 'kmbk-page-engine/fonts';
		$url     = trailingslashit( $uploads['baseurl'] ) . 'kmbk-page-engine/fonts';
		$hash    = substr( md5( $font_spec ), 0, 12 );
		$css_f   = trailingslashit( $dir ) . 'fonts-' . $hash . '.css';
		$css_u   = trailingslashit( $url ) . 'fonts-' . $hash . '.css';

		if ( file_exists( $css_f ) && ( time() - (int) filemtime( $css_f ) ) < 30 * DAY_IN_SECONDS ) {
			return $css_u;
		}

		if ( ! file_exists( $dir ) && ! wp_mkdir_p( $dir ) ) {
			return '';
		}

		$font_q   = str_replace( array( '%3A', '%3B', '%40' ), array( ':', ';', '@' ), rawurlencode( $font_spec ) );
		$remote   = 'https://fonts.googleapis.com/css2?family=' . $font_q . '&display=swap';
		$response = wp_remote_get(
			$remote,
			array(
				'timeout'    => 8,
				'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
			)
		);
		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return '';
		}

		$css = (string) wp_remote_retrieve_body( $response );
		if ( '' === trim( $css ) ) {
			return '';
		}

		// Download each woff2 font asset locally and rewrite url(...) references.
		$rewritten = preg_replace_callback(
			'/url\((https:\/\/fonts\.gstatic\.com\/[^)]+\.woff2)\)/i',
			static function ( array $m ) use ( $dir, $url ): string {
				$f_url  = $m[1];
				$fname  = 'gf-' . substr( md5( $f_url ), 0, 14 ) . '.woff2';
				$f_dest = trailingslashit( $dir ) . $fname;
				if ( ! file_exists( $f_dest ) ) {
					$r = wp_remote_get( $f_url, array( 'timeout' => 8 ) );
					if ( ! is_wp_error( $r ) && 200 === (int) wp_remote_retrieve_response_code( $r ) ) {
						// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
						file_put_contents( $f_dest, (string) wp_remote_retrieve_body( $r ) );
					}
				}
				return file_exists( $f_dest ) ? 'url(' . trailingslashit( $url ) . $fname . ')' : $m[0];
			},
			$css
		);

		if ( is_string( $rewritten ) ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			file_put_contents( $css_f, $rewritten );
			return $css_u;
		}
		return '';
	}

	public function apply_speed_options(): void {
		$opts = self::get_options();
		if ( '1' === (string) $opts['disable_emojis'] ) {
			remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
			remove_action( 'wp_print_styles', 'print_emoji_styles' );
			remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		}
		if ( '1' === (string) $opts['disable_embeds'] ) {
			remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
			remove_action( 'wp_head', 'wp_oembed_add_host_js' );
		}
	}

	public function register_admin_menu(): void {
		add_menu_page(
			__( 'KMBK Page Engine', 'kmbk-page-engine' ),
			__( 'KMBK Page Engine', 'kmbk-page-engine' ),
			'manage_options',
			'kmbk-page-engine-settings',
			array( $this, 'render_settings_page' ),
			'dashicons-layout',
			58
		);

		add_submenu_page(
			'kmbk-page-engine-settings',
			__( 'KMBK Page Engine Settings', 'kmbk-page-engine' ),
			__( 'Settings', 'kmbk-page-engine' ),
			'manage_options',
			'kmbk-page-engine-settings',
			array( $this, 'render_settings_page' )
		);

		do_action( 'kmbk_page_engine_register_submenus' );
	}

	public function register_settings(): void {
		register_setting(
			'kmbk_page_engine_settings_group',
			KMBK_PAGE_ENGINE_OPTION_KEY,
			array( $this, 'sanitize_options' )
		);
	}

	/**
	 * @param mixed $input Raw submitted options.
	 * @return array<string, mixed>
	 */
	public function sanitize_options( $input ): array {
		$input         = is_array( $input ) ? $input : array();
		$defaults      = self::get_defaults();
		$clean         = array();
		$allowed_types = get_post_types( array( 'public' => true ), 'names' );
		$allowed_types = (array) apply_filters( 'kmbk_page_engine_allowed_post_types', $allowed_types );

		$clean['post_types'] = array();
		if ( ! empty( $input['post_types'] ) && is_array( $input['post_types'] ) ) {
			foreach ( $input['post_types'] as $pt ) {
				$pt = sanitize_key( (string) $pt );
				if ( isset( $allowed_types[ $pt ] ) ) {
					$clean['post_types'][] = $pt;
				}
			}
		}
		if ( empty( $clean['post_types'] ) ) {
			$clean['post_types'] = array( 'page', 'post' );
		}

		$allowed_caps               = array( 'manage_options', 'edit_pages', 'edit_posts' );
		$cap                        = isset( $input['access_capability'] ) ? sanitize_key( (string) $input['access_capability'] ) : 'edit_posts';
		$clean['access_capability'] = in_array( $cap, $allowed_caps, true ) ? $cap : 'edit_posts';

		$clean['container_width'] = isset( $input['container_width'] ) ? max( 640, min( 2200, absint( $input['container_width'] ) ) ) : $defaults['container_width'];
		$clean['default_padding'] = isset( $input['default_padding'] ) ? max( 0, min( 200, absint( $input['default_padding'] ) ) ) : $defaults['default_padding'];

		$color                  = isset( $input['primary_color'] ) ? sanitize_hex_color( (string) $input['primary_color'] ) : $defaults['primary_color'];
		$clean['primary_color'] = ! empty( $color ) ? $color : $defaults['primary_color'];

		$allowed_progress         = array( 'none', 'top-bar', 'circle' );
		$sp                       = isset( $input['scroll_progress'] ) ? sanitize_key( (string) $input['scroll_progress'] ) : 'none';
		$clean['scroll_progress'] = in_array( $sp, $allowed_progress, true ) ? $sp : 'none';

		$clean['enable_animations']  = ! empty( $input['enable_animations'] ) ? '1' : '0';
		$clean['enable_lazy_load']   = ! empty( $input['enable_lazy_load'] ) ? '1' : '0';
		$clean['conditional_assets'] = ! empty( $input['conditional_assets'] ) ? '1' : '0';
		$clean['local_google_fonts'] = ! empty( $input['local_google_fonts'] ) ? '1' : '0';
		$clean['disable_emojis']     = ! empty( $input['disable_emojis'] ) ? '1' : '0';
		$clean['disable_embeds']     = ! empty( $input['disable_embeds'] ) ? '1' : '0';
		$clean['sync_post_content']  = ! empty( $input['sync_post_content'] ) ? '1' : '0';

		return (array) apply_filters( 'kmbk_page_engine_sanitize_options', $clean, $input );
	}

	public function render_settings_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$tabs = array(
			'general' => __( 'General & Speed', 'kmbk-page-engine' ),
		);
		$tabs = (array) apply_filters( 'kmbk_page_engine_settings_tabs', $tabs );

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general';
		if ( ! array_key_exists( $active_tab, $tabs ) ) {
			$active_tab = 'general';
		}

		$opts       = self::get_options();
		$post_types = get_post_types( array( 'public' => true ), 'objects' );
		$is_pro     = kmbk_page_engine()->is_pro();
		?>
		<div class="wrap" style="max-width:980px;margin-top:20px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;">
			<div style="background:linear-gradient(135deg,#ffffff 0%,#f8fafc 100%);border:1px solid #e2e8f0;border-radius:14px;padding:22px 26px;margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;gap:16px;box-shadow:0 4px 16px rgba(15,23,42,0.04);">
				<div>
					<h1 style="margin:0;padding:0;font-size:22px;font-weight:700;color:#0f172a;display:flex;align-items:center;gap:10px;">
						<?php esc_html_e( 'KMBK Page Engine Visual Builder', 'kmbk-page-engine' ); ?>
						<span style="font-size:11px;font-weight:700;padding:2px 9px;border-radius:999px;background:<?php echo $is_pro ? '#dcfce7;color:#166534;' : '#eef2ff;color:#4f46e5;'; ?>">
							<?php echo $is_pro ? esc_html__( 'PRO', 'kmbk-page-engine' ) : esc_html__( 'FREE', 'kmbk-page-engine' ); ?> v<?php echo esc_html( KMBK_PAGE_ENGINE_VERSION ); ?>
						</span>
					</h1>
					<p style="margin:5px 0 0;color:#64748b;font-size:13.5px;">
						<?php esc_html_e( 'Open, calm visual page building. Choose where KMBK Page Engine appears and tune default styling & performance.', 'kmbk-page-engine' ); ?>
					</p>
				</div>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>" class="button button-primary" style="background:#4f46e5;border-color:#4f46e5;border-radius:8px;padding:4px 16px;height:36px;line-height:26px;font-weight:600;">
					<?php esc_html_e( 'Edit Pages →', 'kmbk-page-engine' ); ?>
				</a>
			</div>

			<?php if ( count( $tabs ) > 1 ) : ?>
				<nav style="display:flex;gap:6px;margin-bottom:16px;border-bottom:1px solid #e2e8f0;padding-bottom:10px;flex-wrap:wrap;">
					<?php foreach ( $tabs as $slug => $label ) : ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=kmbk-page-engine-settings&tab=' . $slug ) ); ?>"
						   style="padding:7px 14px;border-radius:8px;text-decoration:none;font-weight:600;font-size:13px;<?php echo $active_tab === $slug ? 'background:#4f46e5;color:#fff;' : 'color:#475569;background:transparent;'; ?>">
							<?php echo esc_html( $label ); ?>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>

			<?php if ( 'general' === $active_tab ) : ?>
				<form method="post" action="options.php" style="background:#fff;padding:24px 28px;border:1px solid #e2e8f0;border-radius:12px;">
					<?php settings_fields( 'kmbk_page_engine_settings_group' ); ?>

					<h2 style="margin-top:0;font-size:16px;color:#0f172a;"><?php esc_html_e( 'Where & Who Can Use KMBK Page Engine', 'kmbk-page-engine' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Turn On Builder For', 'kmbk-page-engine' ); ?></th>
							<td>
								<?php
								foreach ( $post_types as $pt_key => $pt_obj ) :
									if ( 'attachment' === $pt_key ) {
										continue;
									}
									$checked = in_array( $pt_key, (array) $opts['post_types'], true );
									?>
									<label style="display:inline-block;margin-right:16px;margin-bottom:6px;">
										<input type="checkbox" name="<?php echo esc_attr( KMBK_PAGE_ENGINE_OPTION_KEY ); ?>[post_types][]" value="<?php echo esc_attr( $pt_key ); ?>" <?php checked( $checked ); ?> />
										<?php echo esc_html( $pt_obj->labels->name ); ?>
									</label>
								<?php endforeach; ?>
								<?php do_action( 'kmbk_page_engine_settings_post_type_checkboxes', $opts ); ?>
								<p class="description"><?php esc_html_e( 'Adds the "Edit with KMBK Page Engine" button to the selected content types.', 'kmbk-page-engine' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="kmbkpe_cap"><?php esc_html_e( 'Who Can Use KMBK Page Engine', 'kmbk-page-engine' ); ?></label></th>
							<td>
								<select id="kmbkpe_cap" name="<?php echo esc_attr( KMBK_PAGE_ENGINE_OPTION_KEY ); ?>[access_capability]">
									<option value="manage_options" <?php selected( $opts['access_capability'], 'manage_options' ); ?>><?php esc_html_e( 'Site Administrators only', 'kmbk-page-engine' ); ?></option>
									<option value="edit_pages" <?php selected( $opts['access_capability'], 'edit_pages' ); ?>><?php esc_html_e( 'Editors & Administrators', 'kmbk-page-engine' ); ?></option>
									<option value="edit_posts" <?php selected( $opts['access_capability'], 'edit_posts' ); ?>><?php esc_html_e( 'Authors, Editors & Administrators', 'kmbk-page-engine' ); ?></option>
								</select>
							</td>
						</tr>
					</table>

					<hr style="border:0;border-top:1px solid #f1f5f9;margin:20px 0;" />
					<h2 style="font-size:16px;color:#0f172a;"><?php esc_html_e( 'Default Page Spacing & Accent', 'kmbk-page-engine' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Page Width & Padding', 'kmbk-page-engine' ); ?></th>
							<td>
								<label style="margin-right:16px;">
									<?php esc_html_e( 'Max Content Width:', 'kmbk-page-engine' ); ?>
									<input type="number" name="<?php echo esc_attr( KMBK_PAGE_ENGINE_OPTION_KEY ); ?>[container_width]" value="<?php echo esc_attr( (string) $opts['container_width'] ); ?>" min="640" max="2200" class="small-text" /> px
								</label>
								<label style="margin-right:16px;">
									<?php esc_html_e( 'Default Section Breathing Room:', 'kmbk-page-engine' ); ?>
									<input type="number" name="<?php echo esc_attr( KMBK_PAGE_ENGINE_OPTION_KEY ); ?>[default_padding]" value="<?php echo esc_attr( (string) $opts['default_padding'] ); ?>" min="0" max="200" class="small-text" /> px
								</label>
								<label>
									<?php esc_html_e( 'Brand Accent Color:', 'kmbk-page-engine' ); ?>
									<input type="color" name="<?php echo esc_attr( KMBK_PAGE_ENGINE_OPTION_KEY ); ?>[primary_color]" value="<?php echo esc_attr( (string) $opts['primary_color'] ); ?>" style="vertical-align:middle;" />
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="kmbkpe_progress"><?php esc_html_e( 'Reading Progress Bar', 'kmbk-page-engine' ); ?></label></th>
							<td>
								<select id="kmbkpe_progress" name="<?php echo esc_attr( KMBK_PAGE_ENGINE_OPTION_KEY ); ?>[scroll_progress]">
									<option value="none" <?php selected( $opts['scroll_progress'], 'none' ); ?>><?php esc_html_e( 'Off', 'kmbk-page-engine' ); ?></option>
									<option value="top-bar" <?php selected( $opts['scroll_progress'], 'top-bar' ); ?>><?php esc_html_e( 'Thin bar across the top of the screen', 'kmbk-page-engine' ); ?></option>
									<option value="circle" <?php selected( $opts['scroll_progress'], 'circle' ); ?>><?php esc_html_e( 'Floating progress badge in bottom-right corner', 'kmbk-page-engine' ); ?></option>
								</select>
							</td>
						</tr>
					</table>

					<hr style="border:0;border-top:1px solid #f1f5f9;margin:20px 0;" />
					<h2 style="font-size:16px;color:#0f172a;"><?php esc_html_e( 'Speed, GDPR & Compatibility', 'kmbk-page-engine' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Performance & Privacy Options', 'kmbk-page-engine' ); ?></th>
							<td>
								<label style="display:block;margin-bottom:8px;">
									<input type="checkbox" name="<?php echo esc_attr( KMBK_PAGE_ENGINE_OPTION_KEY ); ?>[conditional_assets]" value="1" <?php checked( $opts['conditional_assets'], '1' ); ?> />
									<?php esc_html_e( 'Conditional asset loading — only load Page Engine CSS/JS on pages using Page Engine or Pro Templates', 'kmbk-page-engine' ); ?>
								</label>
								<label style="display:block;margin-bottom:8px;">
									<input type="checkbox" name="<?php echo esc_attr( KMBK_PAGE_ENGINE_OPTION_KEY ); ?>[local_google_fonts]" value="1" <?php checked( $opts['local_google_fonts'], '1' ); ?> />
									<?php esc_html_e( 'Self-host Google Fonts locally (GDPR-friendly — downloads & caches woff2 files in uploads/)', 'kmbk-page-engine' ); ?>
								</label>
								<label style="display:block;margin-bottom:8px;">
									<input type="checkbox" name="<?php echo esc_attr( KMBK_PAGE_ENGINE_OPTION_KEY ); ?>[enable_animations]" value="1" <?php checked( $opts['enable_animations'], '1' ); ?> />
									<?php esc_html_e( 'Enable smooth scroll animations (interactive menus, tabs, sliders & galleries always stay active)', 'kmbk-page-engine' ); ?>
								</label>
								<label style="display:block;margin-bottom:8px;">
									<input type="checkbox" name="<?php echo esc_attr( KMBK_PAGE_ENGINE_OPTION_KEY ); ?>[enable_lazy_load]" value="1" <?php checked( $opts['enable_lazy_load'], '1' ); ?> />
									<?php esc_html_e( 'Lazy-load images so pages open faster', 'kmbk-page-engine' ); ?>
								</label>
								<label style="display:block;margin-bottom:8px;">
									<input type="checkbox" name="<?php echo esc_attr( KMBK_PAGE_ENGINE_OPTION_KEY ); ?>[sync_post_content]" value="1" <?php checked( $opts['sync_post_content'], '1' ); ?> />
									<?php esc_html_e( 'Keep a clean HTML copy inside WordPress content for search engines and backups', 'kmbk-page-engine' ); ?>
								</label>
								<label style="display:block;margin-bottom:8px;">
									<input type="checkbox" name="<?php echo esc_attr( KMBK_PAGE_ENGINE_OPTION_KEY ); ?>[disable_emojis]" value="1" <?php checked( $opts['disable_emojis'], '1' ); ?> />
									<?php esc_html_e( 'Disable unused WordPress emoji scripts for faster page loads', 'kmbk-page-engine' ); ?>
								</label>
								<label style="display:block;">
									<input type="checkbox" name="<?php echo esc_attr( KMBK_PAGE_ENGINE_OPTION_KEY ); ?>[disable_embeds]" value="1" <?php checked( $opts['disable_embeds'], '1' ); ?> />
									<?php esc_html_e( 'Disable unused WordPress oEmbed scripts', 'kmbk-page-engine' ); ?>
								</label>
							</td>
						</tr>
					</table>

					<?php submit_button( __( 'Save Settings', 'kmbk-page-engine' ) ); ?>
				</form>

				<?php if ( ! $is_pro && ! defined( 'KMBK_PAGE_ENGINE_PRO_VERSION' ) ) : ?>
					<div style="margin-top:18px;background:linear-gradient(135deg,#eef2ff 0%,#f0f9ff 100%);border:1px solid #c7d2fe;border-radius:12px;padding:20px 24px;">
						<h3 style="margin:0 0 6px;color:#1e1b4b;"><?php esc_html_e( 'Want Full-Site Templates, Form Submissions Inbox, WooCommerce & Popups?', 'kmbk-page-engine' ); ?></h3>
						<p style="margin:0;color:#334155;font-size:13.5px;line-height:1.6;">
							<?php esc_html_e( 'Install the optional KMBK Page Engine Pro add-on for Full-Site Theme Builder (Headers/Footers with Theme Replacement, Single Post & WooCommerce Single Product blocks), Popups with frequency caps, Contact Forms with WP Admin Submissions Inbox & Turnstile, Countdown Timers, Dynamic Visibility Rules, and Site Tools.', 'kmbk-page-engine' ); ?>
						</p>
					</div>
				<?php endif; ?>
			<?php else : ?>
				<div style="background:#fff;padding:24px 28px;border:1px solid #e2e8f0;border-radius:12px;">
					<?php do_action( 'kmbk_page_engine_render_settings_tab_' . $active_tab, $opts ); ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}

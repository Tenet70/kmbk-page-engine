<?php
/**
 * PageCraft Settings & Brand Styles Manager (Plain-English UI).
 *
 * @package PageCraft
 */

declare(strict_types=1);

namespace PageCraft;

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
			'post_types'        => array( 'page', 'post' ),
			'access_capability' => 'edit_posts',
			'container_width'   => 1160,
			'default_padding'   => 48,
			'primary_color'     => '#4f46e5',
			'scroll_progress'   => 'none',
			'enable_animations' => '1',
			'enable_lazy_load'  => '1',
			'disable_emojis'    => '0',
			'disable_embeds'    => '0',
			'sync_post_content' => '1',
		);
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function get_brand_defaults(): array {
		return array(
			'colors'       => array(
				array( 'name' => 'Brand Accent', 'var' => '--pcft-primary', 'value' => '#4f46e5' ),
				array( 'name' => 'Secondary', 'var' => '--pcft-secondary', 'value' => '#0ea5e9' ),
				array( 'name' => 'Heading Ink', 'var' => '--pcft-dark', 'value' => '#0f172a' ),
				array( 'name' => 'Body Text', 'var' => '--pcft-muted', 'value' => '#475569' ),
				array( 'name' => 'Soft Surface', 'var' => '--pcft-surface', 'value' => '#f8fafc' ),
			),
			'variables'    => array(
				array( 'name' => '--pcft-radius', 'value' => '14px' ),
				array( 'name' => '--pcft-space-md', 'value' => 'clamp(1.25rem, 3vw, 2.5rem)' ),
				array( 'name' => '--pcft-font-display', 'value' => 'clamp(1.85rem, 4vw, 3.25rem)' ),
			),
			'classes'      => array(
				array( 'name' => 'pcft-card-elevated', 'css' => 'border-radius: 16px; box-shadow: 0 12px 32px rgba(15,23,42,0.08); padding: 28px; background: #ffffff;' ),
				array( 'name' => 'pcft-pill-badge', 'css' => 'display: inline-block; padding: 5px 14px; border-radius: 999px; font-weight: 600; font-size: 12px;' ),
				array( 'name' => 'pcft-glass-panel', 'css' => 'background: rgba(255,255,255,0.72); backdrop-filter: blur(14px); border: 1px solid rgba(15,23,42,0.08); border-radius: 16px;' ),
			),
			'google_fonts' => 'Inter:wght@400;500;600;700;800',
		);
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function get_brand_styles(): array {
		$saved = get_option( PAGECRAFT_DESIGN_KEY, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return wp_parse_args( $saved, self::get_brand_defaults() );
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function get_options(): array {
		$saved = get_option( PAGECRAFT_OPTION_KEY, array() );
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
			__( 'PageCraft', 'pagecraft' ),
			__( 'PageCraft', 'pagecraft' ),
			'manage_options',
			'pagecraft-settings',
			array( $this, 'render_settings_page' ),
			'dashicons-layout',
			58
		);

		add_submenu_page(
			'pagecraft-settings',
			__( 'PageCraft Settings', 'pagecraft' ),
			__( 'Settings', 'pagecraft' ),
			'manage_options',
			'pagecraft-settings',
			array( $this, 'render_settings_page' )
		);

		do_action( 'pagecraft_register_submenus' );
	}

	public function register_settings(): void {
		register_setting(
			'pagecraft_settings_group',
			PAGECRAFT_OPTION_KEY,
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
		$allowed_types = (array) apply_filters( 'pagecraft_allowed_post_types', $allowed_types );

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

		$clean['enable_animations'] = ! empty( $input['enable_animations'] ) ? '1' : '0';
		$clean['enable_lazy_load']  = ! empty( $input['enable_lazy_load'] ) ? '1' : '0';
		$clean['disable_emojis']    = ! empty( $input['disable_emojis'] ) ? '1' : '0';
		$clean['disable_embeds']    = ! empty( $input['disable_embeds'] ) ? '1' : '0';
		$clean['sync_post_content'] = ! empty( $input['sync_post_content'] ) ? '1' : '0';

		return (array) apply_filters( 'pagecraft_sanitize_options', $clean, $input );
	}

	public function render_settings_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$tabs = array(
			'general' => __( 'General & Speed', 'pagecraft' ),
		);
		$tabs = (array) apply_filters( 'pagecraft_settings_tabs', $tabs );

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only tab selection.
		$active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general';
		if ( ! array_key_exists( $active_tab, $tabs ) ) {
			$active_tab = 'general';
		}

		$opts       = self::get_options();
		$post_types = get_post_types( array( 'public' => true ), 'objects' );
		$is_pro     = pagecraft()->is_pro();
		?>
		<div class="wrap" style="max-width:980px;margin-top:20px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;">
			<div style="background:linear-gradient(135deg,#ffffff 0%,#f8fafc 100%);border:1px solid #e2e8f0;border-radius:14px;padding:22px 26px;margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;gap:16px;box-shadow:0 4px 16px rgba(15,23,42,0.04);">
				<div>
					<h1 style="margin:0;padding:0;font-size:22px;font-weight:700;color:#0f172a;display:flex;align-items:center;gap:10px;">
						<?php esc_html_e( 'PageCraft Visual Builder', 'pagecraft' ); ?>
						<span style="font-size:11px;font-weight:700;padding:2px 9px;border-radius:999px;background:<?php echo $is_pro ? '#dcfce7;color:#166534;' : '#eef2ff;color:#4f46e5;'; ?>">
							<?php echo $is_pro ? esc_html__( 'PRO', 'pagecraft' ) : esc_html__( 'FREE', 'pagecraft' ); ?>
						</span>
					</h1>
					<p style="margin:5px 0 0;color:#64748b;font-size:13.5px;">
						<?php esc_html_e( 'Open, calm visual page building. Choose where PageCraft appears and tune default page styling.', 'pagecraft' ); ?>
					</p>
				</div>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>" class="button button-primary" style="background:#4f46e5;border-color:#4f46e5;border-radius:8px;padding:4px 16px;height:36px;line-height:26px;font-weight:600;">
					<?php esc_html_e( 'Edit Pages →', 'pagecraft' ); ?>
				</a>
			</div>

			<?php if ( count( $tabs ) > 1 ) : ?>
				<nav style="display:flex;gap:6px;margin-bottom:16px;border-bottom:1px solid #e2e8f0;padding-bottom:10px;">
					<?php foreach ( $tabs as $slug => $label ) : ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=pagecraft-settings&tab=' . $slug ) ); ?>"
						   style="padding:7px 14px;border-radius:8px;text-decoration:none;font-weight:600;font-size:13px;<?php echo $active_tab === $slug ? 'background:#4f46e5;color:#fff;' : 'color:#475569;background:transparent;'; ?>">
							<?php echo esc_html( $label ); ?>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>

			<?php if ( 'general' === $active_tab ) : ?>
				<form method="post" action="options.php" style="background:#fff;padding:24px 28px;border:1px solid #e2e8f0;border-radius:12px;">
					<?php settings_fields( 'pagecraft_settings_group' ); ?>

					<h2 style="margin-top:0;font-size:16px;color:#0f172a;"><?php esc_html_e( 'Where & Who Can Use PageCraft', 'pagecraft' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Turn On Builder For', 'pagecraft' ); ?></th>
							<td>
								<?php
								foreach ( $post_types as $pt_key => $pt_obj ) :
									if ( 'attachment' === $pt_key ) {
										continue;
									}
									$checked = in_array( $pt_key, (array) $opts['post_types'], true );
									?>
									<label style="display:inline-block;margin-right:16px;margin-bottom:6px;">
										<input type="checkbox" name="<?php echo esc_attr( PAGECRAFT_OPTION_KEY ); ?>[post_types][]" value="<?php echo esc_attr( $pt_key ); ?>" <?php checked( $checked ); ?> />
										<?php echo esc_html( $pt_obj->labels->name ); ?>
									</label>
								<?php endforeach; ?>
								<?php do_action( 'pagecraft_settings_post_type_checkboxes', $opts ); ?>
								<p class="description"><?php esc_html_e( 'Adds the "Edit with PageCraft" button to the selected content types.', 'pagecraft' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pcft_cap"><?php esc_html_e( 'Who Can Use PageCraft', 'pagecraft' ); ?></label></th>
							<td>
								<select id="pcft_cap" name="<?php echo esc_attr( PAGECRAFT_OPTION_KEY ); ?>[access_capability]">
									<option value="manage_options" <?php selected( $opts['access_capability'], 'manage_options' ); ?>><?php esc_html_e( 'Site Administrators only', 'pagecraft' ); ?></option>
									<option value="edit_pages" <?php selected( $opts['access_capability'], 'edit_pages' ); ?>><?php esc_html_e( 'Editors & Administrators', 'pagecraft' ); ?></option>
									<option value="edit_posts" <?php selected( $opts['access_capability'], 'edit_posts' ); ?>><?php esc_html_e( 'Authors, Editors & Administrators', 'pagecraft' ); ?></option>
								</select>
							</td>
						</tr>
					</table>

					<hr style="border:0;border-top:1px solid #f1f5f9;margin:20px 0;" />
					<h2 style="font-size:16px;color:#0f172a;"><?php esc_html_e( 'Default Page Spacing & Accent', 'pagecraft' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Page Width & Padding', 'pagecraft' ); ?></th>
							<td>
								<label style="margin-right:16px;">
									<?php esc_html_e( 'Max Content Width:', 'pagecraft' ); ?>
									<input type="number" name="<?php echo esc_attr( PAGECRAFT_OPTION_KEY ); ?>[container_width]" value="<?php echo esc_attr( (string) $opts['container_width'] ); ?>" min="640" max="2200" class="small-text" /> px
								</label>
								<label style="margin-right:16px;">
									<?php esc_html_e( 'Default Section Breathing Room:', 'pagecraft' ); ?>
									<input type="number" name="<?php echo esc_attr( PAGECRAFT_OPTION_KEY ); ?>[default_padding]" value="<?php echo esc_attr( (string) $opts['default_padding'] ); ?>" min="0" max="200" class="small-text" /> px
								</label>
								<label>
									<?php esc_html_e( 'Brand Accent Color:', 'pagecraft' ); ?>
									<input type="color" name="<?php echo esc_attr( PAGECRAFT_OPTION_KEY ); ?>[primary_color]" value="<?php echo esc_attr( (string) $opts['primary_color'] ); ?>" style="vertical-align:middle;" />
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pcft_progress"><?php esc_html_e( 'Reading Progress Bar', 'pagecraft' ); ?></label></th>
							<td>
								<select id="pcft_progress" name="<?php echo esc_attr( PAGECRAFT_OPTION_KEY ); ?>[scroll_progress]">
									<option value="none" <?php selected( $opts['scroll_progress'], 'none' ); ?>><?php esc_html_e( 'Off', 'pagecraft' ); ?></option>
									<option value="top-bar" <?php selected( $opts['scroll_progress'], 'top-bar' ); ?>><?php esc_html_e( 'Thin bar across the top of the screen', 'pagecraft' ); ?></option>
									<option value="circle" <?php selected( $opts['scroll_progress'], 'circle' ); ?>><?php esc_html_e( 'Floating progress badge in bottom-right corner', 'pagecraft' ); ?></option>
								</select>
							</td>
						</tr>
					</table>

					<hr style="border:0;border-top:1px solid #f1f5f9;margin:20px 0;" />
					<h2 style="font-size:16px;color:#0f172a;"><?php esc_html_e( 'Speed & Compatibility', 'pagecraft' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Performance Options', 'pagecraft' ); ?></th>
							<td>
								<label style="display:block;margin-bottom:8px;">
									<input type="checkbox" name="<?php echo esc_attr( PAGECRAFT_OPTION_KEY ); ?>[enable_animations]" value="1" <?php checked( $opts['enable_animations'], '1' ); ?> />
									<?php esc_html_e( 'Enable smooth scroll animations & interactive blocks (automatically respects reduced-motion settings)', 'pagecraft' ); ?>
								</label>
								<label style="display:block;margin-bottom:8px;">
									<input type="checkbox" name="<?php echo esc_attr( PAGECRAFT_OPTION_KEY ); ?>[enable_lazy_load]" value="1" <?php checked( $opts['enable_lazy_load'], '1' ); ?> />
									<?php esc_html_e( 'Lazy-load images so pages open faster', 'pagecraft' ); ?>
								</label>
								<label style="display:block;margin-bottom:8px;">
									<input type="checkbox" name="<?php echo esc_attr( PAGECRAFT_OPTION_KEY ); ?>[sync_post_content]" value="1" <?php checked( $opts['sync_post_content'], '1' ); ?> />
									<?php esc_html_e( 'Keep a clean HTML copy inside WordPress content for search engines and backups', 'pagecraft' ); ?>
								</label>
								<label style="display:block;margin-bottom:8px;">
									<input type="checkbox" name="<?php echo esc_attr( PAGECRAFT_OPTION_KEY ); ?>[disable_emojis]" value="1" <?php checked( $opts['disable_emojis'], '1' ); ?> />
									<?php esc_html_e( 'Disable unused WordPress emoji scripts for faster page loads', 'pagecraft' ); ?>
								</label>
								<label style="display:block;">
									<input type="checkbox" name="<?php echo esc_attr( PAGECRAFT_OPTION_KEY ); ?>[disable_embeds]" value="1" <?php checked( $opts['disable_embeds'], '1' ); ?> />
									<?php esc_html_e( 'Disable unused WordPress oEmbed scripts', 'pagecraft' ); ?>
								</label>
							</td>
						</tr>
					</table>

					<?php submit_button( __( 'Save Settings', 'pagecraft' ) ); ?>
				</form>

				<?php if ( ! $is_pro && ! defined( 'PAGECRAFT_PRO_VERSION' ) ) : ?>
					<div style="margin-top:18px;background:linear-gradient(135deg,#eef2ff 0%,#f0f9ff 100%);border:1px solid #c7d2fe;border-radius:12px;padding:20px 24px;">
						<h3 style="margin:0 0 6px;color:#1e1b4b;"><?php esc_html_e( 'Want Full-Site Templates, Forms, WooCommerce & Popups?', 'pagecraft' ); ?></h3>
						<p style="margin:0;color:#334155;font-size:13.5px;line-height:1.6;">
							<?php esc_html_e( 'Install the optional PageCraft Pro add-on to design global Site Headers & Footers, Popups, Saved Synced Blocks, Filterable Blog Grids, WooCommerce Product Grids, Contact Forms, Smart Dynamic Tags, Visibility Rules, Pro Showcase Blocks, Site-Wide Code, and Image Health Audits.', 'pagecraft' ); ?>
						</p>
					</div>
				<?php endif; ?>
			<?php else : ?>
				<div style="background:#fff;padding:24px 28px;border:1px solid #e2e8f0;border-radius:12px;">
					<?php do_action( 'pagecraft_render_settings_tab_' . $active_tab, $opts ); ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}

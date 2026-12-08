<?php
/**
 * KMBK Page Engine Visual Studio Launcher, Block Registry & Save Handlers.
 *
 * @package KMBKPageEngine
 */

declare(strict_types=1);

namespace KMBKPageEngine;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Builder {

	public function register_hooks(): void {
		add_action( 'init', array( $this, 'register_meta' ) );
		add_filter( 'page_row_actions', array( $this, 'add_row_action' ), 10, 2 );
		add_filter( 'post_row_actions', array( $this, 'add_row_action' ), 10, 2 );
		add_action( 'edit_form_after_title', array( $this, 'add_classic_launch_banner' ) );
		add_action( 'admin_init', array( $this, 'handle_launch_redirect' ), 5 );
		add_action( 'admin_init', array( $this, 'maybe_render_studio' ), 10 );
		add_action( 'admin_menu', array( $this, 'register_studio_screen' ) );
		add_action( 'wp_ajax_kmbk_page_engine_save_page', array( $this, 'ajax_save_page' ) );
		add_action( 'wp_ajax_kmbk_page_engine_get_page_data', array( $this, 'ajax_get_page_data' ) );
		add_action( 'wp_ajax_kmbk_page_engine_save_brand_styles', array( $this, 'ajax_save_brand_styles' ) );
		add_action( 'wp_ajax_kmbk_page_engine_import_blocks', array( $this, 'ajax_import_blocks' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_block_editor_button' ) );
		add_action( 'admin_bar_menu', array( $this, 'add_admin_bar_button' ), 95 );
	}

	public function register_meta(): void {
		register_post_meta(
			'',
			KMBK_PAGE_ENGINE_META_ENABLED,
			array(
				'show_in_rest'  => true,
				'single'        => true,
				'type'          => 'string',
				'default'       => '0',
				'auth_callback' => array( $this, 'can_build_cb' ),
			)
		);

		register_post_meta(
			'',
			KMBK_PAGE_ENGINE_META_DATA,
			array(
				'show_in_rest'  => true,
				'single'        => true,
				'type'          => 'string',
				'default'       => '',
				'auth_callback' => array( $this, 'can_build_cb' ),
			)
		);
	}

	public function can_build_cb(): bool {
		return Settings::current_user_can_build();
	}

	private function is_post_type_enabled( string $post_type ): bool {
		$opts = Settings::get_options();
		return in_array( $post_type, (array) $opts['post_types'], true );
	}

	public static function get_studio_url( int $post_id ): string {
		return add_query_arg(
			array(
				'page'    => 'kmbk-page-engine-studio',
				'post_id' => absint( $post_id ),
			),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Core blocks available in KMBK Page Engine Free, extensible by KMBK Page Engine Pro.
	 *
	 * @return array<int, array<string, string>>
	 */
	public static function get_registered_blocks(): array {
		$blocks = array(
			array( 'type' => 'container', 'cat' => 'layout', 'label' => __( 'Group / Box', 'kmbk-page-engine' ), 'desc' => __( 'Group items in rows, columns, or cards', 'kmbk-page-engine' ), 'icon' => 'box' ),
			array( 'type' => 'section-grid', 'cat' => 'layout', 'label' => __( '2-Column Row', 'kmbk-page-engine' ), 'desc' => __( 'Side-by-side two-column layout', 'kmbk-page-engine' ), 'icon' => 'columns' ),
			array( 'type' => 'heading', 'cat' => 'content', 'label' => __( 'Heading', 'kmbk-page-engine' ), 'desc' => __( 'Title or section headline', 'kmbk-page-engine' ), 'icon' => 'heading' ),
			array( 'type' => 'text', 'cat' => 'content', 'label' => __( 'Paragraph', 'kmbk-page-engine' ), 'desc' => __( 'Body copy with click-to-type editing', 'kmbk-page-engine' ), 'icon' => 'text' ),
			array( 'type' => 'button', 'cat' => 'content', 'label' => __( 'Button', 'kmbk-page-engine' ), 'desc' => __( 'Clickable call-to-action link', 'kmbk-page-engine' ), 'icon' => 'button' ),
			array( 'type' => 'nav-menu', 'cat' => 'layout', 'label' => __( 'Navigation Menu', 'kmbk-page-engine' ), 'desc' => __( 'Responsive menu with mobile drawer', 'kmbk-page-engine' ), 'icon' => 'menu' ),
			array( 'type' => 'image', 'cat' => 'media', 'label' => __( 'Image', 'kmbk-page-engine' ), 'desc' => __( 'Photo with shapes, hover swap & zoom', 'kmbk-page-engine' ), 'icon' => 'image' ),
			array( 'type' => 'image-slider', 'cat' => 'media', 'label' => __( 'Photo Slider', 'kmbk-page-engine' ), 'desc' => __( 'Swipeable image carousel with captions', 'kmbk-page-engine' ), 'icon' => 'slider' ),
			array( 'type' => 'tabs', 'cat' => 'layout', 'label' => __( 'Tabs', 'kmbk-page-engine' ), 'desc' => __( 'Organize content into clickable tabs', 'kmbk-page-engine' ), 'icon' => 'tabs' ),
			array( 'type' => 'accordion', 'cat' => 'layout', 'label' => __( 'FAQ / Accordion', 'kmbk-page-engine' ), 'desc' => __( 'Expandable questions and answers', 'kmbk-page-engine' ), 'icon' => 'accordion' ),
			array( 'type' => 'map', 'cat' => 'media', 'label' => __( 'Location Map', 'kmbk-page-engine' ), 'desc' => __( 'Interactive OpenStreetMap embed', 'kmbk-page-engine' ), 'icon' => 'map' ),
			array( 'type' => 'file-download', 'cat' => 'media', 'label' => __( 'File Download', 'kmbk-page-engine' ), 'desc' => __( 'Clean download button for PDFs or files', 'kmbk-page-engine' ), 'icon' => 'download' ),
			array( 'type' => 'divider', 'cat' => 'content', 'label' => __( 'Divider Line', 'kmbk-page-engine' ), 'desc' => __( 'Subtle horizontal separator', 'kmbk-page-engine' ), 'icon' => 'divider' ),
			array( 'type' => 'spacer', 'cat' => 'layout', 'label' => __( 'Blank Space', 'kmbk-page-engine' ), 'desc' => __( 'Add vertical breathing room', 'kmbk-page-engine' ), 'icon' => 'spacer' ),
			array( 'type' => 'shortcode', 'cat' => 'embed', 'label' => __( 'Shortcode', 'kmbk-page-engine' ), 'desc' => __( 'Display any WordPress plugin shortcode', 'kmbk-page-engine' ), 'icon' => 'shortcode' ),
			array( 'type' => 'custom-code', 'cat' => 'embed', 'label' => __( 'Embed / HTML', 'kmbk-page-engine' ), 'desc' => __( 'Paste custom HTML or video embeds', 'kmbk-page-engine' ), 'icon' => 'code' ),
		);

		return (array) apply_filters( 'kmbk_page_engine_editor_blocks', $blocks );
	}

	/**
	 * @param array<string, string> $actions Existing row actions.
	 * @param \WP_Post              $post    Post object.
	 * @return array<string, string>
	 */
	public function add_row_action( array $actions, \WP_Post $post ): array {
		if ( ! Settings::current_user_can_build() || ! current_user_can( 'edit_post', $post->ID ) || ! $this->is_post_type_enabled( $post->post_type ) ) {
			return $actions;
		}
		$url = wp_nonce_url(
			add_query_arg(
				array(
					'kmbk_page_engine_launch' => 1,
					'post_id'          => $post->ID,
				),
				admin_url( 'admin.php' )
			),
			'kmbk_page_engine_launch_' . $post->ID
		);
		$actions['kmbk_page_engine_edit'] = sprintf(
			'<a href="%s" style="font-weight:600;color:#4f46e5;">%s</a>',
			esc_url( $url ),
			esc_html__( 'Edit with KMBK Page Engine', 'kmbk-page-engine' )
		);
		return $actions;
	}

	public function add_classic_launch_banner( $post ): void {
		if ( ! is_object( $post ) || empty( $post->ID ) || ! Settings::current_user_can_build() || ! current_user_can( 'edit_post', $post->ID ) ) {
			return;
		}
		if ( ! $this->is_post_type_enabled( $post->post_type ) ) {
			return;
		}
		$launch_url = wp_nonce_url(
			add_query_arg(
				array(
					'kmbk_page_engine_launch' => 1,
					'post_id'          => $post->ID,
				),
				admin_url( 'admin.php' )
			),
			'kmbk_page_engine_launch_' . $post->ID
		);
		?>
		<div style="margin:14px 0 18px;padding:16px 20px;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;display:flex;align-items:center;justify-content:space-between;gap:14px;box-shadow:0 2px 10px rgba(15,23,42,0.04);">
			<div>
				<strong style="font-size:15px;display:block;color:#0f172a;"><?php esc_html_e( 'Design this page visually with KMBK Page Engine', 'kmbk-page-engine' ); ?></strong>
				<span style="font-size:13px;color:#64748b;"><?php esc_html_e( 'Open the clean, full-screen studio to drag blocks, edit text inline, and preview on desktop, tablet, or phone.', 'kmbk-page-engine' ); ?></span>
			</div>
			<a href="<?php echo esc_url( $launch_url ); ?>" class="button button-primary" style="background:#4f46e5;border-color:#4f46e5;border-radius:8px;font-weight:600;padding:4px 16px;height:36px;line-height:26px;">
				<?php esc_html_e( 'Open KMBK Page Engine Studio', 'kmbk-page-engine' ); ?>
			</a>
		</div>
		<?php
	}

	public function handle_launch_redirect(): void {
		if ( empty( $_GET['kmbk_page_engine_launch'] ) || empty( $_GET['post_id'] ) ) {
			return;
		}
		$post_id = absint( $_GET['post_id'] );
		check_admin_referer( 'kmbk_page_engine_launch_' . $post_id );

		if ( ! Settings::current_user_can_build() || ! current_user_can( 'edit_post', $post_id ) ) {
			wp_die( esc_html__( 'Permission denied.', 'kmbk-page-engine' ) );
		}

		$post_obj = get_post( $post_id );
		if ( $post_obj && 'auto-draft' === $post_obj->post_status ) {
			$new_title = ! empty( $_GET['kmbk_page_engine_title'] ) ? sanitize_text_field( wp_unslash( $_GET['kmbk_page_engine_title'] ) ) : __( 'Untitled Page', 'kmbk-page-engine' );
			wp_update_post(
				array(
					'ID'          => $post_id,
					'post_title'  => $new_title,
					'post_status' => 'draft',
				)
			);
		} elseif ( $post_obj && ! empty( $_GET['kmbk_page_engine_title'] ) ) {
			wp_update_post(
				array(
					'ID'         => $post_id,
					'post_title' => sanitize_text_field( wp_unslash( $_GET['kmbk_page_engine_title'] ) ),
				)
			);
		}

		update_post_meta( $post_id, KMBK_PAGE_ENGINE_META_ENABLED, '1' );
		wp_safe_redirect( self::get_studio_url( $post_id ) );
		exit;
	}

	public function maybe_render_studio(): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Checking admin screen slug.
		if ( ! is_admin() || empty( $_GET['page'] ) || 'kmbk-page-engine-studio' !== $_GET['page'] ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Checked via edit_post capability below.
		$post_id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0;
		if ( ! $post_id || ! Settings::current_user_can_build() || ! current_user_can( 'edit_post', $post_id ) ) {
			wp_die( esc_html__( 'You do not have permission to edit this page.', 'kmbk-page-engine' ) );
		}
		$post = get_post( $post_id );
		if ( ! $post ) {
			wp_die( esc_html__( 'Page not found.', 'kmbk-page-engine' ) );
		}

		$kmbkpe_settings = Settings::get_options();
		$kmbkpe_design   = Settings::get_brand_styles();
		$kmbkpe_blocks   = self::get_registered_blocks();
		$wp_menus_raw  = wp_get_nav_menus();
		$kmbkpe_menus    = array();
		if ( is_array( $wp_menus_raw ) ) {
			foreach ( $wp_menus_raw as $m ) {
				$kmbkpe_menus[] = array( 'slug' => $m->slug, 'name' => $m->name );
			}
		}

		$kmbkpe_config = array(
			'postId'      => absint( $post->ID ),
			'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
			'nonce'       => wp_create_nonce( 'kmbk_page_engine_editor_nonce' ),
			'postLink'    => get_permalink( $post->ID ),
			'placeholder' => KMBK_PAGE_ENGINE_URL . 'assets/img/placeholder.svg',
			'settings'    => $kmbkpe_settings,
			'design'      => $kmbkpe_design,
			'blocks'      => $kmbkpe_blocks,
			'menus'       => $kmbkpe_menus,
			'components'  => array(),
			'isPro'       => kmbk_page_engine()->is_pro(),
		);
		$kmbkpe_config = (array) apply_filters( 'kmbk_page_engine_editor_config', $kmbkpe_config, $post );

		// Enqueue studio styles and scripts cleanly through WordPress APIs.
		wp_enqueue_style( 'kmbk-page-engine-studio', KMBK_PAGE_ENGINE_URL . 'assets/css/editor.css', array(), KMBK_PAGE_ENGINE_VERSION );
		wp_enqueue_style( 'kmbk-page-engine-frontend', KMBK_PAGE_ENGINE_URL . 'assets/css/frontend.css', array(), KMBK_PAGE_ENGINE_VERSION );
		wp_enqueue_script( 'kmbk-page-engine-studio', KMBK_PAGE_ENGINE_URL . 'assets/js/editor.js', array( 'jquery' ), KMBK_PAGE_ENGINE_VERSION, true );
		wp_add_inline_script( 'kmbk-page-engine-studio', 'window.KMBK_PAGE_ENGINE_CONFIG = ' . wp_json_encode( $kmbkpe_config ) . ';', 'before' );

		do_action( 'kmbk_page_engine_editor_enqueue_assets', $post );

		include KMBK_PAGE_ENGINE_PATH . 'templates/studio-canvas.php';
		exit;
	}

	public function register_studio_screen(): void {
		add_submenu_page(
			null,
			__( 'KMBK Page Engine Studio', 'kmbk-page-engine' ),
			__( 'KMBK Page Engine Studio', 'kmbk-page-engine' ),
			'edit_posts',
			'kmbk-page-engine-studio',
			'__return_empty_string'
		);
	}

	public function ajax_get_page_data(): void {
		check_ajax_referer( 'kmbk_page_engine_editor_nonce', 'nonce' );
		$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
		if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
			wp_send_json_error( __( 'Permission denied.', 'kmbk-page-engine' ) );
		}
		$post      = get_post( $post_id );
		$meta_data = (string) get_post_meta( $post_id, KMBK_PAGE_ENGINE_META_DATA, true );
		$decoded   = '' !== $meta_data ? json_decode( $meta_data, true ) : null;
		wp_send_json_success(
			array(
				'title'     => $post ? $post->post_title : '',
				'status'    => $post ? $post->post_status : 'draft',
				'permalink' => get_permalink( $post_id ),
				'data'      => is_array( $decoded ) ? $decoded : null,
			)
		);
	}

	public function ajax_import_blocks(): void {
		check_ajax_referer( 'kmbk_page_engine_editor_nonce', 'nonce' );
		$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
		if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
			wp_send_json_error( __( 'Permission denied.', 'kmbk-page-engine' ) );
		}
		$post = get_post( $post_id );
		if ( ! $post || empty( $post->post_content ) ) {
			wp_send_json_error( __( 'No existing WordPress content found to import.', 'kmbk-page-engine' ) );
		}
		$blocks   = parse_blocks( $post->post_content );
		$children = array();
		$now      = time();
		$i        = 1;
		foreach ( $blocks as $b ) {
			$name = isset( $b['blockName'] ) ? (string) $b['blockName'] : '';
			$html = trim( render_block( $b ) );
			if ( '' === $html ) {
				continue;
			}
			if ( 'core/heading' === $name ) {
				$children[] = array(
					'id'       => 'el-imp-' . $now . '-' . $i++,
					'type'     => 'heading',
					'tag'      => 'h2',
					'text'     => wp_strip_all_tags( $html ),
					'color'    => '#0f172a',
					'fontSize' => 32,
					'align'    => 'left',
				);
			} else {
				$children[] = array(
					'id'       => 'el-imp-' . $now . '-' . $i++,
					'type'     => 'text',
					'text'     => $html,
					'color'    => '#334155',
					'fontSize' => 16,
					'align'    => 'left',
				);
			}
		}
		wp_send_json_success( array( 'children' => $children ) );
	}

	public function ajax_save_brand_styles(): void {
		check_ajax_referer( 'kmbk_page_engine_editor_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) && ! Settings::current_user_can_build() ) {
			wp_send_json_error( __( 'Permission denied.', 'kmbk-page-engine' ) );
		}
		$raw  = isset( $_POST['design'] ) ? sanitize_textarea_field( wp_unslash( $_POST['design'] ) ) : '';
		$data = json_decode( $raw, true );
		if ( ! is_array( $data ) ) {
			wp_send_json_error( __( 'Invalid Brand Styles data.', 'kmbk-page-engine' ) );
		}
		update_option( KMBK_PAGE_ENGINE_DESIGN_KEY, $data );
		wp_send_json_success( array( 'message' => __( 'Brand Styles saved!', 'kmbk-page-engine' ) ) );
	}

	public function ajax_save_page(): void {
		check_ajax_referer( 'kmbk_page_engine_editor_nonce', 'nonce' );
		$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
		if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
			wp_send_json_error( __( 'Permission denied.', 'kmbk-page-engine' ) );
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Validated via json_decode below; element fields are escaped at render time.
		$tree_raw  = isset( $_POST['tree'] ) ? wp_unslash( $_POST['tree'] ) : '';
		$title     = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
		$save_mode = isset( $_POST['save_mode'] ) ? sanitize_key( wp_unslash( $_POST['save_mode'] ) ) : 'publish';

		$tree = json_decode( (string) $tree_raw, true );
		if ( ! is_array( $tree ) ) {
			wp_send_json_error( __( 'Invalid page layout data.', 'kmbk-page-engine' ) );
		}

		$encoded_tree = wp_json_encode( $tree );

		$update_args = array( 'ID' => $post_id );
		if ( '' !== $title ) {
			$update_args['post_title'] = $title;
		}
		if ( 'draft' === $save_mode ) {
			$update_args['post_status'] = 'draft';
		} elseif ( 'publish' === $save_mode ) {
			$update_args['post_status'] = 'publish';
		}

		// Save Page History snapshot (last 15 saves).
		$revs = get_post_meta( $post_id, KMBK_PAGE_ENGINE_META_REVISIONS, true );
		if ( ! is_array( $revs ) ) {
			$revs = array();
		}
		$user = wp_get_current_user();
		array_unshift(
			$revs,
			array(
				'id'     => 'rev-' . time(),
				'date'   => current_time( 'M j, Y g:i a' ),
				'author' => $user ? $user->display_name : __( 'Admin', 'kmbk-page-engine' ),
				'mode'   => $save_mode,
				'tree'   => $encoded_tree,
			)
		);
		update_post_meta( $post_id, KMBK_PAGE_ENGINE_META_REVISIONS, array_slice( $revs, 0, 15 ) );

		update_post_meta( $post_id, KMBK_PAGE_ENGINE_META_ENABLED, '1' );
		update_post_meta( $post_id, KMBK_PAGE_ENGINE_META_DATA, $encoded_tree );

		$opts = Settings::get_options();
		if ( '1' === (string) $opts['sync_post_content'] ) {
			$update_args['post_content'] = Renderer::render_tree_html( $tree );
		}

		remove_action( 'post_updated', 'wp_save_post_revision' );
		wp_update_post( $update_args );

		do_action( 'kmbk_page_engine_page_saved', $post_id, $tree, $save_mode );

		wp_send_json_success(
			array(
				'message' => 'draft' === $save_mode ? __( 'Draft saved!', 'kmbk-page-engine' ) : __( 'Page published!', 'kmbk-page-engine' ),
				'status'  => get_post_status( $post_id ),
			)
		);
	}

	public function enqueue_block_editor_button(): void {
		global $post;
		if ( ! is_object( $post ) || empty( $post->ID ) || ! Settings::current_user_can_build() || ! current_user_can( 'edit_post', $post->ID ) ) {
			return;
		}
		if ( ! $this->is_post_type_enabled( $post->post_type ) ) {
			return;
		}
		$launch_url = wp_nonce_url(
			add_query_arg(
				array(
					'kmbk_page_engine_launch' => 1,
					'post_id'          => $post->ID,
				),
				admin_url( 'admin.php' )
			),
			'kmbk_page_engine_launch_' . $post->ID
		);
		wp_enqueue_script( 'kmbk-page-engine-block-btn', KMBK_PAGE_ENGINE_URL . 'assets/js/gutenberg-button.js', array( 'wp-dom-ready', 'wp-data' ), KMBK_PAGE_ENGINE_VERSION, true );
		wp_localize_script(
			'kmbk-page-engine-block-btn',
			'KMBK_PAGE_ENGINE_GB',
			array(
				'postId'    => $post->ID,
				'launchUrl' => html_entity_decode( $launch_url, ENT_QUOTES, 'UTF-8' ),
				'label'     => __( 'Edit with KMBK Page Engine', 'kmbk-page-engine' ),
			)
		);
	}

	public function add_admin_bar_button( $wp_admin_bar ): void {
		if ( is_admin() || ! is_singular() ) {
			return;
		}
		$post_id = get_the_ID();
		$post    = $post_id ? get_post( $post_id ) : null;
		if ( ! $post || ! Settings::current_user_can_build() || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		if ( ! $this->is_post_type_enabled( $post->post_type ) ) {
			return;
		}
		$launch_url = wp_nonce_url(
			add_query_arg(
				array(
					'kmbk_page_engine_launch' => 1,
					'post_id'          => $post_id,
				),
				admin_url( 'admin.php' )
			),
			'kmbk_page_engine_launch_' . $post_id
		);
		$wp_admin_bar->add_node(
			array(
				'id'    => 'kmbk-page-engine-edit-frontend',
				'title' => __( 'Edit with KMBK Page Engine', 'kmbk-page-engine' ),
				'href'  => $launch_url,
			)
		);
	}
}

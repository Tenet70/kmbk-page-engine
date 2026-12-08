<?php
/**
 * PageCraft Visual Studio Launcher, Block Registry & Save Handlers.
 *
 * @package PageCraft
 */

declare(strict_types=1);

namespace PageCraft;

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
		add_action( 'wp_ajax_pagecraft_save_page', array( $this, 'ajax_save_page' ) );
		add_action( 'wp_ajax_pagecraft_get_page_data', array( $this, 'ajax_get_page_data' ) );
		add_action( 'wp_ajax_pagecraft_save_brand_styles', array( $this, 'ajax_save_brand_styles' ) );
		add_action( 'wp_ajax_pagecraft_import_blocks', array( $this, 'ajax_import_blocks' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_block_editor_button' ) );
		add_action( 'admin_bar_menu', array( $this, 'add_admin_bar_button' ), 95 );
	}

	public function register_meta(): void {
		register_post_meta(
			'',
			PAGECRAFT_META_ENABLED,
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
			PAGECRAFT_META_DATA,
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
				'page'    => 'pagecraft-studio',
				'post_id' => absint( $post_id ),
			),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Core blocks available in PageCraft Free, extensible by PageCraft Pro.
	 *
	 * @return array<int, array<string, string>>
	 */
	public static function get_registered_blocks(): array {
		$blocks = array(
			array( 'type' => 'container', 'cat' => 'layout', 'label' => __( 'Group / Box', 'pagecraft' ), 'desc' => __( 'Group items in rows, columns, or cards', 'pagecraft' ), 'icon' => 'box' ),
			array( 'type' => 'section-grid', 'cat' => 'layout', 'label' => __( '2-Column Row', 'pagecraft' ), 'desc' => __( 'Side-by-side two-column layout', 'pagecraft' ), 'icon' => 'columns' ),
			array( 'type' => 'heading', 'cat' => 'content', 'label' => __( 'Heading', 'pagecraft' ), 'desc' => __( 'Title or section headline', 'pagecraft' ), 'icon' => 'heading' ),
			array( 'type' => 'text', 'cat' => 'content', 'label' => __( 'Paragraph', 'pagecraft' ), 'desc' => __( 'Body copy with click-to-type editing', 'pagecraft' ), 'icon' => 'text' ),
			array( 'type' => 'button', 'cat' => 'content', 'label' => __( 'Button', 'pagecraft' ), 'desc' => __( 'Clickable call-to-action link', 'pagecraft' ), 'icon' => 'button' ),
			array( 'type' => 'nav-menu', 'cat' => 'layout', 'label' => __( 'Navigation Menu', 'pagecraft' ), 'desc' => __( 'Responsive menu with mobile drawer', 'pagecraft' ), 'icon' => 'menu' ),
			array( 'type' => 'image', 'cat' => 'media', 'label' => __( 'Image', 'pagecraft' ), 'desc' => __( 'Photo with shapes, hover swap & zoom', 'pagecraft' ), 'icon' => 'image' ),
			array( 'type' => 'image-slider', 'cat' => 'media', 'label' => __( 'Photo Slider', 'pagecraft' ), 'desc' => __( 'Swipeable image carousel with captions', 'pagecraft' ), 'icon' => 'slider' ),
			array( 'type' => 'tabs', 'cat' => 'layout', 'label' => __( 'Tabs', 'pagecraft' ), 'desc' => __( 'Organize content into clickable tabs', 'pagecraft' ), 'icon' => 'tabs' ),
			array( 'type' => 'accordion', 'cat' => 'layout', 'label' => __( 'FAQ / Accordion', 'pagecraft' ), 'desc' => __( 'Expandable questions and answers', 'pagecraft' ), 'icon' => 'accordion' ),
			array( 'type' => 'map', 'cat' => 'media', 'label' => __( 'Location Map', 'pagecraft' ), 'desc' => __( 'Interactive OpenStreetMap embed', 'pagecraft' ), 'icon' => 'map' ),
			array( 'type' => 'file-download', 'cat' => 'media', 'label' => __( 'File Download', 'pagecraft' ), 'desc' => __( 'Clean download button for PDFs or files', 'pagecraft' ), 'icon' => 'download' ),
			array( 'type' => 'divider', 'cat' => 'content', 'label' => __( 'Divider Line', 'pagecraft' ), 'desc' => __( 'Subtle horizontal separator', 'pagecraft' ), 'icon' => 'divider' ),
			array( 'type' => 'spacer', 'cat' => 'layout', 'label' => __( 'Blank Space', 'pagecraft' ), 'desc' => __( 'Add vertical breathing room', 'pagecraft' ), 'icon' => 'spacer' ),
			array( 'type' => 'shortcode', 'cat' => 'embed', 'label' => __( 'Shortcode', 'pagecraft' ), 'desc' => __( 'Display any WordPress plugin shortcode', 'pagecraft' ), 'icon' => 'shortcode' ),
			array( 'type' => 'custom-code', 'cat' => 'embed', 'label' => __( 'Embed / HTML', 'pagecraft' ), 'desc' => __( 'Paste custom HTML or video embeds', 'pagecraft' ), 'icon' => 'code' ),
		);

		return (array) apply_filters( 'pagecraft_editor_blocks', $blocks );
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
					'pagecraft_launch' => 1,
					'post_id'          => $post->ID,
				),
				admin_url( 'admin.php' )
			),
			'pagecraft_launch_' . $post->ID
		);
		$actions['pagecraft_edit'] = sprintf(
			'<a href="%s" style="font-weight:600;color:#4f46e5;">%s</a>',
			esc_url( $url ),
			esc_html__( 'Edit with PageCraft', 'pagecraft' )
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
					'pagecraft_launch' => 1,
					'post_id'          => $post->ID,
				),
				admin_url( 'admin.php' )
			),
			'pagecraft_launch_' . $post->ID
		);
		?>
		<div style="margin:14px 0 18px;padding:16px 20px;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;display:flex;align-items:center;justify-content:space-between;gap:14px;box-shadow:0 2px 10px rgba(15,23,42,0.04);">
			<div>
				<strong style="font-size:15px;display:block;color:#0f172a;"><?php esc_html_e( 'Design this page visually with PageCraft', 'pagecraft' ); ?></strong>
				<span style="font-size:13px;color:#64748b;"><?php esc_html_e( 'Open the clean, full-screen studio to drag blocks, edit text inline, and preview on desktop, tablet, or phone.', 'pagecraft' ); ?></span>
			</div>
			<a href="<?php echo esc_url( $launch_url ); ?>" class="button button-primary" style="background:#4f46e5;border-color:#4f46e5;border-radius:8px;font-weight:600;padding:4px 16px;height:36px;line-height:26px;">
				<?php esc_html_e( 'Open PageCraft Studio', 'pagecraft' ); ?>
			</a>
		</div>
		<?php
	}

	public function handle_launch_redirect(): void {
		if ( empty( $_GET['pagecraft_launch'] ) || empty( $_GET['post_id'] ) ) {
			return;
		}
		$post_id = absint( $_GET['post_id'] );
		check_admin_referer( 'pagecraft_launch_' . $post_id );

		if ( ! Settings::current_user_can_build() || ! current_user_can( 'edit_post', $post_id ) ) {
			wp_die( esc_html__( 'Permission denied.', 'pagecraft' ) );
		}

		$post_obj = get_post( $post_id );
		if ( $post_obj && 'auto-draft' === $post_obj->post_status ) {
			$new_title = ! empty( $_GET['pagecraft_title'] ) ? sanitize_text_field( wp_unslash( $_GET['pagecraft_title'] ) ) : __( 'Untitled Page', 'pagecraft' );
			wp_update_post(
				array(
					'ID'          => $post_id,
					'post_title'  => $new_title,
					'post_status' => 'draft',
				)
			);
		} elseif ( $post_obj && ! empty( $_GET['pagecraft_title'] ) ) {
			wp_update_post(
				array(
					'ID'         => $post_id,
					'post_title' => sanitize_text_field( wp_unslash( $_GET['pagecraft_title'] ) ),
				)
			);
		}

		update_post_meta( $post_id, PAGECRAFT_META_ENABLED, '1' );
		wp_safe_redirect( self::get_studio_url( $post_id ) );
		exit;
	}

	public function maybe_render_studio(): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Checking admin screen slug.
		if ( ! is_admin() || empty( $_GET['page'] ) || 'pagecraft-studio' !== $_GET['page'] ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Checked via edit_post capability below.
		$post_id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0;
		if ( ! $post_id || ! Settings::current_user_can_build() || ! current_user_can( 'edit_post', $post_id ) ) {
			wp_die( esc_html__( 'You do not have permission to edit this page.', 'pagecraft' ) );
		}
		$post = get_post( $post_id );
		if ( ! $post ) {
			wp_die( esc_html__( 'Page not found.', 'pagecraft' ) );
		}

		$pcft_settings = Settings::get_options();
		$pcft_design   = Settings::get_brand_styles();
		$pcft_blocks   = self::get_registered_blocks();
		$wp_menus_raw  = wp_get_nav_menus();
		$pcft_menus    = array();
		if ( is_array( $wp_menus_raw ) ) {
			foreach ( $wp_menus_raw as $m ) {
				$pcft_menus[] = array( 'slug' => $m->slug, 'name' => $m->name );
			}
		}

		$pcft_config = array(
			'postId'      => absint( $post->ID ),
			'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
			'nonce'       => wp_create_nonce( 'pagecraft_editor_nonce' ),
			'postLink'    => get_permalink( $post->ID ),
			'placeholder' => PAGECRAFT_URL . 'assets/img/placeholder.svg',
			'settings'    => $pcft_settings,
			'design'      => $pcft_design,
			'blocks'      => $pcft_blocks,
			'menus'       => $pcft_menus,
			'components'  => array(),
			'isPro'       => pagecraft()->is_pro(),
		);
		$pcft_config = (array) apply_filters( 'pagecraft_editor_config', $pcft_config, $post );

		// Enqueue studio styles and scripts cleanly through WordPress APIs.
		wp_enqueue_style( 'pagecraft-studio', PAGECRAFT_URL . 'assets/css/editor.css', array(), PAGECRAFT_VERSION );
		wp_enqueue_style( 'pagecraft-frontend', PAGECRAFT_URL . 'assets/css/frontend.css', array(), PAGECRAFT_VERSION );
		wp_enqueue_script( 'pagecraft-studio', PAGECRAFT_URL . 'assets/js/editor.js', array( 'jquery' ), PAGECRAFT_VERSION, true );
		wp_add_inline_script( 'pagecraft-studio', 'window.PAGECRAFT_CONFIG = ' . wp_json_encode( $pcft_config ) . ';', 'before' );

		do_action( 'pagecraft_editor_enqueue_assets', $post );

		include PAGECRAFT_PATH . 'templates/studio-canvas.php';
		exit;
	}

	public function register_studio_screen(): void {
		add_submenu_page(
			null,
			__( 'PageCraft Studio', 'pagecraft' ),
			__( 'PageCraft Studio', 'pagecraft' ),
			'edit_posts',
			'pagecraft-studio',
			'__return_empty_string'
		);
	}

	public function ajax_get_page_data(): void {
		check_ajax_referer( 'pagecraft_editor_nonce', 'nonce' );
		$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
		if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
			wp_send_json_error( __( 'Permission denied.', 'pagecraft' ) );
		}
		$post      = get_post( $post_id );
		$meta_data = (string) get_post_meta( $post_id, PAGECRAFT_META_DATA, true );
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
		check_ajax_referer( 'pagecraft_editor_nonce', 'nonce' );
		$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
		if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
			wp_send_json_error( __( 'Permission denied.', 'pagecraft' ) );
		}
		$post = get_post( $post_id );
		if ( ! $post || empty( $post->post_content ) ) {
			wp_send_json_error( __( 'No existing WordPress content found to import.', 'pagecraft' ) );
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
		check_ajax_referer( 'pagecraft_editor_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) && ! Settings::current_user_can_build() ) {
			wp_send_json_error( __( 'Permission denied.', 'pagecraft' ) );
		}
		$raw  = isset( $_POST['design'] ) ? sanitize_textarea_field( wp_unslash( $_POST['design'] ) ) : '';
		$data = json_decode( $raw, true );
		if ( ! is_array( $data ) ) {
			wp_send_json_error( __( 'Invalid Brand Styles data.', 'pagecraft' ) );
		}
		update_option( PAGECRAFT_DESIGN_KEY, $data );
		wp_send_json_success( array( 'message' => __( 'Brand Styles saved!', 'pagecraft' ) ) );
	}

	public function ajax_save_page(): void {
		check_ajax_referer( 'pagecraft_editor_nonce', 'nonce' );
		$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
		if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
			wp_send_json_error( __( 'Permission denied.', 'pagecraft' ) );
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Validated via json_decode below; element fields are escaped at render time.
		$tree_raw  = isset( $_POST['tree'] ) ? wp_unslash( $_POST['tree'] ) : '';
		$title     = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
		$save_mode = isset( $_POST['save_mode'] ) ? sanitize_key( wp_unslash( $_POST['save_mode'] ) ) : 'publish';

		$tree = json_decode( (string) $tree_raw, true );
		if ( ! is_array( $tree ) ) {
			wp_send_json_error( __( 'Invalid page layout data.', 'pagecraft' ) );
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
		$revs = get_post_meta( $post_id, PAGECRAFT_META_REVISIONS, true );
		if ( ! is_array( $revs ) ) {
			$revs = array();
		}
		$user = wp_get_current_user();
		array_unshift(
			$revs,
			array(
				'id'     => 'rev-' . time(),
				'date'   => current_time( 'M j, Y g:i a' ),
				'author' => $user ? $user->display_name : __( 'Admin', 'pagecraft' ),
				'mode'   => $save_mode,
				'tree'   => $encoded_tree,
			)
		);
		update_post_meta( $post_id, PAGECRAFT_META_REVISIONS, array_slice( $revs, 0, 15 ) );

		update_post_meta( $post_id, PAGECRAFT_META_ENABLED, '1' );
		update_post_meta( $post_id, PAGECRAFT_META_DATA, $encoded_tree );

		$opts = Settings::get_options();
		if ( '1' === (string) $opts['sync_post_content'] ) {
			$update_args['post_content'] = Renderer::render_tree_html( $tree );
		}

		remove_action( 'post_updated', 'wp_save_post_revision' );
		wp_update_post( $update_args );

		do_action( 'pagecraft_page_saved', $post_id, $tree, $save_mode );

		wp_send_json_success(
			array(
				'message' => 'draft' === $save_mode ? __( 'Draft saved!', 'pagecraft' ) : __( 'Page published!', 'pagecraft' ),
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
					'pagecraft_launch' => 1,
					'post_id'          => $post->ID,
				),
				admin_url( 'admin.php' )
			),
			'pagecraft_launch_' . $post->ID
		);
		wp_enqueue_script( 'pagecraft-block-btn', PAGECRAFT_URL . 'assets/js/gutenberg-button.js', array( 'wp-dom-ready', 'wp-data' ), PAGECRAFT_VERSION, true );
		wp_localize_script(
			'pagecraft-block-btn',
			'PAGECRAFT_GB',
			array(
				'postId'    => $post->ID,
				'launchUrl' => html_entity_decode( $launch_url, ENT_QUOTES, 'UTF-8' ),
				'label'     => __( 'Edit with PageCraft', 'pagecraft' ),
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
					'pagecraft_launch' => 1,
					'post_id'          => $post_id,
				),
				admin_url( 'admin.php' )
			),
			'pagecraft_launch_' . $post_id
		);
		$wp_admin_bar->add_node(
			array(
				'id'    => 'pagecraft-edit-frontend',
				'title' => __( 'Edit with PageCraft', 'pagecraft' ),
				'href'  => $launch_url,
			)
		);
	}
}

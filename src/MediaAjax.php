<?php
/**
 * Media Library & Page History AJAX Handlers for KMBK Page Engine Studio.
 *
 * @package KMBKPageEngine
 */

declare(strict_types=1);

namespace KMBKPageEngine;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MediaAjax {

	public function register_hooks(): void {
		add_action( 'wp_ajax_kmbk_page_engine_list_media', array( $this, 'ajax_list_media' ) );
		add_action( 'wp_ajax_kmbk_page_engine_upload_media', array( $this, 'ajax_upload_media' ) );
		add_action( 'wp_ajax_kmbk_page_engine_get_revisions', array( $this, 'ajax_get_revisions' ) );
	}

	public function ajax_list_media(): void {
		check_ajax_referer( 'kmbk_page_engine_editor_nonce', 'nonce' );
		if ( ! current_user_can( 'upload_files' ) ) {
			wp_send_json_error( __( 'Permission denied.', 'kmbk-page-engine' ) );
		}

		$search = isset( $_POST['search'] ) ? sanitize_text_field( wp_unslash( $_POST['search'] ) ) : '';
		$args   = array(
			'post_type'      => 'attachment',
			'post_mime_type' => 'image',
			'post_status'    => 'inherit',
			'posts_per_page' => 36,
			'orderby'        => 'date',
			'order'          => 'DESC',
		);
		if ( '' !== $search ) {
			$args['s'] = $search;
		}

		$items = get_posts( $args );
		$out   = array();
		foreach ( $items as $img ) {
			$full  = wp_get_attachment_url( $img->ID );
			$thumb = wp_get_attachment_image_url( $img->ID, 'medium' );
			$out[] = array(
				'id'    => $img->ID,
				'title' => $img->post_title,
				'alt'   => (string) get_post_meta( $img->ID, '_wp_attachment_image_alt', true ),
				'url'   => $full,
				'thumb' => $thumb ? $thumb : $full,
			);
		}

		wp_send_json_success( array( 'items' => $out ) );
	}

	public function ajax_upload_media(): void {
		check_ajax_referer( 'kmbk_page_engine_editor_nonce', 'nonce' );
		if ( ! current_user_can( 'upload_files' ) ) {
			wp_send_json_error( __( 'Permission denied.', 'kmbk-page-engine' ) );
		}
		if ( empty( $_FILES['file'] ) ) {
			wp_send_json_error( __( 'No image selected.', 'kmbk-page-engine' ) );
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$attach_id = media_handle_upload( 'file', 0 );
		if ( is_wp_error( $attach_id ) ) {
			wp_send_json_error( $attach_id->get_error_message() );
		}

		wp_send_json_success(
			array(
				'id'    => $attach_id,
				'title' => get_the_title( $attach_id ),
				'url'   => wp_get_attachment_url( $attach_id ),
				'thumb' => wp_get_attachment_image_url( $attach_id, 'medium' ),
			)
		);
	}

	public function ajax_get_revisions(): void {
		check_ajax_referer( 'kmbk_page_engine_editor_nonce', 'nonce' );
		$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
		if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
			wp_send_json_error( __( 'Permission denied.', 'kmbk-page-engine' ) );
		}

		$revs = get_post_meta( $post_id, KMBK_PAGE_ENGINE_META_REVISIONS, true );
		wp_send_json_success( array( 'revisions' => is_array( $revs ) ? $revs : array() ) );
	}
}

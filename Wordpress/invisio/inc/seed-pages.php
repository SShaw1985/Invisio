<?php
/**
 * Optional one-click page scaffold for local setup.
 *
 * Load once while logged in as an admin:
 *   /wp-admin/?invisio_seed_pages=1
 *
 * Then remove or disable this file in production.
 *
 * @package Invisio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_init',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( empty( $_GET['invisio_seed_pages'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		foreach ( invisio_recommended_pages() as $slug => $meta ) {
			$existing = get_page_by_path( $slug );
			if ( $existing ) {
				update_post_meta( $existing->ID, '_wp_page_template', $meta['template'] );
				continue;
			}

			$id = wp_insert_post(
				array(
					'post_title'  => $meta['title'],
					'post_name'   => $slug,
					'post_status' => 'publish',
					'post_type'   => 'page',
					'post_content'=> '',
				),
				true
			);

			if ( ! is_wp_error( $id ) ) {
				update_post_meta( $id, '_wp_page_template', $meta['template'] );
			}
		}

		wp_safe_redirect( admin_url( 'edit.php?post_type=page&invisio_seeded=1' ) );
		exit;
	}
);

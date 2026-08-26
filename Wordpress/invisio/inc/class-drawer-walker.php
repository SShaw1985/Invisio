<?php
/**
 * Mobile drawer navigation walker.
 *
 * @package Invisio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Invisio_Drawer_Walker extends Walker_Nav_Menu {

	/**
	 * @param string   $output Used to append additional content.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   Menu args.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 === (int) $depth ) {
			// Children of a top-level group are rendered inside details; no wrapper here.
			return;
		}
		$output .= '<div class="nav-drawer-sub">';
	}

	/**
	 * @param string   $output Used to append additional content.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   Menu args.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 === (int) $depth ) {
			return;
		}
		$output .= '</div>';
	}

	/**
	 * @param string   $output Used to append additional content.
	 * @param WP_Post  $item   Menu item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 * @param int      $id     ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$is_current   = in_array( 'current-menu-item', $classes, true ) || in_array( 'current-menu-ancestor', $classes, true );
		$title        = apply_filters( 'the_title', $item->title, $item->ID );
		$url          = ! empty( $item->url ) ? $item->url : '#';
		$depth        = (int) $depth;
		$aria         = $is_current ? ' aria-current="page"' : '';
		$active_class = $is_current ? ' is-active' : '';

		if ( 0 === $depth ) {
			if ( $has_children ) {
				$open = $is_current ? ' open' : '';
				$output .= '<details class="nav-drawer-group' . esc_attr( $open ) . '">';
				$output .= '<summary>' . esc_html( $title ) . '</summary>';
			} else {
				$output .= '<a href="' . esc_url( $url ) . '" class="nav-drawer-top' . esc_attr( $active_class ) . '"' . $aria . '>' . esc_html( $title ) . '</a>';
			}
			return;
		}

		if ( 1 === $depth ) {
			if ( $has_children ) {
				$output .= '<details class="nav-drawer-nested">';
				$output .= '<summary>' . esc_html( $title ) . '</summary>';
			} else {
				$output .= '<a href="' . esc_url( $url ) . '"' . $aria . '>' . esc_html( $title ) . '</a>';
			}
			return;
		}

		$output .= '<a href="' . esc_url( $url ) . '"' . $aria . '>' . esc_html( $title ) . '</a>';
	}

	/**
	 * @param string   $output Used to append additional content.
	 * @param WP_Post  $item   Menu item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$depth        = (int) $depth;

		if ( ( 0 === $depth || 1 === $depth ) && $has_children ) {
			$output .= '</details>';
		}
	}
}

<?php
/**
 * Desktop primary navigation walker.
 *
 * Supports up to 3 levels:
 * - Top item with children → dropdown button
 * - Child with children → flyout
 * - Leaf links
 *
 * @package Invisio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Invisio_Primary_Walker extends Walker_Nav_Menu {

	/**
	 * Starts the list before the elements are added.
	 *
	 * @param string   $output Used to append additional content.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   Menu args.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 === (int) $depth ) {
			$output .= '<ul class="nav-dropdown" role="menu">';
		} else {
			$output .= '<ul class="nav-flyout" role="menu">';
		}
	}

	/**
	 * Ends the list after the elements are added.
	 *
	 * @param string   $output Used to append additional content.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   Menu args.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	/**
	 * Starts the element output.
	 *
	 * @param string   $output Used to append additional content.
	 * @param WP_Post  $item   Menu item data object.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   Menu args.
	 * @param int      $id     Current item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$is_current   = in_array( 'current-menu-item', $classes, true ) || in_array( 'current-menu-ancestor', $classes, true ) || in_array( 'current-menu-parent', $classes, true );
		$title        = apply_filters( 'the_title', $item->title, $item->ID );
		$url          = ! empty( $item->url ) ? $item->url : '#';
		$depth        = (int) $depth;

		if ( 0 === $depth ) {
			if ( $has_children ) {
				$active = $is_current ? ' is-active' : '';
				$output .= '<div class="nav-item nav-item--has-dropdown">';
				$output .= '<button type="button" class="nav-link nav-trigger' . esc_attr( $active ) . '" aria-expanded="false" aria-haspopup="true">';
				$output .= esc_html( $title );
				$output .= '<span class="nav-chevron material-symbols-rounded" aria-hidden="true">expand_more</span>';
				$output .= '</button>';
			} else {
				$active = $is_current ? ' is-active' : '';
				$output .= '<div class="nav-item">';
				$output .= '<a href="' . esc_url( $url ) . '" class="nav-link' . esc_attr( $active ) . '"';
				$output .= $is_current ? ' aria-current="page"' : '';
				$output .= '>' . esc_html( $title ) . '</a>';
			}
			return;
		}

		if ( 1 === $depth ) {
			if ( $has_children ) {
				$output .= '<li class="nav-dropdown-row nav-dropdown-row--flyout">';
				$output .= '<button type="button" class="nav-dropdown-link nav-flyout-trigger" aria-expanded="false">';
				$output .= esc_html( $title );
				$output .= '<span class="material-symbols-rounded nav-chevron-right" aria-hidden="true">chevron_right</span>';
				$output .= '</button>';
			} else {
				$output .= '<li>';
				$output .= '<a href="' . esc_url( $url ) . '" class="nav-dropdown-link" role="menuitem"';
				$output .= $is_current ? ' aria-current="page"' : '';
				$output .= '>' . esc_html( $title ) . '</a>';
			}
			return;
		}

		$output .= '<li>';
		$output .= '<a href="' . esc_url( $url ) . '" role="menuitem"';
		$output .= $is_current ? ' aria-current="page"' : '';
		$output .= '>' . esc_html( $title ) . '</a>';
	}

	/**
	 * Ends the element output.
	 *
	 * @param string   $output Used to append additional content.
	 * @param WP_Post  $item   Page data object.
	 * @param int      $depth  Depth of page.
	 * @param stdClass $args   Menu args.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$depth        = (int) $depth;

		if ( 0 === $depth ) {
			$output .= '</div>';
			return;
		}

		if ( 1 === $depth && $has_children ) {
			$output .= '</li>';
			return;
		}

		$output .= '</li>';
	}
}

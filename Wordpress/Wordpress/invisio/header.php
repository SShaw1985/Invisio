<?php
/**
 * Header template.
 *
 * @package Invisio
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="<?php echo esc_url( invisio_img( 'fav.png' ) ); ?>">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
  <header class="top-app-bar">
    <div class="wrap inner">
      <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> home">
        <?php if ( has_custom_logo() ) : ?>
          <?php
          $logo_id = get_theme_mod( 'custom_logo' );
          echo wp_get_attachment_image( $logo_id, 'full', false, array( 'alt' => get_bloginfo( 'name' ), 'width' => 160, 'height' => 40 ) );
          ?>
        <?php else : ?>
          <img src="<?php echo esc_url( invisio_img( 'logo.png' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="160" height="40">
        <?php endif; ?>
      </a>
      <div class="header-actions">
        <nav class="nav-primary" aria-label="<?php esc_attr_e( 'Primary', 'invisio' ); ?>">
          <?php
          if ( has_nav_menu( 'primary' ) ) {
          	wp_nav_menu(
          		array(
          			'theme_location' => 'primary',
          			'container'      => false,
          			'items_wrap'     => '%3$s',
          			'fallback_cb'    => false,
          			'walker'         => new Invisio_Primary_Walker(),
          			'depth'          => 3,
          		)
          	);
          } else {
          	get_template_part( 'template-parts/navigation', 'fallback-primary' );
          }
          ?>
        </nav>
        <a href="<?php echo esc_url( invisio_contact_url() ); ?>" class="btn btn-filled"><?php esc_html_e( "Let's talk", 'invisio' ); ?></a>
        <button type="button" class="icon-btn" id="menu-open" aria-label="<?php esc_attr_e( 'Open menu', 'invisio' ); ?>">
          <span class="material-symbols-rounded">menu</span>
        </button>
      </div>
    </div>
  </header>

  <div class="scrim" id="scrim" aria-hidden="true"></div>
  <nav class="nav-drawer" id="nav-drawer" aria-label="<?php esc_attr_e( 'Mobile navigation', 'invisio' ); ?>">
    <?php
    if ( has_nav_menu( 'primary' ) ) {
    	wp_nav_menu(
    		array(
    			'theme_location' => 'primary',
    			'container'      => false,
    			'items_wrap'     => '%3$s',
    			'fallback_cb'    => false,
    			'walker'         => new Invisio_Drawer_Walker(),
    			'depth'          => 3,
    		)
    	);
    } else {
    	get_template_part( 'template-parts/navigation', 'fallback-drawer' );
    }
    ?>
    <a href="<?php echo esc_url( invisio_contact_url() ); ?>"><?php esc_html_e( "Let's talk", 'invisio' ); ?></a>
  </nav>

  <main>

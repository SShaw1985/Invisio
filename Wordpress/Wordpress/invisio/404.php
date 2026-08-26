<?php
/**
 * 404 template.
 *
 * @package Invisio
 */

get_header();
?>
    <section class="hero">
      <div class="wrap">
        <h1 class="display"><?php esc_html_e( 'Page not found', 'invisio' ); ?></h1>
        <p class="hero-lead"><?php esc_html_e( 'The page you are looking for may have moved or no longer exists.', 'invisio' ); ?></p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-filled"><?php esc_html_e( 'Back to home', 'invisio' ); ?></a>
      </div>
    </section>
<?php
get_footer();

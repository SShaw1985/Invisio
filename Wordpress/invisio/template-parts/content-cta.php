<?php
/**
 * Shared CTA band.
 *
 * @package Invisio
 */

$overline = isset( $args['overline'] ) ? $args['overline'] : '';
$title    = isset( $args['title'] ) ? $args['title'] : invisio_mod( 'page_cta_title', __( "What's the next step?", 'invisio' ) );
$body     = isset( $args['body'] ) ? $args['body'] : invisio_mod( 'page_cta_text', __( 'Reach out to a member of our team to schedule your discovery call.', 'invisio' ) );
$button   = isset( $args['button'] ) ? $args['button'] : invisio_mod( 'page_cta_button', __( 'Get in touch today', 'invisio' ) );
$url      = isset( $args['url'] ) ? $args['url'] : invisio_contact_url();
?>
<section class="cta-section">
  <div class="cta-section-bg" aria-hidden="true"></div>
  <div class="wrap">
    <?php if ( $overline ) : ?>
      <span class="overline"><?php echo esc_html( $overline ); ?></span>
    <?php endif; ?>
    <h2 class="headline-large"><?php echo esc_html( $title ); ?></h2>
    <p class="body-large"><?php echo esc_html( $body ); ?></p>
    <a href="<?php echo esc_url( $url ); ?>" class="btn btn-filled"><?php echo esc_html( $button ); ?></a>
  </div>
</section>

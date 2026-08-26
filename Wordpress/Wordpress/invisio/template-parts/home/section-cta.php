<?php
/**
 * Homepage: Contact CTA.
 *
 * @package Invisio
 */
?>
    <section class="cta-section" id="contact">
      <div class="cta-section-bg" aria-hidden="true"></div>
      <div class="wrap">
        <span class="overline"><?php echo esc_html( invisio_mod( 'cta_overline', 'Have a programme in mind?' ) ); ?></span>
        <h2 class="headline-large"><?php echo esc_html( invisio_mod( 'cta_title', "Let's talk" ) ); ?></h2>
        <p class="body-large">
          <?php echo esc_html( invisio_mod( 'cta_text', "Book a discovery call. We'll map your goals and recommend a practical path — even if that's not us." ) ); ?>
        </p>
        <a href="mailto:<?php echo esc_attr( invisio_email() ); ?>" class="btn btn-filled">
          <span class="material-symbols-rounded">mail</span>
          <?php echo esc_html( invisio_mod( 'cta_button', 'Contact us' ) ); ?>
        </a>
      </div>
    </section>

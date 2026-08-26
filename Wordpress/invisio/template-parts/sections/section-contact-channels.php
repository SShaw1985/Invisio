<?php
/**
 * Contact: call / chat / form cards.
 *
 * @package Invisio
 */

$form_html = invisio_get_contact_form_html();
?>
    <section id="contact-channels">
      <div class="wrap contact-grid">
        <article class="card contact-card">
          <div class="card-content">
            <h2 class="title-large"><?php esc_html_e( 'Call us now!', 'invisio' ); ?></h2>
            <ul class="tel-list">
              <li><a href="tel:+35345900810">+353 45 900810</a></li>
              <li><a href="tel:+35345900812">+353 45 900812</a></li>
            </ul>
          </div>
        </article>

        <article class="card contact-card" id="chat">
          <div class="card-content">
            <h2 class="title-large"><?php esc_html_e( 'Chat with us', 'invisio' ); ?></h2>
            <p class="body-medium">
              <?php esc_html_e( 'Just drop us a message in the Live Chat. This can be found under the Help button, in the bottom-right corner of every page.', 'invisio' ); ?>
            </p>
            <p class="body-medium">
              <?php esc_html_e( "We'll reply right away if a member of our team is available. Otherwise we'll respond shortly after we get your message.", 'invisio' ); ?>
            </p>
          </div>
        </article>

        <article class="card contact-card" id="contact-form">
          <div class="card-content">
            <h2 class="title-large"><?php esc_html_e( 'Schedule a call', 'invisio' ); ?></h2>
            <p class="body-medium"><?php esc_html_e( 'Get in touch with a member of our team by filling in the contact form below.', 'invisio' ); ?></p>
            <?php echo $form_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </div>
        </article>
      </div>
    </section>

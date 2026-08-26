<?php
/**
 * Contact: call / chat / form cards.
 *
 * @package Invisio
 */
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
            <?php
            // Prefer a CF7 / WPForms shortcode placed via a separate page section / block.
            // Starter form when this section is used alone:
            ?>
            <form class="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
              <input type="hidden" name="action" value="invisio_contact">
              <?php wp_nonce_field( 'invisio_contact', 'invisio_contact_nonce' ); ?>
              <div class="form-row">
                <div class="field">
                  <label for="first-name"><?php esc_html_e( 'First name', 'invisio' ); ?></label>
                  <input type="text" id="first-name" name="first_name" autocomplete="given-name" required>
                </div>
                <div class="field">
                  <label for="last-name"><?php esc_html_e( 'Last name', 'invisio' ); ?></label>
                  <input type="text" id="last-name" name="last_name" autocomplete="family-name" required>
                </div>
              </div>
              <div class="field">
                <label for="work-email"><?php esc_html_e( 'Work email', 'invisio' ); ?></label>
                <input type="email" id="work-email" name="work_email" autocomplete="email" required>
              </div>
              <div class="field">
                <label for="company-name"><?php esc_html_e( 'Company name', 'invisio' ); ?></label>
                <input type="text" id="company-name" name="company_name" autocomplete="organization">
              </div>
              <div class="field">
                <label for="help-message"><?php esc_html_e( 'How can we help?', 'invisio' ); ?></label>
                <textarea id="help-message" name="help_message" required></textarea>
              </div>
              <div class="field">
                <label for="hear-about"><?php esc_html_e( 'How did you hear about us?', 'invisio' ); ?></label>
                <textarea id="hear-about" name="hear_about"></textarea>
              </div>
              <button type="submit" class="btn btn-filled">
                <?php esc_html_e( 'Submit', 'invisio' ); ?>
                <span class="material-symbols-rounded" style="font-size: 20px;">arrow_forward</span>
              </button>
              <p class="body-medium" style="margin-top: 12px;"><?php esc_html_e( 'Tip: replace this form by adding a Contact Form 7 / WPForms shortcode in the page editor (and remove this section).', 'invisio' ); ?></p>
            </form>
          </div>
        </article>
      </div>
    </section>

<?php
/**
 * Homepage: Testimonials.
 *
 * @package Invisio
 */
?>
    <section class="surface-low" id="testimonials">
      <div class="wrap">
        <div class="section-header center">
          <span class="overline"><?php echo esc_html( invisio_mod( 'testimonials_overline', 'Testimonials' ) ); ?></span>
          <h2 class="headline-large" style="color: var(--md-on-surface);"><?php echo esc_html( invisio_mod( 'testimonials_title', 'Kind words from clients' ) ); ?></h2>
        </div>
        <div class="proof-layout">
          <article class="card t-card">
            <div class="card-content">
              <div style="color: var(--md-primary); letter-spacing: 2px; font-size: 0.85rem;">★★★★★</div>
              <p class="body-large" style="margin: 16px 0;"><?php echo esc_html( invisio_mod( 'testimonial_1_quote', 'They took time to understand our culture first. Meetings got shorter and decisions clearer.' ) ); ?></p>
              <div class="person">
                <img src="<?php echo esc_url( invisio_mod_image( 'testimonial_1_avatar', 'https://i.pravatar.cc/80?img=32' ) ); ?>" alt="" width="40" height="40">
                <div>
                  <p class="title-medium" style="margin: 0; color: var(--md-primary);"><?php echo esc_html( invisio_mod( 'testimonial_1_name', 'Programme lead' ) ); ?></p>
                  <p class="body-medium" style="margin: 0;"><?php echo esc_html( invisio_mod( 'testimonial_1_meta', 'Public sector' ) ); ?></p>
                </div>
              </div>
            </div>
          </article>
          <div class="stat-card">
            <div class="stat-num"><?php echo esc_html( invisio_mod( 'stat_number', '15+' ) ); ?></div>
            <p class="title-medium"><?php echo esc_html( invisio_mod( 'stat_title', 'Client organisations' ) ); ?></p>
            <p class="body-medium" style="margin-top: 8px;"><?php echo esc_html( invisio_mod( 'stat_text', 'Trusted across Ireland' ) ); ?></p>
          </div>
          <article class="card t-card">
            <div class="card-content">
              <img src="<?php echo esc_url( invisio_mod_image( 'testimonial_2_logo', invisio_img( 'Clients/bc toyota.png' ) ) ); ?>" alt="Toyota" style="height: 24px; margin-bottom: 12px; object-fit: contain;">
              <div style="color: var(--md-primary); letter-spacing: 2px; font-size: 0.85rem;">★★★★★</div>
              <p class="body-large" style="margin: 16px 0;"><?php echo esc_html( invisio_mod( 'testimonial_2_quote', 'Invisio facilitated our leadership programme with clarity and energy. Tools participants still use today.' ) ); ?></p>
              <div class="person">
                <img src="<?php echo esc_url( invisio_mod_image( 'testimonial_2_avatar', 'https://i.pravatar.cc/80?img=12' ) ); ?>" alt="" width="40" height="40">
                <div>
                  <p class="title-medium" style="margin: 0; color: var(--md-primary);"><?php echo esc_html( invisio_mod( 'testimonial_2_name', 'L&D lead' ) ); ?></p>
                  <p class="body-medium" style="margin: 0;"><?php echo esc_html( invisio_mod( 'testimonial_2_meta', 'Toyota Ireland' ) ); ?></p>
                </div>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

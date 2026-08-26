<?php
/**
 * Homepage: How it works / process.
 *
 * @package Invisio
 */
?>
    <section id="process">
      <div class="wrap process-row">
        <img class="process-photo" src="<?php echo esc_url( invisio_mod_image( 'process_image', 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=900&q=80' ) ); ?>" alt="<?php esc_attr_e( 'Workshop', 'invisio' ); ?>" width="900" height="675" loading="lazy">
        <div>
          <span class="overline"><?php echo esc_html( invisio_mod( 'process_overline', 'How it works' ) ); ?></span>
          <h2 class="headline-large" style="color: var(--md-on-surface); font-size: 1.75rem;"><?php echo esc_html( invisio_mod( 'process_title', 'Working with Invisio' ) ); ?></h2>
          <div class="steps-m3">
            <div class="step-item">
              <div class="step-num">1</div>
              <div><p class="title-medium" style="margin: 0 0 4px;"><?php echo esc_html( invisio_mod( 'process_1_title', 'Listen' ) ); ?></p><p class="body-medium" style="margin: 0;"><?php echo esc_html( invisio_mod( 'process_1_text', 'Your goals, culture, and constraints.' ) ); ?></p></div>
            </div>
            <div class="step-item">
              <div class="step-num">2</div>
              <div><p class="title-medium" style="margin: 0 0 4px;"><?php echo esc_html( invisio_mod( 'process_2_title', 'Design' ) ); ?></p><p class="body-medium" style="margin: 0;"><?php echo esc_html( invisio_mod( 'process_2_text', 'The right blend of training, coaching, or facilitation.' ) ); ?></p></div>
            </div>
            <div class="step-item">
              <div class="step-num">3</div>
              <div><p class="title-medium" style="margin: 0 0 4px;"><?php echo esc_html( invisio_mod( 'process_3_title', 'Deliver' ) ); ?></p><p class="body-medium" style="margin: 0;"><?php echo esc_html( invisio_mod( 'process_3_text', 'Engaging sessions — your choice of format.' ) ); ?></p></div>
            </div>
            <div class="step-item">
              <div class="step-num">4</div>
              <div><p class="title-medium" style="margin: 0 0 4px;"><?php echo esc_html( invisio_mod( 'process_4_title', 'Embed' ) ); ?></p><p class="body-medium" style="margin: 0;"><?php echo esc_html( invisio_mod( 'process_4_text', 'Follow-through so habits stick.' ) ); ?></p></div>
            </div>
          </div>
        </div>
      </div>
    </section>

<?php
/**
 * Homepage: About / Why Invisio.
 *
 * @package Invisio
 */

$chips = array_filter( array_map( 'trim', explode( ',', invisio_mod( 'about_chips', 'Leadership, Coaching, Facilitation, Team development' ) ) ) );
?>
    <section class="surface-inverse" id="about">
      <div class="wrap about-grid">
        <div>
          <span class="overline" style="color: var(--md-primary);"><?php echo esc_html( invisio_mod( 'about_overline', 'Why Invisio' ) ); ?></span>
          <h2 class="headline-large"><?php echo esc_html( invisio_mod( 'about_title', 'Empowering your people' ) ); ?></h2>
          <p class="body-large">
            <?php echo esc_html( invisio_mod( 'about_lead', 'At Invisio, we help people and organisations grow, develop and achieve meaningful results. We believe the best solutions often already exist within your teams.' ) ); ?>
          </p>
          <p class="body-medium" style="color: rgba(255,255,255,0.75);">
            <?php echo esc_html( invisio_mod( 'about_text', 'Whether facilitating a workshop, delivering training, or providing coaching — in person, virtually, or hybrid.' ) ); ?>
          </p>
          <div class="service-chips">
            <?php foreach ( $chips as $chip ) : ?>
              <span class="chip" style="background: rgba(255,255,255,0.12); color: #fff; border: 1px solid rgba(255,255,255,0.2);"><?php echo esc_html( $chip ); ?></span>
            <?php endforeach; ?>
          </div>
        </div>
        <img
          class="about-photo"
          src="<?php echo esc_url( invisio_mod_image( 'about_image', 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=900&q=80' ) ); ?>"
          alt="<?php esc_attr_e( 'Invisio facilitation workshop', 'invisio' ); ?>"
          width="900"
          height="675"
          loading="lazy"
        >
      </div>
    </section>

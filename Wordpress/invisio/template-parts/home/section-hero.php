<?php
/**
 * Homepage: Hero.
 *
 * @package Invisio
 */
?>
    <section class="hero">
      <div class="wrap">
        <h1 class="display"><?php echo esc_html( invisio_mod( 'hero_title', 'Unleash the potential of your people' ) ); ?></h1>
        <p class="hero-lead">
          <?php echo esc_html( invisio_mod( 'hero_lead', 'We help organisations develop confident leaders, stronger teams, and better ways of working through training, coaching and expert facilitation.' ) ); ?>
        </p>
        <a href="<?php echo esc_url( invisio_mod( 'hero_cta_url', '#contact' ) ); ?>" class="btn btn-filled"><?php echo esc_html( invisio_mod( 'hero_cta', 'Talk to us' ) ); ?></a>
        <p class="hero-lead" style="margin-top: 20px; font-size: 0.95rem;">
          <?php echo esc_html( invisio_mod( 'hero_meta', 'Dublin-based · In person, virtual, or hybrid' ) ); ?>
        </p>
      </div>
      <div class="hero-strip" aria-hidden="true">
        <img src="<?php echo esc_url( invisio_mod_image( 'hero_img_1', invisio_img( 'tony.png' ) ) ); ?>" alt="" width="160" height="160">
        <img src="<?php echo esc_url( invisio_mod_image( 'hero_img_2', 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=400&q=80' ) ); ?>" alt="" width="160" height="160">
        <img class="feature" src="<?php echo esc_url( invisio_mod_image( 'hero_img_3', 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?w=500&q=80' ) ); ?>" alt="" width="200" height="240">
        <img src="<?php echo esc_url( invisio_mod_image( 'hero_img_4', invisio_img( 'Louise.jpg' ) ) ); ?>" alt="" width="160" height="160">
        <img src="<?php echo esc_url( invisio_mod_image( 'hero_img_5', invisio_img( 'Hannah.jpeg' ) ) ); ?>" alt="" width="160" height="160">
      </div>
    </section>

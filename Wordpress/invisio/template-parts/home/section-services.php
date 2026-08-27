<?php
/**
 * Homepage: Services impact panels.
 *
 * @package Invisio
 */
?>
    <section class="services-impact" id="services">
      <div class="wrap">
        <div class="section-header center">
          <span class="overline"><?php echo esc_html( invisio_mod( 'services_overline', 'What we do' ) ); ?></span>
          <h2 class="headline-large" style="color: var(--md-on-surface);"><?php echo esc_html( invisio_mod( 'services_title', 'What would make the biggest difference right now?' ) ); ?></h2>
          <p class="body-large"><?php echo esc_html( invisio_mod( 'services_lead', 'Four ways we help organisations move from conversation to lasting change.' ) ); ?></p>
        </div>
        <div class="services-impact-grid">
          <a href="<?php echo esc_url( invisio_mod_link( 'service_1_url', 'programmes' ) ); ?>" class="service-panel">
            <img src="<?php echo esc_url( invisio_mod_image( 'service_1_image', 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=900&q=80' ) ); ?>" alt="" loading="lazy" width="900" height="1100">
            <div class="service-panel-shade" aria-hidden="true"></div>
            <div class="service-panel-content">
              <span class="service-panel-num">01</span>
              <h3 class="title-large"><?php echo esc_html( invisio_mod( 'service_1_title', 'Training and development' ) ); ?></h3>
              <p class="body-medium"><?php echo esc_html( invisio_mod( 'service_1_text', 'Build confident leaders and practical skills your people use every day.' ) ); ?></p>
              <span class="service-panel-cta"><?php echo esc_html( invisio_mod( 'service_1_cta', 'Explore programmes' ) ); ?> <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span></span>
            </div>
          </a>
          <a href="<?php echo esc_url( invisio_mod_link( 'service_2_url', 'facilitation' ) ); ?>" class="service-panel">
            <img src="<?php echo esc_url( invisio_mod_image( 'service_2_image', 'https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?w=900&q=80' ) ); ?>" alt="" loading="lazy" width="900" height="1100">
            <div class="service-panel-shade" aria-hidden="true"></div>
            <div class="service-panel-content">
              <span class="service-panel-num">02</span>
              <h3 class="title-large"><?php echo esc_html( invisio_mod( 'service_2_title', 'Facilitation' ) ); ?></h3>
              <p class="body-medium"><?php echo esc_html( invisio_mod( 'service_2_text', 'Workshops, strategy sessions and away-days that reach clear outcomes.' ) ); ?></p>
              <span class="service-panel-cta"><?php echo esc_html( invisio_mod( 'service_2_cta', 'Explore facilitation' ) ); ?> <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span></span>
            </div>
          </a>
          <a href="<?php echo esc_url( invisio_mod_link( 'service_3_url', 'coaching' ) ); ?>" class="service-panel">
            <img src="<?php echo esc_url( invisio_mod_image( 'service_3_image', 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=900&q=80' ) ); ?>" alt="" loading="lazy" width="900" height="1100">
            <div class="service-panel-shade" aria-hidden="true"></div>
            <div class="service-panel-content">
              <span class="service-panel-num">03</span>
              <h3 class="title-large"><?php echo esc_html( invisio_mod( 'service_3_title', 'Coaching' ) ); ?></h3>
              <p class="body-medium"><?php echo esc_html( invisio_mod( 'service_3_text', 'Executive and team coaching that builds capability through complex challenges.' ) ); ?></p>
              <span class="service-panel-cta"><?php echo esc_html( invisio_mod( 'service_3_cta', 'Explore coaching' ) ); ?> <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span></span>
            </div>
          </a>
          <a href="<?php echo esc_url( invisio_mod_link( 'service_4_url', 'insights' ) ); ?>" class="service-panel">
            <img src="<?php echo esc_url( invisio_mod_image( 'service_4_image', 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=900&q=80' ) ); ?>" alt="" loading="lazy" width="900" height="1100">
            <div class="service-panel-shade" aria-hidden="true"></div>
            <div class="service-panel-content">
              <span class="service-panel-num">04</span>
              <h3 class="title-large"><?php echo esc_html( invisio_mod( 'service_4_title', 'Insights' ) ); ?></h3>
              <p class="body-medium"><?php echo esc_html( invisio_mod( 'service_4_text', 'Surveys, mystery customer programmes and assessments that turn feedback into action.' ) ); ?></p>
              <span class="service-panel-cta"><?php echo esc_html( invisio_mod( 'service_4_cta', 'Explore insights' ) ); ?> <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span></span>
            </div>
          </a>
        </div>
      </div>
    </section>

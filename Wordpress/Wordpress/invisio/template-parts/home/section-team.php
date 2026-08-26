<?php
/**
 * Homepage: Team intro + cards.
 *
 * @package Invisio
 */
?>
    <section class="surface-dim" id="team">
      <div class="wrap">
        <div class="team-intro">
          <div>
            <span class="overline"><?php echo esc_html( invisio_mod( 'team_overline', 'Who we are' ) ); ?></span>
            <h2 class="headline-large" style="color: var(--md-on-surface); font-size: 2rem;"><?php echo esc_html( invisio_mod( 'team_title', 'Meet your team' ) ); ?></h2>
            <p class="body-large"><?php echo esc_html( invisio_mod( 'team_lead', 'Boutique by design — you work with the same senior facilitators from your first discovery call through to delivery.' ) ); ?></p>
            <p class="body-medium" style="max-width: 48ch; margin-top: 16px;">
              <?php echo esc_html( invisio_mod( 'team_text_1', 'Invisio is deliberately small: no hand-offs to junior associates, no revolving subcontractor bench. The people you meet at the start are the people who design your programme, facilitate your sessions, and follow up afterwards.' ) ); ?>
            </p>
            <p class="body-medium" style="max-width: 48ch; margin-top: 12px;">
              <?php echo esc_html( invisio_mod( 'team_text_2', "That continuity matters when you're building leadership capability, strengthening teams, or navigating conversations that need care, clarity, and practical tools — not a different facilitator every time." ) ); ?>
            </p>
            <a href="<?php echo esc_url( invisio_page_url( 'team' ) ); ?>" class="btn btn-outlined" style="margin-top: 24px;"><?php echo esc_html( invisio_mod( 'team_cta', 'View full team' ) ); ?></a>
          </div>
          <div class="team-bento">
            <div class="bento-cell tall">
              <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&q=80" alt="">
              <div class="bento-label"><?php echo esc_html( invisio_mod( 'bento_1', 'Leadership that sticks' ) ); ?></div>
            </div>
            <div class="bento-cell">
              <img src="https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?w=600&q=80" alt="">
              <div class="bento-label"><?php echo esc_html( invisio_mod( 'bento_2', 'Expert facilitation' ) ); ?></div>
            </div>
            <div class="bento-cell">
              <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=600&q=80" alt="">
              <div class="bento-label"><?php echo esc_html( invisio_mod( 'bento_3', 'Practical coaching' ) ); ?></div>
            </div>
            <div class="bento-cell wide">
              <img src="https://images.unsplash.com/photo-1515187029135-18ee286d815b?w=800&q=80" alt="">
              <div class="bento-label"><?php echo esc_html( invisio_mod( 'bento_4', 'Hands-on sessions people enjoy' ) ); ?></div>
            </div>
          </div>
        </div>

        <div class="team-grid" id="team-grid">
          <article class="card team-card">
            <div class="card-content">
              <img src="<?php echo esc_url( invisio_img( 'tony.png' ) ); ?>" alt="<?php echo esc_attr( invisio_mod( 'team_1_name', 'Tony Shore' ) ); ?>" width="88" height="88" loading="lazy">
              <h3 class="title-medium"><?php echo esc_html( invisio_mod( 'team_1_name', 'Tony Shore' ) ); ?></h3>
              <p class="body-medium"><?php echo esc_html( invisio_mod( 'team_1_role', 'Director · Facilitation & leadership' ) ); ?></p>
            </div>
          </article>
          <article class="card team-card">
            <div class="card-content">
              <img src="<?php echo esc_url( invisio_img( 'Louise.jpg' ) ); ?>" alt="<?php echo esc_attr( invisio_mod( 'team_2_name', 'Louise Macnamara' ) ); ?>" width="88" height="88" loading="lazy">
              <h3 class="title-medium"><?php echo esc_html( invisio_mod( 'team_2_name', 'Louise Macnamara' ) ); ?></h3>
              <p class="body-medium"><?php echo esc_html( invisio_mod( 'team_2_role', 'Director · Management programmes' ) ); ?></p>
            </div>
          </article>
          <article class="card team-card">
            <div class="card-content">
              <img src="<?php echo esc_url( invisio_img( 'Hannah.jpeg' ) ); ?>" alt="<?php echo esc_attr( invisio_mod( 'team_3_name', 'Hannah Shaw' ) ); ?>" width="88" height="88" loading="lazy">
              <h3 class="title-medium"><?php echo esc_html( invisio_mod( 'team_3_name', 'Hannah Shaw' ) ); ?></h3>
              <p class="body-medium"><?php echo esc_html( invisio_mod( 'team_3_role', 'Operations Director' ) ); ?></p>
            </div>
          </article>
        </div>
        <div style="text-align: center; margin-top: 24px;">
          <a href="<?php echo esc_url( invisio_page_url( 'team' ) ); ?>" class="btn btn-filled-tonal"><?php echo esc_html( invisio_mod( 'team_cta_2', 'Meet the full team' ) ); ?></a>
        </div>
      </div>
    </section>

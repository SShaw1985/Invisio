<?php
/**
 * Page body: facilitation
 *
 * @package Invisio
 */

$chips = array_filter( array_map( 'trim', explode( ',', invisio_mod( 'fac_chips', 'ToP, World Café, Open Space, And more' ) ) ) );
$chip_count = count( $chips );
?>
<section class="surface-dim page-content">
      <div class="wrap">
        <div class="section-header center">
          <span class="overline"><?php echo esc_html( invisio_mod( 'fac_overline', 'Facilitation' ) ); ?></span>
          <p class="body-large"><?php echo esc_html( invisio_mod( 'fac_lead', 'Invisio facilitators help groups have productive conversations, reach agreement, and leave with agreed action plans. We hold the process; you own the content.' ) ); ?></p>
        </div>

        <article class="card philosophy-methodology-card">
          <div class="card-content philosophy-feature">
            <span class="material-symbols-rounded philosophy-feature-icon" aria-hidden="true">forum</span>
            <div>
              <h2 class="title-large" style="color: var(--md-primary); margin: 0 0 12px;"><?php echo esc_html( invisio_mod( 'fac_style_title', 'Our facilitation style' ) ); ?></h2>
              <p class="body-medium" style="margin: 0 0 12px;"><?php echo esc_html( invisio_mod( 'fac_style_p1', 'We keep a clear line of thought around the questions that matter. All opinions count; we protect ideas that might otherwise be lost and help groups explore them fully.' ) ); ?></p>
              <p class="body-medium" style="margin: 0 0 16px;"><?php echo esc_html( invisio_mod( 'fac_style_p2', 'We bring engagement, relationships, disruption, action, and impact to every event — matching the approach to your objectives.' ) ); ?></p>
              <div class="facilitation-methods" aria-label="<?php esc_attr_e( 'Methods we use', 'invisio' ); ?>">
                <?php foreach ( $chips as $i => $chip ) : ?>
                  <span class="chip<?php echo ( $i === $chip_count - 1 ) ? ' chip-assist' : ''; ?>"><?php echo esc_html( $chip ); ?></span>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </article>

        <div class="section-header center" style="margin-top: 48px;">
          <span class="overline"><?php echo esc_html( invisio_mod( 'fac_phases_overline', 'The framework' ) ); ?></span>
          <h2 class="headline-large" style="color: var(--md-on-surface);"><?php echo esc_html( invisio_mod( 'fac_phases_title', 'Every session includes' ) ); ?></h2>
          <p class="body-large"><?php echo esc_html( invisio_mod( 'fac_phases_lead', 'Whether two hours or two days, our facilitated events follow four essential phases.' ) ); ?></p>
        </div>
        <div class="goals-grid goals-grid--2x2">
          <article class="card goal-card">
            <div class="card-content">
              <div class="goal-icon"><span class="material-symbols-rounded">door_open</span></div>
              <div>
                <h3 class="title-medium"><?php echo esc_html( invisio_mod( 'fac_phase_1_title', 'Opening' ) ); ?></h3>
                <p class="body-medium"><?php echo esc_html( invisio_mod( 'fac_phase_1_text', 'Set focus, build psychological safety, and align the group on the task at hand.' ) ); ?></p>
              </div>
            </div>
          </article>
          <article class="card goal-card">
            <div class="card-content">
              <div class="goal-icon"><span class="material-symbols-rounded">call_split</span></div>
              <div>
                <h3 class="title-medium"><?php echo esc_html( invisio_mod( 'fac_phase_2_title', 'Divergence' ) ); ?></h3>
                <p class="body-medium"><?php echo esc_html( invisio_mod( 'fac_phase_2_text', 'Explore options, widen thinking, and surface ideas before decisions are made.' ) ); ?></p>
              </div>
            </div>
          </article>
          <article class="card goal-card">
            <div class="card-content">
              <div class="goal-icon"><span class="material-symbols-rounded">merge</span></div>
              <div>
                <h3 class="title-medium"><?php echo esc_html( invisio_mod( 'fac_phase_3_title', 'Convergence' ) ); ?></h3>
                <p class="body-medium"><?php echo esc_html( invisio_mod( 'fac_phase_3_text', 'Facilitate decisions, priorities, and commitments the group can stand behind.' ) ); ?></p>
              </div>
            </div>
          </article>
          <article class="card goal-card">
            <div class="card-content">
              <div class="goal-icon"><span class="material-symbols-rounded">task_alt</span></div>
              <div>
                <h3 class="title-medium"><?php echo esc_html( invisio_mod( 'fac_phase_4_title', 'Closing' ) ); ?></h3>
                <p class="body-medium"><?php echo esc_html( invisio_mod( 'fac_phase_4_text', 'Wrap up loose ends and inspire clear next steps and ownership to act.' ) ); ?></p>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

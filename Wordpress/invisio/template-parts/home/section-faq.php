<?php
/**
 * Homepage: FAQ.
 *
 * @package Invisio
 */
?>
    <section class="surface-low" id="faq">
      <div class="wrap" style="max-width: 720px;">
        <div class="section-header center">
          <span class="overline"><?php echo esc_html( invisio_mod( 'faq_overline', 'FAQ' ) ); ?></span>
          <h2 class="headline-large" style="color: var(--md-on-surface); font-size: 1.75rem;"><?php echo esc_html( invisio_mod( 'faq_title', 'Common questions' ) ); ?></h2>
        </div>
        <details class="expansion">
          <summary><?php echo esc_html( invisio_mod( 'faq_1_q', 'Do you only work with large organisations?' ) ); ?></summary>
          <div class="exp-body"><?php echo esc_html( invisio_mod( 'faq_1_a', 'No — we work with SMEs, enterprises, and public sector bodies. Programmes are scaled to your team size and goals.' ) ); ?></div>
        </details>
        <details class="expansion">
          <summary><?php echo esc_html( invisio_mod( 'faq_2_q', 'Can you deliver training virtually?' ) ); ?></summary>
          <div class="exp-body"><?php echo esc_html( invisio_mod( 'faq_2_a', 'Yes. We design engaging experiences for in-person, virtual, and hybrid environments.' ) ); ?></div>
        </details>
        <details class="expansion">
          <summary><?php echo esc_html( invisio_mod( 'faq_3_q', 'How do we get started?' ) ); ?></summary>
          <div class="exp-body"><?php echo esc_html( invisio_mod( 'faq_3_a', "Book a no-pressure discovery call. We'll listen to your context and suggest a sensible next step." ) ); ?></div>
        </details>
        <details class="expansion">
          <summary><?php echo esc_html( invisio_mod( 'faq_4_q', "What's the difference between training and facilitation?" ) ); ?></summary>
          <div class="exp-body"><?php echo esc_html( invisio_mod( 'faq_4_a', 'Training builds skills over time. Facilitation helps a group reach outcomes in a session — we often combine both.' ) ); ?></div>
        </details>
      </div>
    </section>

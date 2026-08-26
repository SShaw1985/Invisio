<?php
/**
 * Clients page: quote carousel.
 *
 * @package Invisio
 */
?>
    <section class="surface-dim page-content" id="clients-quotes">
      <div class="wrap">
        <div class="section-header center">
          <span class="overline"><?php esc_html_e( 'Testimonials', 'invisio' ); ?></span>
          <h2 class="headline-large" style="color: var(--md-on-surface);"><?php esc_html_e( 'Kind words from clients', 'invisio' ); ?></h2>
        </div>
        <div class="quote-carousel" id="quote-carousel" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Featured client quotes', 'invisio' ); ?>">
          <div class="quote-viewport">
            <div class="quote-track" id="quote-track">
              <article class="quote-slide" aria-hidden="false">
                <div class="quote-elevated">
                  <span class="material-symbols-rounded" style="color: var(--md-primary); font-size: 32px;">format_quote</span>
                  <blockquote><?php esc_html_e( 'Within a month, our line managers were handling difficult conversations with far more confidence. It felt supportive, not corporate.', 'invisio' ); ?></blockquote>
                  <p class="title-medium" style="color: var(--md-primary);"><?php esc_html_e( 'Head of HR', 'invisio' ); ?></p>
                  <p class="body-medium"><?php esc_html_e( 'Financial services · Dublin', 'invisio' ); ?></p>
                </div>
              </article>
              <article class="quote-slide" aria-hidden="true">
                <div class="quote-elevated">
                  <span class="material-symbols-rounded" style="color: var(--md-primary); font-size: 32px;">format_quote</span>
                  <blockquote><?php esc_html_e( 'They took time to understand our culture first. Meetings got shorter and decisions clearer.', 'invisio' ); ?></blockquote>
                  <p class="title-medium" style="color: var(--md-primary);"><?php esc_html_e( 'Programme lead', 'invisio' ); ?></p>
                  <p class="body-medium"><?php esc_html_e( 'Public sector · Ireland', 'invisio' ); ?></p>
                </div>
              </article>
              <article class="quote-slide" aria-hidden="true">
                <div class="quote-elevated">
                  <span class="material-symbols-rounded" style="color: var(--md-primary); font-size: 32px;">format_quote</span>
                  <blockquote><?php esc_html_e( 'Invisio facilitated our leadership programme with clarity and energy. Participants left with tools they still use today.', 'invisio' ); ?></blockquote>
                  <img class="quote-logo" src="<?php echo esc_url( invisio_img( 'Clients/bc toyota.png' ) ); ?>" alt="Toyota" width="100" height="28">
                  <p class="title-medium" style="color: var(--md-primary);"><?php esc_html_e( 'Learning & development lead', 'invisio' ); ?></p>
                  <p class="body-medium"><?php esc_html_e( 'Toyota Ireland', 'invisio' ); ?></p>
                </div>
              </article>
            </div>
          </div>
          <div class="quote-dots" role="tablist" aria-label="<?php esc_attr_e( 'Choose a quote', 'invisio' ); ?>">
            <button type="button" class="quote-dot is-active" role="tab" aria-selected="true" aria-label="<?php esc_attr_e( 'Quote 1 of 3', 'invisio' ); ?>" data-index="0"></button>
            <button type="button" class="quote-dot" role="tab" aria-selected="false" aria-label="<?php esc_attr_e( 'Quote 2 of 3', 'invisio' ); ?>" data-index="1"></button>
            <button type="button" class="quote-dot" role="tab" aria-selected="false" aria-label="<?php esc_attr_e( 'Quote 3 of 3', 'invisio' ); ?>" data-index="2"></button>
          </div>
        </div>
      </div>
    </section>

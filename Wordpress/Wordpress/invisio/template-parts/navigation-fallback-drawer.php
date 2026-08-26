<?php
/**
 * Fallback mobile drawer when no menu is assigned.
 *
 * @package Invisio
 */
?>
    <details class="nav-drawer-group">
      <summary>What we do</summary>
      <details class="nav-drawer-nested">
        <summary>Learning &amp; Development</summary>
        <div class="nav-drawer-sub">
          <a href="<?php echo esc_url( invisio_page_url( 'programmes' ) ); ?>"<?php echo invisio_aria_current( 'programmes' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Programmes</a>
          <a href="<?php echo esc_url( invisio_page_url( 'online-programmes' ) ); ?>"<?php echo invisio_aria_current( 'online-programmes' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Online and Hybrid Programmes</a>
          <a href="<?php echo esc_url( invisio_page_url( 'bootcamps' ) ); ?>"<?php echo invisio_aria_current( 'bootcamps' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Bootcamps</a>
          <a href="<?php echo esc_url( invisio_page_url( 'learning-philosophy' ) ); ?>"<?php echo invisio_aria_current( 'learning-philosophy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Learning Philosophy and Methodology</a>
        </div>
      </details>
      <a href="<?php echo esc_url( invisio_page_url( 'facilitation' ) ); ?>"<?php echo invisio_aria_current( 'facilitation' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Facilitation</a>
      <a href="<?php echo esc_url( invisio_page_url( 'coaching' ) ); ?>"<?php echo invisio_aria_current( 'coaching' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Coaching</a>
      <a href="<?php echo esc_url( invisio_page_url( 'insights' ) ); ?>"<?php echo invisio_aria_current( 'insights' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>What is Insights?</a>
    </details>
    <details class="nav-drawer-group<?php echo invisio_is_page( array( 'our-history', 'our-approach', 'team', 'our-clients' ) ) ? ' open' : ''; ?>">
      <summary>Who we are</summary>
      <a href="<?php echo esc_url( invisio_page_url( 'our-history' ) ); ?>"<?php echo invisio_aria_current( 'our-history' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Our History</a>
      <a href="<?php echo esc_url( invisio_page_url( 'our-approach' ) ); ?>"<?php echo invisio_aria_current( 'our-approach' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Our Approach</a>
      <a href="<?php echo esc_url( invisio_page_url( 'team' ) ); ?>"<?php echo invisio_aria_current( 'team' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Our Team</a>
      <a href="<?php echo esc_url( invisio_page_url( 'our-clients' ) ); ?>"<?php echo invisio_aria_current( 'our-clients' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Our Clients</a>
    </details>
    <a href="<?php echo esc_url( invisio_page_url( 'resources' ) ); ?>" class="nav-drawer-top<?php echo esc_attr( invisio_active_class( 'resources' ) ); ?>">Resources</a>
    <a href="<?php echo esc_url( invisio_page_url( 'contact' ) ); ?>" class="nav-drawer-top<?php echo esc_attr( invisio_active_class( 'contact' ) ); ?>">Contact</a>

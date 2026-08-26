<?php
/**
 * Fallback primary nav when no menu is assigned.
 *
 * @package Invisio
 */
?>
          <div class="nav-item nav-item--has-dropdown">
            <button type="button" class="nav-link nav-trigger<?php echo esc_attr( invisio_active_class( array( 'programmes', 'online-programmes', 'bootcamps', 'learning-philosophy', 'facilitation', 'coaching', 'insights' ) ) ); ?>" aria-expanded="false" aria-haspopup="true">What we do<span class="nav-chevron material-symbols-rounded" aria-hidden="true">expand_more</span></button>
            <ul class="nav-dropdown" role="menu">
              <li class="nav-dropdown-row nav-dropdown-row--flyout">
                <button type="button" class="nav-dropdown-link nav-flyout-trigger" aria-expanded="false">Learning &amp; Development<span class="material-symbols-rounded nav-chevron-right" aria-hidden="true">chevron_right</span></button>
                <ul class="nav-flyout" role="menu">
                  <li><a href="<?php echo esc_url( invisio_page_url( 'programmes' ) ); ?>" role="menuitem"<?php echo invisio_aria_current( 'programmes' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Programmes</a></li>
                  <li><a href="<?php echo esc_url( invisio_page_url( 'online-programmes' ) ); ?>" role="menuitem"<?php echo invisio_aria_current( 'online-programmes' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Online and Hybrid Programmes</a></li>
                  <li><a href="<?php echo esc_url( invisio_page_url( 'bootcamps' ) ); ?>" role="menuitem"<?php echo invisio_aria_current( 'bootcamps' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Bootcamps</a></li>
                  <li><a href="<?php echo esc_url( invisio_page_url( 'learning-philosophy' ) ); ?>" role="menuitem"<?php echo invisio_aria_current( 'learning-philosophy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Learning Philosophy and Methodology</a></li>
                </ul>
              </li>
              <li><a href="<?php echo esc_url( invisio_page_url( 'facilitation' ) ); ?>" class="nav-dropdown-link" role="menuitem"<?php echo invisio_aria_current( 'facilitation' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Facilitation</a></li>
              <li><a href="<?php echo esc_url( invisio_page_url( 'coaching' ) ); ?>" class="nav-dropdown-link" role="menuitem"<?php echo invisio_aria_current( 'coaching' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Coaching</a></li>
              <li><a href="<?php echo esc_url( invisio_page_url( 'insights' ) ); ?>" class="nav-dropdown-link" role="menuitem"<?php echo invisio_aria_current( 'insights' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>What is Insights?</a></li>
            </ul>
          </div>
          <div class="nav-item nav-item--has-dropdown">
            <button type="button" class="nav-link nav-trigger<?php echo esc_attr( invisio_active_class( array( 'our-history', 'our-approach', 'team', 'our-clients' ) ) ); ?>" aria-expanded="false" aria-haspopup="true">Who we are<span class="nav-chevron material-symbols-rounded" aria-hidden="true">expand_more</span></button>
            <ul class="nav-dropdown" role="menu">
              <li><a href="<?php echo esc_url( invisio_page_url( 'our-history' ) ); ?>" class="nav-dropdown-link" role="menuitem"<?php echo invisio_aria_current( 'our-history' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Our History</a></li>
              <li><a href="<?php echo esc_url( invisio_page_url( 'our-approach' ) ); ?>" class="nav-dropdown-link" role="menuitem"<?php echo invisio_aria_current( 'our-approach' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Our Approach</a></li>
              <li><a href="<?php echo esc_url( invisio_page_url( 'team' ) ); ?>" class="nav-dropdown-link" role="menuitem"<?php echo invisio_aria_current( 'team' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Our Team</a></li>
              <li><a href="<?php echo esc_url( invisio_page_url( 'our-clients' ) ); ?>" class="nav-dropdown-link" role="menuitem"<?php echo invisio_aria_current( 'our-clients' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Our Clients</a></li>
            </ul>
          </div>
          <div class="nav-item">
            <a href="<?php echo esc_url( invisio_page_url( 'resources' ) ); ?>" class="nav-link<?php echo esc_attr( invisio_active_class( 'resources' ) ); ?>">Resources</a>
          </div>
          <div class="nav-item">
            <a href="<?php echo esc_url( invisio_page_url( 'contact' ) ); ?>" class="nav-link<?php echo esc_attr( invisio_active_class( 'contact' ) ); ?>">Contact</a>
          </div>

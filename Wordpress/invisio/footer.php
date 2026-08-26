<?php
/**
 * Footer template.
 *
 * @package Invisio
 */
$email = invisio_email();
?>
  </main>

  <a href="mailto:<?php echo esc_attr( $email ); ?>" class="fab" aria-label="<?php esc_attr_e( 'Email Invisio', 'invisio' ); ?>">
    <span class="material-symbols-rounded">edit</span>
  </a>

  <footer>
    <div class="wrap footer-email">
      <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
    </div>
    <div class="wrap footer-grid">
      <div>
        <p><?php esc_html_e( 'Training, facilitation and coaching.', 'invisio' ); ?></p>
      </div>
      <div>
        <h4><?php esc_html_e( 'Company', 'invisio' ); ?></h4>
        <ul>
          <?php
          if ( has_nav_menu( 'footer_company' ) ) {
          	wp_nav_menu(
          		array(
          			'theme_location' => 'footer_company',
          			'container'      => false,
          			'items_wrap'     => '%3$s',
          			'fallback_cb'    => false,
          			'walker'         => new Invisio_Footer_Walker(),
          			'depth'          => 1,
          		)
          	);
          } else {
          	?>
            <li><a href="<?php echo esc_url( invisio_page_url( 'our-history' ) ); ?>"><?php esc_html_e( 'About', 'invisio' ); ?></a></li>
            <li><a href="<?php echo esc_url( invisio_page_url( 'team' ) ); ?>"><?php esc_html_e( 'Team', 'invisio' ); ?></a></li>
            <li><a href="<?php echo esc_url( invisio_page_url( 'our-clients' ) ); ?>"><?php esc_html_e( 'Clients', 'invisio' ); ?></a></li>
          	<?php
          }
          ?>
        </ul>
      </div>
      <div>
        <h4><?php esc_html_e( 'Services', 'invisio' ); ?></h4>
        <ul>
          <?php
          if ( has_nav_menu( 'footer_services' ) ) {
          	wp_nav_menu(
          		array(
          			'theme_location' => 'footer_services',
          			'container'      => false,
          			'items_wrap'     => '%3$s',
          			'fallback_cb'    => false,
          			'walker'         => new Invisio_Footer_Walker(),
          			'depth'          => 1,
          		)
          	);
          } else {
          	?>
            <li><a href="<?php echo esc_url( invisio_page_url( 'programmes' ) ); ?>"><?php esc_html_e( 'Programmes', 'invisio' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'invisio' ); ?></a></li>
          	<?php
          }
          ?>
        </ul>
      </div>
      <div>
        <h4><?php esc_html_e( 'Contact', 'invisio' ); ?></h4>
        <ul>
          <li><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
          <li>+353 (0)1 234 5678</li>
          <li>Dublin, Ireland</li>
        </ul>
      </div>
    </div>
    <div class="footer-bar">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'invisio' ); ?></div>
  </footer>

  <?php wp_footer(); ?>
</body>
</html>

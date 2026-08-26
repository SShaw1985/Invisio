<?php
/**
 * Homepage: Client logos marquee.
 *
 * @package Invisio
 */

$client_logos = array(
	array( 'file' => 'Clients/bc alexion.jpg', 'alt' => 'Alexion' ),
	array( 'file' => 'Clients/bc danske bank.png', 'alt' => 'Danske Bank' ),
	array( 'file' => 'Clients/bc depuy synthes.png', 'alt' => 'DePuy Synthes' ),
	array( 'file' => 'Clients/bc dublin airport authority.png', 'alt' => 'DAA' ),
	array( 'file' => 'Clients/bc fenergo.jpg', 'alt' => 'Fenergo' ),
	array( 'file' => 'Clients/bc liberty insurance.png', 'alt' => 'Liberty Insurance' ),
	array( 'file' => 'Clients/bc matheson.png', 'alt' => 'Matheson' ),
	array( 'file' => 'Clients/bc noonan.png', 'alt' => 'Noonan' ),
	array( 'file' => 'Clients/bc ryanair.jpg', 'alt' => 'Ryanair' ),
	array( 'file' => 'Clients/bc sherry-fitzgerald.jpg', 'alt' => 'Sherry FitzGerald' ),
	array( 'file' => 'Clients/bc sky handling partner.png', 'alt' => 'Sky Handling Partner' ),
	array( 'file' => 'Clients/bc st patricks hospital.jpg', 'alt' => "St Patrick's" ),
	array( 'file' => 'Clients/bc toyota.png', 'alt' => 'Toyota' ),
	array( 'file' => 'Clients/bg dalata hotel group.png', 'alt' => 'Dalata' ),
	array( 'file' => 'Clients/bg mufg.png', 'alt' => 'MUFG' ),
);
?>
    <section class="surface-low" id="clients">
      <div class="wrap section-header center">
        <h2 class="headline-large" style="color: var(--md-on-surface);">
          <?php echo esc_html( invisio_mod( 'clients_title', 'Trusted by leading organisations' ) ); ?> <span style="color: var(--md-primary);"><?php echo esc_html( invisio_mod( 'clients_title_accent', 'across Ireland and beyond.' ) ); ?></span>
        </h2>
      </div>
      <div class="clients-marquee" aria-label="<?php esc_attr_e( 'Client logos', 'invisio' ); ?>">
        <div class="clients-track">
          <div class="clients-set">
            <?php foreach ( $client_logos as $logo ) : ?>
              <div class="client-logo"><img src="<?php echo esc_url( invisio_img( $logo['file'] ) ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>" loading="lazy"></div>
            <?php endforeach; ?>
          </div>
          <div class="clients-set" aria-hidden="true">
            <?php foreach ( $client_logos as $logo ) : ?>
              <div class="client-logo"><img src="<?php echo esc_url( invisio_img( $logo['file'] ) ); ?>" alt="" loading="lazy"></div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

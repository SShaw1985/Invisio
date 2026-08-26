<?php
/**
 * Clients page: logo grid.
 *
 * @package Invisio
 */

$client_logos = array(
	array( 'file' => 'Clients/bc alexion.jpg', 'alt' => 'Alexion' ),
	array( 'file' => 'Clients/bc danske bank.png', 'alt' => 'Danske Bank' ),
	array( 'file' => 'Clients/bc depuy synthes.png', 'alt' => 'DePuy Synthes' ),
	array( 'file' => 'Clients/bc dublin airport authority.png', 'alt' => 'Dublin Airport Authority' ),
	array( 'file' => 'Clients/bc fenergo.jpg', 'alt' => 'Fenergo' ),
	array( 'file' => 'Clients/bc liberty insurance.png', 'alt' => 'Liberty Insurance' ),
	array( 'file' => 'Clients/bc matheson.png', 'alt' => 'Matheson' ),
	array( 'file' => 'Clients/bc noonan.png', 'alt' => 'Noonan' ),
	array( 'file' => 'Clients/bc ryanair.jpg', 'alt' => 'Ryanair' ),
	array( 'file' => 'Clients/bc sherry-fitzgerald.jpg', 'alt' => 'Sherry FitzGerald' ),
	array( 'file' => 'Clients/bc sky handling partner.png', 'alt' => 'Sky Handling Partner' ),
	array( 'file' => 'Clients/bc st patricks hospital.jpg', 'alt' => "St Patrick's Hospital" ),
	array( 'file' => 'Clients/bc toyota.png', 'alt' => 'Toyota' ),
	array( 'file' => 'Clients/bg dalata hotel group.png', 'alt' => 'Dalata Hotel Group' ),
	array( 'file' => 'Clients/bg mufg.png', 'alt' => 'MUFG' ),
);
?>
    <section class="surface-low page-content" id="clients-logos">
      <div class="wrap clients-page-intro">
        <div class="section-header center">
          <span class="overline"><?php esc_html_e( 'Partnerships', 'invisio' ); ?></span>
          <h2 class="headline-large" style="color: var(--md-on-surface);"><?php esc_html_e( 'Organisations we work with', 'invisio' ); ?></h2>
          <p class="body-large"><?php esc_html_e( 'Long-term partnerships built on results, rigour, and relationships — across Ireland and internationally.', 'invisio' ); ?></p>
        </div>
        <div class="clients-grid" aria-label="<?php esc_attr_e( 'Client organisations', 'invisio' ); ?>">
          <?php foreach ( $client_logos as $logo ) : ?>
            <div class="client-logo"><img src="<?php echo esc_url( invisio_img( $logo['file'] ) ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>" loading="lazy" width="110" height="40"></div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

<?php
/**
 * Shared page hero.
 *
 * @package Invisio
 *
 * @var string $lead Optional lead text.
 */

$lead = isset( $args['lead'] ) ? $args['lead'] : '';
$title = isset( $args['title'] ) ? $args['title'] : get_the_title();
?>
<section class="hero" aria-labelledby="page-title">
  <div class="wrap">
    <h1 class="display" id="page-title"><?php echo esc_html( $title ); ?></h1>
    <?php if ( $lead ) : ?>
      <p class="hero-lead"><?php echo esc_html( $lead ); ?></p>
    <?php elseif ( has_excerpt() ) : ?>
      <p class="hero-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
    <?php endif; ?>
  </div>
</section>

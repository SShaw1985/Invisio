<?php
/**
 * Default page template.
 *
 * Plain pages: title/excerpt hero + content + CTA.
 * Pages with Invisio shortcodes: shortcodes own the full layout (including hero).
 *
 * @package Invisio
 */

get_header();

while ( have_posts() ) :
	the_post();

	$raw = (string) get_the_content( null, false );
	if ( ! invisio_content_is_empty( $raw ) && false !== strpos( $raw, '[invisio_' ) ) {
		invisio_the_configurable_page( 'service' );
	} else {
		get_template_part( 'template-parts/content', 'page-hero' );
		?>
    <section class="surface-dim page-content">
      <div class="wrap page-prose">
        <?php the_content(); ?>
      </div>
    </section>
		<?php
		get_template_part( 'template-parts/content', 'cta' );
	}
endwhile;

get_footer();

<?php
/**
 * Default page template.
 *
 * @package Invisio
 */

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/content', 'page-hero' );
	?>
    <section class="surface-dim page-content">
      <div class="wrap page-prose">
        <?php the_content(); ?>
      </div>
    </section>
	<?php
	get_template_part( 'template-parts/content', 'cta' );
endwhile;

get_footer();

<?php
/**
 * Fallback index template.
 *
 * @package Invisio
 */

get_header();
?>
    <section class="hero">
      <div class="wrap">
        <h1 class="display"><?php esc_html_e( 'Latest', 'invisio' ); ?></h1>
      </div>
    </section>
    <section class="surface-dim page-content">
      <div class="wrap page-prose">
        <?php if ( have_posts() ) : ?>
          <?php while ( have_posts() ) : the_post(); ?>
            <article <?php post_class(); ?> style="margin-bottom: 32px;">
              <h2 class="title-large"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
              <div class="body-medium"><?php the_excerpt(); ?></div>
            </article>
          <?php endwhile; ?>
          <?php the_posts_pagination(); ?>
        <?php else : ?>
          <p><?php esc_html_e( 'No posts found.', 'invisio' ); ?></p>
        <?php endif; ?>
      </div>
    </section>
<?php
get_footer();

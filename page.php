<?php
/**
 * The template for displaying pages
 *
 * @package DecoBlnd
 */

get_header();
?>

<div class="page-header">
  <div class="container">
    <?php decoblnd_breadcrumb(); ?>
    <h1><?php the_title(); ?></h1>
  </div>
</div>

<main id="main-content" class="site-main" role="main">
  <div class="container" style="padding: var(--space-12) var(--gutter);">
    <?php while (have_posts()) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <?php if (has_post_thumbnail()) : ?>
          <div class="page-featured-image" style="margin-bottom: var(--space-8); border-radius: var(--radius-md); overflow: hidden;">
            <?php the_post_thumbnail('decoblnd-hero', array('loading' => 'lazy')); ?>
          </div>
        <?php endif; ?>

        <div class="entry-content" style="max-width: var(--max-width-narrow); margin: 0 auto;">
          <?php
          the_content();

          wp_link_pages(array(
            'before' => '<div class="page-links">' . esc_html__('Pages:', 'decoblnd'),
            'after'  => '</div>',
          ));
          ?>
        </div>

        <?php
        if (comments_open() || get_comments_number()) :
          comments_template();
        endif;
        ?>
      </article>
    <?php endwhile; ?>
  </div>
</main>

<?php
get_footer();

<?php
/**
 * The template for displaying single posts
 *
 * @package DecoBlnd
 */

get_header();
?>

<div class="page-header">
  <div class="container">
    <?php decoblnd_breadcrumb(); ?>
    <h1><?php the_title(); ?></h1>
    <div class="post-meta" style="margin-top: var(--space-4); font-size: var(--fs-sm); color: var(--color-gray-500);">
      <span><?php echo get_the_date(); ?></span>
      <span style="margin: 0 var(--space-2);">|</span>
      <span><?php the_author(); ?></span>
      <span style="margin: 0 var(--space-2);">|</span>
      <span><?php comments_number('0 Comments', '1 Comment', '% Comments'); ?></span>
    </div>
  </div>
</div>

<main id="main-content" class="site-main" role="main">
  <div class="container" style="padding: var(--space-12) var(--gutter);">
    <?php while (have_posts()) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <?php if (has_post_thumbnail()) : ?>
          <div class="post-featured-image" style="margin-bottom: var(--space-8); border-radius: var(--radius-md); overflow: hidden;">
            <?php the_post_thumbnail('large', array('loading' => 'lazy')); ?>
          </div>
        <?php endif; ?>

        <div class="entry-content" style="max-width: var(--max-width-narrow); margin: 0 auto; font-size: var(--fs-md); line-height: var(--lh-relaxed);">
          <?php
          the_content();

          wp_link_pages(array(
            'before' => '<div class="page-links">' . esc_html__('Pages:', 'decoblnd'),
            'after'  => '</div>',
          ));
          ?>
        </div>

        <div class="entry-footer" style="max-width: var(--max-width-narrow); margin: var(--space-8) auto 0; padding-top: var(--space-6); border-top: var(--border-thin); font-size: var(--fs-sm); color: var(--color-gray-500);">
          <?php
          $categories_list = get_the_category_list(' ');
          if ($categories_list) : ?>
            <div style="margin-bottom: var(--space-2);">
              <strong><?php esc_html_e('Categories:', 'decoblnd'); ?></strong>
              <?php echo wp_kses_post($categories_list); ?>
            </div>
          <?php endif;

          $tags_list = get_the_tag_list('', ' ');
          if ($tags_list) : ?>
            <div>
              <strong><?php esc_html_e('Tags:', 'decoblnd'); ?></strong>
              <?php echo wp_kses_post($tags_list); ?>
            </div>
          <?php endif; ?>
        </div>

        <?php
        the_post_navigation(array(
          'prev_text' => '<span style="font-size: var(--fs-xs); text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-gray-500);">%title</span>',
          'next_text' => '<span style="font-size: var(--fs-xs); text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-gray-500);">%title</span>',
        ));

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

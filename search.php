<?php
/**
 * The template for displaying search results
 *
 * @package DecoBlnd
 */

get_header();
?>

<div class="page-header">
  <div class="container">
    <h1><?php printf(esc_html__('Search Results for: %s', 'decoblnd'), '<span>' . get_search_query() . '</span>'); ?></h1>
  </div>
</div>

<main id="main-content" class="site-main" role="main">
  <div class="container" style="padding: var(--space-12) var(--gutter);">
    <?php if (have_posts()) : ?>
      <div class="blog-grid">
        <?php while (have_posts()) : the_post(); ?>
          <article id="post-<?php the_ID(); ?>" <?php post_class('blog-card'); ?>>
            <?php if (has_post_thumbnail()) : ?>
              <div class="post-image">
                <a href="<?php the_permalink(); ?>">
                  <?php the_post_thumbnail('decoblnd-blog', array('loading' => 'lazy')); ?>
                </a>
              </div>
            <?php endif; ?>
            <div class="post-content">
              <div class="post-meta">
                <span class="posted-date"><?php echo get_the_date(); ?></span>
              </div>
              <h2 class="post-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h2>
              <div class="post-excerpt">
                <?php the_excerpt(); ?>
              </div>
              <a href="<?php the_permalink(); ?>" class="btn-text"><?php esc_html_e('Read More', 'decoblnd'); ?> &rarr;</a>
            </div>
          </article>
        <?php endwhile; ?>
      </div>

      <div style="text-align: center; padding: var(--space-12) 0;">
        <?php
        the_posts_pagination(array(
          'mid_size'  => 2,
          'prev_text' => '&laquo; Previous',
          'next_text' => 'Next &raquo;',
        ));
        ?>
      </div>
    <?php else : ?>
      <div class="no-results" style="text-align: center; padding: var(--space-16) 0;">
        <h2><?php esc_html_e('Nothing found', 'decoblnd'); ?></h2>
        <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with different keywords.', 'decoblnd'); ?></p>
        <div style="margin-top: var(--space-6);">
          <?php get_search_form(); ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php
get_footer();

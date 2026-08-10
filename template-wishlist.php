<?php
/**
 * Template Name: Wishlist
 *
 * @package DecoBlnd
 */

get_header();
$wishlist = decoblnd_get_wishlist();
?>

<section class="wishlist-section">
  <div class="container">
    <div class="section-header">
      <h1 class="section-title"><?php esc_html_e('My Wishlist', 'decoblnd'); ?></h1>
      <p class="section-desc"><?php printf(esc_html('%d item(s) saved'), count($wishlist)); ?></p>
    </div>

    <?php if (empty($wishlist)) : ?>
      <div class="empty-state">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="var(--color-gray-300)" stroke-width="1.5"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
        <h2><?php esc_html_e('Your wishlist is empty', 'decoblnd'); ?></h2>
        <p><?php esc_html_e('Browse our products and save your favourites.', 'decoblnd'); ?></p>
        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-primary"><?php esc_html_e('Continue Shopping', 'decoblnd'); ?></a>
      </div>
    <?php else : ?>
      <div class="wishlist-grid">
        <?php
        $args = array(
            'post_type'      => 'product',
            'post__in'       => $wishlist,
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'post__in',
        );
        $query = new WP_Query($args);

        if ($query->have_posts()) :
            while ($query->have_posts()) : $query->the_post();
                wc_get_template_part('content', 'product');
            endwhile;
        endif;
        wp_reset_postdata();
        ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>

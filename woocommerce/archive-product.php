<?php
/**
 * The Template for displaying product archives, including the main shop page.
 *
 * @package DecoBlnd
 * @version 7.0.0
 */

defined('ABSPATH') || exit;

get_header('shop');

/**
 * Hook: woocommerce_before_main_content.
 *
 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening div and the nav)
 */
do_action('woocommerce_before_main_content');
?>

<div class="page-header">
  <div class="container">
    <?php decoblnd_breadcrumb(); ?>
    <h1><?php woocommerce_page_title(); ?></h1>
    <?php if (is_shop()) : ?>
      <p style="font-size: var(--fs-base); color: var(--color-gray-600); margin-top: var(--space-3); max-width: 600px; margin-left: auto; margin-right: auto;">
        <?php esc_html_e('Discover our curated collection of personalised gifts and home decor, crafted with love in India.', 'decoblnd'); ?>
      </p>
    <?php endif; ?>
  </div>
</div>

<main id="main-content" class="site-main" role="main">
  <div class="container" style="padding: var(--space-8) var(--gutter);">

    <?php if (woocommerce_product_loop()) : ?>

      <?php
      /**
       * Hook: woocommerce_before_shop_loop.
       *
       * @hooked woocommerce_output_all_notices - 10
       * @hooked woocommerce_result_count - 20
       * @hooked woocommerce_catalog_ordering - 30
       */
      do_action('woocommerce_before_shop_loop');
      ?>

      <?php woocommerce_product_loop_start(); ?>

        <?php while (have_posts()) : the_post(); ?>

          <?php
          /**
           * Hook: woocommerce_shop_loop_item_title.
           *
           * @hooked woocommerce_template_loop_product_title - 10
           */
          do_action('woocommerce_shop_loop_item');
          ?>

        <?php endwhile; // end of the loop. ?>

      <?php woocommerce_product_loop_end(); ?>

      <?php
      /**
       * Hook: woocommerce_after_shop_loop.
       *
       * @hooked woocommerce_pagination - 10
       */
      do_action('woocommerce_after_shop_loop');
      ?>

    <?php else : ?>

      <div class="no-results" style="text-align: center; padding: var(--space-16) 0;">
        <h2><?php esc_html_e('No products found', 'decoblnd'); ?></h2>
        <p><?php esc_html_e('Sorry, no products matched your criteria. Please try again.', 'decoblnd'); ?></p>
        <div style="margin-top: var(--space-6);">
          <?php get_search_form(); ?>
        </div>
      </div>

    <?php endif; ?>

  </div>
</main>

<?php
/**
 * Hook: woocommerce_after_main_content.
 *
 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing div and the nav)
 */
do_action('woocommerce_after_main_content');

get_footer('shop');

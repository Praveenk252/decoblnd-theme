<?php
/**
 * The template for displaying single product content
 *
 * @package DecoBlnd
 * @version 7.0.0
 */

defined('ABSPATH') || exit;

global $product;

if (empty($product)) {
  $product = wc_get_product(get_the_ID());
}

if (!$product) {
  return;
}

get_header('shop');
?>

<div class="page-header" style="padding: var(--space-4) 0 var(--space-2); background: none;">
  <div class="container">
    <?php decoblnd_breadcrumb(); ?>
  </div>
</div>

<main id="main-content" class="site-main" role="main">
  <div class="container" style="padding: 0 var(--gutter) var(--space-12);">

    <?php while (have_posts()) : the_post(); ?>

      <div id="product-<?php the_ID(); ?>" <?php wc_product_class('single-product-layout', $product); ?>>

        <div class="product-gallery">
          <?php
          /**
           * Hook: woocommerce_before_single_product_summary.
           */
          do_action('woocommerce_before_single_product_summary');
          ?>
        </div>

        <div class="product-summary">
          <?php
          /**
           * Hook: woocommerce_single_product_summary.
           */
          do_action('woocommerce_single_product_summary');
          ?>
        </div>

      </div>

      <?php
      /**
       * Hook: woocommerce_after_single_product_summary.
       *
       * @hooked woocommerce_output_product_data_tabs - 10
       * @hooked woocommerce_upsell_display - 15
       * @hooked woocommerce_output_related_products - 20
       */
      do_action('woocommerce_after_single_product_summary');
      ?>

    <?php endwhile; ?>

  </div>
</main>

<?php
get_footer('shop');

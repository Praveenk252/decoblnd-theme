<?php
/**
 * Related products
 *
 * @package DecoBlnd
 * @version 7.0.0
 */

defined('ABSPATH') || exit;

if (!$related_ids = wc_get_related_products(get_the_ID())) {
  return;
}

$args = apply_filters('woocommerce_output_related_products_args', array(
  'posts_per_page' => 4,
  'columns'        => 4,
  'orderby'        => 'rand',
  'post__in'       => $related_ids,
));

$related_query = new WC_Product_Query($args);
$products = $related_query->get_products();

if (empty($products)) {
  return;
}
?>

<div class="related-products" style="margin-top: var(--space-16);">
  <div class="section-header">
    <div class="section-subtitle"><?php esc_html_e('You may also like', 'decoblnd'); ?></div>
    <h2 class="section-title"><?php esc_html_e('Related Products', 'decoblnd'); ?></h2>
  </div>

  <ul class="products related">
    <?php foreach ($products as $product) : ?>
      <li class="product product-card">
        <div class="product-image">
          <a href="<?php echo esc_url(get_permalink($product->get_id())); ?>" aria="<?php echo esc_attr($product->get_name()); ?>">
            <?php echo $product->get_image('decoblnd-product-thumb', array('loading' => 'lazy')); ?>
          </a>
          <div class="product-actions">
            <?php if ($product->is_type('simple')) : ?>
              <?php wc_template_loop_add_to_cart($product); ?>
            <?php else : ?>
              <a href="<?php echo esc_url(get_permalink($product->get_id())); ?>" class="button"><?php esc_html_e('View', 'decoblnd'); ?></a>
            <?php endif; ?>
          </div>
        </div>
        <div class="product-info">
          <h2 class="product-title">
            <a href="<?php echo esc_url(get_permalink($product->get_id())); ?>"><?php echo esc_html($product->get_name()); ?></a>
          </h2>
          <div class="product-price">
            <?php echo $product->get_price_html(); ?>
          </div>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</div>

<?php
/**
 * Upsell products
 *
 * @package DecoBlnd
 * @version 7.0.0
 */

defined('ABSPATH') || exit;

global $product;

$upsell_ids = $product->get_upsell_ids();

if (empty($upsell_ids)) {
  return;
}

$args = array(
  'posts_per_page' => min(count($upsell_ids), 4),
  'post__in'       => $upsell_ids,
  'post_type'      => 'product',
  'post_status'    => 'publish',
  'orderby'        => 'rand',
);

$upsell_query = new WP_Query($args);
$products = $upsell_query->get_posts();
?>

<div class="upsell-products" style="margin-top: var(--space-12);">
  <div class="section-header">
    <div class="section-subtitle"><?php esc_html_e('Complete your gift', 'decoblnd'); ?></div>
    <h2 class="section-title"><?php esc_html_e('You might also love', 'decoblnd'); ?></h2>
  </div>

  <ul class="products upsells">
    <?php foreach ($products as $upsell_product) : ?>
      <li class="product product-card">
        <div class="product-image">
          <a href="<?php echo esc_url(get_permalink($upsell_product->ID)); ?>" aria="<?php echo esc_attr($upsell_product->post_title); ?>">
            <?php echo get_the_post_thumbnail($upsell_product->ID, 'decoblnd-product-thumb', array('loading' => 'lazy')); ?>
          </a>
          <div class="product-actions">
            <a href="<?php echo esc_url(get_permalink($upsell_product->ID)); ?>" class="button"><?php esc_html_e('View Details', 'decoblnd'); ?></a>
          </div>
        </div>
        <div class="product-info">
          <h2 class="product-title">
            <a href="<?php echo esc_url(get_permalink($upsell_product->ID)); ?>"><?php echo esc_html($upsell_product->post_title); ?></a>
          </h2>
          <div class="product-price">
            <?php echo wc_price(get_post_meta($upsell_product->ID, '_price', true)); ?>
          </div>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
<?php
wp_reset_postdata();

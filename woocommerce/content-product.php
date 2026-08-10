<?php
/**
 * The template for displaying product content within loops
 *
 * @package DecoBlnd
 * @version 7.0.0
 */

defined('ABSPATH') || exit;

global $product;

if (empty($product) || !$product->is_visible()) {
  return;
}

$li_class = array('product', 'product-card');
$li_class[] = $product->is_on_sale() ? 'product-sale' : '';

if (is_shop()) {
  $li_class[] = 'shop-product';
}
?>

<li <?php wc_product_class($li_class, $product); ?>>

  <?php // Product Image ?>
  <div class="product-image">
    <a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
      <?php
      if (has_post_thumbnail()) {
        the_post_thumbnail('decoblnd-product', array(
          'loading' => 'lazy',
          'alt'     => $product->get_name(),
        ));
      } else {
        wc_placeholder_img('decoblnd-product');
      }
      ?>
    </a>

    <?php // Badges ?>
    <div class="product-badges">
      <?php if ($product->is_on_sale()) : ?>
        <span class="product-badge badge-sale"><?php esc_html_e('Sale', 'decoblnd'); ?></span>
      <?php endif; ?>
      <?php if ($product->is_featured()) : ?>
        <span class="product-badge badge-featured"><?php esc_html_e('Featured', 'decoblnd'); ?></span>
      <?php endif; ?>
      <?php if (function_exists('wc_get_product_tag_ids') && in_array('new-arrival', wp_get_post_terms($product->get_id(), 'product_tag', array('fields' => 'slugs')))) : ?>
        <span class="product-badge badge-new"><?php esc_html_e('New', 'decoblnd'); ?></span>
      <?php endif; ?>
    </div>

    <?php // Wishlist Toggle ?>
    <?php
    $wishlist = decoblnd_get_wishlist();
    $in_wishlist = in_array($product->get_id(), $wishlist);
    ?>
    <button class="wishlist-toggle <?php echo $in_wishlist ? 'active' : ''; ?>" data-product-id="<?php echo esc_attr($product->get_id()); ?>" aria-label="<?php esc_attr_e('Add to wishlist', 'decoblnd'); ?>">
      <svg viewBox="0 0 24 24" fill="<?php echo $in_wishlist ? 'var(--color-maroon)' : 'none'; ?>" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
    </button>

    <?php // Quick Actions ?>
    <div class="product-actions">
      <?php if ($product->is_type('simple')) : ?>
        <a href="<?php echo esc_url($product->add_to_cart_url()); ?>" class="button product_type_simple add_to_cart_button ajax_add_to_cart" data-product_id="<?php echo esc_attr($product->get_id()); ?>">
          <?php esc_html_e('Add to Cart', 'decoblnd'); ?>
        </a>
      <?php else : ?>
        <a href="<?php the_permalink(); ?>" class="button"><?php esc_html_e('View Options', 'decoblnd'); ?></a>
      <?php endif; ?>
      <button class="quick-view-trigger" data-product-id="<?php echo esc_attr($product->get_id()); ?>" aria-label="<?php esc_attr_e('Quick view', 'decoblnd'); ?>">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      </button>
    </div>
  </div>

  <?php // Product Info ?>
  <div class="product-info">
    <?php // Category ?>
    <?php
    $categories = get_the_terms(get_the_ID(), 'product_cat');
    if ($categories && !is_wp_error($categories)) {
      $cat = reset($categories);
      echo '<div class="product-category">' . esc_html($cat->name) . '</div>';
    }
    ?>

    <?php // Title ?>
    <h2 class="woocommerce-loop-product__title product-title">
      <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </h2>

    <?php // Rating ?>
    <?php if (comments_open()) : ?>
      <div class="product-rating">
        <?php
        $rating_count = $product->get_rating_count();
        $review_count = $product->get_review_count();
        $average = $product->get_average_rating();

        if ($rating_count > 0) :
        ?>
          <div class="star-rating" role="img" aria-label="<?php printf(esc_attr__('Rated %s out of 5', 'decoblnd'), esc_attr($average)); ?>">
            <?php echo wc_get_star_rating_html($average, $rating_count); ?>
          </div>
          <span class="review-count">(<?php echo esc_html($review_count); ?>)</span>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php // Price ?>
    <div class="product-price">
      <?php echo $product->get_price_html(); ?>
    </div>

    <?php // Personalisation hint ?>
    <?php if ($product->is_type('simple')) : ?>
      <div class="product-personalise-hint" style="font-size: var(--fs-xs); color: var(--color-maroon); margin-top: var(--space-1);">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle;"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        <?php esc_html_e('Can be personalised', 'decoblnd'); ?>
      </div>
    <?php endif; ?>
  </div>

</li>

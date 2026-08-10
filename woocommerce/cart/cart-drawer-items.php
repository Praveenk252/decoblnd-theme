<?php
/**
 * Cart drawer items template
 *
 * @package DecoBlnd
 */
if (!defined('ABSPATH')) exit;
?>
<div class="cart-drawer-items">
  <?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) :
    $product = $cart_item['data'];
    $image_id = $product->get_image_id();
    $image = $image_id ? wp_get_attachment_image_url($image_id, 'decoblnd-product-thumb') : wc_placeholder_img_src('decoblnd-product-thumb');
  ?>
  <div class="cart-drawer-item" data-key="<?php echo esc_attr($cart_item_key); ?>">
    <div class="cart-item-image">
      <a href="<?php echo esc_url($product->get_permalink()); ?>">
        <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($product->get_name()); ?>" loading="lazy" width="80" height="80">
      </a>
    </div>
    <div class="cart-item-info">
      <a href="<?php echo esc_url($product->get_permalink()); ?>" class="cart-item-name"><?php echo esc_html($product->get_name()); ?></a>
      <?php
      $p = $cart_item['decoblnd_personalisation'] ?? null;
      if ($p) {
          if (!empty($p['engraving_text'])) {
              echo '<span class="cart-item-personalisation">' . esc_html($p['engraving_text']) . '</span>';
          }
      }
      ?>
      <div class="cart-item-price">
        <?php echo WC()->cart->get_product_price($product); ?>
      </div>
      <div class="cart-item-quantity">
        <div class="qty-control" data-key="<?php echo esc_attr($cart_item_key); ?>">
          <button class="qty-minus" aria-label="<?php esc_attr_e('Decrease', 'decoblnd'); ?>">-</button>
          <span class="qty-value"><?php echo esc_html($cart_item['quantity']); ?></span>
          <button class="qty-plus" aria-label="<?php esc_attr_e('Increase', 'decoblnd'); ?>">+</button>
        </div>
      </div>
    </div>
    <button class="cart-item-remove" data-key="<?php echo esc_attr($cart_item_key); ?>" aria-label="<?php esc_attr_e('Remove', 'decoblnd'); ?>">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>
  </div>
  <?php endforeach; ?>
</div>
<div class="cart-drawer-footer">
  <div class="cart-drawer-subtotal">
    <span><?php esc_html_e('Subtotal', 'decoblnd'); ?></span>
    <span><?php echo WC()->cart->get_cart_subtotal(); ?></span>
  </div>
  <p class="cart-drawer-shipping-note"><?php esc_html_e('Shipping & taxes calculated at checkout', 'decoblnd'); ?></p>
  <a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="btn btn-primary btn-block">
    <?php esc_html_e('Proceed to Checkout', 'decoblnd'); ?>
  </a>
  <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="btn btn-outline btn-block">
    <?php esc_html_e('View Cart', 'decoblnd'); ?>
  </a>
</div>

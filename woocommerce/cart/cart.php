<?php
/**
 * Cart page
 *
 * @package DecoBlnd
 * @version 7.0.0
 */

defined('ABSPATH') || exit;

get_header('shop');
?>

<div class="page-header">
  <div class="container">
    <?php decoblnd_breadcrumb(); ?>
    <h1><?php esc_html_e('Shopping Cart', 'decoblnd'); ?></h1>
  </div>
</div>

<main id="main-content" class="site-main" role="main">
  <div class="container" style="padding: var(--space-8) var(--gutter);">

    <?php wc_print_notices(); ?>

    <?php do_action('woocommerce_before_cart'); ?>

    <form class="woocommerce-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">

      <?php do_action('woocommerce_before_cart_table'); ?>

      <div class="cart-layout" style="display: grid; grid-template-columns: 1fr 380px; gap: var(--space-8); align-items: start;">

        <div class="cart-items">
          <table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents" cellspacing="0">
            <thead>
              <tr>
                <th class="product-name"><?php esc_html_e('Product', 'decoblnd'); ?></th>
                <th class="product-price"><?php esc_html_e('Price', 'decoblnd'); ?></th>
                <th class="product-quantity"><?php esc_html_e('Quantity', 'decoblnd'); ?></th>
                <th class="product-subtotal"><?php esc_html_e('Subtotal', 'decoblnd'); ?></th>
                <th class="product-remove">&nbsp;</th>
              </tr>
            </thead>
            <tbody>
              <?php do_action('woocommerce_before_cart_contents'); ?>

              <?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) :
                $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

                if (!$_product || $_product->is_visible()) :
                  $product_name = apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key);
                  ?>
                  <tr class="woocommerce-cart-form__cart-item <?php echo esc_attr($cart_item_key); ?>">

                    <td class="product-name" data-title="<?php esc_attr_e('Product', 'decoblnd'); ?>">
                      <div style="display: flex; gap: var(--space-4); align-items: center;">
                        <div style="flex-shrink: 0; width: 80px;">
                          <?php echo apply_filters('woocommerce_cart_item_thumbnail', wp_get_attachment_image($cart_item['thumbnail_id'], 'thumbnail'), $cart_item, $cart_item_key); ?>
                        </div>
                        <div>
                          <?php
                          echo apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s">%s</a>', esc_url($_product->get_permalink()), esc_html($product_name)), $cart_item, $cart_item_key);

                          // Display personalisation
                          if (isset($cart_item['decoblnd_personalisation'])) :
                            $p = $cart_item['decoblnd_personalisation'];
                          ?>
                            <div style="font-size: var(--fs-xs); color: var(--color-gray-500); margin-top: var(--space-1);">
                              <?php if (!empty($p['engraving_text'])) : ?>
                                <div>Engraving: <em><?php echo esc_html($p['engraving_text']); ?></em></div>
                              <?php endif; ?>
                              <?php if (!empty($p['gift_message'])) : ?>
                                <div>Gift Message: <em><?php echo esc_html(wp_trim_words($p['gift_message'], 10)); ?></em></div>
                              <?php endif; ?>
                            </div>
                          <?php endif; ?>

                          <?php
                          // Meta data
                          if (!empty($cart_item['variation'])) {
                            echo wc_get_formatted_cart_item_data($cart_item, true);
                          }
                          ?>
                        </div>
                      </div>
                    </td>

                    <td class="product-price" data-title="<?php esc_attr_e('Price', 'decoblnd'); ?>">
                      <?php echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key); ?>
                    </td>

                    <td class="product-quantity" data-title="<?php esc_attr_e('Quantity', 'decoblnd'); ?>">
                      <?php
                      echo apply_filters('woocommerce_cart_item_quantity', woocommerce_quantity_input(array(
                        'input_name'  => "cart[{$cart_item_key}][qty]",
                        'input_value' => $cart_item['quantity'],
                        'max_value'   => $_product->get_max_purchase_quantity(),
                        'min_value'   => '0',
                        'product_id'  => $product_id,
                      )), $cart_item_key, $cart_item);
                      ?>
                    </td>

                    <td class="product-subtotal" data-title="<?php esc_attr_e('Subtotal', 'decoblnd'); ?>">
                      <?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); ?>
                    </td>

                    <td class="product-remove">
                      <?php
                      echo apply_filters('woocommerce_cart_item_remove_link', sprintf(
                        '<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-cart_item_key="%s">&times;</a>',
                        esc_url(wc_get_cart_remove_url($cart_item_key)),
                        sprintf(__('Remove %s from cart', 'decoblnd'), esc_html($product_name)),
                        esc_attr($product_id),
                        esc_attr($cart_item_key)
                      ), $cart_item_key);
                      ?>
                    </td>
                  </tr>
                  <?php
                endif;
              endforeach; ?>

              <?php do_action('woocommerce_cart_contents'); ?>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="6" class="actions">
                  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-4);">
                    <?php if (coupon_enabled()) : ?>
                      <div class="coupon" style="display: flex; gap: var(--space-2);">
                        <input type="text" name="coupon_code" id="coupon_code" value="" placeholder="<?php esc_attr_e('Coupon code', 'decoblnd'); ?>" style="padding: var(--space-2) var(--space-4); border: 1px solid var(--color-gray-300); border-radius: var(--radius-sm); font-size: var(--fs-sm);">
                        <button type="submit" class="button" name="apply_coupon" value="<?php esc_attr_e('Apply coupon', 'decoblnd'); ?>"><?php esc_html_e('Apply', 'decoblnd'); ?></button>
                      </div>
                    <?php endif; ?>
                    <button type="submit" class="button btn-secondary" name="update_cart" value="<?php esc_attr_e('Update cart', 'decoblnd'); ?>"><?php esc_html_e('Update Cart', 'decoblnd'); ?></button>
                  </div>
                </td>
              </tr>
            </tfoot>
          </table>
        </div>

        <div class="cart-totals">
          <?php wc_cart_totals(); ?>
        </div>

      </div>

      <?php do_action('woocommerce_after_cart_table'); ?>

    </form>

    <?php do_action('woocommerce_after_cart'); ?>

    <?php if (coupons_enabled()) : ?>
      <div class="cart-collaterals" style="margin-top: var(--space-8);">
        <?php do_action('woocommerce_cart_collaterals'); ?>
      </div>
    <?php endif; ?>

  </div>
</main>

<style>
.cart-layout .cart-items {
  overflow-x: auto;
}
.cart-layout .cart-totals {
  position: sticky;
  top: 100px;
}
.woocommerce-cart-form .product-name img {
  width: 80px;
  height: 80px;
  object-fit: cover;
  border-radius: var(--radius-sm);
}
@media (max-width: 768px) {
  .cart-layout {
    grid-template-columns: 1fr !important;
  }
}
</style>

<?php
get_footer('shop');

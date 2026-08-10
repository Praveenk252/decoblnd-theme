<?php
/**
 * Checkout page
 *
 * @package DecoBlnd
 * @version 7.0.0
 */

defined('ABSPATH') || exit;

get_header('shop');
?>

<div class="page-header" style="padding: var(--space-4) 0; background: none;">
  <div class="container">
    <?php decoblnd_breadcrumb(); ?>
  </div>
</div>

<main id="main-content" class="site-main" role="main">
  <div class="container" style="padding: 0 var(--gutter) var(--space-12);">

    <?php wc_print_notices(); ?>

    <?php if (WC()->cart->is_empty()) : ?>

      <div style="text-align: center; padding: var(--space-16) 0;">
        <h2><?php esc_html_e('Your cart is empty', 'decoblnd'); ?></h2>
        <p style="margin-bottom: var(--space-6);"><?php esc_html_e('Looks like you haven\'t added any gifts yet.', 'decoblnd'); ?></p>
        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-primary"><?php esc_html_e('Start Shopping', 'decoblnd'); ?></a>
      </div>

    <?php else : ?>

      <?php do_action('woocommerce_before_checkout_form'); ?>

      <div class="checkout-layout" style="display: grid; grid-template-columns: 1fr 400px; gap: var(--space-8); align-items: start;">

        <div class="checkout-form">
          <form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data" novalidate>

            <?php if (WC()->checkout->is_registration_enabled()) : ?>
              <div class="woocommerce-account-fields" style="margin-bottom: var(--space-6);">
                <?php if (!is_user_logged_in()) : ?>
                  <p style="font-size: var(--fs-sm); color: var(--color-gray-600);">
                    <?php esc_html_e('Already have an account?', 'decoblnd'); ?>
                    <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>"><?php esc_html_e('Log in', 'decoblnd'); ?></a>
                  </p>
                <?php endif; ?>
              </div>
            <?php endif; ?>

            <?php do_action('woocommerce_checkout_before_customer_details'); ?>

            <div id="customer_details">
              <div class="col2-set" style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-6);">
                <div class="col-1">
                  <?php do_action('woocommerce_checkout_billing'); ?>
                </div>
                <div class="col-2">
                  <?php do_action('woocommerce_checkout_shipping'); ?>
                </div>
              </div>
            </div>

            <?php do_action('woocommerce_checkout_after_customer_details'); ?>

            <?php do_action('woocommerce_checkout_before_order_review'); ?>

            <div id="order_review" class="woocommerce-checkout-review-order" style="margin-top: var(--space-8); padding: var(--space-6); background: var(--color-cream); border-radius: var(--radius-md);">
              <h3 style="font-family: var(--font-heading); font-size: var(--fs-xl); margin-bottom: var(--space-4);">
                <?php esc_html_e('Your Order', 'decoblnd'); ?>
              </h3>
              <?php do_action('woocommerce_checkout_order_review'); ?>
            </div>

            <?php do_action('woocommerce_checkout_after_order_review'); ?>

          </form>
        </div>

        <div class="checkout-sidebar" style="position: sticky; top: 100px;">
          <div style="background: var(--color-white); border-radius: var(--radius-md); padding: var(--space-6); box-shadow: var(--shadow-sm); border: var(--border-thin);">
            <h3 style="font-family: var(--font-heading); font-size: var(--fs-lg); margin-bottom: var(--space-4);">
              <?php esc_html_e('Order Summary', 'decoblnd'); ?>
            </h3>

            <?php foreach (WC()->cart->get_cart() as $cart_item) : ?>
              <div style="display: flex; gap: var(--space-3); padding: var(--space-3) 0; border-bottom: var(--border-thin);">
                <div style="flex-shrink: 0; width: 50px; height: 50px; border-radius: var(--radius-sm); overflow: hidden; background: var(--color-cream);">
                  <?php echo wp_get_attachment_image($cart_item['thumbnail_id'], 'thumbnail'); ?>
                </div>
                <div style="flex: 1; min-width: 0;">
                  <div style="font-size: var(--fs-sm); font-weight: var(--fw-medium); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    <?php echo esc_html($cart_item['data']->get_name()); ?>
                  </div>
                  <div style="font-size: var(--fs-xs); color: var(--color-gray-500);">
                    <?php printf('Qty: %d', $cart_item['quantity']); ?>
                  </div>
                  <?php if (isset($cart_item['decoblnd_personalisation'])) : ?>
                    <div style="font-size: var(--fs-xs); color: var(--color-maroon);">
                      <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle;"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                      <?php esc_html_e('Personalised', 'decoblnd'); ?>
                    </div>
                  <?php endif; ?>
                </div>
                <div style="font-size: var(--fs-sm); font-weight: var(--fw-semibold); white-space: nowrap;">
                  <?php echo WC()->cart->get_product_subtotal($cart_item['data'], $cart_item['quantity']); ?>
                </div>
              </div>
            <?php endforeach; ?>

            <div style="margin-top: var(--space-4); padding-top: var(--space-4); border-top: 2px solid var(--color-charcoal);">
              <div style="display: flex; justify-content: space-between; font-size: var(--fs-md); font-weight: var(--fw-bold);">
                <span><?php esc_html_e('Total', 'decoblnd'); ?></span>
                <span><?php echo WC()->cart->get_cart_total(); ?></span>
              </div>
            </div>
          </div>
        </div>

      </div>

    <?php endif; ?>

  </div>
</main>

<style>
.checkout-layout #customer_details h3 {
  font-family: var(--font-heading);
  font-size: var(--fs-lg);
  margin-bottom: var(--space-4);
}
.woocommerce-checkout #payment ul.payment_methods {
  border: var(--border-thin);
  border-radius: var(--radius-md);
  padding: var(--space-3);
  background: var(--color-white);
}
.woocommerce-checkout #payment div.payment_box {
  background: var(--color-cream);
  border-radius: var(--radius-sm);
}
@media (max-width: 768px) {
  .checkout-layout {
    grid-template-columns: 1fr !important;
  }
  .checkout-layout .col2-set {
    grid-template-columns: 1fr !important;
  }
  .checkout-sidebar {
    position: static !important;
  }
}
</style>

<?php
do_action('woocommerce_after_checkout_form');

get_footer('shop');

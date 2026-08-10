<?php
/**
 * Loop product add to cart
 *
 * @package DecoBlnd
 * @version 7.0.0
 */

defined('ABSPATH') || exit;

global $product;

echo apply_filters('woocommerce_loop_add_to_cart_link',
  sprintf('<a rel="nofollow" href="%s" data-quantity="%s" data-product_id="%s" data-product_sku="%s" class="button %s">%s</a>',
    esc_url($product->add_to_cart_url()),
    esc_attr(isset($args['quantity']) ? $args['quantity'] : 1),
    esc_attr($product->get_id()),
    esc_attr($product->get_sku()),
    esc_attr(class_exists('WC_Cart') && WC_Cart::get_item_data(array(), $product) ? 'add_to_cart_button ajax_add_to_cart' : 'add_to_cart_button ajax_add_to_cart'),
    esc_html($product->add_to_cart_text())
  ),
  $product
);

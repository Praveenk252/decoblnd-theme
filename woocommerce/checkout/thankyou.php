<?php
/**
 * Order received page
 *
 * @package DecoBlnd
 * @version 7.0.0
 */

defined('ABSPATH') || exit;

get_header('shop');

$order_id = absint($_GET['order_id'] ?? 0);
$order = wc_get_order($order_id);
?>

<div class="page-header">
  <div class="container">
    <h1><?php esc_html_e('Thank You!', 'decoblnd'); ?></h1>
  </div>
</div>

<main id="main-content" class="site-main" role="main">
  <div class="container" style="padding: var(--space-8) var(--gutter); max-width: 800px; margin: 0 auto;">

    <?php wc_print_notices(); ?>

    <?php if ($order) : ?>

      <div style="text-align: center; margin-bottom: var(--space-8);">
        <div style="width: 80px; height: 80px; background: var(--color-success-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-6);">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--color-success)" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <h2 style="font-family: var(--font-heading); margin-bottom: var(--space-3);"><?php esc_html_e('Order Confirmed!', 'decoblnd'); ?></h2>
        <p style="color: var(--color-gray-600);">
          <?php printf(esc_html__('Order #%s has been received and is being processed.', 'decoblnd'), '<strong>' . $order->get_order_number() . '</strong>'); ?>
        </p>
      </div>

      <div style="background: var(--color-white); border-radius: var(--radius-md); padding: var(--space-8); box-shadow: var(--shadow-sm); margin-bottom: var(--space-8);">
        <h3 style="font-family: var(--font-heading); font-size: var(--fs-xl); margin-bottom: var(--space-6);"><?php esc_html_e('Order Details', 'decoblnd'); ?></h3>

        <table style="width: 100%; font-size: var(--fs-sm);">
          <tr>
            <td style="padding: var(--space-2) 0; color: var(--color-gray-500); width: 40%;"><?php esc_html_e('Order Number', 'decoblnd'); ?></td>
            <td style="padding: var(--space-2) 0; font-weight: var(--fw-medium);">#<?php echo $order->get_order_number(); ?></td>
          </tr>
          <tr>
            <td style="padding: var(--space-2) 0; color: var(--color-gray-500);"><?php esc_html_e('Date', 'decoblnd'); ?></td>
            <td style="padding: var(--space-2) 0; font-weight: var(--fw-medium);"><?php echo wc_format_datetime($order->get_date_created()); ?></td>
          </tr>
          <tr>
            <td style="padding: var(--space-2) 0; color: var(--color-gray-500);"><?php esc_html_e('Payment Method', 'decoblnd'); ?></td>
            <td style="padding: var(--space-2) 0; font-weight: var(--fw-medium);"><?php echo $order->get_payment_method_title(); ?></td>
          </tr>
          <tr>
            <td style="padding: var(--space-2) 0; color: var(--color-gray-500);"><?php esc_html_e('Order Total', 'decoblnd'); ?></td>
            <td style="padding: var(--space-2) 0; font-weight: var(--fw-bold); font-size: var(--fs-lg); color: var(--color-maroon);"><?php echo $order->get_formatted_order_total(); ?></td>
          </tr>
        </table>
      </div>

      <div style="background: var(--color-white); border-radius: var(--radius-md); padding: var(--space-8); box-shadow: var(--shadow-sm); margin-bottom: var(--space-8);">
        <h3 style="font-family: var(--font-heading); font-size: var(--fs-xl); margin-bottom: var(--space-6);"><?php esc_html_e('Items Ordered', 'decoblnd'); ?></h3>

        <?php foreach ($order->get_items() as $item) : ?>
          <div style="display: flex; gap: var(--space-4); padding: var(--space-4) 0; border-bottom: var(--border-thin);">
            <div style="flex-shrink: 0; width: 60px; height: 60px; border-radius: var(--radius-sm); overflow: hidden; background: var(--color-cream);">
              <?php echo wp_get_attachment_image($item->get_product_id() ? get_post_thumbnail_id($item->get_product_id()) : 0, 'thumbnail'); ?>
            </div>
            <div style="flex: 1;">
              <div style="font-weight: var(--fw-medium);"><?php echo esc_html($item->get_name()); ?></div>
              <div style="font-size: var(--fs-xs); color: var(--color-gray-500);">Qty: <?php echo $item->get_quantity(); ?></div>
              <?php
              // Display personalisation meta
              $meta = $item->get_meta_data();
              foreach ($meta as $meta_data) {
                if (in_array($meta_data->key, array('Engraving Text', 'Gift Message', 'Custom Image ID', 'Personalisation Fee'))) :
              ?>
                <div style="font-size: var(--fs-xs); color: var(--color-maroon); margin-top: var(--space-1);">
                  <?php echo esc_html($meta_data->key . ': ' . $meta_data->value); ?>
                </div>
              <?php
                endif;
              }
              ?>
            </div>
            <div style="font-weight: var(--fw-semibold);">
              <?php echo $order->get_formatted_line_subtotal($item); ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div style="display: flex; gap: var(--space-4); justify-content: center; flex-wrap: wrap;">
        <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" class="btn btn-primary"><?php esc_html_e('View My Account', 'decoblnd'); ?></a>
        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-secondary"><?php esc_html_e('Continue Shopping', 'decoblnd'); ?></a>
      </div>

    <?php else : ?>

      <div style="text-align: center; padding: var(--space-16) 0;">
        <h2><?php esc_html_e('Order not found', 'decoblnd'); ?></h2>
        <p><?php esc_html_e('We couldn\'t find your order. Please check your email for order confirmation.', 'decoblnd'); ?></p>
      </div>

    <?php endif; ?>

  </div>
</main>

<?php
get_footer('shop');

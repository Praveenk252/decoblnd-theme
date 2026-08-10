<?php
/**
 * The header template
 *
 * @package DecoBlnd
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
  <header id="masthead" class="site-header" role="banner">
    <!-- Top Bar -->
    <div class="header-top">
      <div class="container">
        <div class="header-contact">
          <?php
          $phone = get_theme_mod('decoblnd_phone', '+91 98765 43210');
          $email = get_theme_mod('decoblnd_email', 'hello@decoblnd.com');
          if ($phone) : ?>
            <span>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
              <a href="tel:<?php echo esc_attr($phone); ?>"><?php echo esc_html($phone); ?></a>
            </span>
          <?php endif;
          if ($email) : ?>
            <span>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
            </span>
          <?php endif; ?>
        </div>
        <div class="header-top-right">
          <?php decoblnd_social_links(); ?>
        </div>
      </div>
    </div>

    <!-- Main Header -->
    <div class="header-main">
      <div class="container">
        <div class="site-branding">
          <?php if (has_custom_logo()) : ?>
            <?php the_custom_logo(); ?>
          <?php else : ?>
            <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
              <h1 class="site-title"><?php bloginfo('name'); ?></h1>
            </a>
            <?php
            $description = get_bloginfo('description', 'display');
            if ($description) : ?>
              <p class="site-description"><?php echo esc_html($description); ?></p>
            <?php endif; ?>
          <?php endif; ?>
        </div>

        <div class="header-actions">
          <!-- Search -->
          <div class="header-search">
            <?php get_search_form(); ?>
          </div>

          <?php if (class_exists('WooCommerce')) : ?>
            <!-- My Account -->
            <div class="header-account">
              <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>" aria="<?php esc_attr_e('My Account', 'decoblnd'); ?>">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              </a>
            </div>

            <!-- Cart -->
            <div class="header-cart">
              <a class="cart-link" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria="<?php esc_attr_e('View Cart', 'decoblnd'); ?>">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
              </a>
            </div>
          <?php endif; ?>

          <!-- Mobile Menu Toggle -->
          <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle menu', 'decoblnd'); ?>">
            <span></span>
            <span></span>
            <span></span>
          </button>
        </div>
      </div>
    </div>

    <!-- Navigation -->
    <nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e('Primary Menu', 'decoblnd'); ?>">
      <div class="container">
        <?php
        wp_nav_menu(array(
          'theme_location' => 'primary',
          'container'      => false,
          'menu_class'     => 'primary-menu',
          'fallback_cb'    => 'wp_page_menu',
          'depth'          => 3,
        ));
        ?>
      </div>
    </nav>
  </header>

  <!-- Cart Drawer -->
  <div class="cart-drawer-overlay" id="cart-drawer-overlay"></div>
  <aside class="cart-drawer" id="cart-drawer" aria-label="<?php esc_attr_e('Shopping Cart', 'decoblnd'); ?>">
    <div class="cart-drawer-header">
      <h2><?php esc_html_e('Shopping Cart', 'decoblnd'); ?> (<span class="cart-count"><?php echo class_exists('WooCommerce') ? WC()->cart->get_cart_contents_count() : 0; ?></span>)</h2>
      <button class="cart-drawer-close" id="cart-drawer-close" aria-label="<?php esc_attr_e('Close cart', 'decoblnd'); ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="cart-drawer-body" id="cart-drawer-content">
      <?php if (class_exists('WooCommerce') && !WC()->cart->is_empty()) :
        wc_get_template('cart/cart-drawer-items.php');
      else : ?>
        <div class="cart-drawer-empty">
          <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--color-gray-300)" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
          <p><?php esc_html_e('Your cart is empty', 'decoblnd'); ?></p>
          <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-primary"><?php esc_html_e('Start Shopping', 'decoblnd'); ?></a>
        </div>
      <?php endif; ?>
    </div>
  </aside>

  <div id="main-content">

<?php
/**
 * The footer template
 *
 * @package DecoBlnd
 */
?>
  </div><!-- #main-content -->

  <footer id="colophon" class="site-footer" role="contentinfo">
    <!-- Footer Widgets -->
    <div class="footer-widgets">
      <div class="container">
        <!-- Footer Column 1 -->
        <div class="footer-widget footer-about">
          <?php if (has_custom_logo()) : ?>
            <div class="footer-logo" style="margin-bottom: var(--space-6);">
              <?php the_custom_logo(); ?>
            </div>
          <?php else : ?>
            <h3 style="font-family: var(--font-heading); font-size: var(--fs-xl); color: var(--color-white); margin-bottom: var(--space-4);">
              <?php bloginfo('name'); ?>
            </h3>
          <?php endif; ?>
          <p style="font-size: var(--fs-sm); line-height: var(--lh-relaxed); margin-bottom: var(--space-6);">
            <?php echo esc_html(get_bloginfo('description', 'display')); ?>
          </p>
          <?php decoblnd_social_links(); ?>
        </div>

        <!-- Footer Column 2 -->
        <div class="footer-widget">
          <?php if (is_active_sidebar('footer-2')) : ?>
            <?php dynamic_sidebar('footer-2'); ?>
          <?php else : ?>
            <h3 class="widget-title"><?php esc_html_e('Quick Links', 'decoblnd'); ?></h3>
            <ul>
              <li><a href="<?php echo esc_url(home_url('/shop/')); ?>"><?php esc_html_e('Shop All', 'decoblnd'); ?></a></li>
              <li><a href="<?php echo esc_url(home_url('/my-account/')); ?>"><?php esc_html_e('My Account', 'decoblnd'); ?></a></li>
              <li><a href="<?php echo esc_url(home_url('/cart/')); ?>"><?php esc_html_e('Cart', 'decoblnd'); ?></a></li>
              <li><a href="<?php echo esc_url(home_url('/checkout/')); ?>"><?php esc_html_e('Checkout', 'decoblnd'); ?></a></li>
              <li><a href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Contact Us', 'decoblnd'); ?></a></li>
            </ul>
          <?php endif; ?>
        </div>

        <!-- Footer Column 3 -->
        <div class="footer-widget footer-newsletter">
          <?php if (is_active_sidebar('footer-3')) : ?>
            <?php dynamic_sidebar('footer-3'); ?>
          <?php else : ?>
            <h3 class="widget-title"><?php esc_html_e('Stay Connected', 'decoblnd'); ?></h3>
            <p><?php esc_html_e('Subscribe for new arrivals, exclusive offers, and gifting inspiration.', 'decoblnd'); ?></p>
            <form class="newsletter-form" action="#" method="post">
              <input type="email" name="email" placeholder="<?php esc_attr_e('Your email address', 'decoblnd'); ?>" required>
              <button type="submit" class="btn btn-primary"><?php esc_html_e('Subscribe', 'decoblnd'); ?></button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Trust Badges -->
    <div class="trust-badges">
      <div class="container">
        <div class="trust-badges-inner" style="display: flex; justify-content: center; gap: var(--space-12); flex-wrap: wrap; padding: var(--space-8) 0;">
          <div class="trust-badge" style="text-align: center;">
            <div class="badge-icon" style="color: var(--color-maroon); margin-bottom: var(--space-3);">
              <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <div class="badge-text" style="font-size: var(--fs-xs); text-transform: uppercase; letter-spacing: var(--ls-wider); color: var(--color-gray-500);">
              <?php esc_html_e('Secure Payment', 'decoblnd'); ?>
            </div>
          </div>
          <div class="trust-badge" style="text-align: center;">
            <div class="badge-icon" style="color: var(--color-maroon); margin-bottom: var(--space-3);">
              <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <div class="badge-text" style="font-size: var(--fs-xs); text-transform: uppercase; letter-spacing: var(--ls-wider); color: var(--color-gray-500);">
              <?php esc_html_e('Pan-India Delivery', 'decoblnd'); ?>
            </div>
          </div>
          <div class="trust-badge" style="text-align: center;">
            <div class="badge-icon" style="color: var(--color-maroon); margin-bottom: var(--space-3);">
              <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
            </div>
            <div class="badge-text" style="font-size: var(--fs-xs); text-transform: uppercase; letter-spacing: var(--ls-wider); color: var(--color-gray-500);">
              <?php esc_html_e('Made with Love', 'decoblnd'); ?>
            </div>
          </div>
          <div class="trust-badge" style="text-align: center;">
            <div class="badge-icon" style="color: var(--color-maroon); margin-bottom: var(--space-3);">
              <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/></svg>
            </div>
            <div class="badge-text" style="font-size: var(--fs-xs); text-transform: uppercase; letter-spacing: var(--ls-wider); color: var(--color-gray-500);">
              <?php esc_html_e('Easy Returns', 'decoblnd'); ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom" style="border-top: 1px solid rgba(255,255,255,0.1);">
      <div class="container">
        <div class="footer-copyright" style="font-size: var(--fs-xs); color: var(--color-gray-500);">
          &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'decoblnd'); ?>
        </div>
        <div class="footer-payments" style="display: flex; gap: var(--space-3); align-items: center;">
          <span style="font-size: var(--fs-xs); color: var(--color-gray-500);"><?php esc_html_e('We accept:', 'decoblnd'); ?></span>
          <svg width="38" height="24" viewBox="0 0 38 24" fill="none"><rect width="38" height="24" rx="4" fill="#1A1F71"/><text x="19" y="15" text-anchor="middle" fill="#FFF" font-size="10" font-family="sans-serif" font-weight="bold">VISA</text></svg>
          <svg width="38" height="24" viewBox="0 0 38 24" fill="none"><rect width="38" height="24" rx="4" fill="#EB001B"/><circle cx="15" cy="12" r="8" fill="#EB001B"/><circle cx="23" cy="12" r="8" fill="#F79E1B"/><path d="M19 5.5a8 8 0 010 13" fill="#FF5F00"/></svg>
          <svg width="38" height="24" viewBox="0 0 38 24" fill="none"><rect width="38" height="24" rx="4" fill="#000"/><text x="19" y="15" text-anchor="middle" fill="#FFF" font-size="7" font-family="sans-serif">UPI</text></svg>
          <svg width="38" height="24" viewBox="0 0 38 24" fill="none"><rect width="38" height="24" rx="4" fill="#5B5FC7"/><text x="19" y="15" text-anchor="middle" fill="#FFF" font-size="7" font-family="sans-serif">COD</text></svg>
        </div>
      </div>
    </div>
  </footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>

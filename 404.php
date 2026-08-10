<?php
/**
 * The template for displaying 404 pages
 *
 * @package DecoBlnd
 */

get_header();
?>

<main id="main-content" class="site-main" role="main" style="min-height: 60vh; display: flex; align-items: center;">
  <div class="container" style="text-align: center; padding: var(--space-16) var(--gutter);">
    <h1 style="font-family: var(--font-heading); font-size: 6rem; color: var(--color-maroon); margin-bottom: var(--space-4); line-height: 1;">404</h1>
    <h2 style="font-family: var(--font-heading); font-size: var(--fs-2xl); margin-bottom: var(--space-4);"><?php esc_html_e('Page Not Found', 'decoblnd'); ?></h2>
    <p style="color: var(--color-gray-600); margin-bottom: var(--space-8); max-width: 500px; margin-left: auto; margin-right: auto;">
      <?php esc_html_e('The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'decoblnd'); ?>
    </p>
    <div style="display: flex; gap: var(--space-4); justify-content: center; flex-wrap: wrap;">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary"><?php esc_html_e('Back to Home', 'decoblnd'); ?></a>
      <a href="<?php echo esc_url(home_url('/shop/')); ?>" class="btn btn-secondary"><?php esc_html_e('Browse Shop', 'decoblnd'); ?></a>
    </div>
    <div style="margin-top: var(--space-12);">
      <?php get_search_form(); ?>
    </div>
  </div>
</main>

<?php
get_footer();

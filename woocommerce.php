<?php
/**
 * The WooCommerce template file
 *
 * @package DecoBlnd
 */

get_header();
?>

<div class="page-header">
  <div class="container">
    <?php decoblnd_breadcrumb(); ?>
    <h1><?php woocommerce_page_title(); ?></h1>
  </div>
</div>

<main id="main-content" class="site-main" role="main">
  <div class="container" style="padding: var(--space-8) var(--gutter);">
    <?php woocommerce_content(); ?>
  </div>
</main>

<?php
get_footer();

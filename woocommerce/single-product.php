<?php
/**
 * Conversion-Optimized Single Product Template
 *
 * @package DecoBlnd
 */

defined('ABSPATH') || exit;

global $product;

if (empty($product)) {
  $product = wc_get_product(get_the_ID());
}
if (!$product) {
  return;
}

get_header('shop');

$enable_personalisation = get_post_meta($product->get_id(), '_decoblnd_enable_personalisation', true);
$personalisation_type = get_post_meta($product->get_id(), '_decoblnd_personalisation_type', true);
$personalisation_price = get_post_meta($product->get_id(), '_decoblnd_personalisation_price', true) ?: 0;
$gift_wrapping = get_post_meta($product->get_id(), '_decoblnd_gift_wrapping', true);
?>

<!-- Trust Bar Below Header -->
<div class="trust-strip">
  <div class="container">
    <div class="trust-strip-inner">
      <span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg> Free Shipping Above Rs.999</span>
      <span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/></svg> 7-Day Easy Returns</span>
      <span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg> Secure Payment</span>
      <span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg> COD Available</span>
    </div>
  </div>
</div>

<main id="main-content" class="site-main product-page" role="main">
  <?php while (have_posts()) : the_post(); ?>

  <div class="container">
    <?php decoblnd_breadcrumb(); ?>
  </div>

  <!-- Above-the-Fold Product Section -->
  <section class="product-hero">
    <div class="container">
      <div class="product-hero-grid">

        <!-- LEFT: Product Gallery -->
        <div class="product-gallery-col">
          <?php
          $attachment_ids = $product->get_gallery_image_ids();
          $main_image_id = $product->get_image_id();
          $all_images = array_merge(array($main_image_id), $attachment_ids);
          ?>
          <div class="product-gallery-main" id="product-gallery-main">
            <?php foreach ($all_images as $index => $img_id) :
              $img_url = wp_get_attachment_image_url($img_id, 'large');
              if (!$img_url) continue;
            ?>
              <div class="gallery-slide <?php echo $index === 0 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>">
                <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($product->get_name()); ?>" loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>" width="800" height="800">
              </div>
            <?php endforeach; ?>

            <?php if ($product->is_on_sale()) : ?>
              <span class="gallery-badge sale">-<?php
                if ($product->is_type('variable')) {
                  $regular = (float) $product->get_variation_regular_price('max');
                  $sale = (float) $product->get_variation_sale_price('min');
                  echo $regular > 0 ? round((($regular - $sale) / $regular) * 100) : 0;
                } else {
                  $regular = (float) $product->get_regular_price();
                  $sale = (float) $product->get_sale_price();
                  echo $regular > 0 ? round((($regular - $sale) / $regular) * 100) : 0;
                }
              ?>% OFF</span>
            <?php endif; ?>
          </div>

          <div class="product-gallery-thumbs" id="product-gallery-thumbs">
            <?php foreach ($all_images as $index => $img_id) :
              $thumb_url = wp_get_attachment_image_url($img_id, 'thumbnail');
              if (!$thumb_url) continue;
            ?>
              <button class="thumb-btn <?php echo $index === 0 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>">
                <img src="<?php echo esc_url($thumb_url); ?>" alt="" width="80" height="80">
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- RIGHT: Product Info (Above the fold) -->
        <div class="product-info-col">

          <!-- Breadcrumb & Category -->
          <?php
          $cats = get_the_terms(get_the_ID(), 'product_cat');
          if ($cats && !is_wp_error($cats)) :
          ?>
            <div class="product-cat-label"><?php echo esc_html($cats[0]->name); ?></div>
          <?php endif; ?>

          <!-- Product Title -->
          <h1 class="product-title"><?php the_title(); ?></h1>

          <!-- Rating + Reviews -->
          <?php
          $rating = $product->get_average_rating();
          $review_count = $product->get_review_count();
          ?>
          <div class="product-rating-row">
            <div class="star-rating-display">
              <?php for ($i = 1; $i <= 5; $i++) : ?>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="<?php echo $i <= $rating ? '#F59E0B' : '#E5E7EB'; ?>" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
              <?php endfor; ?>
            </div>
            <span class="rating-text"><?php echo number_format($rating, 1); ?></span>
            <span class="review-count-link" onclick="document.querySelector('.product-tabs [data-tab=reviews]').click();">(<?php echo esc_html($review_count); ?> reviews)</span>
            <?php if ($product->get_sku()) : ?>
              <span class="product-sku">SKU: <?php echo esc_html($product->get_sku()); ?></span>
            <?php endif; ?>
          </div>

          <!-- Price -->
          <div class="product-price-block">
            <?php if ($product->is_on_sale()) : ?>
              <span class="price-compare"><?php echo $product->get_price_html(); ?></span>
            <?php else : ?>
              <span class="price-current"><?php echo wc_price($product->get_price()); ?></span>
            <?php endif; ?>
          </div>

          <!-- Value Proposition -->
          <p class="product-value-prop">
            <?php
            $desc = $product->get_short_description();
            if ($desc) {
              echo wp_kses_post($desc);
            } else {
              esc_html_e('Handcrafted with love. Personalise it to make it uniquely yours.', 'decoblnd');
            }
            ?>
          </p>

          <!-- Benefit Bullets -->
          <ul class="product-benefits">
            <li>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6F1D2F" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
              <?php esc_html_e('Handcrafted premium quality', 'decoblnd'); ?>
            </li>
            <li>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6F1D2F" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
              <?php esc_html_e('Personalise with name, photo or message', 'decoblnd'); ?>
            </li>
            <li>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6F1D2F" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
              <?php esc_html_e('Gift-ready packaging included', 'decoblnd'); ?>
            </li>
            <li>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6F1D2F" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
              <?php esc_html_e('Pan-India delivery in 5-7 days', 'decoblnd'); ?>
            </li>
          </ul>

          <!-- Delivery Info -->
          <div class="product-delivery-info">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            <span><?php esc_html_e('Order today to receive by', 'decoblnd'); ?> <strong><?php echo date('M j', strtotime('+5 days')); ?> - <?php echo date('M j', strtotime('+7 days')); ?></strong></span>
          </div>

          <?php if ($product->is_in_stock()) : ?>
            <div class="stock-badge in-stock">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
              <?php esc_html_e('In Stock - Ready to ship', 'decoblnd'); ?>
            </div>
          <?php else : ?>
            <div class="stock-badge out-of-stock">
              <?php esc_html_e('Out of Stock', 'decoblnd'); ?>
            </div>
          <?php endif; ?>

          <!-- Add to Cart Form -->
          <?php if ($product->is_in_stock()) : ?>
          <form class="cart product-add-to-cart" method="post" enctype="multipart/form-data">
            <?php woocommerce_template_single_add_to_cart(); ?>
          </form>
          <?php endif; ?>

          <!-- Urgency -->
          <div class="product-urgency">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span><?php esc_html_e('12 people are viewing this right now', 'decoblnd'); ?></span>
          </div>

          <!-- Trust Badges -->
          <div class="product-trust-row">
            <div class="trust-item-mini">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              <span><?php esc_html_e('Secure Payment', 'decoblnd'); ?></span>
            </div>
            <div class="trust-item-mini">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="23 4 23 10 17 10"/><path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/></svg>
              <span><?php esc_html_e('Easy Returns', 'decoblnd'); ?></span>
            </div>
            <div class="trust-item-mini">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
              <span><?php esc_html_e('Free Shipping', 'decoblnd'); ?></span>
            </div>
            <div class="trust-item-mini">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
              <span><?php esc_html_e('COD Available', 'decoblnd'); ?></span>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- Product Details Tabs -->
  <section class="product-details-section">
    <div class="container">
      <div class="product-tabs" id="product-tabs">
        <div class="tabs-nav">
          <button class="tab-btn active" data-tab="description"><?php esc_html_e('Description', 'decoblnd'); ?></button>
          <button class="tab-btn" data-tab="specifications"><?php esc_html_e('Specifications', 'decoblnd'); ?></button>
          <button class="tab-btn" data-tab="reviews"><?php printf('Reviews (%d)', $review_count); ?></button>
        </div>

        <div class="tab-content active" data-tab-content="description">
          <div class="product-full-description">
            <?php the_content(); ?>
          </div>
        </div>

        <div class="tab-content" data-tab-content="specifications">
          <table class="specs-table">
            <tr><td><?php esc_html_e('Material', 'decoblnd'); ?></td><td>Premium Quality</td></tr>
            <tr><td><?php esc_html_e('Occasion', 'decoblnd'); ?></td><td>Birthday, Anniversary, Festival</td></tr>
            <tr><td><?php esc_html_e('Care', 'decoblnd'); ?></td><td><?php esc_html_e('Wipe with soft dry cloth', 'decoblnd'); ?></td></tr>
            <tr><td><?php esc_html_e('Country of Origin', 'decoblnd'); ?></td><td><?php esc_html_e('India', 'decoblnd'); ?></td></tr>
          </table>
        </div>

        <div class="tab-content" data-tab-content="reviews">
          <div id="reviews">
            <?php
            comments_template();
            ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Related Products -->
  <section class="product-related">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title"><?php esc_html_e('You May Also Like', 'decoblnd'); ?></h2>
      </div>
      <ul class="products">
        <?php
        $related_ids = wc_get_related_products($product->get_id(), 4);
        if (!empty($related_ids)) :
          $related_query = new WP_Query(array(
            'post_type'      => 'product',
            'posts_per_page' => 4,
            'post__in'       => $related_ids,
            'orderby'        => 'rand',
          ));
          while ($related_query->have_posts()) : $related_query->the_post();
            wc_get_template_part('content', 'product');
          endwhile;
          wp_reset_postdata();
        endif;
        ?>
      </ul>
    </div>
  </section>

  <?php endwhile; ?>
</main>

<?php get_footer('shop'); ?>

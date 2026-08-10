<?php
/**
 * Homepage template
 *
 * @package DecoBlnd
 */

get_header();
?>

<!-- Announcement Bar -->
<div class="announcement-bar">
  <div class="container">
    <p>
      <span class="announcement-text">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
        <?php echo esc_html(get_theme_mod('decoblnd_announcement_text', 'Free Pan-India Shipping on orders above ₹999 | Use code GIFT10 for 10% off first order')); ?>
      </span>
    </p>
  </div>
</div>

<!-- Hero Section -->
<section class="hero-section" aria-label="<?php esc_attr_e('Featured Collection', 'decoblnd'); ?>">
  <div class="hero-slide" style="background-image: url('<?php echo esc_url(get_theme_mod('decoblnd_hero_image', get_template_directory_uri() . '/img/hero-default.jpg')); ?>');">
    <div class="hero-overlay"></div>
    <div class="container">
      <div class="hero-content">
        <span class="hero-tag"><?php esc_html_e('Handcrafted with Love', 'decoblnd'); ?></span>
        <h1 class="hero-title"><?php echo esc_html(get_theme_mod('decoblnd_hero_title', 'Personalised Gifts That Tell Your Story')); ?></h1>
        <p class="hero-desc"><?php echo esc_html(get_theme_mod('decoblnd_hero_desc', 'Unique customised gifts for every occasion. Made in India, delivered with care.')); ?></p>
        <div class="hero-cta">
          <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-white"><?php esc_html_e('Shop Now', 'decoblnd'); ?></a>
          <a href="<?php echo esc_url(home_url('/collections/')); ?>" class="btn btn-outline-white"><?php esc_html_e('Explore Collections', 'decoblnd'); ?></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Features Bar -->
<section class="features-strip" aria-label="<?php esc_attr_e('Why choose us', 'decoblnd'); ?>">
  <div class="container">
    <div class="features-grid">
      <div class="feature-item">
        <div class="feature-icon">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <div class="feature-text">
          <strong><?php esc_html_e('Secure Payment', 'decoblnd'); ?></strong>
          <span><?php esc_html_e('100% secure checkout', 'decoblnd'); ?></span>
        </div>
      </div>
      <div class="feature-item">
        <div class="feature-icon">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
        </div>
        <div class="feature-text">
          <strong><?php esc_html_e('Pan-India Delivery', 'decoblnd'); ?></strong>
          <span><?php esc_html_e('5-7 business days', 'decoblnd'); ?></span>
        </div>
      </div>
      <div class="feature-item">
        <div class="feature-icon">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        </div>
        <div class="feature-text">
          <strong><?php esc_html_e('Easy Personalisation', 'decoblnd'); ?></strong>
          <span><?php esc_html_e('Add names, photos & messages', 'decoblnd'); ?></span>
        </div>
      </div>
      <div class="feature-item">
        <div class="feature-icon">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/></svg>
        </div>
        <div class="feature-text">
          <strong><?php esc_html_e('Easy Returns', 'decoblnd'); ?></strong>
          <span><?php esc_html_e('7-day return policy', 'decoblnd'); ?></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Shop by Category -->
<section class="section-categories" aria-label="<?php esc_attr_e('Shop by Category', 'decoblnd'); ?>">
  <div class="container">
    <div class="section-header">
      <span class="section-subtitle"><?php esc_html_e('Curated Collections', 'decoblnd'); ?></span>
      <h2 class="section-title"><?php esc_html_e('Shop by Category', 'decoblnd'); ?></h2>
    </div>

    <div class="category-grid">
      <?php
      $categories = get_terms(array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'number'     => 6,
        'parent'     => 0,
        'orderby'    => 'count',
        'order'      => 'DESC',
      ));

      if (!is_wp_error($categories) && !empty($categories)) :
        foreach ($categories as $cat) :
          if ($cat->slug === 'uncategorized') continue;
          $thumb_id = get_term_meta($cat->term_id, 'thumbnail_id', true);
          $image = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'decoblnd-product') : wc_placeholder_img_src('decoblnd-product');
      ?>
        <a href="<?php echo esc_url(get_term_link($cat)); ?>" class="category-card" aria-label="<?php echo esc_attr($cat->name); ?>">
          <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($cat->name); ?>" loading="lazy">
          <div class="category-overlay">
            <span class="category-name"><?php echo esc_html($cat->name); ?></span>
            <span class="category-count"><?php printf(esc_html('%d products'), $cat->count); ?></span>
          </div>
        </a>
      <?php
        endforeach;
      endif;
      ?>
    </div>
  </div>
</section>

<!-- Featured Products -->
<section class="section-featured" aria-label="<?php esc_attr_e('Featured Products', 'decoblnd'); ?>">
  <div class="container">
    <div class="section-header">
      <span class="section-subtitle"><?php esc_html_e('Most Loved', 'decoblnd'); ?></span>
      <h2 class="section-title"><?php esc_html_e('Featured Products', 'decoblnd'); ?></h2>
      <p class="section-desc"><?php esc_html_e('Our bestsellers, chosen by happy customers across India.', 'decoblnd'); ?></p>
    </div>

    <?php
    $featured_ids = wc_get_featured_product_ids();
    if (empty($featured_ids)) {
      $featured_args = array(
        'post_type'      => 'product',
        'posts_per_page' => 8,
        'post_status'    => 'publish',
        'orderby'        => 'popularity',
        'order'          => 'DESC',
      );
    } else {
      $featured_args = array(
        'post_type'      => 'product',
        'posts_per_page' => 8,
        'post_status'    => 'publish',
        'post__in'       => $featured_ids,
        'orderby'        => 'rand',
      );
    }
    $featured_query = new WP_Query($featured_args);

    if ($featured_query->have_posts()) :
    ?>
    <ul class="products featured-products">
      <?php while ($featured_query->have_posts()) : $featured_query->the_post(); ?>
        <?php wc_get_template_part('content', 'product'); ?>
      <?php endwhile; ?>
    </ul>
    <?php
    endif;
    wp_reset_postdata();
    ?>

    <div style="text-align: center; margin-top: var(--space-8);">
      <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-secondary"><?php esc_html_e('View All Products', 'decoblnd'); ?></a>
    </div>
  </div>
</section>

<!-- Personalisation CTA -->
<section class="section-personalise" aria-label="<?php esc_attr_e('Personalisation', 'decoblnd'); ?>">
  <div class="container">
    <div class="personalise-grid">
      <div class="personalise-content">
        <span class="section-subtitle"><?php esc_html_e('Make It Special', 'decoblnd'); ?></span>
        <h2><?php esc_html_e('Add a Personal Touch', 'decoblnd'); ?></h2>
        <p><?php esc_html_e('Engrave names, upload photos, or add heartfelt messages. Every gift becomes uniquely yours with our easy personalisation options.', 'decoblnd'); ?></p>
        <ul class="personalise-features">
          <li>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-maroon)" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <?php esc_html_e('Text engraving on metal, wood & acrylic', 'decoblnd'); ?>
          </li>
          <li>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-maroon)" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <?php esc_html_e('Photo upload for custom prints', 'decoblnd'); ?>
          </li>
          <li>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-maroon)" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <?php esc_html_e('Gift messages with premium packaging', 'decoblnd'); ?>
          </li>
        </ul>
        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-primary"><?php esc_html_e('Start Personalising', 'decoblnd'); ?></a>
      </div>
      <div class="personalise-visual">
        <div class="personalise-demo">
          <div class="demo-preview">
            <div class="demo-text"><?php esc_html_e('Your Name Here', 'decoblnd'); ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Best Sellers -->
<section class="section-bestsellers" aria-label="<?php esc_attr_e('Best Sellers', 'decoblnd'); ?>">
  <div class="container">
    <div class="section-header">
      <span class="section-subtitle"><?php esc_html_e('Customer Favourites', 'decoblnd'); ?></span>
      <h2 class="section-title"><?php esc_html_e('Best Sellers', 'decoblnd'); ?></h2>
    </div>

    <?php
    $bestseller_args = array(
      'post_type'      => 'product',
      'posts_per_page' => 4,
      'post_status'    => 'publish',
      'orderby'        => 'popularity',
      'order'          => 'DESC',
    );
    $bestseller_query = new WP_Query($bestseller_args);

    if ($bestseller_query->have_posts()) :
    ?>
    <ul class="products">
      <?php while ($bestseller_query->have_posts()) : $bestseller_query->the_post(); ?>
        <?php wc_get_template_part('content', 'product'); ?>
      <?php endwhile; ?>
    </ul>
    <?php
    endif;
    wp_reset_postdata();
    ?>
  </div>
</section>

<!-- Testimonials -->
<section class="section-testimonials" aria-label="<?php esc_attr_e('Customer Reviews', 'decoblnd'); ?>">
  <div class="container">
    <div class="section-header">
      <span class="section-subtitle"><?php esc_html_e('Happy Customers', 'decoblnd'); ?></span>
      <h2 class="section-title"><?php esc_html_e('What People Say', 'decoblnd'); ?></h2>
    </div>

    <div class="testimonials-grid">
      <div class="testimonial-card">
        <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <blockquote><?php esc_html_e('"Ordered a personalised wallet for my husband. The quality is amazing and the engraving came out perfect. He loved it!"', 'decoblnd'); ?></blockquote>
        <div class="testimonial-author">
          <strong><?php esc_html_e('Priya S.', 'decoblnd'); ?></strong>
          <span><?php esc_html_e('Mumbai', 'decoblnd'); ?></span>
        </div>
      </div>

      <div class="testimonial-card">
        <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <blockquote><?php esc_html_e('"The gift wrapping was beautiful and the delivery was super fast. Will definitely order again for birthdays!"', 'decoblnd'); ?></blockquote>
        <div class="testimonial-author">
          <strong><?php esc_html_e('Rahul M.', 'decoblnd'); ?></strong>
          <span><?php esc_html_e('Delhi', 'decoblnd'); ?></span>
        </div>
      </div>

      <div class="testimonial-card">
        <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <blockquote><?php esc_html_e('"Best gifting experience online. The photo frame I ordered was exactly as shown. Great customer support too."', 'decoblnd'); ?></blockquote>
        <div class="testimonial-author">
          <strong><?php esc_html_e('Ananya K.', 'decoblnd'); ?></strong>
          <span><?php esc_html_e('Bangalore', 'decoblnd'); ?></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Newsletter -->
<section class="section-newsletter" aria-label="<?php esc_attr_e('Newsletter', 'decoblnd'); ?>">
  <div class="container">
    <div class="newsletter-content">
      <span class="section-subtitle"><?php esc_html_e('Stay Updated', 'decoblnd'); ?></span>
      <h2><?php esc_html_e('Get Gifting Inspiration', 'decoblnd'); ?></h2>
      <p><?php esc_html_e('Subscribe for new arrivals, exclusive offers, and gifting ideas.', 'decoblnd'); ?></p>
      <form class="newsletter-form" action="#" method="post">
        <input type="email" name="email" placeholder="<?php esc_attr_e('Enter your email', 'decoblnd'); ?>" required aria-label="<?php esc_attr_e('Email address', 'decoblnd'); ?>">
        <button type="submit" class="btn btn-primary"><?php esc_html_e('Subscribe', 'decoblnd'); ?></button>
      </form>
      <p class="newsletter-privacy"><?php esc_html_e('No spam, unsubscribe anytime.', 'decoblnd'); ?></p>
    </div>
  </div>
</section>

<!-- Trust Badges -->
<section class="section-trust" aria-label="<?php esc_attr_e('Trust badges', 'decoblnd'); ?>">
  <div class="container">
    <div class="trust-grid">
      <div class="trust-item">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--color-maroon)" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        <strong><?php esc_html_e('Secure Payment', 'decoblnd'); ?></strong>
        <span><?php esc_html_e('SSL encrypted', 'decoblnd'); ?></span>
      </div>
      <div class="trust-item">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--color-maroon)" stroke-width="1.5"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
        <strong><?php esc_html_e('Free Shipping', 'decoblnd'); ?></strong>
        <span><?php esc_html_e('On orders above ₹999', 'decoblnd'); ?></span>
      </div>
      <div class="trust-item">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--color-maroon)" stroke-width="1.5"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
        <strong><?php esc_html_e('Made with Love', 'decoblnd'); ?></strong>
        <span><?php esc_html_e('Handcrafted in India', 'decoblnd'); ?></span>
      </div>
      <div class="trust-item">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--color-maroon)" stroke-width="1.5"><polyline points="23 4 23 10 17 10"/><path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/></svg>
        <strong><?php esc_html_e('Easy Returns', 'decoblnd'); ?></strong>
        <span><?php esc_html_e('7-day return policy', 'decoblnd'); ?></span>
      </div>
      <div class="trust-item">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--color-maroon)" stroke-width="1.5"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
        <strong><?php esc_html_e('WhatsApp Support', 'decoblnd'); ?></strong>
        <span><?php esc_html_e('Chat with us', 'decoblnd'); ?></span>
      </div>
    </div>
  </div>
</section>

<style>
/* Homepage specific styles */
.announcement-bar {
  background: var(--color-maroon);
  color: var(--color-white);
  padding: var(--space-2) 0;
  text-align: center;
  font-size: var(--fs-xs);
  letter-spacing: var(--ls-wide);
}
.hero-section .hero-slide {
  min-height: 70vh;
  display: flex;
  align-items: center;
  background-size: cover;
  background-position: center;
  position: relative;
}
.hero-section .hero-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(111,29,47,0.85) 0%, rgba(111,29,47,0.5) 50%, transparent 100%);
}
.hero-section .hero-content {
  position: relative;
  z-index: 2;
  max-width: 600px;
  color: var(--color-white);
  padding: var(--space-16) 0;
}
.hero-section .hero-tag {
  font-size: var(--fs-xs);
  text-transform: uppercase;
  letter-spacing: var(--ls-widest);
  opacity: 0.9;
}
.hero-section .hero-title {
  font-family: var(--font-heading);
  font-size: var(--fs-5xl);
  font-weight: var(--fw-bold);
  line-height: var(--lh-tight);
  margin: var(--space-4) 0 var(--space-6);
  color: var(--color-white);
}
.hero-section .hero-desc {
  font-size: var(--fs-md);
  line-height: var(--lh-relaxed);
  margin-bottom: var(--space-8);
  opacity: 0.9;
}
.hero-section .hero-cta {
  display: flex;
  gap: var(--space-4);
  flex-wrap: wrap;
}
.btn-white { background: var(--color-white); color: var(--color-maroon); border-color: var(--color-white); }
.btn-white:hover { background: var(--color-cream); border-color: var(--color-cream); }
.btn-outline-white { background: transparent; color: var(--color-white); border-color: var(--color-white); }
.btn-outline-white:hover { background: var(--color-white); color: var(--color-maroon); }

.features-strip {
  background: var(--color-white);
  padding: var(--space-6) 0;
  border-bottom: var(--border-thin);
}
.features-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: var(--space-6);
}
.features-strip .feature-item {
  display: flex;
  align-items: center;
  gap: var(--space-3);
}
.features-strip .feature-icon {
  flex-shrink: 0;
  color: var(--color-maroon);
}
.features-strip .feature-text {
  display: flex;
  flex-direction: column;
}
.features-strip .feature-text strong {
  font-size: var(--fs-sm);
  font-weight: var(--fw-semibold);
}
.features-strip .feature-text span {
  font-size: var(--fs-xs);
  color: var(--color-gray-500);
}

.section-categories, .section-featured, .section-bestsellers, .section-testimonials {
  padding: var(--space-16) 0;
}
.section-categories { background: var(--color-cream); }
.section-featured { background: var(--color-ivory); }
.section-bestsellers { background: var(--color-white); }
.section-testimonials { background: var(--color-blush); }

.personalise-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: var(--space-12);
  align-items: center;
}
.personalise-content .section-subtitle {
  font-size: var(--fs-xs);
  text-transform: uppercase;
  letter-spacing: var(--ls-widest);
  color: var(--color-maroon);
  display: block;
  margin-bottom: var(--space-3);
}
.personalise-content h2 {
  font-family: var(--font-heading);
  font-size: var(--fs-3xl);
  margin-bottom: var(--space-4);
}
.personalise-content p {
  color: var(--color-gray-600);
  margin-bottom: var(--space-6);
}
.personalise-features {
  list-style: none;
  margin-bottom: var(--space-8);
}
.personalise-features li {
  display: flex;
  align-items: center;
  gap: var(--space-3);
  margin-bottom: var(--space-3);
  font-size: var(--fs-sm);
}
.personalise-demo {
  background: var(--color-white);
  border-radius: var(--radius-lg);
  padding: var(--space-12);
  text-align: center;
  box-shadow: var(--shadow-lg);
}
.demo-preview {
  border: 2px dashed var(--color-gray-300);
  border-radius: var(--radius-md);
  padding: var(--space-8);
}
.demo-text {
  font-family: var(--font-heading);
  font-size: var(--fs-3xl);
  color: var(--color-maroon);
  font-style: italic;
}

.section-newsletter {
  background: var(--color-charcoal);
  color: var(--color-white);
  padding: var(--space-16) 0;
  text-align: center;
}
.section-newsletter .section-subtitle {
  font-size: var(--fs-xs);
  text-transform: uppercase;
  letter-spacing: var(--ls-widest);
  color: var(--color-gray-400);
  display: block;
  margin-bottom: var(--space-3);
}
.section-newsletter h2 {
  font-family: var(--font-heading);
  font-size: var(--fs-3xl);
  color: var(--color-white);
  margin-bottom: var(--space-4);
}
.section-newsletter p {
  color: var(--color-gray-400);
  margin-bottom: var(--space-6);
}
.newsletter-form {
  display: flex;
  max-width: 500px;
  margin: 0 auto;
  gap: var(--space-2);
}
.newsletter-form input[type="email"] {
  flex: 1;
  padding: var(--space-3) var(--space-4);
  border: 1px solid rgba(255,255,255,0.3);
  border-radius: var(--radius-sm);
  background: rgba(255,255,255,0.1);
  color: var(--color-white);
  font-size: var(--fs-sm);
}
.newsletter-form input::placeholder { color: var(--color-gray-500); }
.newsletter-privacy {
  font-size: var(--fs-xs);
  color: var(--color-gray-500);
  margin-top: var(--space-3);
}

.testimonials-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: var(--space-8);
}
.testimonial-card {
  background: var(--color-white);
  padding: var(--space-8);
  border-radius: var(--radius-md);
  box-shadow: var(--shadow-sm);
}
.testimonial-stars {
  color: var(--color-warning);
  font-size: var(--fs-lg);
  margin-bottom: var(--space-4);
  letter-spacing: 2px;
}
.testimonial-card blockquote {
  font-size: var(--fs-sm);
  line-height: var(--lh-relaxed);
  color: var(--color-gray-700);
  margin-bottom: var(--space-6);
  font-style: italic;
}
.testimonial-author {
  display: flex;
  flex-direction: column;
}
.testimonial-author strong {
  font-size: var(--fs-sm);
}
.testimonial-author span {
  font-size: var(--fs-xs);
  color: var(--color-gray-500);
}

.section-trust {
  padding: var(--space-12) 0;
  border-top: var(--border-thin);
}
.trust-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: var(--space-6);
  text-align: center;
}
.trust-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: var(--space-2);
}
.trust-item strong {
  font-size: var(--fs-sm);
}
.trust-item span {
  font-size: var(--fs-xs);
  color: var(--color-gray-500);
}

@media (max-width: 1024px) {
  .hero-section .hero-title { font-size: var(--fs-4xl); }
  .features-grid { grid-template-columns: repeat(2, 1fr); }
  .testimonials-grid { grid-template-columns: 1fr; }
  .trust-grid { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 768px) {
  .hero-section .hero-slide { min-height: 50vh; }
  .hero-section .hero-title { font-size: var(--fs-3xl); }
  .hero-section .hero-cta { flex-direction: column; }
  .hero-section .hero-cta .btn { width: 100%; }
  .features-grid { grid-template-columns: 1fr; }
  .personalise-grid { grid-template-columns: 1fr; }
  .trust-grid { grid-template-columns: repeat(2, 1fr); }
}
</style>

<?php
get_footer();

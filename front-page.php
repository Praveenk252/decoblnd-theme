<?php get_header(); ?>
<?php if (get_theme_mod('decoblnd_announcement_enabled', 1)) : ?>
<div class="announcement-bar" style="background: <?php echo esc_attr(get_theme_mod('decoblnd_announcement_bg_color', '#6F1D2F')); ?>">
  <div class="container"><p><span class="announcement-text"><?php echo esc_html(get_theme_mod('decoblnd_announcement_text', 'Free Pan-India Shipping on orders above Rs.999')); ?></span></p></div>
</div>
<?php endif; ?>

<section class="hero-section">
  <div class="hero-carousel" id="hero-carousel">
    <?php
    $slides = array();
    $img1 = get_theme_mod('decoblnd_hero_image', '');
    $img2 = get_theme_mod('decoblnd_hero_image_2', '');
    $img3 = get_theme_mod('decoblnd_hero_image_3', '');
    if ($img1) $slides[] = $img1;
    if ($img2) $slides[] = $img2;
    if ($img3) $slides[] = $img3;
    if (empty($slides)) $slides[] = get_template_directory_uri() . '/img/hero-default.jpg';
    ?>
    <?php foreach ($slides as $idx => $slide_img) : ?>
      <div class="hero-slide <?php echo $idx === 0 ? 'active' : ''; ?>" style="background-image: url('<?php echo esc_url($slide_img); ?>');">
        <div class="hero-overlay"></div>
      </div>
    <?php endforeach; ?>
    <?php if (count($slides) > 1) : ?>
      <button class="hero-nav hero-prev" aria-label="Previous slide">&#8249;</button>
      <button class="hero-nav hero-next" aria-label="Next slide">&#8250;</button>
      <div class="hero-dots">
        <?php foreach ($slides as $idx => $s) : ?>
          <span class="hero-dot <?php echo $idx === 0 ? 'active' : ''; ?>" data-index="<?php echo $idx; ?>"></span>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
  <div class="container">
    <div class="hero-content">
      <span class="hero-tag">Handcrafted in India</span>
      <h1 class="hero-title"><?php echo esc_html(get_theme_mod('decoblnd_hero_title', 'Personalised Gifts That Tell Your Story')); ?></h1>
      <p class="hero-desc"><?php echo esc_html(get_theme_mod('decoblnd_hero_desc', 'Unique customised gifts for every occasion.')); ?></p>
      <div class="hero-cta">
        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-white">Shop Bestsellers</a>
        <a href="<?php echo esc_url(home_url('/collections/')); ?>" class="btn btn-outline-white">Explore Collections</a>
      </div>
      <div class="hero-social-proof">
        <div class="hero-avatars"><span class="avatar-circle">P</span><span class="avatar-circle">R</span><span class="avatar-circle">A</span><span class="avatar-circle">+</span></div>
        <span>2,500+ happy customers across India</span>
      </div>
    </div>
  </div>
</section>
<section class="section-occasion">
  <div class="container">
    <div class="section-header">
      <span class="section-subtitle">Find the Perfect Gift</span>
      <h2 class="section-title">Shop by Occasion</h2>
    </div>
    <div class="occasion-grid">
      <?php
      $occasions = get_terms(array('taxonomy' => 'product_cat', 'hide_empty' => true, 'number' => 6, 'parent' => 0, 'orderby' => 'count', 'order' => 'DESC'));
      if (!is_wp_error($occasions) && !empty($occasions)) :
        foreach ($occasions as $cat) :
          if ($cat->slug === 'uncategorized') continue;
          $thumb_id = get_term_meta($cat->term_id, 'thumbnail_id', true);
          $image = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'decoblnd-product') : wc_placeholder_img_src('decoblnd-product');
      ?>
        <a href="<?php echo esc_url(get_term_link($cat)); ?>" class="occasion-card">
          <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($cat->name); ?>" loading="lazy">
          <div class="occasion-label"><?php echo esc_html($cat->name); ?></div>
        </a>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<section class="section-bestsellers">
  <div class="container">
    <div class="section-header">
      <span class="section-subtitle">Most Loved by Customers</span>
      <h2 class="section-title">Bestsellers</h2>
      <p class="section-desc">The gifts people cannot stop ordering.</p>
    </div>
    <?php
    $best = new WP_Query(array('post_type' => 'product', 'posts_per_page' => 8, 'post_status' => 'publish', 'orderby' => 'popularity', 'order' => 'DESC'));
    if ($best->have_posts()) :
    ?>
    <ul class="products">
      <?php while ($best->have_posts()) : $best->the_post(); wc_get_template_part('content', 'product'); endwhile; ?>
    </ul>
    <div style="text-align:center;margin-top:var(--space-8);">
      <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-primary">View All Products</a>
    </div>
    <?php endif; wp_reset_postdata(); ?>
  </div>
</section>

<section class="section-personalise">
  <div class="container">
    <div class="personalise-grid">
      <div class="personalise-content">
        <span class="section-subtitle">Make It Uniquely Yours</span>
        <h2>Add a Personal Touch</h2>
        <p>Engrave names, upload photos, or add heartfelt messages. Every gift becomes one-of-a-kind.</p>
        <ul class="personalise-features">
          <li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-maroon)" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> Text engraving on metal, wood &amp; acrylic</li>
          <li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-maroon)" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> Photo upload for custom prints</li>
          <li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-maroon)" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> Gift messages with premium packaging</li>
        </ul>
        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-primary">Start Personalising</a>
      </div>
      <div class="personalise-visual">
        <div class="personalise-demo"><div class="demo-preview"><div class="demo-text">Your Name Here</div></div></div>
      </div>
    </div>
  </div>
</section>
<section class="section-reviews">
  <div class="container">
    <div class="section-header">
      <span class="section-subtitle">Trusted by 2,500+ Customers</span>
      <h2 class="section-title">What People Say</h2>
      <div class="rating-summary">
        <div class="star-rating-display">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="#F59E0B" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          <svg width="20" height="20" viewBox="0 0 24 24" fill="#F59E0B" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          <svg width="20" height="20" viewBox="0 0 24 24" fill="#F59E0B" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          <svg width="20" height="20" viewBox="0 0 24 24" fill="#F59E0B" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          <svg width="20" height="20" viewBox="0 0 24 24" fill="#F59E0B" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        </div>
        <span>4.8 out of 5 based on 2,500+ reviews</span>
      </div>
    </div>
    <div class="testimonials-grid">
      <div class="testimonial-card">
        <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <blockquote>Ordered a personalised wallet for my husband. The quality is amazing and the engraving came out perfect.</blockquote>
        <div class="testimonial-author"><strong>Priya S.</strong><span>Mumbai</span></div>
      </div>
      <div class="testimonial-card">
        <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <blockquote>The gift wrapping was beautiful and the delivery was super fast. Will definitely order again!</blockquote>
        <div class="testimonial-author"><strong>Rahul M.</strong><span>Delhi</span></div>
      </div>
      <div class="testimonial-card">
        <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <blockquote>Best gifting experience online. The photo frame was exactly as shown. Great support too.</blockquote>
        <div class="testimonial-author"><strong>Ananya K.</strong><span>Bangalore</span></div>
      </div>
    </div>
  </div>
</section>

<section class="section-brand-story">
  <div class="container">
    <div class="brand-story-grid">
      <div class="brand-story-content">
        <span class="section-subtitle">Our Story</span>
        <h2>Why DecoBlnd?</h2>
        <p>We believe every gift should feel personal. Thats why every product can be customised with names, photos, or messages.</p>
        <div class="brand-stats">
          <div class="stat"><strong>2,500+</strong><span>Happy Customers</span></div>
          <div class="stat"><strong>500+</strong><span>Products Delivered</span></div>
          <div class="stat"><strong>4.8/5</strong><span>Average Rating</span></div>
          <div class="stat"><strong>100%</strong><span>Made in India</span></div>
        </div>
      </div>
      <div class="brand-story-visual">
        <div class="brand-values">
          <div class="value-item"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--color-maroon)" stroke-width="1.5"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg><strong>Made with Love</strong><span>Every product handcrafted with care</span></div>
          <div class="value-item"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--color-maroon)" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg><strong>Quality Guaranteed</strong><span>Premium materials that last</span></div>
          <div class="value-item"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--color-maroon)" stroke-width="1.5"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg><strong>Pan-India Delivery</strong><span>Fast &amp; free shipping above Rs.999</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section-newsletter">
  <div class="container">
    <div class="newsletter-content">
      <span class="section-subtitle">Stay Updated</span>
      <h2>Get 10% Off Your First Order</h2>
      <p>Subscribe for new arrivals, exclusive offers, and gifting ideas.</p>
      <form class="newsletter-form" action="#" method="post">
        <input type="email" name="email" placeholder="Enter your email" required>
        <button type="submit" class="btn btn-primary">Subscribe &amp; Save</button>
      </form>
    </div>
  </div>
</section>
<?php get_footer(); ?>
<style>
.hero-section { position: relative; }
.hero-carousel { position: relative; height: 75vh; min-height: 500px; }
.hero-slide { position: absolute; inset: 0; opacity: 0; transition: opacity 0.8s ease; background-size: cover; background-position: center; }
.hero-slide.active { opacity: 1; }
.hero-overlay { position: absolute; inset: 0; background: linear-gradient(135deg, rgba(111,29,47,0.88) 0%, rgba(111,29,47,0.5) 50%, transparent 100%); z-index: 1; }
.hero-section > .container { position: absolute; left: 0; right: 0; top: 0; bottom: 0; display: flex; align-items: center; z-index: 3; pointer-events: none; }
.hero-section > .container > * { pointer-events: auto; }
.hero-content { max-width: 640px; color: var(--color-white); }
.hero-tag { font-size: var(--fs-xs); text-transform: uppercase; letter-spacing: var(--ls-widest); opacity: 0.9; display: block; margin-bottom: var(--space-3); }
.hero-title { font-family: var(--font-heading); font-size: clamp(2rem, 5vw, 3.5rem); font-weight: var(--fw-bold); line-height: var(--lh-tight); margin: 0 0 var(--space-6); color: var(--color-white); }
.hero-desc { font-size: var(--fs-md); line-height: var(--lh-relaxed); margin-bottom: var(--space-8); opacity: 0.9; }
.hero-cta { display: flex; gap: var(--space-4); flex-wrap: wrap; margin-bottom: var(--space-8); }
.btn-white { background: var(--color-white); color: var(--color-maroon); border-color: var(--color-white); }
.btn-white:hover { background: var(--color-cream); border-color: var(--color-cream); color: var(--color-maroon); }
.btn-outline-white { background: transparent; color: var(--color-white); border-color: var(--color-white); }
.btn-outline-white:hover { background: var(--color-white); color: var(--color-maroon); }
.hero-social-proof { display: flex; align-items: center; gap: var(--space-3); font-size: var(--fs-sm); opacity: 0.9; }
.hero-avatars { display: flex; }
.avatar-circle { width: 32px; height: 32px; border-radius: 50%; background: var(--color-cream); color: var(--color-maroon); display: flex; align-items: center; justify-content: center; font-size: var(--fs-xs); font-weight: var(--fw-bold); border: 2px solid var(--color-white); margin-left: -8px; }
.avatar-circle:first-child { margin-left: 0; }

.hero-nav { position: absolute; top: 50%; transform: translateY(-50%); z-index: 5; background: rgba(255,255,255,0.2); backdrop-filter: blur(4px); border: none; color: white; width: 48px; height: 48px; border-radius: 50%; font-size: 24px; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; }
.hero-nav:hover { background: rgba(255,255,255,0.4); }
.hero-prev { left: 20px; }
.hero-next { right: 20px; }
.hero-dots { position: absolute; bottom: 24px; left: 50%; transform: translateX(-50%); z-index: 5; display: flex; gap: 8px; }
.hero-dot { width: 10px; height: 10px; border-radius: 50%; background: rgba(255,255,255,0.4); cursor: pointer; transition: all 0.3s; }
.hero-dot.active { background: var(--color-white); transform: scale(1.2); }

.section-occasion, .section-bestsellers, .section-reviews, .section-brand-story { padding: var(--space-16) 0; }
.section-occasion { background: var(--color-ivory); }
.section-bestsellers { background: var(--color-white); }
.section-reviews { background: var(--color-blush); }
.section-brand-story { background: var(--color-cream); }
.section-newsletter { background: var(--color-charcoal); color: var(--color-white); padding: var(--space-16) 0; text-align: center; }
.section-newsletter h2 { color: var(--color-white); }
.section-newsletter .section-subtitle { color: var(--color-gray-400); }
.section-header { text-align: center; margin-bottom: var(--space-10); }
.section-subtitle { font-size: var(--fs-xs); text-transform: uppercase; letter-spacing: var(--ls-widest); color: var(--color-maroon); display: block; margin-bottom: var(--space-3); }
.section-title { font-family: var(--font-heading); font-size: var(--fs-3xl); margin-bottom: var(--space-4); }
.section-desc { color: var(--color-gray-600); max-width: 500px; margin: 0 auto; }
.occasion-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: var(--space-4); }
.occasion-card { position: relative; border-radius: var(--radius-lg); overflow: hidden; aspect-ratio: 4/3; display: block; }
.occasion-card img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
.occasion-card:hover img { transform: scale(1.08); }
.occasion-label { position: absolute; bottom: 0; left: 0; right: 0; padding: var(--space-6) var(--space-4); background: linear-gradient(transparent, rgba(0,0,0,0.7)); color: var(--color-white); font-weight: var(--fw-semibold); font-size: var(--fs-md); }
.personalise-grid { display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-12); align-items: center; }
.personalise-content .section-subtitle { text-align: left; }
.personalise-content h2 { font-family: var(--font-heading); font-size: var(--fs-3xl); margin-bottom: var(--space-4); }
.personalise-content p { color: var(--color-gray-600); margin-bottom: var(--space-6); }
.personalise-features { list-style: none; margin-bottom: var(--space-8); }
.personalise-features li { display: flex; align-items: center; gap: var(--space-3); margin-bottom: var(--space-3); font-size: var(--fs-sm); }
.personalise-demo { background: var(--color-white); border-radius: var(--radius-lg); padding: var(--space-12); text-align: center; box-shadow: var(--shadow-lg); }
.demo-preview { border: 2px dashed var(--color-gray-300); border-radius: var(--radius-md); padding: var(--space-8); }
.demo-text { font-family: var(--font-heading); font-size: var(--fs-3xl); color: var(--color-maroon); font-style: italic; }
.testimonials-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: var(--space-8); }
.testimonial-card { background: var(--color-white); padding: var(--space-8); border-radius: var(--radius-md); box-shadow: var(--shadow-sm); }
.testimonial-stars { color: #F59E0B; font-size: var(--fs-lg); margin-bottom: var(--space-4); letter-spacing: 2px; }
.testimonial-card blockquote { font-size: var(--fs-sm); line-height: var(--lh-relaxed); color: var(--color-gray-700); margin-bottom: var(--space-6); font-style: italic; }
.testimonial-author { display: flex; flex-direction: column; }
.testimonial-author strong { font-size: var(--fs-sm); }
.testimonial-author span { font-size: var(--fs-xs); color: var(--color-gray-500); }
.rating-summary { display: flex; align-items: center; gap: var(--space-3); justify-content: center; margin-top: var(--space-4); font-size: var(--fs-sm); color: var(--color-gray-600); }
.brand-story-grid { display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-12); align-items: center; }
.brand-story-content .section-subtitle { text-align: left; }
.brand-story-content h2 { font-family: var(--font-heading); font-size: var(--fs-3xl); margin-bottom: var(--space-4); }
.brand-story-content p { color: var(--color-gray-600); margin-bottom: var(--space-8); }
.brand-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: var(--space-6); }
.stat { text-align: center; }
.stat strong { display: block; font-size: var(--fs-2xl); color: var(--color-maroon); font-family: var(--font-heading); }
.stat span { font-size: var(--fs-xs); color: var(--color-gray-500); }
.brand-values { display: flex; flex-direction: column; gap: var(--space-6); }
.value-item { display: flex; align-items: flex-start; gap: var(--space-3); }
.value-item svg { flex-shrink: 0; margin-top: 2px; }
.value-item strong { display: block; font-size: var(--fs-sm); margin-bottom: 2px; }
.value-item span { font-size: var(--fs-xs); color: var(--color-gray-500); }
.newsletter-content { max-width: 500px; margin: 0 auto; }
.newsletter-form { display: flex; gap: var(--space-2); margin-top: var(--space-6); }
.newsletter-form input[type="email"] { flex: 1; padding: var(--space-3) var(--space-4); border: 1px solid rgba(255,255,255,0.3); border-radius: var(--radius-sm); background: rgba(255,255,255,0.1); color: var(--color-white); font-size: var(--fs-sm); }
.newsletter-form input::placeholder { color: var(--color-gray-500); }
@media (max-width: 768px) {
  .hero-carousel { min-height: 60vh; }
  .occasion-grid { grid-template-columns: repeat(2, 1fr); }
  .personalise-grid, .brand-story-grid { grid-template-columns: 1fr; }
  .testimonials-grid { grid-template-columns: 1fr; }
  .brand-stats { grid-template-columns: repeat(2, 1fr); }
  .hero-nav { width: 36px; height: 36px; font-size: 18px; }
}
</style>

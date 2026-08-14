<?php
/**
 * DecoBlnd Theme Functions
 *
 * @package DecoBlnd
 * @version 1.0.0
 */

$the_theme = wp_get_theme();
define('DECOBLND_VERSION', $the_theme->get('Version'));

add_action('after_setup_theme', 'decoblnd_setup');

function decoblnd_setup() {
    load_theme_textdomain('decoblnd', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 250,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array('site-title', 'site-description'),
    ));
    add_theme_support('custom-background');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form', 'gallery', 'caption'));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');

    set_post_thumbnail_size(600, 600, true);
    add_image_size('decoblnd-product', 600, 600, true);
    add_image_size('decoblnd-product-thumb', 300, 300, true);
    add_image_size('decoblnd-hero', 1920, 800, true);
    add_image_size('decoblnd-blog', 800, 450, true);

    register_nav_menus(array(
        'primary'  => esc_html__('Primary Menu', 'decoblnd'),
        'footer_1' => esc_html__('Footer Column 1', 'decoblnd'),
        'footer_2' => esc_html__('Footer Column 2', 'decoblnd'),
        'footer_3' => esc_html__('Footer Column 3', 'decoblnd'),
    ));

    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    $GLOBALS['content_width'] = 1200;
}

add_action('wp_enqueue_scripts', 'decoblnd_enqueue_assets');

function decoblnd_enqueue_assets() {
    wp_enqueue_style('decoblnd-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,700&family=Poppins:wght@300;400;500;600;700&display=swap',
        array(), null
    );

    wp_enqueue_style('decoblnd-tokens', get_template_directory_uri() . '/css/tokens.css', array(), DECOBLND_VERSION);
    wp_enqueue_style('decoblnd-base', get_template_directory_uri() . '/css/base.css', array('decoblnd-tokens'), DECOBLND_VERSION);
    wp_enqueue_style('decoblnd-components', get_template_directory_uri() . '/css/components.css', array('decoblnd-base'), DECOBLND_VERSION);
    wp_enqueue_style('decoblnd-woocommerce', get_template_directory_uri() . '/css/woocommerce.css', array('decoblnd-components'), DECOBLND_VERSION);
    wp_enqueue_style('decoblnd-style', get_stylesheet_uri(), array('decoblnd-woocommerce'), DECOBLND_VERSION);

    wp_enqueue_script('decoblnd-navigation', get_template_directory_uri() . '/js/navigation.js', array(), DECOBLND_VERSION, true);
    wp_enqueue_script('decoblnd-main', get_template_directory_uri() . '/js/main.js', array('decoblnd-navigation'), DECOBLND_VERSION, true);

    wp_localize_script('decoblnd-main', 'decoblnd_ajax', array(
        'url'   => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('decoblnd_nonce'),
    ));

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}

add_action('widgets_init', 'decoblnd_widgets_init');

function decoblnd_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Sidebar', 'decoblnd'),
        'id'            => 'sidebar',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Shop Sidebar', 'decoblnd'),
        'id'            => 'shop-sidebar',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer Column 1', 'decoblnd'),
        'id'            => 'footer-1',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer Column 2', 'decoblnd'),
        'id'            => 'footer-2',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer Column 3', 'decoblnd'),
        'id'            => 'footer-3',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}

if (class_exists('WooCommerce')) {
    add_filter('woocommerce_add_to_cart_fragments', 'decoblnd_cart_fragment');

    function decoblnd_cart_fragment($fragments) {
        ob_start();
        ?>
        <a class="cart-link" href="<?php echo esc_url(wc_get_cart_url()); ?>">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
            <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
        </a>
        <?php
        $fragments['a.cart-link'] = ob_get_clean();
        return $fragments;
    }

    function decoblnd_products_per_page() {
        return 24;
    }
    add_filter('loop_shop_per_page', 'decoblnd_products_per_page');

    function decoblnd_products_columns() {
        return 3;
    }
    add_filter('loop_shop_columns', 'decoblnd_products_columns');

    add_filter('woocommerce_output_related_products_args', 'decoblnd_related_products_args');
    function decoblnd_related_products_args($args) {
        $args['posts_per_page'] = 4;
        $args['columns'] = 4;
        return $args;
    }
}

function decoblnd_customize_register($wp_customize) {
    $wp_customize->add_section('decoblnd_contact', array(
        'title'    => esc_html__('Contact Info', 'decoblnd'),
        'priority' => 30,
    ));

    $wp_customize->add_setting('decoblnd_phone', array('default' => '+91 98765 43210', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('decoblnd_phone', array('label' => 'Phone Number', 'section' => 'decoblnd_contact', 'type' => 'text'));

    $wp_customize->add_setting('decoblnd_email', array('default' => 'hello@decoblnd.com', 'sanitize_callback' => 'sanitize_email'));
    $wp_customize->add_control('decoblnd_email', array('label' => 'Email Address', 'section' => 'decoblnd_contact', 'type' => 'email'));

    $wp_customize->add_setting('decoblnd_whatsapp', array('default' => '+91 98765 43210', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('decoblnd_whatsapp', array('label' => 'WhatsApp Number', 'section' => 'decoblnd_contact', 'type' => 'text'));

    $wp_customize->add_section('decoblnd_social', array(
        'title'    => esc_html__('Social Media', 'decoblnd'),
        'priority' => 35,
    ));

    $socials = array('facebook', 'instagram', 'pinterest', 'youtube', 'twitter');
    foreach ($socials as $social) {
        $wp_customize->add_setting('decoblnd_' . $social, array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
        $wp_customize->add_control('decoblnd_' . $social, array('label' => ucfirst($social) . ' URL', 'section' => 'decoblnd_social', 'type' => 'url'));
    }
}
add_action('customize_register', 'decoblnd_customize_register');

function decoblnd_social_links() {
    $socials = array('facebook', 'instagram', 'pinterest', 'youtube', 'twitter');
    $icons = array(
        'facebook'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>',
        'instagram' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
        'pinterest' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 01.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.632-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>',
        'youtube'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
        'twitter'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
    );

    echo '<div class="social-links">';
    foreach ($socials as $social) {
        $url = get_theme_mod('decoblnd_' . $social, '');
        if ($url) {
            printf('<a href="%s" target="_blank" rel="noopener noreferrer" aria-label="%s" class="social-link">%s</a>', esc_url($url), esc_attr(ucfirst($social)), $icons[$social]);
        }
    }
    echo '</div>';
}

function decoblnd_breadcrumb() {
    if (function_exists('yoast_breadcrumb')) {
        yoast_breadcrumb('<nav class="decoblnd-breadcrumb" aria-label="Breadcrumb"><div class="container">', '</div></nav>');
    } elseif (is_woocommerce()) {
        woocommerce_breadcrumb();
    }
}

function decoblnd_skip_link() {
    echo '<a class="skip-link screen-reader-text" href="#main-content">' . esc_html__('Skip to content', 'decoblnd') . '</a>';
}
add_action('wp_body_open', 'decoblnd_skip_link', 5);

function decoblnd_body_classes($classes) {
    if (is_singular()) {
        $classes[] = 'singular';
    }
    if (class_exists('WooCommerce')) {
        $classes[] = 'woocommerce-active';
    }
    if (is_front_page() && is_home()) {
        $classes[] = 'front-page';
    }
    return $classes;
}
add_filter('body_class', 'decoblnd_body_classes');

function decoblnd_pingback_header() {
    if (is_singular() && pings_open()) {
        printf('<link rel="pingback" href="%s">' . "\n", esc_url(get_bloginfo('pingback_url')));
    }
}
add_action('wp_head', 'decoblnd_pingback_header');

function decoblnd_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'decoblnd_excerpt_length', 999);

function decoblnd_excerpt_more($more) {
    return '&hellip;';
}
add_filter('excerpt_more', 'decoblnd_excerpt_more');

// =============================================
// SEO ENHANCEMENTS
// =============================================

/**
 * Add Schema.org structured data for WooCommerce products
 */
add_action('wp_head', 'decoblnd_schema_markup', 1);
function decoblnd_schema_markup() {
    if (is_product()) {
        global $product;
        $schema = array(
            '@context'    => 'https://schema.org',
            '@type'       => 'Product',
            'name'        => $product->get_name(),
            'description' => wp_strip_all_tags($product->get_short_description()),
            'url'         => get_permalink(),
        );

        if (has_post_thumbnail()) {
            $image = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
            if ($image) {
                $schema['image'] = $image[0];
            }
        }

        if ($product->get_sku()) {
            $schema['sku'] = $product->get_sku();
        }

        $schema['offers'] = array(
            '@type'           => 'Offer',
            'price'           => $product->get_price(),
            'priceCurrency'   => 'INR',
            'availability'    => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'url'             => get_permalink(),
        );

        $rating = $product->get_average_rating();
        if ($rating > 0) {
            $schema['aggregateRating'] = array(
                '@type'       => 'AggregateRating',
                'ratingValue' => $rating,
                'reviewCount' => $product->get_rating_count(),
            );
        }

        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
    }

    if (is_shop()) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type'    => 'CollectionPage',
            'name'     => get_the_title(),
            'url'      => get_permalink(),
        );
        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
    }
}

/**
 * Add Open Graph meta tags
 */
add_action('wp_head', 'decoblnd_open_graph_meta', 1);
function decoblnd_open_graph_meta() {
    if (is_product()) {
        global $product;
        $image = '';
        if (has_post_thumbnail()) {
            $image = wp_get_attachment_url(get_post_thumbnail_id());
        }
        ?>
        <meta property="og:title" content="<?php echo esc_attr($product->get_name()); ?>">
        <meta property="og:description" content="<?php echo esc_attr(wp_strip_all_tags($product->get_short_description())); ?>">
        <meta property="og:type" content="product">
        <meta property="og:url" content="<?php echo esc_url(get_permalink()); ?>">
        <?php if ($image) : ?>
          <meta property="og:image" content="<?php echo esc_url($image); ?>">
        <?php endif; ?>
        <meta property="product:price:amount" content="<?php echo esc_attr($product->get_price()); ?>">
        <meta property="product:price:currency" content="INR">
        <?php
    }
}

/**
 * Add preconnect for Google Fonts
 */
add_action('wp_head', 'decoblnd_resource_hints', 1);
function decoblnd_resource_hints() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}

// =============================================
// PERFORMANCE OPTIMIZATIONS
// =============================================

/**
 * Dequeue unnecessary WordPress defaults
 */
add_action('wp_enqueue_scripts', 'decoblnd_cleanup_head', 99);
function decoblnd_cleanup_head() {
    // Remove jQuery migrate (if not needed)
    if (!is_admin()) {
        wp_deregister_script('jquery');
    }
    // Remove emoji scripts
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
}

/**
 * Add async/defer to scripts
 */
add_filter('script_loader_tag', 'decoblnd_add_defer', 10, 3);
function decoblnd_add_defer($tag, $handle, $src) {
    $defer_scripts = array('decoblnd-navigation', 'decoblnd-main');
    if (in_array($handle, $defer_scripts)) {
        return str_replace(' src', ' defer src', $tag);
    }
    return $tag;
}

/**
 * Remove query strings from static resources
 */
add_filter('style_loader_src', 'decoblnd_remove_query_strings', 10, 2);
add_filter('script_loader_src', 'decoblnd_remove_query_strings', 10, 2);
function decoblnd_remove_query_strings($src) {
    if (strpos($src, '?ver=')) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}

/**
 * Add theme support for selective refresh
 */
add_theme_support('customize-selective-refresh-widgets');

// =============================================
// PERSONALISATION SYSTEM
// =============================================

/**
 * Add personalisation fields to WooCommerce product data
 */
add_filter('woocommerce_product_data_tabs', 'decoblnd_personalisation_tab');
function decoblnd_personalisation_tab($tabs) {
    $tabs['decoblnd_personalisation'] = array(
        'label'  => __('Personalisation', 'decoblnd'),
        'target' => 'decoblnd_personalisation_data',
        'class'  => array(),
    );
    return $tabs;
}

add_action('woocommerce_product_data_panels', 'decoblnd_personalisation_panel');
function decoblnd_personalisation_panel() {
    global $post;
    ?>
    <div id="decoblnd_personalisation_data" class="panel wc-metaboxes-wrapper">
        <p class="form-field">
            <label for="decoblnd_enable_personalisation"><?php _e('Enable Personalisation', 'decoblnd'); ?></label>
            <input type="checkbox" name="decoblnd_enable_personalisation" id="decoblnd_enable_personalisation" value="1" <?php checked(get_post_meta($post->ID, '_decoblnd_enable_personalisation', true), '1'); ?>>
            <span class="description"><?php _e('Allow customers to add personalisation to this product.', 'decoblnd'); ?></span>
        </p>

        <p class="form-field">
            <label for="decoblnd_personalisation_type"><?php _e('Personalisation Type', 'decoblnd'); ?></label>
            <select name="decoblnd_personalisation_type" id="decoblnd_personalisation_type">
                <option value="text" <?php selected(get_post_meta($post->ID, '_decoblnd_personalisation_type', true), 'text'); ?>><?php _e('Text Engraving', 'decoblnd'); ?></option>
                <option value="image" <?php selected(get_post_meta($post->ID, '_decoblnd_personalisation_type', true), 'image'); ?>><?php _e('Image Upload', 'decoblnd'); ?></option>
                <option value="both" <?php selected(get_post_meta($post->ID, '_decoblnd_personalisation_type', true), 'both'); ?>><?php _e('Text + Image', 'decoblnd'); ?></option>
                <option value="gift" <?php selected(get_post_meta($post->ID, '_decoblnd_personalisation_type', true), 'gift'); ?>><?php _e('Gift Message Only', 'decoblnd'); ?></option>
            </select>
        </p>

        <p class="form-field">
            <label for="decoblnd_max_chars"><?php _e('Max Characters', 'decoblnd'); ?></label>
            <input type="number" name="decoblnd_max_chars" id="decoblnd_max_chars" value="<?php echo esc_attr(get_post_meta($post->ID, '_decoblnd_max_chars', true) ?: '50'); ?>" min="1" max="200">
        </p>

        <p class="form-field">
            <label for="decoblnd_personalisation_price"><?php _e('Additional Price (₹)', 'decoblnd'); ?></label>
            <input type="number" name="decoblnd_personalisation_price" id="decoblnd_personalisation_price" value="<?php echo esc_attr(get_post_meta($post->ID, '_decoblnd_personalisation_price', true) ?: '0'); ?>" min="0" step="0.01">
        </p>

        <p class="form-field">
            <label for="decoblnd_gift_wrapping"><?php _e('Gift Wrapping Option', 'decoblnd'); ?></label>
            <input type="checkbox" name="decoblnd_gift_wrapping" id="decoblnd_gift_wrapping" value="1" <?php checked(get_post_meta($post->ID, '_decoblnd_gift_wrapping', true), '1'); ?>>
            <span class="description"><?php _e('Offer gift wrapping for this product.', 'decoblnd'); ?></span>
        </p>
    </div>
    <?php
}

add_action('woocommerce_process_product_meta', 'decoblnd_save_personalisation_fields');
function decoblnd_save_personalisation_fields($post_id) {
    $fields = array(
        'decoblnd_enable_personalisation',
        'decoblnd_personalisation_type',
        'decoblnd_max_chars',
        'decoblnd_personalisation_price',
        'decoblnd_gift_wrapping',
    );

    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
        } else {
            delete_post_meta($post_id, '_' . $field);
        }
    }
}

/**
 * Display personalisation fields on single product page
 */
add_action('woocommerce_before_add_to_cart_button', 'decoblnd_personalisation_fields');
function decoblnd_personalisation_fields() {
    global $product;

    $enabled = get_post_meta($product->get_id(), '_decoblnd_enable_personalisation', true);
    if (!$enabled) return;

    $type = get_post_meta($product->get_id(), '_decoblnd_personalisation_type', true);
    $max_chars = get_post_meta($product->get_id(), '_decoblnd_max_chars', true) ?: 50;
    $price = get_post_meta($product->get_id(), '_decoblnd_personalisation_price', true) ?: 0;
    ?>
    <div class="personalisation-fields" style="margin: var(--space-6) 0; padding: var(--space-6); background: var(--color-cream); border-radius: var(--radius-md); border: 1px solid var(--color-cream-dark);">

      <h3 style="font-family: var(--font-heading); font-size: var(--fs-lg); margin-bottom: var(--space-4); display: flex; align-items: center; gap: var(--space-2);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-maroon)" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        <?php esc_html_e('Personalise Your Gift', 'decoblnd'); ?>
      </h3>

      <?php if ($price > 0) : ?>
        <p style="font-size: var(--fs-xs); color: var(--color-gray-500); margin-bottom: var(--space-4);">
          <?php printf(esc_html__('Additional cost: %s', 'decoblnd'), wc_price($price)); ?>
        </p>
      <?php endif; ?>

      <?php if ($type === 'text' || $type === 'both') : ?>
        <div class="personalisation-text" style="margin-bottom: var(--space-4);">
          <label for="decoblnd_engraving_text" style="font-size: var(--fs-sm); font-weight: var(--fw-medium); display: block; margin-bottom: var(--space-2);">
            <?php esc_html_e('Engraving Text', 'decoblnd'); ?>
          </label>
          <input type="text" id="decoblnd_engraving_text" name="decoblnd_engraving_text"
            maxlength="<?php echo esc_attr($max_chars); ?>"
            placeholder="<?php esc_attr_e('Enter text to engrave...', 'decoblnd'); ?>"
            style="width: 100%; padding: var(--space-3); border: 1px solid var(--color-gray-300); border-radius: var(--radius-sm); font-family: var(--font-body);">
          <p style="font-size: var(--fs-xs); color: var(--color-gray-500); margin-top: var(--space-1);">
            <?php printf(esc_html__('Max %d characters', 'decoblnd'), $max_chars); ?>
          </p>
        </div>
      <?php endif; ?>

      <?php if ($type === 'image' || $type === 'both') : ?>
        <div class="personalisation-image" style="margin-bottom: var(--space-4);">
          <label for="decoblnd_image_upload" style="font-size: var(--fs-sm); font-weight: var(--fw-medium); display: block; margin-bottom: var(--space-2);">
            <?php esc_html_e('Upload Image', 'decoblnd'); ?>
          </label>
          <input type="file" id="decoblnd_image_upload" name="decoblnd_image_upload" accept="image/*"
            style="font-size: var(--fs-sm);">
          <p style="font-size: var(--fs-xs); color: var(--color-gray-500); margin-top: var(--space-1);">
            <?php esc_html_e('JPG, PNG or SVG. Max 5MB.', 'decoblnd'); ?>
          </p>
        </div>
      <?php endif; ?>

      <?php if ($type === 'gift' || $type === 'both') : ?>
        <div class="personalisation-gift-message" style="margin-bottom: var(--space-4);">
          <label for="decoblnd_gift_message" style="font-size: var(--fs-sm); font-weight: var(--fw-medium); display: block; margin-bottom: var(--space-2);">
            <?php esc_html_e('Gift Message (Optional)', 'decoblnd'); ?>
          </label>
          <textarea id="decoblnd_gift_message" name="decoblnd_gift_message" rows="3"
            placeholder="<?php esc_attr_e('Write a personal message for the recipient...', 'decoblnd'); ?>"
            style="width: 100%; padding: var(--space-3); border: 1px solid var(--color-gray-300); border-radius: var(--radius-sm); font-family: var(--font-body); resize: vertical;"></textarea>
        </div>
      <?php endif; ?>

      <?php if ($type !== 'gift') : ?>
        <div class="personalisation-preview" style="margin-top: var(--space-4); padding: var(--space-4); background: var(--color-white); border-radius: var(--radius-sm); border: 1px dashed var(--color-gray-300);">
          <p style="font-size: var(--fs-xs); color: var(--color-gray-500); margin-bottom: var(--space-2);"><?php esc_html_e('Preview', 'decoblnd'); ?></p>
          <div id="personalisation-preview-text" style="font-family: var(--font-heading); font-size: var(--fs-xl); color: var(--color-charcoal); min-height: 30px;">
            <?php esc_html_e('Your personalised text will appear here', 'decoblnd'); ?>
          </div>
        </div>
      <?php endif; ?>

    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
      var textInput = document.getElementById('decoblnd_engraving_text');
      var preview = document.getElementById('personalisation-preview-text');
      if (textInput && preview) {
        textInput.addEventListener('input', function() {
          preview.textContent = this.value || '<?php echo esc_js(__('Your personalised text will appear here', 'decoblnd')); ?>';
        });
      }
    });
    </script>
    <?php
}

/**
 * Add personalisation data to cart
 */
add_filter('woocommerce_add_cart_item_data', 'decoblnd_add_personalisation_to_cart', 10, 3);
function decoblnd_add_personalisation_to_cart($cart_item_data, $product_id, $variation_id) {
    $product = wc_get_product($variation_id ? $variation_id : $product_id);
    $enabled = get_post_meta($product_id, '_decoblnd_enable_personalisation', true);

    if (!$enabled) return $cart_item_data;

    $personalisation = array();

    if (!empty($_POST['decoblnd_engraving_text'])) {
        $personalisation['engraving_text'] = sanitize_text_field($_POST['decoblnd_engraving_text']);
    }

    if (!empty($_POST['decoblnd_gift_message'])) {
        $personalisation['gift_message'] = sanitize_textarea_field($_POST['decoblnd_gift_message']);
    }

    if (!empty($_FILES['decoblnd_image_upload']['name'])) {
        $upload = array(
            'name'     => $_FILES['decoblnd_image_upload']['name'],
            'type'     => $_FILES['decoblnd_image_upload']['type'],
            'tmp_name' => $_FILES['decoblnd_image_upload']['tmp_name'],
            'error'    => $_FILES['decoblnd_image_upload']['error'],
            'size'     => $_FILES['decoblnd_image_upload']['size'],
        );

        require_once(ABSPATH . 'wp-admin/includes/image.php');
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        require_once(ABSPATH . 'wp-admin/includes/media.php');

        $attach_id = media_handle_upload('decoblnd_image_upload', 0);
        if (!is_wp_error($attach_id)) {
            $personalisation['uploaded_image'] = $attach_id;
        }
    }

    if (!empty($personalisation)) {
        $personalisation['personalisation_price'] = get_post_meta($product_id, '_decoblnd_personalisation_price', true) ?: 0;
        $cart_item_data['decoblnd_personalisation'] = $personalisation;
    }

    return $cart_item_data;
}

/**
 * Display personalisation in cart
 */
add_filter('woocommerce_get_item_data', 'decoblnd_display_personalisation_cart', 10, 2);
function decoblnd_display_personalisation_cart($data, $cart_item) {
    if (isset($cart_item['decoblnd_personalisation'])) {
        $p = $cart_item['decoblnd_personalisation'];

        if (!empty($p['engraving_text'])) {
            $data[] = array(
                'key'   => __('Engraving', 'decoblnd'),
                'value' => esc_html($p['engraving_text']),
            );
        }

        if (!empty($p['gift_message'])) {
            $data[] = array(
                'key'   => __('Gift Message', 'decoblnd'),
                'value' => nl2br(esc_html($p['gift_message'])),
            );
        }

        if (!empty($p['uploaded_image'])) {
            $data[] = array(
                'key'   => __('Custom Image', 'decoblnd'),
                'value' => '<a href="' . esc_url(wp_get_attachment_url($p['uploaded_image'])) . '" target="_blank">' . esc_html__('View uploaded image', 'decoblnd') . '</a>',
            );
        }

        if (!empty($p['personalisation_price']) && $p['personalisation_price'] > 0) {
            $data[] = array(
                'key'   => __('Personalisation Fee', 'decoblnd'),
                'value' => wc_price($p['personalisation_price']),
            );
        }
    }
    return $data;
}

/**
 * Add personalisation price to cart item price
 */
add_action('woocommerce_before_calculate_totals', 'decoblnd_add_personalisation_price');
function decoblnd_add_personalisation_price($cart) {
    if (is_admin() && !defined('DOING_AJAX')) return;

    foreach ($cart->get_cart() as $cart_item) {
        if (isset($cart_item['decoblnd_personalisation'])) {
            $price = $cart_item['data']->get_price();
            $personalisation_price = $cart_item['decoblnd_personalisation']['personalisation_price'] ?? 0;
            $cart_item['data']->set_price($price + $personalisation_price);
        }
    }
}

/**
 * Save personalisation to order
 */
add_action('woocommerce_checkout_create_order_line_item', 'decoblnd_save_personalisation_to_order', 10, 4);
function decoblnd_save_personalisation_to_order($item, $cart_item_key, $values, $order) {
    if (isset($values['decoblnd_personalisation'])) {
        $p = $values['decoblnd_personalisation'];

        if (!empty($p['engraving_text'])) {
            $item->add_meta_data(__('Engraving Text', 'decoblnd'), $p['engraving_text'], true);
        }

        if (!empty($p['gift_message'])) {
            $item->add_meta_data(__('Gift Message', 'decoblnd'), $p['gift_message'], true);
        }

        if (!empty($p['uploaded_image'])) {
            $item->add_meta_data(__('Custom Image ID', 'decoblnd'), $p['uploaded_image'], true);
        }

        if (!empty($p['personalisation_price'])) {
            $item->add_meta_data(__('Personalisation Fee', 'decoblnd'), wc_price($p['personalisation_price']), true);
        }
    }
}

/**
 * Display personalisation in order details
 */
add_action('woocommerce_order_item_meta_end', 'decoblnd_display_personalisation_order', 10, 3);
function decoblnd_display_personalisation_order($item_id, $item, $order) {
    $image_id = $item->get_meta('Custom Image ID');
    if ($image_id) {
        $url = wp_get_attachment_url($image_id);
        if ($url) {
            echo '<p><a href="' . esc_url($url) . '" target="_blank" class="button button-small">' . esc_html__('View Custom Image', 'decoblnd') . '</a></p>';
        }
    }
}

/**
 * Add CSS for personalisation on frontend
 */
add_action('wp_footer', 'decoblnd_personalisation_styles');
function decoblnd_personalisation_styles() {
    if (is_product()) {
        ?>
        <style>
        .personalisation-fields input:focus,
        .personalisation-fields textarea:focus {
          border-color: var(--color-maroon);
          box-shadow: 0 0 0 3px var(--color-maroon-100);
          outline: none;
        }
        .personalisation-fields input[type="file"] {
          padding: var(--space-2);
          border: 1px dashed var(--color-gray-300);
          border-radius: var(--radius-sm);
          background: var(--color-white);
        }
        </style>
        <?php
    }
}

// =============================================
// GIFT WRAPPING SYSTEM
// =============================================
add_filter('woocommerce_cart_calculate_fees', 'decoblnd_gift_wrapping_fee');
function decoblnd_gift_wrapping_fee($cart) {
    if (is_admin() && !defined('DOING_AJAX')) return;

    if (isset($_POST['decoblnd_gift_wrapping']) && $_POST['decoblnd_gift_wrapping'] === '1') {
        $cart->add_fee(__('Gift Wrapping', 'decoblnd'), 99);
    }
}

add_action('wp_footer', 'decoblnd_gift_wrapping_checkbox');
function decoblnd_gift_wrapping_checkbox() {
    if (is_cart()) {
        ?>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
          var cartForm = document.querySelector('.woocommerce-cart-form');
          if (cartForm) {
            var giftWrap = document.createElement('div');
            giftWrap.className = 'gift-wrapping-option';
            giftWrap.style.cssText = 'padding: 16px; background: var(--color-cream); border-radius: 8px; margin: 16px 0; display: flex; align-items: center; gap: 12px;';
            giftWrap.innerHTML = '<input type="checkbox" name="decoblnd_gift_wrapping" value="1" id="gift-wrapping" style="width: 18px; height: 18px;"><label for="gift-wrapping" style="font-size: 14px; cursor: pointer;"><strong>Add Gift Wrapping</strong> — ₹99 per order</label>';
            cartForm.parentNode.insertBefore(giftWrap, cartForm.nextSibling);
          }
        });
        </script>
        <?php
    }
}

// =============================================
// ANNOUNCEMENT BAR
// =============================================

add_action('customize_register', 'decoblnd_announcement_bar_register');
function decoblnd_announcement_bar_register($wp_customize) {
    $wp_customize->add_section('decoblnd_announcement', array(
        'title'    => esc_html__('Announcement Bar', 'decoblnd'),
        'priority' => 25,
    ));

    $wp_customize->add_setting('decoblnd_announcement_text', array(
        'default'           => 'Free Pan-India Shipping on orders above Rs 999 | Use code GIFT10 for 10% off first order',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('decoblnd_announcement_text', array(
        'label'   => 'Announcement Text',
        'section' => 'decoblnd_announcement',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('decoblnd_announcement_bg_color', array(
        'default'           => '#6F1D2F',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control('decoblnd_announcement_bg_color', array(
        'label'   => 'Background Color',
        'section' => 'decoblnd_announcement',
        'type'    => 'color',
    ));

    $wp_customize->add_setting('decoblnd_announcement_enabled', array(
        'default'           => 1,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('decoblnd_announcement_enabled', array(
        'label'   => 'Show Announcement Bar',
        'section' => 'decoblnd_announcement',
        'type'    => 'checkbox',
    ));
}

// =============================================
// HERO SECTION SETTINGS
// =============================================

add_action('customize_register', 'decoblnd_hero_register');
function decoblnd_hero_register($wp_customize) {
    $wp_customize->add_section('decoblnd_hero', array(
        'title'    => esc_html__('Hero Section', 'decoblnd'),
        'priority' => 26,
    ));

    $wp_customize->add_setting('decoblnd_hero_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'decoblnd_hero_image', array(
        'label'   => 'Hero Background Image',
        'section' => 'decoblnd_hero',
    )));

    $wp_customize->add_setting('decoblnd_hero_image_2', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'decoblnd_hero_image_2', array(
        'label'   => 'Hero Slide 2 Image',
        'section' => 'decoblnd_hero',
    )));

    $wp_customize->add_setting('decoblnd_hero_image_3', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'decoblnd_hero_image_3', array(
        'label'   => 'Hero Slide 3 Image',
        'section' => 'decoblnd_hero',
    )));

    $wp_customize->add_setting('decoblnd_hero_title', array(
        'default'           => 'Personalised Gifts That Tell Your Story',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('decoblnd_hero_title', array(
        'label'   => 'Hero Title',
        'section' => 'decoblnd_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('decoblnd_hero_desc', array(
        'default'           => 'Unique customised gifts for every occasion. Made in India, delivered with care.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('decoblnd_hero_desc', array(
        'label'   => 'Hero Description',
        'section' => 'decoblnd_hero',
        'type'    => 'textarea',
    ));
}

// =============================================
// FORCE INR CURRENCY
// =============================================
add_filter('woocommerce_currency', 'decoblnd_force_inr');
function decoblnd_force_inr($currency) {
    return 'INR';
}

add_filter('woocommerce_price_thousand_sep', 'decoblnd_thousand_sep');
function decoblnd_thousand_sep($sep) {
    return ',';
}

add_filter('woocommerce_price_decimal_sep', 'decoblnd_decimal_sep');
function decoblnd_decimal_sep($sep) {
    return '.';
}

// =============================================
// CART DRAWER (AJAX)
// =============================================

add_action('wp_ajax_decoblnd_get_cart', 'decoblnd_get_cart_ajax');
add_action('wp_ajax_nopriv_decoblnd_get_cart', 'decoblnd_get_cart_ajax');
function decoblnd_get_cart_ajax() {
    check_ajax_referer('decoblnd_nonce', 'nonce');

    ob_start();
    if (WC()->cart->is_empty()) {
        echo '<div class="cart-drawer-empty"><p>' . esc_html__('Your cart is empty', 'decoblnd') . '</p></div>';
    } else {
        wc_get_template('cart/cart-drawer-items.php');
    }
    $html = ob_get_clean();

    wp_send_json_success(array(
        'html'     => $html,
        'count'    => WC()->cart->get_cart_contents_count(),
        'subtotal' => WC()->cart->get_cart_subtotal(),
        'total'    => WC()->cart->get_total(),
    ));
}

add_action('wp_ajax_decoblnd_add_to_cart_drawer', 'decoblnd_add_to_cart_drawer');
add_action('wp_ajax_nopriv_decoblnd_add_to_cart_drawer', 'decoblnd_add_to_cart_drawer');
function decoblnd_add_to_cart_drawer() {
    check_ajax_referer('decoblnd_nonce', 'nonce');

    $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
    $quantity   = isset($_POST['quantity']) ? absint($_POST['quantity']) : 1;

    if (!$product_id) {
        wp_send_json_error(array('message' => __('Invalid product.', 'decoblnd')));
    }

    $added = WC()->cart->add_to_cart($product_id, $quantity);

    if ($added) {
        do_action('woocommerce_ajax_added_to_cart', $product_id);
        wp_send_json_success(array(
            'message' => __('Item added to cart!', 'decoblnd'),
            'count'   => WC()->cart->get_cart_contents_count(),
        ));
    } else {
        wp_send_json_error(array('message' => __('Could not add to cart.', 'decoblnd')));
    }
}

add_action('wp_ajax_decoblnd_remove_from_cart', 'decoblnd_remove_from_cart_ajax');
add_action('wp_ajax_nopriv_decoblnd_remove_from_cart', 'decoblnd_remove_from_cart_ajax');
function decoblnd_remove_from_cart_ajax() {
    check_ajax_referer('decoblnd_nonce', 'nonce');

    $cart_item_key = isset($_POST['cart_item_key']) ? sanitize_text_field($_POST['cart_item_key']) : '';
    if ($cart_item_key) {
        WC()->cart->remove_cart_item($cart_item_key);
    }

    wp_send_json_success(array(
        'count'    => WC()->cart->get_cart_contents_count(),
        'subtotal' => WC()->cart->get_cart_subtotal(),
    ));
}

add_action('wp_ajax_decoblnd_update_cart_qty', 'decoblnd_update_cart_qty_ajax');
add_action('wp_ajax_nopriv_decoblnd_update_cart_qty', 'decoblnd_update_cart_qty_ajax');
function decoblnd_update_cart_qty_ajax() {
    check_ajax_referer('decoblnd_nonce', 'nonce');

    $cart_item_key = isset($_POST['cart_item_key']) ? sanitize_text_field($_POST['cart_item_key']) : '';
    $quantity      = isset($_POST['quantity']) ? absint($_POST['quantity']) : 1;

    if ($cart_item_key && $quantity > 0) {
        WC()->cart->set_quantity($cart_item_key, $quantity);
    }

    ob_start();
    wc_get_template('cart/cart-drawer-items.php');
    $html = ob_get_clean();

    wp_send_json_success(array(
        'html'     => $html,
        'count'    => WC()->cart->get_cart_contents_count(),
        'subtotal' => WC()->cart->get_cart_subtotal(),
        'total'    => WC()->cart->get_total(),
    ));
}

// =============================================
// WISHLIST SYSTEM
// =============================================

function decoblnd_get_wishlist() {
    if (is_user_logged_in()) {
        $wishlist = get_user_meta(get_current_user_id(), '_decoblnd_wishlist', true);
        return is_array($wishlist) ? $wishlist : array();
    }
    if (session_status() === PHP_SESSION_NONE) session_start();
    return isset($_SESSION['decoblnd_wishlist']) ? $_SESSION['decoblnd_wishlist'] : array();
}

function decoblnd_save_wishlist($wishlist) {
    if (is_user_logged_in()) {
        update_user_meta(get_current_user_id(), '_decoblnd_wishlist', $wishlist);
    } else {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['decoblnd_wishlist'] = $wishlist;
    }
}

add_action('wp_ajax_decoblnd_toggle_wishlist', 'decoblnd_toggle_wishlist_ajax');
add_action('wp_ajax_nopriv_decoblnd_toggle_wishlist', 'decoblnd_toggle_wishlist_ajax');
function decoblnd_toggle_wishlist_ajax() {
    check_ajax_referer('decoblnd_nonce', 'nonce');

    $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
    if (!$product_id) wp_send_json_error();

    $wishlist = decoblnd_get_wishlist();
    $key = array_search($product_id, $wishlist);

    if ($key !== false) {
        unset($wishlist[$key]);
        $in_wishlist = false;
    } else {
        $wishlist[] = $product_id;
        $in_wishlist = true;
    }

    decoblnd_save_wishlist(array_values($wishlist));
    wp_send_json_success(array(
        'in_wishlist' => $in_wishlist,
        'count'       => count($wishlist),
    ));
}

add_action('wp_ajax_decoblnd_get_wishlist_count', 'decoblnd_get_wishlist_count');
add_action('wp_ajax_nopriv_decoblnd_get_wishlist_count', 'decoblnd_get_wishlist_count');
function decoblnd_get_wishlist_count() {
    $wishlist = decoblnd_get_wishlist();
    wp_send_json_success(array('count' => count($wishlist)));
}

add_filter('woocommerce_add_to_cart_fragments', 'decoblnd_wishlist_fragment');
function decoblnd_wishlist_fragment($fragments) {
    ob_start();
    $count = count(decoblnd_get_wishlist());
    ?>
    <a class="wishlist-link" href="<?php echo esc_url(home_url('/wishlist/')); ?>">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
      <span class="wishlist-count"><?php echo $count; ?></span>
    </a>
    <?php
    $fragments['a.wishlist-link'] = ob_get_clean();
    return $fragments;
}

// =============================================
// QUICK VIEW AJAX
// =============================================

add_action('wp_ajax_decoblnd_quick_view', 'decoblnd_quick_view_ajax');
add_action('wp_ajax_nopriv_decoblnd_quick_view', 'decoblnd_quick_view_ajax');
function decoblnd_quick_view_ajax() {
    check_ajax_referer('decoblnd_nonce', 'nonce');

    $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
    if (!$product_id) wp_send_json_error();

    global $product;
    $product = wc_get_product($product_id);
    if (!$product) wp_send_json_error();

    ob_start();
    ?>
    <div class="quick-view-modal" role="dialog" aria-label="<?php esc_attr_e('Quick View', 'decoblnd'); ?>">
      <div class="quick-view-content">
        <button class="quick-view-close" aria-label="<?php esc_attr_e('Close', 'decoblnd'); ?>">&times;</button>
        <div class="quick-view-grid">
          <div class="quick-view-gallery">
            <?php
            $image_id = $product->get_image_id();
            if ($image_id) {
                echo wp_get_attachment_image($image_id, 'decoblnd-product', false, array('class' => 'quick-view-image'));
            } else {
                echo wc_placeholder_img('decoblnd-product');
            }
            ?>
          </div>
          <div class="quick-view-info">
            <h2 class="quick-view-title"><?php echo esc_html($product->get_name()); ?></h2>
            <div class="quick-view-price"><?php echo $product->get_price_html(); ?></div>
            <div class="quick-view-short-description">
              <?php echo wp_kses_post($product->get_short_description()); ?>
            </div>
            <?php if ($product->is_in_stock()) : ?>
              <div class="quick-view-actions">
                <a href="<?php echo esc_url($product->add_to_cart_url()); ?>" class="btn btn-primary quick-view-add-to-cart" data-product-id="<?php echo esc_attr($product_id); ?>">
                  <?php esc_html_e('Add to Cart', 'decoblnd'); ?>
                </a>
                <a href="<?php echo esc_url($product->get_permalink()); ?>" class="btn btn-outline">
                  <?php esc_html_e('View Details', 'decoblnd'); ?>
                </a>
              </div>
            <?php else : ?>
              <p class="out-of-stock"><?php esc_html_e('Out of stock', 'decoblnd'); ?></p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    <?php
    $html = ob_get_clean();

    wp_send_json_success(array('html' => $html));
}

// =============================================
// WISHLIST PAGE TEMPLATE
// =============================================

add_filter('template_include', 'decoblnd_wishlist_template');
function decoblnd_wishlist_template($template) {
    if (is_page('wishlist')) {
        $custom = locate_template('template-wishlist.php');
        if ($custom) return $custom;
    }
    return $template;
}

// =============================================
// MOBILE STICKY CTA & WHATSAPP
// =============================================

add_action('wp_footer', 'decoblnd_mobile_sticky_cta');
function decoblnd_mobile_sticky_cta() {
    $whatsapp = get_theme_mod('decoblnd_whatsapp', '+919876543210');
    ?>
    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/<?php echo esc_attr(preg_replace('/[^0-9]/', '', $whatsapp)); ?>?text=<?php echo urlencode('Hi! I need help with my order.'); ?>"
       class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e('Chat on WhatsApp', 'decoblnd'); ?>">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="#fff"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>

    <!-- Mobile Sticky CTA Bar -->
    <div class="mobile-sticky-bar" id="mobile-sticky-bar">
      <div class="mobile-sticky-price">
        <?php if (is_product()) : ?>
          <?php global $product; if ($product) echo $product->get_price_html(); ?>
        <?php endif; ?>
      </div>
      <a href="<?php echo is_product() ? esc_url(add_to_cart_url()) : esc_url(wc_get_page_permalink('shop')); ?>"
         class="mobile-sticky-btn" id="mobile-sticky-add-to-cart">
        <?php esc_html_e('Add to Cart', 'decoblnd'); ?>
      </a>
    </div>

    <script>
    (function() {
      var bar = document.getElementById('mobile-sticky-bar');
      if (!bar) return;

      var lastScroll = 0;
      window.addEventListener('scroll', function() {
        var st = window.pageYOffset;
        if (st > 400) {
          bar.classList.add('visible');
        } else {
          bar.classList.remove('visible');
        }
        lastScroll = st;
      });
    })();
    </script>
    <?php
}

// =============================================
// AJAX ADD TO CART FRAGMENTS
// =============================================

add_filter('woocommerce_add_to_cart_fragments', 'decoblnd_cart_drawer_fragment');
function decoblnd_cart_drawer_fragment($fragments) {
    ob_start();
    ?>
    <span class="cart-count" id="cart-count-bubble"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
    <?php
    $fragments['span.cart-count'] = ob_get_clean();
    return $fragments;
}

// =============================================
// INDIA-SPECIFIC PAYMENT BADGES
// =============================================

add_action('woocommerce_after_add_to_cart_form', 'decoblnd_payment_badges');
function decoblnd_payment_badges() {
    ?>
    <div class="payment-badges">
      <div class="payment-badges-title"><?php esc_html_e('We Accept', 'decoblnd'); ?></div>
      <div class="payment-icons">
        <span class="payment-icon" title="UPI">
          <svg width="32" height="20" viewBox="0 0 32 20"><rect width="32" height="20" rx="3" fill="#6B2FA0"/><text x="16" y="14" text-anchor="middle" fill="#fff" font-size="8" font-weight="bold">UPI</text></svg>
        </span>
        <span class="payment-icon" title="Paytm">
          <svg width="32" height="20" viewBox="0 0 32 20"><rect width="32" height="20" rx="3" fill="#00BAF2"/><text x="16" y="14" text-anchor="middle" fill="#fff" font-size="6" font-weight="bold">Paytm</text></svg>
        </span>
        <span class="payment-icon" title="PhonePe">
          <svg width="32" height="20" viewBox="0 0 32 20"><rect width="32" height="20" rx="3" fill="#5F259F"/><text x="16" y="14" text-anchor="middle" fill="#fff" font-size="5.5" font-weight="bold">PhonePe</text></svg>
        </span>
        <span class="payment-icon" title="Google Pay">
          <svg width="32" height="20" viewBox="0 0 32 20"><rect width="32" height="20" rx="3" fill="#fff" stroke="#ddd"/><text x="16" y="14" text-anchor="middle" fill="#333" font-size="5" font-weight="bold">GPay</text></svg>
        </span>
        <span class="payment-icon" title="Visa">
          <svg width="32" height="20" viewBox="0 0 32 20"><rect width="32" height="20" rx="3" fill="#1A1F71"/><text x="16" y="14" text-anchor="middle" fill="#fff" font-size="7" font-weight="bold">Visa</text></svg>
        </span>
        <span class="payment-icon" title="Mastercard">
          <svg width="32" height="20" viewBox="0 0 32 20"><rect width="32" height="20" rx="3" fill="#2D2D2D"/><circle cx="12" cy="10" r="6" fill="#EB001B" opacity="0.8"/><circle cx="20" cy="10" r="6" fill="#F79E1B" opacity="0.8"/></svg>
        </span>
        <span class="payment-icon" title="COD Available">
          <svg width="32" height="20" viewBox="0 0 32 20"><rect width="32" height="20" rx="3" fill="#2E7D32"/><text x="16" y="14" text-anchor="middle" fill="#fff" font-size="6" font-weight="bold">COD</text></svg>
        </span>
      </div>
      <p class="payment-note"><?php esc_html_e('Cash on Delivery available across India', 'decoblnd'); ?></p>
    </div>
    <?php
}

// =============================================
// HOMEPAGE SECTIONS - CUSTOMIZER SETTINGS
// =============================================
add_action('customize_register', 'decoblnd_homepage_sections_register');
function decoblnd_homepage_sections_register($wp_customize) {

    // --- Hero Content ---
    $wp_customize->add_section('decoblnd_hero_content', array(
        'title'    => 'Hero Content',
        'priority' => 25,
    ));

    $hero_fields = array(
        'decoblnd_hero_eyebrow'    => array('Eyebrow Text', 'text', 'Welcome to DecoBlnd'),
        'decoblnd_hero_heading'    => array('Heading', 'text', 'Timeless Elegance, Modern Design'),
        'decoblnd_hero_subheading' => array('Subheading', 'textarea', 'Discover curated collections that blend tradition with contemporary style.'),
        'decoblnd_hero_cta_text'   => array('CTA Button Text', 'text', 'Shop Now'),
        'decoblnd_hero_cta_url'    => array('CTA Button URL', 'url', '#'),
    );
    foreach ($hero_fields as $id => $cfg) {
        $wp_customize->add_setting($id, array(
            'default'           => $cfg[2],
            'sanitize_callback' => ($cfg[1] === 'url') ? 'esc_url_raw' : 'sanitize_text_field',
        ));
        $wp_customize->add_control($id, array(
            'label'   => $cfg[0],
            'section' => 'decoblnd_hero_content',
            'type'    => $cfg[1],
        ));
    }

    // --- Product Sections ---
    $sections = array(
        '01' => 'Bestsellers',
        '03' => 'New Arrivals',
        '04' => 'On Sale',
        '05' => 'Category 1',
        '06' => 'Category 2',
        '07' => 'Category 3',
        '08' => 'Category 4',
        '09' => 'Category 5',
        '10' => 'Category 6',
        '11' => 'Category 7',
        '12' => 'Category 8',
    );

    foreach ($sections as $num => $label) {
        $section_id = 'decoblnd_section_' . $num;
        $wp_customize->add_section($section_id, array(
            'title'    => "Product Section {$num} ({$label})",
            'priority' => 30 + intval($num),
        ));

        $fields = array(
            "{$section_id}_eyebrow"    => array('Eyebrow', 'text', ''),
            "{$section_id}_heading"    => array('Heading', 'text', ''),
            "{$section_id}_subheading" => array('Subheading', 'textarea', ''),
            "{$section_id}_cta_text"   => array('CTA Text', 'text', 'View All'),
            "{$section_id}_cta_url"    => array('CTA URL', 'url', '#'),
        );
        foreach ($fields as $id => $cfg) {
            $wp_customize->add_setting($id, array(
                'default'           => $cfg[2],
                'sanitize_callback' => ($cfg[1] === 'url') ? 'esc_url_raw' : 'sanitize_text_field',
            ));
            $wp_customize->add_control($id, array(
                'label'   => $cfg[0],
                'section' => $section_id,
                'type'    => $cfg[1],
            ));
        }
    }

    // --- Benefits ---
    $wp_customize->add_section('decoblnd_benefits', array(
        'title'    => 'Benefits Section',
        'priority' => 80,
    ));

    $wp_customize->add_setting('decoblnd_benefits_heading', array('default' => 'Why Choose DecoBlnd', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('decoblnd_benefits_heading', array('label' => 'Benefits Heading', 'section' => 'decoblnd_benefits', 'type' => 'text'));

    $wp_customize->add_setting('decoblnd_benefits_subheading', array('default' => 'We craft experiences, not just products', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('decoblnd_benefits_subheading', array('label' => 'Benefits Subheading', 'section' => 'decoblnd_benefits', 'type' => 'text'));

    for ($i = 1; $i <= 4; $i++) {
        $wp_customize->add_setting("decoblnd_benefit_{$i}_icon", array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
        $wp_customize->add_control("decoblnd_benefit_{$i}_icon", array('label' => "Benefit {$i} Icon URL", 'section' => 'decoblnd_benefits', 'type' => 'url'));

        $wp_customize->add_setting("decoblnd_benefit_{$i}_heading", array('default' => '', 'sanitize_callback' => 'sanitize_text_field'));
        $wp_customize->add_control("decoblnd_benefit_{$i}_heading", array('label' => "Benefit {$i} Heading", 'section' => 'decoblnd_benefits', 'type' => 'text'));

        $wp_customize->add_setting("decoblnd_benefit_{$i}_description", array('default' => '', 'sanitize_callback' => 'sanitize_textarea_field'));
        $wp_customize->add_control("decoblnd_benefit_{$i}_description", array('label' => "Benefit {$i} Description", 'section' => 'decoblnd_benefits', 'type' => 'textarea'));
    }

    // --- Reviews ---
    $wp_customize->add_section('decoblnd_reviews', array(
        'title'    => 'Reviews Section',
        'priority' => 85,
    ));

    $wp_customize->add_setting('decoblnd_reviews_heading', array('default' => 'What Our Customers Say', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('decoblnd_reviews_heading', array('label' => 'Reviews Heading', 'section' => 'decoblnd_reviews', 'type' => 'text'));

    $wp_customize->add_setting('decoblnd_reviews_subheading', array('default' => 'Trusted by thousands of happy customers across India', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('decoblnd_reviews_subheading', array('label' => 'Reviews Subheading', 'section' => 'decoblnd_reviews', 'type' => 'text'));

    // --- Newsletter ---
    $wp_customize->add_section('decoblnd_newsletter', array(
        'title'    => 'Newsletter Section',
        'priority' => 90,
    ));

    $nl_fields = array(
        'decoblnd_newsletter_heading'     => array('Heading', 'text', 'Join Our Community'),
        'decoblnd_newsletter_subheading'  => array('Subheading', 'textarea', 'Subscribe for exclusive offers, new arrivals, and gifting inspiration.'),
        'decoblnd_newsletter_placeholder' => array('Email Placeholder', 'text', 'Enter your email'),
        'decoblnd_newsletter_button_text' => array('Button Text', 'text', 'Subscribe'),
    );
    foreach ($nl_fields as $id => $cfg) {
        $wp_customize->add_setting($id, array('default' => $cfg[2], 'sanitize_callback' => 'sanitize_text_field'));
        $wp_customize->add_control($id, array('label' => $cfg[0], 'section' => 'decoblnd_newsletter', 'type' => $cfg[1]));
    }
}

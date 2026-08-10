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

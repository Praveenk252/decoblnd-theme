<?php
/**
 * Front page template for DecoBlnd theme.
 *
 * @package DecoBlnd
 */

get_header();
?>

<main id="primary" class="site-main front-page">

    <?php
    // ============================================================
    // SECTION 1: HERO CAROUSEL
    // ============================================================
    $hero_images = array(
        get_theme_mod( 'decoblnd_hero_image', '' ),
        get_theme_mod( 'decoblnd_hero_image_2', '' ),
        get_theme_mod( 'decoblnd_hero_image_3', '' ),
    );
    $hero_images = array_filter( $hero_images );
    $hero_eyebrow    = get_theme_mod( 'decoblnd_hero_eyebrow', 'Welcome to DecoBlnd' );
    $hero_heading    = get_theme_mod( 'decoblnd_hero_heading', 'Timeless Elegance, Modern Design' );
    $hero_subheading = get_theme_mod( 'decoblnd_hero_subheading', 'Discover curated collections that blend tradition with contemporary style.' );
    $hero_cta_text   = get_theme_mod( 'decoblnd_hero_cta_text', 'Shop Now' );
    $hero_cta_url    = get_theme_mod( 'decoblnd_hero_cta_url', '#' );
    ?>

    <section class="hero-carousel" aria-label="Hero carousel">
        <div class="hero-carousel__track" role="region" aria-roledescription="carousel">
            <?php if ( ! empty( $hero_images ) ) : ?>
                <div class="hero-carousel__slides">
                    <?php foreach ( $hero_images as $index => $image_url ) : ?>
                        <div class="hero-carousel__slide<?php echo 0 === $index ? ' is-active' : ''; ?>"
                             role="group"
                             aria-roledescription="slide"
                             aria-label="<?php printf( esc_attr__( 'Slide %d', 'decoblnd' ), $index + 1 ); ?>"
                             <?php echo 0 !== $index ? 'aria-hidden="true"' : ''; ?>>
                            <div class="hero-carousel__image-wrap">
                                <img src="<?php echo esc_url( $image_url ); ?>"
                                     alt="<?php echo esc_attr( $hero_heading ); ?>"
                                     class="hero-carousel__image"
                                     <?php echo 0 === $index ? '' : 'loading="lazy"'; ?>
                                     fetchpriority="<?php echo 0 === $index ? 'high' : 'low'; ?>">
                            </div>
                            <div class="hero-carousel__content">
                                <?php if ( $hero_eyebrow ) : ?>
                                    <span class="hero-carousel__eyebrow"><?php echo esc_html( $hero_eyebrow ); ?></span>
                                <?php endif; ?>
                                <?php if ( $hero_heading ) : ?>
                                    <h1 class="hero-carousel__heading"><?php echo esc_html( $hero_heading ); ?></h1>
                                <?php endif; ?>
                                <?php if ( $hero_subheading ) : ?>
                                    <p class="hero-carousel__subheading"><?php echo esc_html( $hero_subheading ); ?></p>
                                <?php endif; ?>
                                <?php if ( $hero_cta_text && $hero_cta_url ) : ?>
                                    <a href="<?php echo esc_url( $hero_cta_url ); ?>" class="hero-carousel__cta btn btn--primary">
                                        <?php echo esc_html( $hero_cta_text ); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if ( count( $hero_images ) > 1 ) : ?>
                    <button class="hero-carousel__arrow hero-carousel__arrow--prev" aria-label="<?php esc_attr_e( 'Previous slide', 'decoblnd' ); ?>">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
                    </button>
                    <button class="hero-carousel__arrow hero-carousel__arrow--next" aria-label="<?php esc_attr_e( 'Next slide', 'decoblnd' ); ?>">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
                    </button>
                    <div class="hero-carousel__dots" role="tablist" aria-label="<?php esc_attr_e( 'Slide navigation', 'decoblnd' ); ?>">
                        <?php foreach ( $hero_images as $index => $image_url ) : ?>
                            <button class="hero-carousel__dot<?php echo 0 === $index ? ' is-active' : ''; ?>"
                                    role="tab"
                                    aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
                                    aria-label="<?php printf( esc_attr__( 'Go to slide %d', 'decoblnd' ), $index + 1 ); ?>"
                                    data-slide="<?php echo esc_attr( $index ); ?>"></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php else : ?>
                <div class="hero-carousel__slide is-active">
                    <div class="hero-carousel__image-wrap">
                        <div class="hero-carousel__placeholder"></div>
                    </div>
                    <div class="hero-carousel__content">
                        <?php if ( $hero_eyebrow ) : ?>
                            <span class="hero-carousel__eyebrow"><?php echo esc_html( $hero_eyebrow ); ?></span>
                        <?php endif; ?>
                        <?php if ( $hero_heading ) : ?>
                            <h1 class="hero-carousel__heading"><?php echo esc_html( $hero_heading ); ?></h1>
                        <?php endif; ?>
                        <?php if ( $hero_subheading ) : ?>
                            <p class="hero-carousel__subheading"><?php echo esc_html( $hero_subheading ); ?></p>
                        <?php endif; ?>
                        <?php if ( $hero_cta_text && $hero_cta_url ) : ?>
                            <a href="<?php echo esc_url( $hero_cta_url ); ?>" class="hero-carousel__cta btn btn--primary">
                                <?php echo esc_html( $hero_cta_text ); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php
    // ============================================================
    // HELPER: Render product card
    // ============================================================
    function decoblnd_render_product_card( $product ) {
        if ( ! $product ) {
            return;
        }
        $product_id    = $product->get_id();
        $permalink     = $product->get_permalink();
        $image_id      = $product->get_image_id();
        $image_url     = $image_id ? wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src();
        $title         = $product->get_name();
        $price_html    = $product->get_price_html();
        $rating        = (float) $product->get_average_rating();
        $rating_count  = $product->get_rating_count();
        $on_sale       = $product->is_on_sale();
        $sale_badge    = '';
        if ( $on_sale && class_exists( 'WooCommerce' ) ) {
            $sale_badge = '<span class="product-card__badge product-card__badge--sale">' . esc_html__( 'Sale', 'decoblnd' ) . '</span>';
        }
        $new_badge = '';
        $date_created = $product->get_date_created();
        if ( $date_created && ( time() - strtotime( $date_created ) ) < WEEK_IN_SECONDS * 2 ) {
            $new_badge = '<span class="product-card__badge product-card__badge--new">' . esc_html__( 'New', 'decoblnd' ) . '</span>';
        }
        ?>
        <article class="product-card" aria-label="<?php echo esc_attr( $title ); ?>">
            <a href="<?php echo esc_url( $permalink ); ?>" class="product-card__link" aria-label="<?php echo esc_attr( sprintf( __( 'View %s', 'decoblnd' ), $title ) ); ?>">
                <div class="product-card__image-wrap">
                    <img src="<?php echo esc_url( $image_url ); ?>"
                         alt="<?php echo esc_attr( $title ); ?>"
                         class="product-card__image"
                         loading="lazy"
                         width="300"
                         height="300">
                    <?php echo $sale_badge; // phpcs:ignore ?>
                    <?php echo $new_badge; // phpcs:ignore ?>
                </div>
            </a>
            <div class="product-card__body">
                <h3 class="product-card__title">
                    <a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
                </h3>
                <?php if ( $rating_count > 0 ) : ?>
                    <div class="product-card__rating" aria-label="<?php echo esc_attr( sprintf( __( '%s out of 5 stars', 'decoblnd' ), number_format( $rating, 1 ) ) ); ?>">
                        <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                            <svg class="product-card__star<?php echo $i <= $rating ? ' is-filled' : ''; ?>" width="14" height="14" viewBox="0 0 24 24" fill="<?php echo $i <= $rating ? 'currentColor' : 'none'; ?>" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                            </svg>
                        <?php endfor; ?>
                        <span class="product-card__rating-count">(<?php echo esc_html( $rating_count ); ?>)</span>
                    </div>
                <?php endif; ?>
                <div class="product-card__price">
                    <?php echo $price_html; // phpcs:ignore ?>
                </div>
                <div class="product-card__actions">
                    <?php
                    if ( class_exists( 'WooCommerce' ) && function_exists( 'woocommerce_template_loop_add_to_cart' ) ) :
                        global $product;
                        $product = wc_get_product( $product_id );
                        woocommerce_template_loop_add_to_cart();
                        $product = null;
                    endif;
                    ?>
                </div>
            </div>
        </article>
        <?php
    }

    // ============================================================
    // HELPER: Render product carousel section
    // ============================================================
    function decoblnd_render_product_section( $section_id, $args = array() ) {
        $defaults = array(
            'query_type'  => 'featured', // featured, latest, sale, category
            'category_id' => 0,
            'limit'       => 12,
        );
        $args = wp_parse_args( $args, $defaults );

        $eyebrow    = get_theme_mod( "decoblnd_section_{$section_id}_eyebrow", '' );
        $heading    = get_theme_mod( "decoblnd_section_{$section_id}_heading", '' );
        $subheading = get_theme_mod( "decoblnd_section_{$section_id}_subheading", '' );
        $cta_text   = get_theme_mod( "decoblnd_section_{$section_id}_cta_text", '' );
        $cta_url    = get_theme_mod( "decoblnd_section_{$section_id}_cta_url", '' );

        // Build product query.
        $query_args = array(
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => $args['limit'],
            'orderby'        => 'date',
            'order'          => 'DESC',
        );

        switch ( $args['query_type'] ) {
            case 'featured':
                $query_args['meta_query'] = array(
                    array(
                        'key'   => '_featured',
                        'value' => 'yes',
                    ),
                );
                $query_args['orderby'] = 'menu_order';
                break;
            case 'sale':
                $query_args['post__in'] = wc_get_product_ids_on_sale();
                break;
            case 'category':
                if ( $args['category_id'] > 0 ) {
                    $query_args['tax_query'] = array(
                        array(
                            'taxonomy' => 'product_cat',
                            'field'    => 'term_id',
                            'terms'    => $args['category_id'],
                        ),
                    );
                }
                break;
            case 'latest':
            default:
                $query_args['orderby'] = 'date';
                $query_args['order']   = 'DESC';
                break;
        }

        $products_query = new WP_Query( $query_args );

        if ( ! $products_query->have_posts() ) {
            return;
        }
        ?>
        <section class="product-section section" id="section-<?php echo esc_attr( $section_id ); ?>" aria-labelledby="section-<?php echo esc_attr( $section_id ); ?>-heading">
            <div class="container">
                <?php if ( $heading || $eyebrow || $subheading || $cta_text ) : ?>
                    <div class="section-header">
                        <div class="section-header__text">
                            <?php if ( $eyebrow ) : ?>
                                <span class="section-header__eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
                            <?php endif; ?>
                            <?php if ( $heading ) : ?>
                                <h2 class="section-header__heading" id="section-<?php echo esc_attr( $section_id ); ?>-heading"><?php echo esc_html( $heading ); ?></h2>
                            <?php endif; ?>
                            <?php if ( $subheading ) : ?>
                                <p class="section-header__subheading"><?php echo esc_html( $subheading ); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php if ( $cta_text && $cta_url ) : ?>
                            <a href="<?php echo esc_url( $cta_url ); ?>" class="section-header__cta btn btn--outline">
                                <?php echo esc_html( $cta_text ); ?>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="product-carousel" data-swipe="true" data-peek="14">
                    <div class="product-carousel__track">
                        <?php
                        while ( $products_query->have_posts() ) :
                            $products_query->the_post();
                            global $product;
                            if ( $product ) {
                                decoblnd_render_product_card( $product );
                            }
                        endwhile;
                        wp_reset_postdata();
                        ?>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }

    // ============================================================
    // Get product categories for sections
    // ============================================================
    $product_categories = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'orderby'    => 'count',
        'order'      => 'DESC',
        'number'     => 8,
    ) );
    if ( is_wp_error( $product_categories ) ) {
        $product_categories = array();
    }

    // ============================================================
    // SECTION 2: Bestsellers (Featured Products)
    // ============================================================
    decoblnd_render_product_section( '01', array(
        'query_type' => 'featured',
        'limit'      => 12,
    ) );

    // ============================================================
    // SECTION 3: New Arrivals
    // ============================================================
    decoblnd_render_product_section( '03', array(
        'query_type' => 'latest',
        'limit'      => 12,
    ) );

    // ============================================================
    // SECTION 4: Sale Products
    // ============================================================
    decoblnd_render_product_section( '04', array(
        'query_type' => 'sale',
        'limit'      => 12,
    ) );

    // ============================================================
    // SECTIONS 5-12: Category Products
    // ============================================================
    $section_ids = array( '05', '06', '07', '08', '09', '10', '11', '12' );
    foreach ( $section_ids as $i => $section_id ) {
        if ( isset( $product_categories[ $i ] ) ) {
            decoblnd_render_product_section( $section_id, array(
                'query_type'  => 'category',
                'category_id' => $product_categories[ $i ]->term_id,
                'limit'       => 12,
            ) );
        }
    }

    // ============================================================
    // SECTION 14: More Products (fallback latest if needed)
    // ============================================================
    decoblnd_render_product_section( '14', array(
        'query_type' => 'latest',
        'limit'      => 12,
    ) );

    // ============================================================
    // SECTION: VIDEO PRODUCT CAROUSEL
    // ============================================================
    $video_products_query = new WP_Query( array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 10,
        'meta_query'     => array(
            array(
                'key'     => '_video_url',
                'value'   => '',
                'compare' => '!=',
            ),
        ),
        'orderby'        => 'date',
        'order'          => 'DESC',
    ) );

    if ( $video_products_query->have_posts() ) :
        $video_eyebrow    = get_theme_mod( 'decoblnd_video_products_eyebrow', '' );
        $video_heading    = get_theme_mod( 'decoblnd_video_products_heading', 'Video Showcase' );
        $video_subheading = get_theme_mod( 'decoblnd_video_products_subheading', '' );
        $video_cta_text   = get_theme_mod( 'decoblnd_video_products_cta_text', '' );
        $video_cta_url    = get_theme_mod( 'decoblnd_video_products_cta_url', '' );
        ?>
        <section class="video-products section" aria-labelledby="video-products-heading">
            <div class="container">
                <?php if ( $video_heading || $video_eyebrow || $video_subheading || $video_cta_text ) : ?>
                    <div class="section-header">
                        <div class="section-header__text">
                            <?php if ( $video_eyebrow ) : ?>
                                <span class="section-header__eyebrow"><?php echo esc_html( $video_eyebrow ); ?></span>
                            <?php endif; ?>
                            <?php if ( $video_heading ) : ?>
                                <h2 class="section-header__heading" id="video-products-heading"><?php echo esc_html( $video_heading ); ?></h2>
                            <?php endif; ?>
                            <?php if ( $video_subheading ) : ?>
                                <p class="section-header__subheading"><?php echo esc_html( $video_subheading ); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php if ( $video_cta_text && $video_cta_url ) : ?>
                            <a href="<?php echo esc_url( $video_cta_url ); ?>" class="section-header__cta btn btn--outline">
                                <?php echo esc_html( $video_cta_text ); ?>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="product-carousel video-carousel" data-swipe="true" data-peek="14">
                    <div class="product-carousel__track product-carousel__track--video">
                        <?php
                        while ( $video_products_query->have_posts() ) :
                            $video_products_query->the_post();
                            global $product;
                            if ( ! $product ) {
                                continue;
                            }
                            $video_url    = get_post_meta( get_the_ID(), '_video_url', true );
                            $image_id     = $product->get_image_id();
                            $image_url    = $image_id ? wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src();
                            $title        = $product->get_name();
                            $price_html   = $product->get_price_html();
                            $permalink    = $product->get_permalink();
                            ?>
                            <article class="video-product-card" aria-label="<?php echo esc_attr( $title ); ?>">
                                <a href="<?php echo esc_url( $permalink ); ?>" class="video-product-card__link">
                                    <div class="video-product-card__media">
                                        <?php if ( $video_url ) : ?>
                                            <video class="video-product-card__video"
                                                   autoplay
                                                   muted
                                                   loop
                                                   playsinline
                                                   preload="none"
                                                   aria-hidden="true">
                                                <source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4">
                                            </video>
                                        <?php else : ?>
                                            <img src="<?php echo esc_url( $image_url ); ?>"
                                                 alt="<?php echo esc_attr( $title ); ?>"
                                                 class="video-product-card__image"
                                                 loading="lazy"
                                                 width="300"
                                                 height="533">
                                        <?php endif; ?>
                                        <div class="video-product-card__overlay" aria-hidden="true"></div>
                                    </div>
                                    <div class="video-product-card__content">
                                        <h3 class="video-product-card__title"><?php echo esc_html( $title ); ?></h3>
                                        <div class="video-product-card__price"><?php echo $price_html; // phpcs:ignore ?></div>
                                        <span class="video-product-card__cta btn btn--primary btn--sm"><?php esc_html_e( 'View Product', 'decoblnd' ); ?></span>
                                    </div>
                                </a>
                            </article>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                        ?>
                    </div>
                </div>
            </div>
        </section>
        <?php
    endif;

    // ============================================================
    // SECTION: CATEGORY GRID
    // ============================================================
    $categories = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'orderby'    => 'count',
        'order'      => 'DESC',
        'number'     => 6,
        'parent'     => 0,
    ) );

    if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) :
        $cat_eyebrow    = get_theme_mod( 'decoblnd_category_grid_eyebrow', '' );
        $cat_heading    = get_theme_mod( 'decoblnd_category_grid_heading', 'Shop by Category' );
        $cat_subheading = get_theme_mod( 'decoblnd_category_grid_subheading', '' );
        $cat_cta_text   = get_theme_mod( 'decoblnd_category_grid_cta_text', '' );
        $cat_cta_url    = get_theme_mod( 'decoblnd_category_grid_cta_url', '' );
        ?>
        <section class="category-grid-section section" aria-labelledby="category-grid-heading">
            <div class="container">
                <?php if ( $cat_heading || $cat_eyebrow || $cat_subheading || $cat_cta_text ) : ?>
                    <div class="section-header">
                        <div class="section-header__text">
                            <?php if ( $cat_eyebrow ) : ?>
                                <span class="section-header__eyebrow"><?php echo esc_html( $cat_eyebrow ); ?></span>
                            <?php endif; ?>
                            <?php if ( $cat_heading ) : ?>
                                <h2 class="section-header__heading" id="category-grid-heading"><?php echo esc_html( $cat_heading ); ?></h2>
                            <?php endif; ?>
                            <?php if ( $cat_subheading ) : ?>
                                <p class="section-header__subheading"><?php echo esc_html( $cat_subheading ); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php if ( $cat_cta_text && $cat_cta_url ) : ?>
                            <a href="<?php echo esc_url( $cat_cta_url ); ?>" class="section-header__cta btn btn--outline">
                                <?php echo esc_html( $cat_cta_text ); ?>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="category-grid">
                    <?php foreach ( $categories as $category ) :
                        $term_id    = $category->term_id;
                        $term_name  = $category->name;
                        $term_link  = get_term_link( $term_id, 'product_cat' );
                        $thumb_id   = get_term_meta( $term_id, 'thumbnail_id', true );
                        $image_url  = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src();
                        ?>
                        <article class="category-card" aria-label="<?php echo esc_attr( $term_name ); ?>">
                            <a href="<?php echo esc_url( $term_link ); ?>" class="category-card__link">
                                <div class="category-card__image-wrap">
                                    <img src="<?php echo esc_url( $image_url ); ?>"
                                         alt="<?php echo esc_attr( $term_name ); ?>"
                                         class="category-card__image"
                                         loading="lazy"
                                         width="300"
                                         height="300">
                                </div>
                                <h3 class="category-card__title"><?php echo esc_html( $term_name ); ?></h3>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    endif;

    // ============================================================
    // SECTION: VIDEO REELS
    // ============================================================
    ?>
    <section class="video-reels section" aria-labelledby="video-reels-heading">
        <div class="container">
            <?php
            $reels_eyebrow    = get_theme_mod( 'decoblnd_reels_eyebrow', '' );
            $reels_heading    = get_theme_mod( 'decoblnd_reels_heading', 'Style Reels' );
            $reels_subheading = get_theme_mod( 'decoblnd_reels_subheading', '' );
            ?>
            <div class="section-header">
                <div class="section-header__text">
                    <?php if ( $reels_eyebrow ) : ?>
                        <span class="section-header__eyebrow"><?php echo esc_html( $reels_eyebrow ); ?></span>
                    <?php endif; ?>
                    <?php if ( $reels_heading ) : ?>
                        <h2 class="section-header__heading" id="video-reels-heading"><?php echo esc_html( $reels_heading ); ?></h2>
                    <?php endif; ?>
                    <?php if ( $reels_subheading ) : ?>
                        <p class="section-header__subheading"><?php echo esc_html( $reels_subheading ); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="product-carousel reels-carousel" data-swipe="true" data-peek="14">
                <div class="product-carousel__track product-carousel__track--reels">
                    <?php
                    $reels_query = new WP_Query( array(
                        'post_type'      => 'product',
                        'post_status'    => 'publish',
                        'posts_per_page' => 10,
                        'meta_query'     => array(
                            array(
                                'key'     => '_video_url',
                                'value'   => '',
                                'compare' => '!=',
                            ),
                        ),
                        'orderby'        => 'rand',
                        'order'          => 'DESC',
                    ) );

                    if ( $reels_query->have_posts() ) :
                        while ( $reels_query->have_posts() ) :
                            $reels_query->the_post();
                            global $product;
                            if ( ! $product ) {
                                continue;
                            }
                            $video_url = get_post_meta( get_the_ID(), '_video_url', true );
                            $image_id  = $product->get_image_id();
                            $image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src();
                            $title     = $product->get_name();
                            $permalink = $product->get_permalink();
                            ?>
                            <article class="reel-card" aria-label="<?php echo esc_attr( $title ); ?>">
                                <a href="<?php echo esc_url( $permalink ); ?>" class="reel-card__link">
                                    <div class="reel-card__media">
                                        <?php if ( $video_url ) : ?>
                                            <video class="reel-card__video"
                                                   autoplay
                                                   muted
                                                   loop
                                                   playsinline
                                                   preload="none"
                                                   aria-hidden="true">
                                                <source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4">
                                            </video>
                                        <?php else : ?>
                                            <img src="<?php echo esc_url( $image_url ); ?>"
                                                 alt="<?php echo esc_attr( $title ); ?>"
                                                 class="reel-card__image"
                                                 loading="lazy"
                                                 width="300"
                                                 height="533">
                                        <?php endif; ?>
                                        <div class="reel-card__overlay" aria-hidden="true"></div>
                                    </div>
                                    <div class="reel-card__content">
                                        <span class="reel-card__title"><?php echo esc_html( $title ); ?></span>
                                        <svg class="reel-card__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                    </div>
                                </a>
                            </article>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </div>
        </div>
    </section>

    <?php
    // ============================================================
    // SECTION: THEME / COLLECTION GRID
    // ============================================================
    $theme_categories = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'orderby'    => 'count',
        'order'      => 'DESC',
        'number'     => 6,
        'parent'     => 0,
    ) );

    if ( ! is_wp_error( $theme_categories ) && ! empty( $theme_categories ) ) :
        $theme_eyebrow    = get_theme_mod( 'decoblnd_theme_grid_eyebrow', '' );
        $theme_heading    = get_theme_mod( 'decoblnd_theme_grid_heading', 'Our Collections' );
        $theme_subheading = get_theme_mod( 'decoblnd_theme_grid_subheading', '' );
        $theme_cta_text   = get_theme_mod( 'decoblnd_theme_grid_cta_text', '' );
        $theme_cta_url    = get_theme_mod( 'decoblnd_theme_grid_cta_url', '' );
        ?>
        <section class="theme-grid-section section" aria-labelledby="theme-grid-heading">
            <div class="container">
                <?php if ( $theme_heading || $theme_eyebrow || $theme_subheading || $theme_cta_text ) : ?>
                    <div class="section-header">
                        <div class="section-header__text">
                            <?php if ( $theme_eyebrow ) : ?>
                                <span class="section-header__eyebrow"><?php echo esc_html( $theme_eyebrow ); ?></span>
                            <?php endif; ?>
                            <?php if ( $theme_heading ) : ?>
                                <h2 class="section-header__heading" id="theme-grid-heading"><?php echo esc_html( $theme_heading ); ?></h2>
                            <?php endif; ?>
                            <?php if ( $theme_subheading ) : ?>
                                <p class="section-header__subheading"><?php echo esc_html( $theme_subheading ); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php if ( $theme_cta_text && $theme_cta_url ) : ?>
                            <a href="<?php echo esc_url( $theme_cta_url ); ?>" class="section-header__cta btn btn--outline">
                                <?php echo esc_html( $theme_cta_text ); ?>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="theme-grid">
                    <?php foreach ( $theme_categories as $category ) :
                        $term_id   = $category->term_id;
                        $term_name = $category->name;
                        $term_link = get_term_link( $term_id, 'product_cat' );
                        $thumb_id  = get_term_meta( $term_id, 'thumbnail_id', true );
                        $image_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src();
                        ?>
                        <article class="theme-card" aria-label="<?php echo esc_attr( $term_name ); ?>">
                            <a href="<?php echo esc_url( $term_link ); ?>" class="theme-card__link">
                                <div class="theme-card__image-wrap">
                                    <img src="<?php echo esc_url( $image_url ); ?>"
                                         alt="<?php echo esc_attr( $term_name ); ?>"
                                         class="theme-card__image"
                                         loading="lazy"
                                         width="300"
                                         height="375">
                                </div>
                                <h3 class="theme-card__title"><?php echo esc_html( $term_name ); ?></h3>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    endif;

    // ============================================================
    // SECTION: BENEFITS BAR
    // ============================================================
    $benefits_heading    = get_theme_mod( 'decoblnd_benefits_heading', 'Why Choose Us' );
    $benefits_subheading = get_theme_mod( 'decoblnd_benefits_subheading', '' );
    $benefits = array();
    for ( $i = 1; $i <= 4; $i++ ) {
        $icon        = get_theme_mod( "decoblnd_benefit_{$i}_icon", '' );
        $b_heading   = get_theme_mod( "decoblnd_benefit_{$i}_heading", '' );
        $description = get_theme_mod( "decoblnd_benefit_{$i}_description", '' );
        if ( $b_heading ) {
            $benefits[] = array(
                'icon'        => $icon,
                'heading'     => $b_heading,
                'description' => $description,
            );
        }
    }
    ?>
    <section class="benefits-section section" aria-labelledby="benefits-heading">
        <div class="container">
            <?php if ( $benefits_heading || $benefits_subheading ) : ?>
                <div class="section-header section-header--center">
                    <?php if ( $benefits_heading ) : ?>
                        <h2 class="section-header__heading" id="benefits-heading"><?php echo esc_html( $benefits_heading ); ?></h2>
                    <?php endif; ?>
                    <?php if ( $benefits_subheading ) : ?>
                        <p class="section-header__subheading"><?php echo esc_html( $benefits_subheading ); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="benefits-grid">
                <?php if ( empty( $benefits ) ) :
                    $benefits = array(
                        array( 'icon' => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>', 'heading' => 'Free Shipping', 'description' => 'Free shipping on orders over $100.' ),
                        array( 'icon' => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>', 'heading' => 'Secure Payment', 'description' => '100% secure checkout.' ),
                        array( 'icon' => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>', 'heading' => 'Easy Returns', 'description' => '30-day hassle-free returns.' ),
                        array( 'icon' => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>', 'heading' => '24/7 Support', 'description' => 'Dedicated support team.' ),
                    );
                endif; ?>

                <?php foreach ( $benefits as $benefit ) : ?>
                    <article class="benefit-card" aria-label="<?php echo esc_attr( $benefit['heading'] ); ?>">
                        <div class="benefit-card__icon" aria-hidden="true">
                            <?php echo $benefit['icon']; // phpcs:ignore ?>
                        </div>
                        <h3 class="benefit-card__heading"><?php echo esc_html( $benefit['heading'] ); ?></h3>
                        <?php if ( $benefit['description'] ) : ?>
                            <p class="benefit-card__description"><?php echo esc_html( $benefit['description'] ); ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php
    // ============================================================
    // SECTION: REVIEWS
    // ============================================================
    $reviews_heading    = get_theme_mod( 'decoblnd_reviews_heading', 'What Our Customers Say' );
    $reviews_subheading = get_theme_mod( 'decoblnd_reviews_subheading', '' );

    $reviews_query = new WP_Query( array(
        'post_type'      => 'review',
        'posts_per_page' => 9,
        'post_status'    => 'publish',
        'meta_key'       => 'rating',
        'meta_query'     => array(
            array(
                'key'     => 'rating',
                'value'   => '0',
                'compare' => '>',
                'type'    => 'NUMERIC',
            ),
        ),
        'orderby'        => 'meta_value_num',
        'order'          => 'DESC',
    ) );
    ?>
    <section class="reviews-section section" aria-labelledby="reviews-heading">
        <div class="container">
            <?php if ( $reviews_heading || $reviews_subheading ) : ?>
                <div class="section-header">
                    <div class="section-header__text">
                        <?php if ( $reviews_heading ) : ?>
                            <h2 class="section-header__heading" id="reviews-heading"><?php echo esc_html( $reviews_heading ); ?></h2>
                        <?php endif; ?>
                        <?php if ( $reviews_subheading ) : ?>
                            <p class="section-header__subheading"><?php echo esc_html( $reviews_subheading ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ( $reviews_query->have_posts() ) : ?>
                <div class="reviews-carousel" data-swipe="true">
                    <div class="reviews-carousel__track">
                        <?php
                        while ( $reviews_query->have_posts() ) :
                            $reviews_query->the_post();
                            $review_id    = get_the_ID();
                            $rating       = (int) get_post_meta( $review_id, 'rating', true );
                            $review_text  = get_the_content();
                            $reviewer     = get_post_meta( $review_id, 'reviewer', true );
                            $review_email = get_post_meta( $review_id, 'reviewer_email', true );
                            $verified     = get_post_meta( $review_id, 'verified', true );
                            $product_id   = get_post_meta( $review_id, '_product_id', true );
                            $product_name = '';
                            if ( $product_id ) {
                                $product_obj = wc_get_product( $product_id );
                                if ( $product_obj ) {
                                    $product_name = $product_obj->get_name();
                                }
                            }

                            // Generate avatar from initials.
                            $initials = '';
                            if ( $reviewer ) {
                                $name_parts = explode( ' ', $reviewer );
                                $initials   = strtoupper( mb_substr( $name_parts[0], 0, 1 ) );
                                if ( count( $name_parts ) > 1 ) {
                                    $initials .= strtoupper( mb_substr( end( $name_parts ), 0, 1 ) );
                                }
                            }
                            ?>
                            <article class="review-card" aria-label="<?php echo esc_attr( sprintf( __( 'Review by %s', 'decoblnd' ), $reviewer ) ); ?>">
                                <div class="review-card__header">
                                    <div class="review-card__rating" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'decoblnd' ), $rating ) ); ?>">
                                        <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                                            <svg class="review-card__star<?php echo $i <= $rating ? ' is-filled' : ''; ?>" width="16" height="16" viewBox="0 0 24 24" fill="<?php echo $i <= $rating ? 'currentColor' : 'none'; ?>" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                            </svg>
                                        <?php endfor; ?>
                                    </div>
                                    <?php if ( $product_name ) : ?>
                                        <span class="review-card__product"><?php echo esc_html( $product_name ); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="review-card__body">
                                    <blockquote class="review-card__text"><?php echo esc_html( $review_text ); ?></blockquote>
                                </div>
                                <div class="review-card__footer">
                                    <div class="review-card__author">
                                        <span class="review-card__avatar"><?php echo esc_html( $initials ); ?></span>
                                        <span class="review-card__name"><?php echo esc_html( $reviewer ); ?></span>
                                    </div>
                                    <div class="review-card__meta">
                                        <time class="review-card__date" datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>">
                                            <?php echo esc_html( get_the_date() ); ?>
                                        </time>
                                        <?php if ( $verified ) : ?>
                                            <span class="review-card__verified" aria-label="<?php esc_attr_e( 'Verified purchase', 'decoblnd' ); ?>">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                                <?php esc_html_e( 'Verified', 'decoblnd' ); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </article>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                        ?>
                    </div>
                    <button class="reviews-carousel__arrow reviews-carousel__arrow--prev" aria-label="<?php esc_attr_e( 'Previous review', 'decoblnd' ); ?>">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
                    </button>
                    <button class="reviews-carousel__arrow reviews-carousel__arrow--next" aria-label="<?php esc_attr_e( 'Next review', 'decoblnd' ); ?>">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
                    </button>
                    <div class="reviews-carousel__dots" role="tablist" aria-label="<?php esc_attr_e( 'Review navigation', 'decoblnd' ); ?>"></div>
                </div>
            <?php else : ?>
                <p class="reviews-section__empty"><?php esc_html_e( 'No reviews yet. Be the first to share your experience!', 'decoblnd' ); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <?php
    // ============================================================
    // SECTION: NEWSLETTER
    // ============================================================
    $newsletter_heading     = get_theme_mod( 'decoblnd_newsletter_heading', 'Stay in the Loop' );
    $newsletter_subheading  = get_theme_mod( 'decoblnd_newsletter_subheading', 'Subscribe for exclusive offers, new arrivals, and styling tips.' );
    $newsletter_placeholder = get_theme_mod( 'decoblnd_newsletter_placeholder', 'Enter your email address' );
    $newsletter_button_text = get_theme_mod( 'decoblnd_newsletter_button_text', 'Subscribe' );
    ?>
    <section class="newsletter-section section" aria-labelledby="newsletter-heading">
        <div class="container container--narrow">
            <div class="newsletter-card">
                <div class="newsletter-card__content">
                    <?php if ( $newsletter_heading ) : ?>
                        <h2 class="newsletter-card__heading" id="newsletter-heading"><?php echo esc_html( $newsletter_heading ); ?></h2>
                    <?php endif; ?>
                    <?php if ( $newsletter_subheading ) : ?>
                        <p class="newsletter-card__subheading"><?php echo esc_html( $newsletter_subheading ); ?></p>
                    <?php endif; ?>
                </div>
                <form class="newsletter-card__form" action="#" method="post" aria-label="<?php esc_attr_e( 'Newsletter signup', 'decoblnd' ); ?>">
                    <?php wp_nonce_field( 'decoblnd_newsletter', 'decoblnd_newsletter_nonce' ); ?>
                    <label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'Email address', 'decoblnd' ); ?></label>
                    <input type="email"
                           id="newsletter-email"
                           name="email"
                           class="newsletter-card__input"
                           placeholder="<?php echo esc_attr( $newsletter_placeholder ); ?>"
                           required
                           autocomplete="email"
                           aria-describedby="newsletter-privacy">
                    <button type="submit" class="newsletter-card__button btn btn--primary">
                        <?php echo esc_html( $newsletter_button_text ); ?>
                    </button>
                </form>
                <p class="newsletter-card__privacy" id="newsletter-privacy">
                    <?php esc_html_e( 'We respect your privacy. Unsubscribe at any time.', 'decoblnd' ); ?>
                </p>
            </div>
        </div>
    </section>

</main>

<?php
// ============================================================
// MOBILE FLOATING ACTIONS
// ============================================================
?>
<div class="mobile-actions" role="navigation" aria-label="<?php esc_attr_e( 'Quick actions', 'decoblnd' ); ?>">
    <a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" class="mobile-actions__item" aria-label="<?php esc_attr_e( 'Search', 'decoblnd' ); ?>">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
    </a>
    <button class="mobile-actions__item mobile-actions__item--menu" aria-label="<?php esc_attr_e( 'Menu', 'decoblnd' ); ?>" aria-expanded="false" aria-controls="mobile-menu">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
    </button>
    <button class="mobile-actions__item mobile-actions__item--wishlist" aria-label="<?php esc_attr_e( 'Wishlist', 'decoblnd' ); ?>" disabled>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
    </button>
    <a href="<?php echo esc_url( class_exists( 'WooCommerce' ) ? wc_get_cart_url() : '#' ); ?>" class="mobile-actions__item mobile-actions__item--cart" aria-label="<?php esc_attr_e( 'Cart', 'decoblnd' ); ?>">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        <?php if ( class_exists( 'WooCommerce' ) ) :
            $cart_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
            if ( $cart_count > 0 ) : ?>
                <span class="mobile-actions__badge" aria-hidden="true"><?php echo esc_html( $cart_count ); ?></span>
            <?php endif;
        endif; ?>
    </a>
</div>

<?php
// ============================================================
// INLINE STYLES
// ============================================================
?>
<style>
:root {
    --color-maroon: #6F1D2F;
    --color-maroon-dark: #5A1724;
    --color-maroon-light: #8B2A3F;
    --color-ivory: #FDF8F3;
    --color-surface: #FFFFFF;
    --color-surface-alt: #F5F0EB;
    --color-text: #1A1A1A;
    --color-text-muted: #6B7280;
    --color-border: #E5E7EB;
    --color-success: #16A34A;
    --color-star: #F59E0B;
    --font-size-xs: 12px;
    --font-size-sm: 13px;
    --font-size-md: 15px;
    --font-size-lg: 18px;
    --font-size-xl: 24px;
    --font-size-2xl: 32px;
    --font-size-3xl: 44px;
    --font-size-4xl: 56px;
    --space-xs: 4px;
    --space-sm: 8px;
    --space-md: 16px;
    --space-lg: 24px;
    --space-xl: 40px;
    --space-2xl: 64px;
    --space-3xl: 80px;
    --radius-sm: 6px;
    --radius-md: 10px;
    --radius-lg: 14px;
    --radius-xl: 20px;
    --radius-pill: 999px;
    --container-max: 1280px;
    --container-narrow: 960px;
    --container-wide: 1440px;
    --gutter-desktop: 32px;
    --gutter-tablet: 24px;
    --gutter-mobile: 16px;
    --shadow-sm: 0 1px 3px rgba(0,0,0,0.08);
    --shadow-md: 0 4px 12px rgba(0,0,0,0.1);
    --shadow-lg: 0 8px 24px rgba(0,0,0,0.12);
    --shadow-hover: 0 12px 32px rgba(0,0,0,0.16);
    --shadow-floating: 0 8px 32px rgba(0,0,0,0.18);
    --transition-fast: 0.2s ease;
    --transition-base: 0.3s ease;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.front-page {
    overflow-x: hidden;
}

.screen-reader-text {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0,0,0,0);
    white-space: nowrap;
    border: 0;
}

.container {
    width: 100%;
    max-width: var(--container-max);
    margin: 0 auto;
    padding: 0 var(--gutter-mobile);
}

.container--narrow {
    max-width: var(--container-narrow);
}

.section {
    padding: var(--space-2xl) 0;
}

@media (min-width: 768px) {
    .container { padding: 0 var(--gutter-tablet); }
}
@media (min-width: 1024px) {
    .container { padding: 0 var(--gutter-desktop); }
}

/* ============================================================
   BUTTONS
   ============================================================ */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: var(--space-sm);
    padding: 12px 28px;
    font-size: var(--font-size-md);
    font-weight: 600;
    border: none;
    border-radius: var(--radius-md);
    cursor: pointer;
    text-decoration: none;
    transition: all var(--transition-fast);
    line-height: 1.4;
    white-space: nowrap;
}

.btn:focus-visible {
    outline: 2px solid var(--color-maroon);
    outline-offset: 2px;
}

.btn--primary {
    background: var(--color-maroon);
    color: #fff;
}
.btn--primary:hover { background: var(--color-maroon-dark); color: #fff; }

.btn--outline {
    background: transparent;
    color: var(--color-maroon);
    border: 1.5px solid var(--color-maroon);
}
.btn--outline:hover {
    background: var(--color-maroon);
    color: #fff;
}

.btn--sm {
    padding: 8px 20px;
    font-size: var(--font-size-sm);
}

/* ============================================================
   SECTION HEADER
   ============================================================ */
.section-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: var(--space-lg);
    margin-bottom: var(--space-xl);
    flex-wrap: wrap;
}

.section-header--center {
    justify-content: center;
    text-align: center;
    flex-direction: column;
    align-items: center;
}

.section-header__eyebrow {
    display: block;
    font-size: var(--font-size-sm);
    font-weight: 600;
    color: var(--color-maroon);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: var(--space-xs);
}

.section-header__heading {
    font-size: var(--font-size-2xl);
    font-weight: 700;
    color: var(--color-text);
    line-height: 1.2;
    margin-bottom: var(--space-xs);
}

@media (min-width: 768px) {
    .section-header__heading { font-size: var(--font-size-3xl); }
}

.section-header__subheading {
    font-size: var(--font-size-md);
    color: var(--color-text-muted);
    max-width: 540px;
    line-height: 1.6;
}

.section-header__cta {
    flex-shrink: 0;
}

/* ============================================================
   HERO CAROUSEL
   ============================================================ */
.hero-carousel {
    position: relative;
    width: 100%;
    height: clamp(360px, 125vw, 560px);
    overflow: hidden;
}

@media (min-width: 768px) {
    .hero-carousel { height: clamp(420px, 42vw, 680px); }
}

.hero-carousel__track {
    position: relative;
    width: 100%;
    height: 100%;
}

.hero-carousel__slides {
    position: relative;
    width: 100%;
    height: 100%;
}

.hero-carousel__slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.6s ease, visibility 0.6s ease;
}

.hero-carousel__slide.is-active {
    opacity: 1;
    visibility: visible;
}

.hero-carousel__image-wrap {
    position: absolute;
    inset: 0;
}

.hero-carousel__image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hero-carousel__placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--color-surface-alt) 0%, var(--color-maroon-light) 100%);
}

.hero-carousel__content {
    position: absolute;
    bottom: var(--space-xl);
    left: var(--gutter-mobile);
    right: var(--gutter-mobile);
    max-width: 620px;
    padding: var(--space-lg);
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(12px);
    border-radius: var(--radius-lg);
}

@media (min-width: 768px) {
    .hero-carousel__content {
        bottom: auto;
        top: 50%;
        transform: translateY(-50%);
        left: var(--gutter-desktop);
        right: auto;
        padding: var(--space-xl);
    }
}

.hero-carousel__eyebrow {
    display: block;
    font-size: var(--font-size-sm);
    font-weight: 600;
    color: var(--color-maroon);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: var(--space-sm);
}

.hero-carousel__heading {
    font-size: var(--font-size-2xl);
    font-weight: 700;
    color: var(--color-text);
    line-height: 1.15;
    margin-bottom: var(--space-md);
}

@media (min-width: 768px) {
    .hero-carousel__heading { font-size: var(--font-size-4xl); }
}

.hero-carousel__subheading {
    font-size: var(--font-size-md);
    color: var(--color-text-muted);
    line-height: 1.6;
    margin-bottom: var(--space-lg);
    max-width: 480px;
}

.hero-carousel__cta {
    display: inline-flex;
}

.hero-carousel__arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: rgba(255,255,255,0.9);
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--color-text);
    box-shadow: var(--shadow-md);
    transition: all var(--transition-fast);
}

.hero-carousel__arrow:hover {
    background: #fff;
    box-shadow: var(--shadow-lg);
}

.hero-carousel__arrow:focus-visible {
    outline: 2px solid var(--color-maroon);
    outline-offset: 2px;
}

.hero-carousel__arrow--prev { left: var(--space-md); }
.hero-carousel__arrow--next { right: var(--space-md); }

@media (max-width: 767px) {
    .hero-carousel__arrow { width: 40px; height: 40px; }
    .hero-carousel__arrow--prev { left: var(--space-sm); }
    .hero-carousel__arrow--next { right: var(--space-sm); }
}

.hero-carousel__dots {
    position: absolute;
    bottom: var(--space-md);
    left: 50%;
    transform: translateX(-50%);
    z-index: 10;
    display: flex;
    gap: var(--space-sm);
}

.hero-carousel__dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: rgba(255,255,255,0.5);
    border: none;
    cursor: pointer;
    transition: all var(--transition-fast);
}

.hero-carousel__dot.is-active {
    background: var(--color-maroon);
    transform: scale(1.2);
}

.hero-carousel__dot:focus-visible {
    outline: 2px solid var(--color-maroon);
    outline-offset: 2px;
}

/* ============================================================
   PRODUCT CAROUSEL / GRID
   ============================================================ */
.product-carousel {
    position: relative;
    overflow: hidden;
}

.product-carousel__track {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
}

@media (min-width: 768px) {
    .product-carousel__track {
        grid-template-columns: repeat(3, 1fr);
        gap: var(--space-md);
    }
}

@media (min-width: 1024px) {
    .product-carousel__track {
        grid-template-columns: repeat(5, 1fr);
        gap: 20px;
    }
}

/* ============================================================
   PRODUCT CARD
   ============================================================ */
.product-card {
    background: var(--color-surface);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    transition: transform var(--transition-base), box-shadow var(--transition-base);
}

.product-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-hover);
}

.product-card__link {
    display: block;
    text-decoration: none;
}

.product-card__image-wrap {
    position: relative;
    aspect-ratio: 1/1;
    padding: 12px;
    background: var(--color-surface-alt);
    border-radius: var(--radius-lg);
    overflow: hidden;
}

.product-card__image {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: transform var(--transition-base);
}

.product-card:hover .product-card__image {
    transform: scale(1.3);
}

.product-card__badge {
    position: absolute;
    top: var(--space-sm);
    left: var(--space-sm);
    padding: 4px 12px;
    font-size: var(--font-size-xs);
    font-weight: 600;
    border-radius: var(--radius-pill);
    z-index: 2;
}

.product-card__badge--sale {
    background: var(--color-maroon);
    color: #fff;
}

.product-card__badge--new {
    background: var(--color-success);
    color: #fff;
}

.product-card__body {
    padding: var(--space-md);
}

.product-card__title {
    font-size: var(--font-size-md);
    font-weight: 600;
    color: var(--color-text);
    margin-bottom: var(--space-xs);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
}

.product-card__title a {
    text-decoration: none;
    color: inherit;
}

.product-card__title a:hover {
    color: var(--color-maroon);
}

.product-card__rating {
    display: flex;
    align-items: center;
    gap: 2px;
    margin-bottom: var(--space-sm);
}

.product-card__star {
    color: var(--color-border);
}

.product-card__star.is-filled {
    color: var(--color-star);
}

.product-card__rating-count {
    font-size: var(--font-size-sm);
    color: var(--color-text-muted);
    margin-left: var(--space-xs);
}

.product-card__price {
    margin-bottom: var(--space-md);
    font-size: var(--font-size-lg);
    font-weight: 700;
    color: var(--color-text);
    line-height: 1.3;
}

.product-card__price del {
    font-size: var(--font-size-sm);
    font-weight: 400;
    color: var(--color-text-muted);
    margin-left: var(--space-xs);
}

.product-card__price ins {
    text-decoration: none;
}

.product-card__actions .button {
    width: 100%;
    height: 44px;
    border-radius: var(--radius-md);
    font-size: var(--font-size-sm);
    font-weight: 600;
    background: var(--color-maroon);
    color: #fff;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background var(--transition-fast);
    text-decoration: none;
}

.product-card__actions .button:hover {
    background: var(--color-maroon-dark);
}

/* ============================================================
   VIDEO PRODUCT CARD
   ============================================================ */
.video-product-card {
    border-radius: var(--radius-lg);
    overflow: hidden;
    background: var(--color-surface);
    box-shadow: var(--shadow-sm);
    transition: transform var(--transition-base), box-shadow var(--transition-base);
}

.video-product-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-hover);
}

.video-product-card__link {
    display: block;
    text-decoration: none;
    color: inherit;
}

.video-product-card__media {
    position: relative;
    aspect-ratio: 9/16;
    overflow: hidden;
}

.video-product-card__video,
.video-product-card__image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.video-product-card__overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 50%);
    opacity: 0.35;
}

.video-product-card__content {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: var(--space-md);
    z-index: 2;
}

.video-product-card__title {
    font-size: var(--font-size-md);
    font-weight: 600;
    color: #fff;
    margin-bottom: var(--space-xs);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.video-product-card__price {
    font-size: var(--font-size-md);
    font-weight: 700;
    color: #fff;
    margin-bottom: var(--space-sm);
}

.video-product-card__cta {
    display: inline-flex;
}

/* ============================================================
   CATEGORY CARD
   ============================================================ */
.category-grid,
.theme-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: var(--space-md);
}

@media (min-width: 768px) {
    .category-grid,
    .theme-grid {
        grid-template-columns: repeat(4, 1fr);
        gap: var(--space-lg);
    }
}

@media (min-width: 1024px) {
    .category-grid,
    .theme-grid {
        grid-template-columns: repeat(6, 1fr);
    }
}

.category-card,
.theme-card {
    background: var(--color-surface);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    transition: box-shadow var(--transition-base);
}

.category-card:hover,
.theme-card:hover {
    box-shadow: var(--shadow-hover);
}

.category-card__link,
.theme-card__link {
    display: block;
    text-decoration: none;
    color: inherit;
}

.category-card__image-wrap,
.theme-card__image-wrap {
    overflow: hidden;
}

.category-card__image-wrap {
    aspect-ratio: 1/1;
}

.theme-card__image-wrap {
    aspect-ratio: 4/5;
}

.category-card__image,
.theme-card__image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform var(--transition-base);
}

.category-card:hover .category-card__image,
.theme-card:hover .theme-card__image {
    transform: scale(1.3);
}

.category-card__title,
.theme-card__title {
    padding: var(--space-md);
    font-size: var(--font-size-md);
    font-weight: 600;
    color: var(--color-text);
    text-align: center;
}

/* ============================================================
   REEL CARD
   ============================================================ */
.reel-card {
    border-radius: var(--radius-lg);
    overflow: hidden;
    background: var(--color-surface);
    box-shadow: var(--shadow-sm);
    transition: transform var(--transition-base), box-shadow var(--transition-base);
}

.reel-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-hover);
}

.reel-card__link {
    display: block;
    text-decoration: none;
    color: inherit;
}

.reel-card__media {
    position: relative;
    aspect-ratio: 9/16;
    overflow: hidden;
}

.reel-card__video,
.reel-card__image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.reel-card__overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 50%);
    opacity: 0.35;
}

.reel-card__content {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: var(--space-md);
    display: flex;
    align-items: center;
    justify-content: space-between;
    z-index: 2;
}

.reel-card__title {
    font-size: var(--font-size-md);
    font-weight: 600;
    color: #fff;
}

.reel-card__icon {
    color: #fff;
    flex-shrink: 0;
}

/* ============================================================
   BENEFITS
   ============================================================ */
.benefits-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: var(--space-md);
}

@media (min-width: 768px) {
    .benefits-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (min-width: 1024px) {
    .benefits-grid { grid-template-columns: repeat(4, 1fr); }
}

.benefit-card {
    background: var(--color-surface);
    padding: var(--space-lg);
    border-radius: var(--radius-lg);
    text-align: center;
    transition: box-shadow var(--transition-base);
}

.benefit-card:hover {
    box-shadow: var(--shadow-md);
}

.benefit-card__icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: var(--color-surface-alt);
    color: var(--color-maroon);
    margin-bottom: var(--space-md);
}

.benefit-card__heading {
    font-size: var(--font-size-lg);
    font-weight: 700;
    color: var(--color-text);
    margin-bottom: var(--space-sm);
}

.benefit-card__description {
    font-size: var(--font-size-sm);
    color: var(--color-text-muted);
    line-height: 1.6;
}

/* ============================================================
   REVIEWS
   ============================================================ */
.reviews-carousel {
    position: relative;
}

.reviews-carousel__track {
    display: grid;
    grid-template-columns: 1fr;
    gap: var(--space-md);
}

@media (min-width: 768px) {
    .reviews-carousel__track { grid-template-columns: repeat(2, 1fr); }
}

@media (min-width: 1024px) {
    .reviews-carousel__track { grid-template-columns: repeat(3, 1fr); }
}

.review-card {
    background: var(--color-surface);
    padding: var(--space-lg);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    display: flex;
    flex-direction: column;
}

.review-card__header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: var(--space-md);
    flex-wrap: wrap;
    gap: var(--space-sm);
}

.review-card__rating {
    display: flex;
    gap: 2px;
}

.review-card__star { color: var(--color-border); }
.review-card__star.is-filled { color: var(--color-star); }

.review-card__product {
    font-size: var(--font-size-xs);
    color: var(--color-text-muted);
    background: var(--color-surface-alt);
    padding: 2px 8px;
    border-radius: var(--radius-sm);
}

.review-card__body {
    flex: 1;
    margin-bottom: var(--space-lg);
}

.review-card__text {
    font-size: var(--font-size-md);
    color: var(--color-text);
    line-height: 1.6;
    display: -webkit-box;
    -webkit-line-clamp: 6;
    -webkit-box-orient: vertical;
    overflow: hidden;
    font-style: normal;
    border: none;
    padding: 0;
    margin: 0;
}

.review-card__footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: var(--space-md);
    border-top: 1px solid var(--color-border);
}

.review-card__author {
    display: flex;
    align-items: center;
    gap: var(--space-sm);
}

.review-card__avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--color-maroon);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: var(--font-size-sm);
    font-weight: 600;
}

.review-card__name {
    font-size: var(--font-size-sm);
    font-weight: 600;
    color: var(--color-text);
}

.review-card__meta {
    display: flex;
    align-items: center;
    gap: var(--space-sm);
}

.review-card__date {
    font-size: var(--font-size-xs);
    color: var(--color-text-muted);
}

.review-card__verified {
    display: inline-flex;
    align-items: center;
    gap: 2px;
    font-size: var(--font-size-xs);
    color: var(--color-success);
    font-weight: 600;
}

.reviews-carousel__arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: rgba(255,255,255,0.9);
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--color-text);
    box-shadow: var(--shadow-md);
    transition: all var(--transition-fast);
}

.reviews-carousel__arrow:hover {
    background: #fff;
    box-shadow: var(--shadow-lg);
}

.reviews-carousel__arrow--prev { left: var(--space-sm); }
.reviews-carousel__arrow--next { right: var(--space-sm); }

@media (min-width: 1024px) {
    .reviews-carousel__arrow--prev { left: calc(-1 * var(--space-xl)); }
    .reviews-carousel__arrow--next { right: calc(-1 * var(--space-xl)); }
}

.reviews-carousel__dots {
    display: flex;
    justify-content: center;
    gap: var(--space-sm);
    margin-top: var(--space-lg);
}

.reviews-section__empty {
    text-align: center;
    color: var(--color-text-muted);
    font-size: var(--font-size-md);
    padding: var(--space-2xl) 0;
}

/* ============================================================
   NEWSLETTER
   ============================================================ */
.newsletter-card {
    background: var(--color-surface);
    border-radius: var(--radius-xl);
    padding: var(--space-2xl) var(--space-xl);
    text-align: center;
    box-shadow: var(--shadow-md);
}

.newsletter-card__heading {
    font-size: var(--font-size-2xl);
    font-weight: 700;
    color: var(--color-text);
    margin-bottom: var(--space-sm);
}

@media (min-width: 768px) {
    .newsletter-card__heading { font-size: var(--font-size-3xl); }
}

.newsletter-card__subheading {
    font-size: var(--font-size-md);
    color: var(--color-text-muted);
    margin-bottom: var(--space-xl);
    max-width: 480px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.6;
}

.newsletter-card__form {
    display: flex;
    gap: var(--space-sm);
    max-width: 520px;
    margin: 0 auto var(--space-md);
}

@media (max-width: 767px) {
    .newsletter-card__form {
        flex-direction: column;
    }
}

.newsletter-card__input {
    flex: 1;
    height: 48px;
    padding: 0 var(--space-md);
    border: 1.5px solid var(--color-border);
    border-radius: var(--radius-md);
    font-size: var(--font-size-md);
    background: var(--color-surface-alt);
    color: var(--color-text);
    outline: none;
    transition: border-color var(--transition-fast);
}

.newsletter-card__input:focus {
    border-color: var(--color-maroon);
}

.newsletter-card__input::placeholder {
    color: var(--color-text-muted);
}

.newsletter-card__button {
    height: 48px;
    padding: 0 var(--space-xl);
    flex-shrink: 0;
}

.newsletter-card__privacy {
    font-size: var(--font-size-xs);
    color: var(--color-text-muted);
}

/* ============================================================
   MOBILE FLOATING ACTIONS
   ============================================================ */
.mobile-actions {
    display: none;
    position: fixed;
    bottom: calc(12px + env(safe-area-inset-bottom, 0px));
    left: 50%;
    transform: translateX(-50%);
    z-index: 1000;
    background: var(--color-surface);
    border-radius: var(--radius-pill);
    box-shadow: var(--shadow-floating);
    padding: var(--space-sm) var(--space-md);
    gap: var(--space-xs);
    align-items: center;
}

@media (max-width: 767px) {
    .mobile-actions {
        display: flex;
    }
}

.mobile-actions__item {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: transparent;
    border: none;
    cursor: pointer;
    color: var(--color-text);
    text-decoration: none;
    position: relative;
    transition: background var(--transition-fast);
}

.mobile-actions__item:hover {
    background: var(--color-surface-alt);
}

.mobile-actions__item:focus-visible {
    outline: 2px solid var(--color-maroon);
    outline-offset: 2px;
}

.mobile-actions__item--wishlist {
    opacity: 0.4;
    cursor: not-allowed;
}

.mobile-actions__badge {
    position: absolute;
    top: 4px;
    right: 2px;
    min-width: 18px;
    height: 18px;
    padding: 0 5px;
    font-size: 10px;
    font-weight: 700;
    line-height: 18px;
    text-align: center;
    color: #fff;
    background: var(--color-maroon);
    border-radius: var(--radius-pill);
}

/* ============================================================
   CAROUSEL JS HELPERS (minimal)
   ============================================================ */
.hero-carousel__slide {
    transition: opacity 0.6s ease, visibility 0.6s ease, transform 0.6s ease;
}

.hero-carousel__slide:not(.is-active) {
    transform: scale(1.02);
}

.hero-carousel__slide.is-active {
    transform: scale(1);
}

/* Touch/swipe visual hint */
.product-carousel[data-swipe="true"] .product-carousel__track {
    cursor: grab;
}

.product-carousel[data-swipe="true"] .product-carousel__track:active {
    cursor: grabbing;
}
</style>

<script>
(function() {
    'use strict';

    // Hero Carousel
    var heroSlides = document.querySelectorAll('.hero-carousel__slide');
    var heroDots = document.querySelectorAll('.hero-carousel__dot');
    var heroPrev = document.querySelector('.hero-carousel__arrow--prev');
    var heroNext = document.querySelector('.hero-carousel__arrow--next');
    var currentSlide = 0;
    var slideCount = heroSlides.length;
    var autoplayInterval;

    function goToSlide(index) {
        if (index < 0) index = slideCount - 1;
        if (index >= slideCount) index = 0;
        heroSlides.forEach(function(s, i) {
            s.classList.toggle('is-active', i === index);
            s.setAttribute('aria-hidden', i !== index ? 'true' : 'false');
        });
        heroDots.forEach(function(d, i) {
            d.classList.toggle('is-active', i === index);
            d.setAttribute('aria-selected', i === index ? 'true' : 'false');
        });
        currentSlide = index;
    }

    function nextSlide() { goToSlide(currentSlide + 1); }
    function prevSlide() { goToSlide(currentSlide - 1); }

    function startAutoplay() {
        stopAutoplay();
        autoplayInterval = setInterval(nextSlide, 5000);
    }

    function stopAutoplay() {
        clearInterval(autoplayInterval);
    }

    if (slideCount > 1) {
        if (heroNext) heroNext.addEventListener('click', function() { nextSlide(); startAutoplay(); });
        if (heroPrev) heroPrev.addEventListener('click', function() { prevSlide(); startAutoplay(); });
        heroDots.forEach(function(dot) {
            dot.addEventListener('click', function() {
                goToSlide(parseInt(this.dataset.slide));
                startAutoplay();
            });
        });

        // Touch/swipe support for hero
        var heroEl = document.querySelector('.hero-carousel');
        var touchStartX = 0;
        if (heroEl) {
            heroEl.addEventListener('touchstart', function(e) { touchStartX = e.touches[0].clientX; }, { passive: true });
            heroEl.addEventListener('touchend', function(e) {
                var diff = touchStartX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 50) {
                    diff > 0 ? nextSlide() : prevSlide();
                    startAutoplay();
                }
            }, { passive: true });
        }

        startAutoplay();

        // Pause on hover/focus
        heroEl.addEventListener('mouseenter', stopAutoplay);
        heroEl.addEventListener('mouseleave', startAutoplay);
        heroEl.addEventListener('focusin', stopAutoplay);
        heroEl.addEventListener('focusout', startAutoplay);

        // Keyboard
        heroEl.setAttribute('tabindex', '0');
        heroEl.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowLeft') { prevSlide(); startAutoplay(); }
            if (e.key === 'ArrowRight') { nextSlide(); startAutoplay(); }
        });
    }

    // Video autoplay on intersection
    var videos = document.querySelectorAll('.video-product-card__video, .reel-card__video');
    if ('IntersectionObserver' in window) {
        var videoObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                var video = entry.target;
                if (entry.isIntersecting) {
                    video.play().catch(function() {});
                } else {
                    video.pause();
                }
            });
        }, { threshold: 0.3 });
        videos.forEach(function(v) { videoObserver.observe(v); });
    }

})();
</script>

<?php
get_footer();

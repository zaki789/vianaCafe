<?php
/**
 * Luxury Cafe Theme Functions
 */

// تنظیم پشتیبانی از ووکامرس
function luxury_cafe_setup() {
    add_theme_support('woocommerce');
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    
    // اضافه کردن سایز تصویر مخصوص
    add_image_size('luxury_cafe_product', 400, 300, true);
}
add_action('after_setup_theme', 'luxury_cafe_setup');

// اضافه کردن استایل‌ها و اسکریپت‌ها
function luxury_cafe_scripts() {
    wp_enqueue_style('luxury-cafe-style', get_stylesheet_uri());
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
    
    wp_enqueue_script('luxury-cafe-script', get_template_directory_uri() . '/js/main.js', array('jquery'), '1.0', true);
    
    // انتقال داده‌ها به JavaScript برای AJAX
    wp_localize_script('luxury-cafe-script', 'luxury_cafe_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('luxury_cafe_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'luxury_cafe_scripts');

// غیرفعال کردن استایل پیشفرض ووکامرس
function disable_woocommerce_styles($styles) {
    unset($styles['woocommerce-general']);
    unset($styles['woocommerce-layout']);
    unset($styles['woocommerce-smallscreen']);
    return $styles;
}
add_filter('woocommerce_enqueue_styles', 'disable_woocommerce_styles');

// تابع برای نمایش مستقیم محصول
function luxury_cafe_display_product($product_id) {
    $product = wc_get_product($product_id);
    
    if (!$product) {
        return;
    }
    
    // دریافت دسته‌بندی‌های محصول
    $categories = get_the_terms($product_id, 'product_cat');
    $category_slug = 'all';
    if ($categories && !is_wp_error($categories)) {
        $primary_category = $categories[0];
        $category_slug = $primary_category->slug;
    }
    
    // اطلاعات محصول
    $product_name = $product->get_name();
    $product_price = $product->get_price_html();
    $product_description = $product->get_short_description() ?: $product->get_description();
    
    // اگر توضیحات خیلی طولانی است، کوتاه کنیم
    if (strlen($product_description) > 100) {
        $product_description = substr($product_description, 0, 100) . '...';
    }
    
    // قیمت
    $regular_price = $product->get_regular_price();
    $sale_price = $product->get_sale_price();
    $on_sale = $product->is_on_sale();
    ?>
    
    <div class="menu-item" data-category="<?php echo esc_attr($category_slug); ?>">
        <div class="item-image">
            <?php 
            if (has_post_thumbnail($product_id)) {
                echo get_the_post_thumbnail($product_id, 'luxury_cafe_product', array('class' => 'product-image'));
            } else {
                echo '<img src="' . esc_url(wc_placeholder_img_src()) . '" alt="' . esc_attr($product_name) . '">';
            }
            ?>
            
            <?php if ($on_sale && $sale_price): ?>
                <div class="sale-badge">تخفیف</div>
            <?php endif; ?>
        </div>
        
        <div class="item-content">
            <div class="item-title">
                <h3><?php echo esc_html($product_name); ?></h3>
                <div class="price-container">
                    <?php if ($on_sale && $regular_price): ?>
                        <span class="regular-price"><?php echo wc_price($regular_price); ?></span>
                    <?php endif; ?>
                    <span class="item-price"><?php echo $product_price; ?></span>
                </div>
            </div>
            
            <?php if ($product_description): ?>
                <div class="item-description">
                    <?php echo esc_html($product_description); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

// هندلر AJAX برای فیلتر محصولات
function luxury_cafe_filter_products() {
    // بررسی nonce برای امنیت
    if (!wp_verify_nonce($_POST['nonce'], 'luxury_cafe_nonce')) {
        wp_die('خطای امنیتی');
    }
    
    $category = sanitize_text_field($_POST['category']);
    
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_query' => array(
            array(
                'key' => '_price',
                'compare' => 'EXISTS'
            )
        )
    );
    
    if ($category !== 'all') {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'product_cat',
                'field' => 'slug',
                'terms' => $category
            )
        );
    }
    
    $products = new WP_Query($args);
    
    ob_start();
    
    if ($products->have_posts()) {
        while ($products->have_posts()) {
            $products->the_post();
            luxury_cafe_display_product(get_the_ID());
        }
        wp_reset_postdata();
    } else {
        echo '<p class="no-products">محصولی در این دسته‌بندی یافت نشد.</p>';
    }
    
    $output = ob_get_clean();
    echo $output;
    
    wp_die();
}
add_action('wp_ajax_filter_products', 'luxury_cafe_filter_products');
add_action('wp_ajax_nopriv_filter_products', 'luxury_cafe_filter_products');

// شخصی‌سازی رنگ‌ها
function luxury_cafe_customize_register($wp_customize) {
    // بخش رنگ‌های قالب
    $wp_customize->add_section('luxury_cafe_colors', array(
        'title' => 'رنگ‌بندی قالب Luxury Cafe',
        'priority' => 30,
    ));
    
    // رنگ اصلی
    $wp_customize->add_setting('primary_color', array(
        'default' => '#1a1a2e',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', array(
        'label' => 'رنگ اصلی',
        'section' => 'luxury_cafe_colors',
        'settings' => 'primary_color',
    )));
    
    // رنگ ثانویه
    $wp_customize->add_setting('secondary_color', array(
        'default' => '#16213e',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'secondary_color', array(
        'label' => 'رنگ ثانویه',
        'section' => 'luxury_cafe_colors',
        'settings' => 'secondary_color',
    )));
    
    // رنگ طلایی
    $wp_customize->add_setting('accent_color', array(
        'default' => '#c89b3c',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accent_color', array(
        'label' => 'رنگ طلایی',
        'section' => 'luxury_cafe_colors',
        'settings' => 'accent_color',
    )));
}
add_action('customize_register', 'luxury_cafe_customize_register');

// استایل دینامیک
function luxury_cafe_dynamic_styles() {
    $primary_color = get_theme_mod('primary_color', '#1a1a2e');
    $secondary_color = get_theme_mod('secondary_color', '#16213e');
    $accent_color = get_theme_mod('accent_color', '#c89b3c');
    ?>
    <style>
        :root {
            --primary: <?php echo $primary_color; ?>;
            --secondary: <?php echo $secondary_color; ?>;
            --accent: <?php echo $accent_color; ?>;
            --accent-light: <?php echo luxury_cafe_lighten_color($accent_color, 40); ?>;
            --gold-gradient: linear-gradient(135deg, <?php echo $accent_color; ?>, <?php echo luxury_cafe_lighten_color($accent_color, 30); ?>, <?php echo $accent_color; ?>);
        }
    </style>
    <?php
}
add_action('wp_head', 'luxury_cafe_dynamic_styles');

function luxury_cafe_lighten_color($color, $percent) {
    $color = str_replace('#', '', $color);
    if (strlen($color) == 3) {
        $color = $color[0].$color[0].$color[1].$color[1].$color[2].$color[2];
    }
    $rgb = array(
        hexdec(substr($color, 0, 2)),
        hexdec(substr($color, 2, 2)),
        hexdec(substr($color, 4, 2))
    );
    
    for ($i = 0; $i < 3; $i++) {
        $rgb[$i] = min(255, max(0, $rgb[$i] + $rgb[$i] * $percent / 100));
    }
    
    return sprintf('#%02x%02x%02x', $rgb[0], $rgb[1], $rgb[2]);
}
?>
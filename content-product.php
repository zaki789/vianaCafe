<?php
/**
 * Template for displaying products - نسخه جایگزین
 */

global $product;

// اگر آبجکت محصول وجود ندارد، آن را ایجاد کن
if (!is_a($product, 'WC_Product')) {
    $product = wc_get_product(get_the_ID());
}

// اگر بازهم محصولی نبود، خروج
if (!$product) {
    return;
}

// دریافت دسته‌بندی‌های محصول
$categories = get_the_terms($product->get_id(), 'product_cat');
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
if (strlen($product_description) > 120) {
    $product_description = substr($product_description, 0, 120) . '...';
}

// تصویر محصول
$product_image = $product->get_image('large', array('class' => 'product-image'));

// وضعیت موجودی
$stock_status = $product->get_stock_status();
$in_stock = $stock_status === 'instock';
?>

<div class="menu-item" data-category="<?php echo esc_attr($category_slug); ?>">
    <div class="item-image">
        <?php 
        if (has_post_thumbnail()) {
            echo $product_image;
        } else {
            echo '<img src="' . esc_url(wc_placeholder_img_src()) . '" alt="' . esc_attr($product_name) . '">';
        }
        ?>
        <?php if (!$in_stock): ?>
            <div class="out-of-stock-badge">ناموجود</div>
        <?php endif; ?>
    </div>
    
    <div class="item-content">
        <div class="item-title">
            <h3><?php echo esc_html($product_name); ?></h3>
            <span class="item-price"><?php echo $product_price; ?></span>
        </div>
        
        <?php if ($product_description): ?>
            <div class="item-description">
                <?php echo esc_html($product_description); ?>
            </div>
        <?php endif; ?>
        
        <div class="product-actions">
            <?php if ($in_stock): ?>
                <a href="<?php echo esc_url($product->add_to_cart_url()); ?>" 
                   data-quantity="1" 
                   class="add-to-cart-btn ajax_add_to_cart" 
                   data-product_id="<?php echo $product->get_id(); ?>" 
                   data-product_sku="<?php echo $product->get_sku(); ?>" 
                   aria-label="افزودن <?php echo esc_attr($product_name); ?> به سبد خرید">
                    <i class="fas fa-shopping-cart"></i>
                    افزودن به سبد خرید
                </a>
            <?php else: ?>
                <button class="add-to-cart-btn out-of-stock" disabled>
                    <i class="fas fa-times"></i>
                    ناموجود
                </button>
            <?php endif; ?>
            
            <a href="<?php echo esc_url(get_permalink($product->get_id())); ?>" class="view-details-btn">
                <i class="fas fa-eye"></i>
                مشاهده جزئیات
            </a>
        </div>
    </div>
</div>
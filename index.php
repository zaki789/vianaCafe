<?php get_header(); ?>

<!-- بخش هیرو -->
<section class="hero">
    <div class="hero-content">
        <h1><?php echo get_bloginfo('name'); ?></h1>
        <p><?php echo get_bloginfo('description'); ?></p>
    </div>
</section>

<!-- فیلتر دسته‌بندی -->
<section class="category-filter">
    <div class="container">
        <h2 class="section-title">منوی کافه</h2>
        <div class="category-buttons">
            <button class="category-btn active" data-category="all">همه</button>
            <?php
            $categories = get_terms(array(
                'taxonomy' => 'product_cat',
                'hide_empty' => true,
                'orderby' => 'name',
                'order' => 'ASC'
            ));
            
            if ($categories && !is_wp_error($categories)) {
                foreach ($categories as $category) {
                    echo '<button class="category-btn" data-category="' . esc_attr($category->slug) . '">' . esc_html($category->name) . '</button>';
                }
            }
            ?>
        </div>
    </div>
</section>

<!-- بخش منو -->
<div class="container">
    <section class="menu-section">
        <div class="menu-items" id="products-container">
            <?php
            // کوئری ساده برای محصولات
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
            
            $products = new WP_Query($args);
            
            if ($products->have_posts()) {
                while ($products->have_posts()) {
                    $products->the_post();
                    luxury_cafe_display_product(get_the_ID());
                }
                wp_reset_postdata();
            } else {
                echo '<div class="no-products">';
                echo '<p>هیچ محصولی یافت نشد.</p>';
                echo '</div>';
            }
            ?>
        </div>
    </section>
</div>

<?php get_footer(); ?>
// فیلتر محصولات با AJAX
jQuery(document).ready(function($) {
    // فیلتر دسته‌بندی
    $('.category-btn').on('click', function() {
        var category = $(this).data('category');
        var $container = $('#products-container');
        
        // آپدیت وضعیت دکمه‌ها
        $('.category-btn').removeClass('active');
        $(this).addClass('active');
        
        // نمایش لودینگ
        $container.html('<div class="loading"><i class="fas fa-spinner fa-spin"></i> در حال بارگذاری محصولات...</div>');
        
        // درخواست AJAX
        $.ajax({
            url: luxury_cafe_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'filter_products',
                category: category,
                nonce: luxury_cafe_ajax.nonce
            },
            success: function(response) {
                $container.html(response);
                
                // انیمیشن برای محصولات جدید
                $('.menu-item').hide().fadeIn(400);
            },
            error: function(xhr, status, error) {
                console.error('خطا در بارگذاری محصولات:', error);
                $container.html('<div class="error"><i class="fas fa-exclamation-triangle"></i> خطا در بارگذاری محصولات. لطفا صفحه را رفرش کنید.</div>');
            }
        });
    });
});
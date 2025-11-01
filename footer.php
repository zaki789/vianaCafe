    <!-- فوتر -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>درباره <?php echo get_bloginfo('name'); ?></h3>
                    <p><?php echo get_bloginfo('description'); ?></p>
                    <!-- <div class="social-links">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-telegram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                    </div> -->
                </div>
                <div class="footer-section">
                    <h3>ساعات کاری</h3>
                    <p>هروز هفته : 7 صبح تا 12 شب</p>
    
                </div>
                <div class="footer-section">
                    <h3>تماس با ما</h3>
                    <p><i class="fas fa-map-marker-alt"></i> آدرس: تهران، تهرانپارس بین پروین و فلکه سوم </p>
                    <p><i class="fas fa-phone"></i> تلفن: 021-12345678</p>
                   
                </div>
            </div>
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> <?php echo get_bloginfo('name'); ?>. تمامی حقوق محفوظ است.</p>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
    
    <script>
    // فیلتر دسته‌بندی
    document.addEventListener('DOMContentLoaded', function() {
        const categoryButtons = document.querySelectorAll('.category-btn');
        const menuItems = document.querySelectorAll('.menu-item');
        
        categoryButtons.forEach(button => {
            button.addEventListener('click', function() {
                // حذف کلاس active از همه دکمه‌ها
                categoryButtons.forEach(btn => btn.classList.remove('active'));
                
                // اضافه کردن کلاس active به دکمه کلیک شده
                this.classList.add('active');
                
                const category = this.getAttribute('data-category');
                
                // نمایش آیتم‌ها بر اساس دسته‌بندی
                menuItems.forEach(item => {
                    if (category === 'all' || item.getAttribute('data-category') === category) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    });
    </script>
</body>
</html>
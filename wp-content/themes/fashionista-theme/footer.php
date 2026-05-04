<footer class="site-footer">
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
        <?php
        wp_nav_menu(array(
            'theme_location' => 'footer',
            'container' => 'nav',
            'fallback_cb' => false
        ));
        ?>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

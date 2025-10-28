</main><!-- #main-content -->

<footer class="site-footer">
    <div class="container">
        <div class="footer-content">
            <?php if (is_active_sidebar('footer-1')): ?>
                <div class="footer-section">
                    <?php dynamic_sidebar('footer-1'); ?>
                </div>
            <?php else: ?>
                <div class="footer-section">
                    <h3><?php _e('About Us', 'elite-business-school'); ?></h3>
                    <p><?php bloginfo('description'); ?></p>
                </div>
            <?php endif; ?>

            <?php if (is_active_sidebar('footer-2')): ?>
                <div class="footer-section">
                    <?php dynamic_sidebar('footer-2'); ?>
                </div>
            <?php else: ?>
                <div class="footer-section">
                    <h3><?php _e('Quick Links', 'elite-business-school'); ?></h3>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer',
                        'container'      => false,
                        'fallback_cb'    => false,
                    ));
                    ?>
                </div>
            <?php endif; ?>

            <?php if (is_active_sidebar('footer-3')): ?>
                <div class="footer-section">
                    <?php dynamic_sidebar('footer-3'); ?>
                </div>
            <?php else: ?>
                <div class="footer-section">
                    <h3><?php _e('Contact', 'elite-business-school'); ?></h3>
                    <ul>
                        <?php if (get_theme_mod('contact_phone')): ?>
                            <li><strong><?php _e('Phone:', 'elite-business-school'); ?></strong> <?php echo esc_html(get_theme_mod('contact_phone')); ?></li>
                        <?php endif; ?>
                        
                        <?php if (get_theme_mod('contact_email')): ?>
                            <li><strong><?php _e('Email:', 'elite-business-school'); ?></strong> <a href="mailto:<?php echo esc_attr(get_theme_mod('contact_email')); ?>"><?php echo esc_html(get_theme_mod('contact_email')); ?></a></li>
                        <?php endif; ?>
                        
                        <?php if (get_theme_mod('contact_address')): ?>
                            <li><strong><?php _e('Address:', 'elite-business-school'); ?></strong><br><?php echo nl2br(esc_html(get_theme_mod('contact_address'))); ?></li>
                        <?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php _e('All rights reserved.', 'elite-business-school'); ?></p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

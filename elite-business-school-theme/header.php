<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="header-container">
        <div class="site-branding">
            <?php if (has_custom_logo()): ?>
                <?php the_custom_logo(); ?>
            <?php else: ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
                    <?php bloginfo('name'); ?>
                </a>
            <?php endif; ?>
        </div>

        <nav class="main-navigation" id="mainNavigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_class'     => 'nav-menu',
                'container'      => false,
                'fallback_cb'    => false,
            ));
            ?>
            
            <div class="language-switcher">
                <?php
                // TranslatePress language switcher
                if (function_exists('trp_custom_language_switcher')) {
                    trp_custom_language_switcher();
                } 
                // WPML language switcher
                elseif (function_exists('icl_get_languages')) {
                    $languages = icl_get_languages('skip_missing=0');
                    if (!empty($languages)) {
                        foreach ($languages as $lang) {
                            $class = $lang['active'] ? 'active' : '';
                            echo '<a href="' . esc_url($lang['url']) . '" class="' . esc_attr($class) . '">' . esc_html($lang['native_name']) . '</a>';
                        }
                    }
                }
                // Default fallback
                else {
                    echo '<a href="#" class="active">EN</a>';
                    echo '<a href="#">AR</a>';
                }
                ?>
            </div>
        </nav>

        <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle Navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>

<main id="main-content" class="site-main">

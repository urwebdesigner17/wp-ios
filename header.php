<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/barfiller.css" type="text/css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/nowfont.css" type="text/css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/rockville.css" type="text/css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style.css" type="text/css">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Header Section Begin -->
    <header class="header">
        <div class="container">
            <div class="row">
                <div class="col-lg-2 col-md-2">
                    <div class="header__logo">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="header__logo">
                            <?php
                            if (has_custom_logo()) {
                                the_custom_logo();
                            } else {
                                ?>
                                <span>IOS</span>
                                <?php
                            }
                            ?>
                        </a>
                    </div>
                </div>
                <div class="col-lg-10 col-md-10">
                    <div class="header__nav">
                        <!--converting to WP menu-->
                        <nav class="header__menu mobile-menu">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'primary-menu',
                                'container' => false,
                                'items_wrap' => '<ul>%3$s</ul>',
                                'fallback_cb' => false
                            ));
                            ?>
                        </nav>
                        <!--end converting to WP menu-->
                        <!--converting to WP social-->
                        <div class="header__right__social">
                            <?php if (get_theme_mod('facebook_url')) : ?>
                                <a href="<?php echo esc_url(get_theme_mod('facebook_url')); ?>" target="_blank">
                                    <i class="fa fa-facebook"></i>
                                </a>
                            <?php endif; ?>
                            <?php if (get_theme_mod('instagram_url')) : ?>
                                <a href="<?php echo esc_url(get_theme_mod('instagram_url')); ?>" target="_blank">
                                    <i class="fa fa-instagram"></i>
                                </a>
                            <?php endif; ?>
                            <?php if (get_theme_mod('youtube_url')) : ?>
                                <a href="<?php echo esc_url(get_theme_mod('youtube_url')); ?>" target="_blank">
                                    <i class="fa fa-youtube-play"></i>
                                </a>
                            <?php endif; ?>
                            <?php if (get_theme_mod('tiktok_url')) : ?>
                                <a href="<?php echo esc_url(get_theme_mod('tiktok_url')); ?>" target="_blank">
                                    <i class="fa fa-music"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                        <!--end of WP social-->
                    </div>
                </div>
            </div>
            <div id="mobile-menu-wrap"></div>
        </div>
    </header>
    <!-- Header Section End -->
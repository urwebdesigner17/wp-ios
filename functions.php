<?php

function ios_lms_setup() {

    // Enables dynamic <title> tag
    add_theme_support('title-tag');

    // Featured images support
    add_theme_support('post-thumbnails');

    // Custom logo support
    add_theme_support('custom-logo', array(
    'height'      => 80,
    'width'       => 200,
    'flex-height' => true,
    'flex-width'  => true,
    ));

    // Navigation menu support
    register_nav_menus(array(
        'primary-menu' => __('Primary Menu', 'ios-lms')
    ));
}
//CONTENT SECTION
function ios_lms_customize_register($wp_customize) {
// Hero Background Image
    $wp_customize->add_setting('hero_background_image');

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'hero_background_image',
            array(
                'label'    => 'Hero Background Image',
                'section'  => 'ios_lms_hero_section',
                'settings' => 'hero_background_image',
            )
        )
    );
// OTHER HERO DESCRIPTION
    $wp_customize->add_section('ios_lms_hero_section', array(
        'title'    => 'Hero Section',
        'priority' => 30,
    ));

    // Hero Subtitle
    $wp_customize->add_setting('hero_subtitle', array(
        'default' => 'Institute Of Sound',
    ));

    $wp_customize->add_control('hero_subtitle', array(
        'label'   => 'Hero Subtitle',
        'section' => 'ios_lms_hero_section',
        'type'    => 'text',
    ));

    // Hero Title
    $wp_customize->add_setting('hero_title', array(
        'default' => 'Master the heart beats',
    ));

    $wp_customize->add_control('hero_title', array(
        'label'   => 'Hero Title',
        'section' => 'ios_lms_hero_section',
        'type'    => 'text',
    ));

    // Hero Description
    $wp_customize->add_setting('hero_description', array(
        'default' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
    ));

    $wp_customize->add_control('hero_description', array(
        'label'   => 'Hero Description',
        'section' => 'ios_lms_hero_section',
        'type'    => 'textarea',
    ));

// CONTENT Section1
    $wp_customize->add_section('ios_lms_about_preview_section', array(
        'title'    => 'About Preview',
        'priority' => 31,
    ));

    $wp_customize->add_setting('about_preview_subtitle', array(
        'default' => 'Institute Of Sound',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('about_preview_subtitle', array(
        'label'   => 'Subtitle',
        'section' => 'ios_lms_about_preview_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('about_preview_title', array(
        'default' => 'Start Your DJ Journey Today',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('about_preview_title', array(
        'label'   => 'Title',
        'section' => 'ios_lms_about_preview_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('about_preview_description', array(
        'default' => 'Learn professional DJ techniques, mixing skills, music theory, and performance confidence from experienced instructors.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('about_preview_description', array(
        'label'   => 'Description',
        'section' => 'ios_lms_about_preview_section',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('about_preview_button_text', array(
        'default' => 'Explore Courses',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('about_preview_button_text', array(
        'label'   => 'Button Text',
        'section' => 'ios_lms_about_preview_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('about_preview_button_url', array(
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('about_preview_button_url', array(
        'label'   => 'Button URL',
        'section' => 'ios_lms_about_preview_section',
        'type'    => 'url',
    ));

    $wp_customize->add_setting('about_preview_image');

    //Image Upload
    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'about_preview_image',
            array(
                'label'    => 'Section Image',
                'section'  => 'ios_lms_about_preview_section',
                'settings' => 'about_preview_image',
            )
        )
    );

// SOCIAL SECTION
    $wp_customize->add_section('ios_lms_social_section', array(
        'title'    => 'Social Media',
        'priority' => 35,
    ));

    // Facebook
    $wp_customize->add_setting('facebook_url');

    $wp_customize->add_control('facebook_url', array(
        'label'   => 'Facebook URL',
        'section' => 'ios_lms_social_section',
        'type'    => 'url',
    ));

    // Instagram
    $wp_customize->add_setting('instagram_url');

    $wp_customize->add_control('instagram_url', array(
        'label'   => 'Instagram URL',
        'section' => 'ios_lms_social_section',
        'type'    => 'url',
    ));

    // YouTube
    $wp_customize->add_setting('youtube_url');

    $wp_customize->add_control('youtube_url', array(
        'label'   => 'YouTube URL',
        'section' => 'ios_lms_social_section',
        'type'    => 'url',
    ));

    // TikTok
    $wp_customize->add_setting('tiktok_url');

    $wp_customize->add_control('tiktok_url', array(
        'label'   => 'TikTok URL',
        'section' => 'ios_lms_social_section',
        'type'    => 'url',
    ));

//FOOTER SETTINGS SECTION
    // Footer Settings Section
    $wp_customize->add_section('ios_lms_footer_section', array(
        'title'    => 'Footer Settings',
        'priority' => 40,
    ));
    //Phone
    $wp_customize->add_setting('footer_phone', array(
        'default' => '+63 900 000 0000',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('footer_phone', array(
        'label'   => 'Phone Number',
        'section' => 'ios_lms_footer_section',
        'type'    => 'text',
    ));
    //Email
    $wp_customize->add_setting('footer_email', array(
    'default' => 'info@example.com',
    'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('footer_email', array(
        'label'   => 'Email Address',
        'section' => 'ios_lms_footer_section',
        'type'    => 'email',
    ));
    //Brand
    $wp_customize->add_setting('footer_brand_name', array(
    'default' => 'IOS',
    'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('footer_brand_name', array(
        'label'   => 'Footer Brand Name',
        'section' => 'ios_lms_footer_section',
        'type'    => 'text',
    ));
    //Copyright
    $wp_customize->add_setting('footer_copyright', array(
    'default' => 'All rights reserved.',
    'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('footer_copyright', array(
        'label'   => 'Copyright Text',
        'section' => 'ios_lms_footer_section',
        'type'    => 'text',
    ));
}

add_action('after_setup_theme', 'ios_lms_setup');
add_action('customize_register', 'ios_lms_customize_register');
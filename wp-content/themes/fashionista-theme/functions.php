<?php

if (!defined('ABSPATH')) {
    exit;
}

function fashionista_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'fashionista-theme'),
        'footer' => __('Footer Menu', 'fashionista-theme')
    ));
}
add_action('after_setup_theme', 'fashionista_theme_setup');

function fashionista_enqueue_assets() {
    wp_enqueue_style('fashionista-style', get_stylesheet_uri(), array(), '1.0');
    wp_enqueue_script('fashionista-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'fashionista_enqueue_assets');

function fashionista_excerpt_length($length) {
    return 22;
}
add_filter('excerpt_length', 'fashionista_excerpt_length');

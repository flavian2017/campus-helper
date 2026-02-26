<?php
/*
Plugin Name: Campus Helper Chatbot
Description: A cchatbot for website users to help and navigate them on the college website.
Version: 1.0
Author:
*/

if (!defined('ABSPATH')) exit;

// Enqueue assets
function campus_helper_enqueue_assets() {
    // Enqueue Tailwind CSS
    wp_enqueue_style(
        'tailwind-css',
        'https://cdn.tailwindcss.com?plugins=forms,container-queries',
        [],
        null
    );

    // Enqueue Google Fonts
    wp_enqueue_style(
        'google-inter-font',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap',
        [],
        null
    );

    // Enqueue Material Symbols
    wp_enqueue_style(
        'material-symbols',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined',
        [],
        null
    );

    // Enqueue plugin CSS
    wp_enqueue_style(
        'campus-helper-chatbot-css',
        plugin_dir_url(__FILE__) . 'assets/css/chatbot.css',
        [],
        '1.2'
    );

    // Enqueue plugin JS
    wp_enqueue_script(
        'campus-helper-chatbot-js',
        plugin_dir_url(__FILE__) . 'assets/js/chatbot.js',
        ['jquery'],
        '1.2',
        true
    );

    wp_localize_script('campus-helper-chatbot-js', 'CampusHelper', [
        'ajax_url' => admin_url('admin-ajax.php'),
    ]);
}
add_action('wp_enqueue_scripts', 'campus_helper_enqueue_assets');

// Shortcode
function campus_helper_chatbot_shortcode() {
    ob_start();
    include plugin_dir_path(__FILE__) . 'templates/chatbot-ui.php';
    return ob_get_clean();
}
add_shortcode('campus_helper_chatbot', 'campus_helper_chatbot_shortcode');

// Auto-display chatbot on all frontend pages
function campus_helper_display_chatbot() {
    if (!is_admin()) {
        echo campus_helper_chatbot_shortcode();
    }
}
add_action('wp_footer', 'campus_helper_display_chatbot');
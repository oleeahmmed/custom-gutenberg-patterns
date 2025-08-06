<?php
// custom-gutenberg-patterns/plugin.php
/**
 * Plugin Name: Custom Gutenberg Patterns
 * Description: Custom Gutenberg Block Patterns with TailwindCSS.
 * Version: 1.0
 * Author: Your Name
 */

// সরাসরি ফাইল অ্যাক্সেস প্রতিরোধ করুন
defined('ABSPATH') || exit;

/**
 * প্লাগইনের অ্যাসেট (স্টাইল) নিবন্ধন করুন।
 */
function cgp_register_assets() {
    $dir = plugin_dir_url(__FILE__); // প্লাগইন ডিরেক্টরির URL

    // স্টাইলশীট নিবন্ধন করুন
    wp_register_style(
        'cgp-patterns-style', // স্টাইলশীটের হ্যান্ডেল
        $dir . 'build/style.css', // স্টাইলশীটের URL
        [], // কোনো ডিপেন্ডেন্সি নেই
        filemtime(plugin_dir_path(__FILE__) . 'build/style.css') // ফাইল পরিবর্তনের সময় (ক্যাশে ব্রেকিংয়ের জন্য)
    );

    // গুটেনবার্গ এডিটরে স্টাইল লোড করুন
    add_editor_style($dir . 'build/style.css');
}
add_action('init', 'cgp_register_assets'); // 'init' হুকে অ্যাসেট নিবন্ধন করুন

/**
 * কাস্টম প্যাটার্ন ক্যাটাগরি নিবন্ধন করুন।
 */
function cgp_register_pattern_category() {
    register_block_pattern_category(
        'cgp-patterns', // ক্যাটাগরি স্ল্যাগ
        [ 'label' => __( 'আমার কাস্টম প্যাটার্নস', 'custom-gutenberg-patterns' ) ] // ক্যাটাগরি লেবেল
    );
}
add_action( 'init', 'cgp_register_pattern_category' );

/**
 * কাস্টম প্যাটার্ন নিবন্ধন করুন।
 */
function cgp_register_patterns() {
    // প্যাটার্ন ফাইলগুলি অন্তর্ভুক্ত করুন
    require_once plugin_dir_path( __FILE__ ) . 'patterns/about-us.php';
    require_once plugin_dir_path( __FILE__ ) . 'patterns/team-card.php';
}
add_action( 'init', 'cgp_register_patterns' );

/**
 * ফ্রন্টএন্ডে স্টাইল এনকিউ করুন।
 */
function cgp_enqueue_frontend_styles() {
    wp_enqueue_style( 'cgp-patterns-style' );
}
add_action( 'wp_enqueue_scripts', 'cgp_enqueue_frontend_styles' );
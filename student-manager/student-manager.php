<?php
/**
 * Plugin Name: Student Manager
 * Plugin URI:  https://github.com/your-username/student-manager
 * Description: Plugin quản lý sinh viên với Custom Post Type, Meta Boxes và Shortcode hiển thị danh sách.
 * Version:     1.0.0
 * Author:      Your Name
 * Author URI:  https://yourwebsite.com
 * License:     GPL-2.0+
 * Text Domain: student-manager
 */

// Ngăn truy cập trực tiếp vào file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Định nghĩa các hằng số
define( 'SM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'SM_VERSION', '1.0.0' );

// Load các file logic
require_once SM_PLUGIN_DIR . 'includes/class-sm-post-type.php';
require_once SM_PLUGIN_DIR . 'includes/class-sm-meta-box.php';
require_once SM_PLUGIN_DIR . 'includes/class-sm-shortcode.php';

// Khởi tạo plugin
function sm_init() {
    new SM_Post_Type();
    new SM_Meta_Box();
    new SM_Shortcode();
}
add_action( 'plugins_loaded', 'sm_init' );

// Enqueue CSS cho frontend
function sm_enqueue_styles() {
    wp_enqueue_style(
        'student-manager-style',
        SM_PLUGIN_URL . 'assets/css/student-manager.css',
        array(),
        SM_VERSION
    );
}
add_action( 'wp_enqueue_scripts', 'sm_enqueue_styles' );

// Enqueue CSS cho admin
function sm_enqueue_admin_styles( $hook ) {
    global $post_type;
    if ( 'sinh-vien' === $post_type ) {
        wp_enqueue_style(
            'student-manager-admin-style',
            SM_PLUGIN_URL . 'assets/css/admin-style.css',
            array(),
            SM_VERSION
        );
    }
}
add_action( 'admin_enqueue_scripts', 'sm_enqueue_admin_styles' );

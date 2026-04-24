<?php
/**
 * Đăng ký Custom Post Type "Sinh Viên"
 *
 * @package Student_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SM_Post_Type {

    public function __construct() {
        add_action( 'init', array( $this, 'register_post_type' ) );
    }

    /**
     * Đăng ký Custom Post Type sinh-vien
     */
    public function register_post_type() {
        $labels = array(
            'name'               => __( 'Sinh Viên', 'student-manager' ),
            'singular_name'      => __( 'Sinh Viên', 'student-manager' ),
            'menu_name'          => __( 'Sinh Viên', 'student-manager' ),
            'add_new'            => __( 'Thêm mới', 'student-manager' ),
            'add_new_item'       => __( 'Thêm sinh viên mới', 'student-manager' ),
            'edit_item'          => __( 'Chỉnh sửa sinh viên', 'student-manager' ),
            'new_item'           => __( 'Sinh viên mới', 'student-manager' ),
            'view_item'          => __( 'Xem sinh viên', 'student-manager' ),
            'search_items'       => __( 'Tìm kiếm sinh viên', 'student-manager' ),
            'not_found'          => __( 'Không tìm thấy sinh viên', 'student-manager' ),
            'not_found_in_trash' => __( 'Không có sinh viên trong thùng rác', 'student-manager' ),
            'all_items'          => __( 'Tất cả sinh viên', 'student-manager' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'sinh-vien' ),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 5,
            'menu_icon'          => 'dashicons-groups',
            'supports'           => array( 'title', 'editor' ),
            'show_in_rest'       => true,
        );

        register_post_type( 'sinh-vien', $args );
    }
}

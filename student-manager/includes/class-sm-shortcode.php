<?php
/**
 * Tạo Shortcode [danh_sach_sinh_vien] để hiển thị danh sách sinh viên
 *
 * @package Student_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SM_Shortcode {

    public function __construct() {
        add_shortcode( 'danh_sach_sinh_vien', array( $this, 'render_shortcode' ) );
    }

    /**
     * Xử lý và render shortcode
     *
     * @param array  $atts    Thuộc tính shortcode.
     * @param string $content Nội dung bên trong shortcode (nếu có).
     * @return string HTML output.
     */
    public function render_shortcode( $atts, $content = null ) {
        // Merge thuộc tính mặc định
        $atts = shortcode_atts(
            array(
                'so_luong'    => -1,       // -1 = lấy tất cả
                'sap_xep'     => 'ASC',    // ASC hoặc DESC
                'chuyen_nganh' => '',      // Lọc theo chuyên ngành
            ),
            $atts,
            'danh_sach_sinh_vien'
        );

        // Xây dựng query
        $query_args = array(
            'post_type'      => 'sinh-vien',
            'post_status'    => 'publish',
            'posts_per_page' => intval( $atts['so_luong'] ),
            'orderby'        => 'title',
            'order'          => sanitize_text_field( $atts['sap_xep'] ),
        );

        // Lọc theo chuyên ngành nếu có
        if ( ! empty( $atts['chuyen_nganh'] ) ) {
            $query_args['meta_query'] = array(
                array(
                    'key'     => '_sm_chuyen_nganh',
                    'value'   => sanitize_key( $atts['chuyen_nganh'] ),
                    'compare' => '=',
                ),
            );
        }

        $students_query = new WP_Query( $query_args );

        // Bắt đầu output buffering
        ob_start();

        if ( $students_query->have_posts() ) :
            ?>
            <div class="sm-student-list-wrapper">
                <h2 class="sm-table-title">
                    <?php esc_html_e( 'Danh Sách Sinh Viên', 'student-manager' ); ?>
                    <span class="sm-total-count">
                        (<?php echo esc_html( $students_query->found_posts ); ?> sinh viên)
                    </span>
                </h2>

                <div class="sm-table-responsive">
                    <table class="sm-student-table">
                        <thead>
                            <tr>
                                <th class="col-stt"><?php esc_html_e( 'STT', 'student-manager' ); ?></th>
                                <th class="col-mssv"><?php esc_html_e( 'MSSV', 'student-manager' ); ?></th>
                                <th class="col-hoten"><?php esc_html_e( 'Họ tên', 'student-manager' ); ?></th>
                                <th class="col-lop"><?php esc_html_e( 'Lớp / Chuyên ngành', 'student-manager' ); ?></th>
                                <th class="col-ngaysinh"><?php esc_html_e( 'Ngày sinh', 'student-manager' ); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stt = 1;
                            while ( $students_query->have_posts() ) :
                                $students_query->the_post();
                                $post_id      = get_the_ID();
                                $mssv         = get_post_meta( $post_id, '_sm_mssv', true );
                                $chuyen_nganh = get_post_meta( $post_id, '_sm_chuyen_nganh', true );
                                $ngay_sinh    = get_post_meta( $post_id, '_sm_ngay_sinh', true );

                                // Format ngày sinh sang dd/mm/yyyy
                                $ngay_sinh_display = '';
                                if ( ! empty( $ngay_sinh ) ) {
                                    $date = DateTime::createFromFormat( 'Y-m-d', $ngay_sinh );
                                    if ( $date ) {
                                        $ngay_sinh_display = $date->format( 'd/m/Y' );
                                    }
                                }

                                // Lấy tên chuyên ngành
                                $chuyen_nganh_label = SM_Meta_Box::get_chuyen_nganh_label( $chuyen_nganh );
                                ?>
                                <tr class="<?php echo ( $stt % 2 === 0 ) ? 'even' : 'odd'; ?>">
                                    <td class="col-stt"><?php echo esc_html( $stt ); ?></td>
                                    <td class="col-mssv">
                                        <strong><?php echo esc_html( $mssv ? $mssv : '—' ); ?></strong>
                                    </td>
                                    <td class="col-hoten"><?php the_title(); ?></td>
                                    <td class="col-lop">
                                        <?php echo esc_html( $chuyen_nganh_label ? $chuyen_nganh_label : '—' ); ?>
                                    </td>
                                    <td class="col-ngaysinh">
                                        <?php echo esc_html( $ngay_sinh_display ? $ngay_sinh_display : '—' ); ?>
                                    </td>
                                </tr>
                                <?php
                                $stt++;
                            endwhile;
                            wp_reset_postdata();
                            ?>
                        </tbody>
                    </table>
                </div><!-- .sm-table-responsive -->
            </div><!-- .sm-student-list-wrapper -->
            <?php
        else :
            ?>
            <div class="sm-no-students">
                <p><?php esc_html_e( 'Chưa có sinh viên nào được thêm vào hệ thống.', 'student-manager' ); ?></p>
            </div>
            <?php
        endif;

        return ob_get_clean();
    }
}

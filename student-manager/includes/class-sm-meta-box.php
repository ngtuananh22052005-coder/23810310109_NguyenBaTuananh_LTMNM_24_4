<?php
/**
 * Tạo và xử lý Custom Meta Boxes cho sinh viên
 *
 * @package Student_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SM_Meta_Box {

    /**
     * Danh sách lớp/chuyên ngành
     *
     * @var array
     */
    private $chuyen_nganh = array(
        'cntt'       => 'Công nghệ thông tin',
        'kinh-te'    => 'Kinh tế',
        'marketing'  => 'Marketing',
        'ke-toan'    => 'Kế toán',
        'luat'       => 'Luật',
        'y-khoa'     => 'Y khoa',
    );

    public function __construct() {
        add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
        add_action( 'save_post_sinh-vien', array( $this, 'save_meta_data' ) );
    }

    /**
     * Đăng ký Meta Box
     */
    public function add_meta_boxes() {
        add_meta_box(
            'sm_student_info',
            __( 'Thông tin sinh viên', 'student-manager' ),
            array( $this, 'render_meta_box' ),
            'sinh-vien',
            'normal',
            'high'
        );
    }

    /**
     * Render giao diện Meta Box
     *
     * @param WP_Post $post Đối tượng bài viết hiện tại.
     */
    public function render_meta_box( $post ) {
        // Tạo nonce để bảo mật
        wp_nonce_field( 'sm_save_student_meta', 'sm_student_nonce' );

        // Lấy dữ liệu đã lưu
        $mssv        = get_post_meta( $post->ID, '_sm_mssv', true );
        $chuyen_nganh = get_post_meta( $post->ID, '_sm_chuyen_nganh', true );
        $ngay_sinh   = get_post_meta( $post->ID, '_sm_ngay_sinh', true );
        ?>
        <table class="sm-meta-table">
            <tbody>
                <!-- Mã số sinh viên -->
                <tr>
                    <th>
                        <label for="sm_mssv">
                            <?php esc_html_e( 'Mã số sinh viên (MSSV)', 'student-manager' ); ?>
                            <span class="required">*</span>
                        </label>
                    </th>
                    <td>
                        <input
                            type="text"
                            id="sm_mssv"
                            name="sm_mssv"
                            value="<?php echo esc_attr( $mssv ); ?>"
                            placeholder="Ví dụ: SV2024001"
                            class="regular-text"
                        />
                        <p class="description"><?php esc_html_e( 'Nhập mã số sinh viên duy nhất.', 'student-manager' ); ?></p>
                    </td>
                </tr>

                <!-- Lớp / Chuyên ngành -->
                <tr>
                    <th>
                        <label for="sm_chuyen_nganh">
                            <?php esc_html_e( 'Lớp / Chuyên ngành', 'student-manager' ); ?>
                        </label>
                    </th>
                    <td>
                        <select id="sm_chuyen_nganh" name="sm_chuyen_nganh" class="regular-text">
                            <option value=""><?php esc_html_e( '-- Chọn chuyên ngành --', 'student-manager' ); ?></option>
                            <?php foreach ( $this->chuyen_nganh as $value => $label ) : ?>
                                <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $chuyen_nganh, $value ); ?>>
                                    <?php echo esc_html( $label ); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>

                <!-- Ngày sinh -->
                <tr>
                    <th>
                        <label for="sm_ngay_sinh">
                            <?php esc_html_e( 'Ngày sinh', 'student-manager' ); ?>
                        </label>
                    </th>
                    <td>
                        <input
                            type="date"
                            id="sm_ngay_sinh"
                            name="sm_ngay_sinh"
                            value="<?php echo esc_attr( $ngay_sinh ); ?>"
                            class="regular-text"
                        />
                    </td>
                </tr>
            </tbody>
        </table>
        <?php
    }

    /**
     * Lưu dữ liệu Meta Box
     *
     * @param int $post_id ID của bài viết.
     */
    public function save_meta_data( $post_id ) {
        // 1. Kiểm tra nonce
        if ( ! isset( $_POST['sm_student_nonce'] ) ||
             ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sm_student_nonce'] ) ), 'sm_save_student_meta' ) ) {
            return;
        }

        // 2. Kiểm tra autosave
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        // 3. Kiểm tra quyền hạn
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        // 4. Sanitize và lưu MSSV
        if ( isset( $_POST['sm_mssv'] ) ) {
            $mssv = sanitize_text_field( wp_unslash( $_POST['sm_mssv'] ) );
            update_post_meta( $post_id, '_sm_mssv', $mssv );
        }

        // 5. Sanitize và lưu Chuyên ngành
        if ( isset( $_POST['sm_chuyen_nganh'] ) ) {
            $chuyen_nganh = sanitize_key( wp_unslash( $_POST['sm_chuyen_nganh'] ) );
            // Chỉ lưu nếu giá trị hợp lệ
            if ( array_key_exists( $chuyen_nganh, $this->chuyen_nganh ) || '' === $chuyen_nganh ) {
                update_post_meta( $post_id, '_sm_chuyen_nganh', $chuyen_nganh );
            }
        }

        // 6. Sanitize và lưu Ngày sinh
        if ( isset( $_POST['sm_ngay_sinh'] ) ) {
            $ngay_sinh = sanitize_text_field( wp_unslash( $_POST['sm_ngay_sinh'] ) );
            // Validate định dạng ngày YYYY-MM-DD
            if ( '' === $ngay_sinh || preg_match( '/^\d{4}-\d{2}-\d{2}$/', $ngay_sinh ) ) {
                update_post_meta( $post_id, '_sm_ngay_sinh', $ngay_sinh );
            }
        }
    }

    /**
     * Lấy tên chuyên ngành từ key
     *
     * @param string $key Key của chuyên ngành.
     * @return string Tên chuyên ngành.
     */
    public static function get_chuyen_nganh_label( $key ) {
        $list = array(
            'cntt'       => 'Công nghệ thông tin',
            'kinh-te'    => 'Kinh tế',
            'marketing'  => 'Marketing',
            'ke-toan'    => 'Kế toán',
            'luat'       => 'Luật',
            'y-khoa'     => 'Y khoa',
        );
        return isset( $list[ $key ] ) ? $list[ $key ] : $key;
    }
}

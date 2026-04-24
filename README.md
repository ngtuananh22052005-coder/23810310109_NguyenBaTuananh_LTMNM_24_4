# Student Manager – WordPress Plugin

Plugin quản lý sinh viên cho WordPress, hỗ trợ Custom Post Type, Meta Boxes và Shortcode hiển thị danh sách.

---

## Tính năng

- **Custom Post Type** `sinh-vien` với icon riêng trong menu WordPress
- **Meta Boxes** với 3 trường bổ sung:
  - Mã số sinh viên (MSSV) – kiểu `text`
  - Lớp / Chuyên ngành – kiểu `dropdown`
  - Ngày sinh – kiểu `date`
- **Bảo mật**: Nonce verification + Sanitize dữ liệu đầu vào
- **Shortcode** `[danh_sach_sinh_vien]` hiển thị bảng HTML đầy đủ
- **Responsive table** với CSS tùy chỉnh

---

## Cài đặt

1. Tải file `.zip` về máy.
2. Vào **WordPress Admin → Plugins → Add New → Upload Plugin**.
3. Chọn file `student-manager.zip` và nhấn **Install Now**.
4. Kích hoạt plugin.

---

## Hướng dẫn sử dụng

### Thêm sinh viên

1. Vào **Sinh Viên → Thêm mới** trong menu WordPress Admin.
2. Nhập **Họ tên** vào ô tiêu đề.
3. Nhập **Tiểu sử / Ghi chú** vào ô editor.
4. Điền thông tin trong khung **"Thông tin sinh viên"**:
   - Mã số sinh viên
   - Lớp / Chuyên ngành
   - Ngày sinh
5. Nhấn **Publish** để lưu.

### Hiển thị danh sách

Chèn shortcode vào bất kỳ trang (Page) nào:

```
[danh_sach_sinh_vien]
```

#### Tùy chọn shortcode

| Thuộc tính | Mặc định | Mô tả |
|---|---|---|
| `so_luong` | `-1` (tất cả) | Số lượng sinh viên hiển thị |
| `sap_xep` | `ASC` | Thứ tự sắp xếp (`ASC` hoặc `DESC`) |
| `chuyen_nganh` | `` (tất cả) | Lọc theo chuyên ngành (key) |

**Ví dụ:**
```
[danh_sach_sinh_vien so_luong="10" sap_xep="DESC"]
[danh_sach_sinh_vien chuyen_nganh="cntt"]
```

---

## Cấu trúc thư mục

```
student-manager/
├── student-manager.php          # File chính – Plugin header & khởi tạo
├── includes/
│   ├── class-sm-post-type.php   # Đăng ký Custom Post Type
│   ├── class-sm-meta-box.php    # Meta Boxes & lưu dữ liệu
│   └── class-sm-shortcode.php  # Shortcode hiển thị danh sách
├── assets/
│   └── css/
│       ├── student-manager.css  # CSS frontend (bảng sinh viên)
│       └── admin-style.css      # CSS admin (meta box)
└── README.md
```

---

## Ảnh chụp màn hình

### 1. Menu Sinh Viên trong WordPress Admin
![Menu Sinh Viên](screenshots/menu-sinh-vien.png)

### 2. Form thêm sinh viên với Meta Box
![Meta Box](screenshots/meta-box.png)

### 3. Danh sách sinh viên hiển thị bằng Shortcode
![Shortcode Frontend](screenshots/shortcode-frontend.png)

---

## Yêu cầu hệ thống

- WordPress 5.0+
- PHP 7.4+

---

## Bảo mật

- Sử dụng **WordPress Nonce** để xác thực form submission
- Tất cả dữ liệu đầu vào được **Sanitize** trước khi lưu vào database
- Kiểm tra **quyền hạn người dùng** (`current_user_can`) trước khi lưu
- Validate định dạng ngày sinh theo chuẩn `YYYY-MM-DD`
- Validate chuyên ngành chỉ chấp nhận giá trị trong danh sách cho phép

---

## License

GPL-2.0+
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/8d29c3b3-8f5d-487e-bf5d-e6644b969a2e" />


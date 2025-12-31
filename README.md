# Hệ thống Quản lý Posts - VKU

## 📋 Tổng quan

Đây là hệ thống quản lý bài viết (Posts) cho WordPress database được phát triển bằng PHP thuần. Hệ thống cho phép quản trị viên thực hiện các thao tác CRUD (Create, Read, Update, Delete) trên bảng `wppk_posts`.

## ✨ Tính năng

- ✅ **Xem danh sách** bài viết với phân trang
- 🔍 **Tìm kiếm** bài viết theo tiêu đề và nội dung
- ➕ **Thêm mới** bài viết với trình soạn thảo TinyMCE
- ✏️ **Chỉnh sửa** bài viết hiện có
- 👁️ **Xem chi tiết** bài viết
- 🗑️ **Xóa** bài viết với xác nhận
- 📊 **Thống kê** số lượng bài viết
- 🎨 **Giao diện** đẹp với Bootstrap 5

## 📁 Cấu trúc File

```
BaiTap/
├── config.php          # Cấu hình kết nối database
├── index.php           # Trang danh sách bài viết (trang chính)
├── add.php             # Trang thêm bài viết mới
├── edit.php            # Trang chỉnh sửa bài viết
├── view.php            # Trang xem chi tiết bài viết
├── delete.php          # Trang xóa bài viết
├── vkuudnvn_vku.sql    # File SQL database
└── README.md           # File hướng dẫn này
```

## 🚀 Cài đặt

### 1. Yêu cầu hệ thống

- XAMPP (hoặc bất kỳ web server nào có PHP và MySQL)
- PHP >= 7.4
- MySQL >= 5.7
- Trình duyệt web hiện đại

### 2. Import Database

Database đã được import thành công với các thông tin sau:

- **Tên database:** `vkuudnvn_vku`
- **Số lượng tables:** 80 tables
- **Số lượng posts:** 17,531 bài viết
- **Username:** root
- **Password:** (để trống)

Nếu cần import lại, chạy lệnh sau:

```bash
c:\xampp\mysql\bin\mysql.exe -u root vkuudnvn_vku < vkuudnvn_vku.sql
```

### 3. Cấu hình

Mở file `config.php` và kiểm tra thông tin kết nối:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'vkuudnvn_vku');
```

### 4. Chạy ứng dụng

1. Đảm bảo XAMPP đã khởi động Apache và MySQL
2. Mở trình duyệt và truy cập: `http://localhost/BaiTap/`

## 📖 Hướng dẫn sử dụng

### Xem danh sách bài viết

- Truy cập `index.php`
- Xem danh sách với phân trang (10 bài/trang)
- Sử dụng thanh tìm kiếm để tìm bài viết

### Thêm bài viết mới

1. Click nút "Thêm Post Mới" ở trang chính
2. Điền các thông tin:
   - ID Tác giả (mặc định: 1)
   - Tiêu đề
   - Nội dung (hỗ trợ định dạng HTML qua TinyMCE)
   - Trích đoạn (tùy chọn)
   - Trạng thái (Publish/Draft/Pending/Private)
   - Loại Post (Post/Page/Product...)
3. Click "Lưu Post"

### Chỉnh sửa bài viết

1. Click nút "Sửa" (biểu tượng bút) ở bài viết muốn sửa
2. Thay đổi thông tin cần thiết
3. Click "Cập nhật Post"

### Xem chi tiết bài viết

- Click nút "Xem" (biểu tượng mắt) để xem đầy đủ thông tin

### Xóa bài viết

1. Click nút "Xóa" (biểu tượng thùng rác)
2. Xác nhận xóa trong trang xác nhận
3. Bài viết sẽ bị xóa vĩnh viễn

## 🎨 Giao diện

- **Theme màu:** Gradient tím (Purple theme)
- **Framework CSS:** Bootstrap 5.3.0
- **Icons:** Font Awesome 6.4.0
- **Editor:** TinyMCE 6
- **Responsive:** Tương thích với mọi thiết bị

## 🔧 Các chức năng nâng cao

### Tìm kiếm

- Tìm kiếm theo tiêu đề và nội dung
- Kết quả tìm kiếm được phân trang
- Hiển thị số lượng kết quả tìm thấy

### Phân trang

- Hiển thị 10 bài viết mỗi trang
- Navigation thông minh (hiển thị trang hiện tại ± 2)
- Nút Previous/Next

### Trạng thái bài viết

- **Publish:** Đã xuất bản (màu xanh)
- **Draft:** Bản nháp (màu vàng)
- **Pending:** Chờ duyệt (màu xám)
- **Private:** Riêng tư (màu xám)

## 📊 Thông tin Database

### Bảng chính: `wppk_posts`

Các cột quan trọng:
- `ID` - ID bài viết (Primary Key)
- `post_author` - ID tác giả
- `post_date` - Ngày tạo
- `post_title` - Tiêu đề
- `post_content` - Nội dung
- `post_excerpt` - Trích đoạn
- `post_status` - Trạng thái
- `post_type` - Loại bài viết
- `post_modified` - Ngày sửa đổi

## 🛠️ Xử lý lỗi

### Lỗi kết nối database

Kiểm tra:
- MySQL service đã chạy chưa
- Thông tin kết nối trong `config.php` đúng chưa

### Lỗi "MySQL server has gone away"

Đã được xử lý bằng cách tăng `max_allowed_packet`:

```bash
c:\xampp\mysql\bin\mysql.exe -u root -e "SET GLOBAL max_allowed_packet=1073741824;"
```

## 📝 Lưu ý

- ⚠️ Hệ thống này dùng cho môi trường phát triển, cần bổ sung bảo mật cho production
- 🔐 Nên thêm xác thực người dùng (login/logout)
- 🛡️ Cần validate và sanitize input kỹ hơn
- 📤 Cân nhắc thêm chức năng upload hình ảnh
- 🔄 Có thể tích hợp với WordPress API

## 👨‍💻 Phát triển

Được phát triển bởi: Tuấn Đạt
Ngày hoàn thành: 31/12/2025  
Version: 1.0.0

## 📞 Hỗ trợ

Nếu gặp vấn đề, vui lòng:
1. Kiểm tra log lỗi trong XAMPP
2. Xem lại file README này
3. Kiểm tra kết nối database

---

**Chúc bạn sử dụng hệ thống thành công! 🎉**

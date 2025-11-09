# Fresh Fruits - Trái Cây Tươi Ngon

Đây là một dự án website thương mại điện tử được xây dựng bằng PHP thuần và cơ sở dữ liệu MySQL.

## Giới thiệu

Trang web "Fresh Fruits - Trái Cây Tươi Ngon" là một cửa hàng trực tuyến chuyên cung cấp các loại trái cây tươi. Dự án bao gồm đầy đủ các chức năng của một trang thương mại điện tử, từ phía người dùng đến trang quản trị.

### Chức năng phía người dùng

*   **Trang chủ:** Hiển thị các sản phẩm nổi bật, danh mục sản phẩm.
*   **Sản phẩm:** Xem danh sách sản phẩm, tìm kiếm và lọc sản phẩm.
*   **Chi tiết sản phẩm:** Xem thông tin chi tiết, hình ảnh, giá và đánh giá sản phẩm.
*   **Giỏ hàng:** Thêm, xóa, cập nhật số lượng sản phẩm trong giỏ hàng.
*   **Thanh toán:** Quy trình thanh toán nhiều bước, tích hợp nhiều cổng thanh toán.
*   **Đăng nhập/Đăng ký:** Hỗ trợ đăng ký tài khoản mới và đăng nhập (bao gồm cả đăng nhập bằng Google).
*   **Quản lý tài khoản:** Người dùng có thể xem lịch sử đơn hàng và quản lý thông tin cá nhân.

### Chức năng phía quản trị viên

*   **Bảng điều khiển:** Tổng quan về doanh thu, đơn hàng, khách hàng và các cảnh báo tồn kho.
*   **Quản lý sản phẩm:** Thêm, sửa, xóa sản phẩm.
*   **Quản lý danh mục:** Thêm, sửa, xóa danh mục sản phẩm.
*   **Quản lý khách hàng:** Xem danh sách, khóa, mở khóa và xóa tài khoản khách hàng.
*   **Quản lý đơn hàng:** Xem và cập nhật trạng thái đơn hàng.
*   **Quản lý đánh giá:** Xem và xóa các đánh giá của khách hàng.
*   **Quản lý tin tức:** Thêm, sửa, xóa các bài viết tin tức.

## Hướng dẫn cài đặt

### Yêu cầu

*   Web server (ví dụ: Apache, XAMPP, WAMP)
*   PHP (khuyến nghị phiên bản 7.4 trở lên)
*   MySQL hoặc MariaDB
*   Composer

### Các bước cài đặt

1.  **Tải mã nguồn:**
    *   Clone repository này về máy của bạn hoặc tải về dưới dạng file ZIP.

2.  **Cài đặt cơ sở dữ liệu:**
    *   Tạo một cơ sở dữ liệu mới trong MySQL/MariaDB (ví dụ: `web_traicay`).
    *   Import file `sql5.sql` vào cơ sở dữ liệu vừa tạo.

3.  **Cấu hình:**
    *   Mở file `config.php` trong thư mục gốc của dự án.
    *   Cập nhật các hằng số sau với thông tin cơ sở dữ liệu của bạn:
        ```php
        define('DB_HOST', 'localhost');
        define('DB_USER', 'root'); // Thay bằng username của bạn
        define('DB_PASS', '');     // Thay bằng password của bạn
        define('DB_NAME', 'web_traicay'); // Thay bằng tên database bạn đã tạo
        ```

4.  **Cài đặt dependencies:**
    *   Mở terminal hoặc command prompt trong thư mục gốc của dự án.
    *   Chạy lệnh sau để cài đặt các thư viện cần thiết:
        ```bash
        composer install
        ```

5.  **Chạy dự án:**
    *   Đặt toàn bộ thư mục dự án vào thư mục gốc của web server (ví dụ: `htdocs` trong XAMPP).
    *   Mở trình duyệt và truy cập vào địa chỉ tương ứng (ví dụ: `http://localhost/ten_thu_muc_du_an`).

## Tích hợp bên thứ ba

Dự án có tích hợp các dịch vụ sau (sử dụng thông tin sandbox/test):

*   **Thanh toán:** MOMO, VNPAY, ZaloPay
*   **Đăng nhập:** Google OAuth
*   **Bản đồ:** Goong Maps
*   **Google Sheets:** Lưu dữ liệu đơn hàng và gửi mail thông báo thông báo theo ngày và tháng.

---
*Lưu ý: Các API key và thông tin nhạy cảm trong file `config.php` là thông tin dành cho môi trường test. Vui lòng thay thế bằng thông tin của bạn khi triển khai thực tế.*

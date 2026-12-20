# NET GAMING - Quản lý quán Net

Code được viết đơn giản theo mô hình các file PHP phẳng, giống `quan_net (1)`.

## Chạy

1. Cài Laragon/XAMPP, bật Apache và MySQL.
2. Mở phpMyAdmin.
3. Import `database/quan_net.sql`.
4. Kiểm tra `ketnoi.php`: database `quan_net`, user `root`, mật khẩu rỗng.
5. Mở `http://localhost/NetGaming/` hoặc virtual host tương ứng.

## Tài khoản demo

- admin / 123456
- nhanvien / 123456
- thungan / 123456

## File chính

- `dangnhap.php`, `dangxuat.php`: đăng nhập/thoát.
- `trangchu.php`: thống kê và tổng doanh thu.
- `taikhoan.php`, `themtaikhoan.php`, `suataikhoan.php`: tài khoản.
- `maytinh.php`: máy tính.
- `menu.php`: Menu.
- `datdo.php`: đặt đồ và đơn hàng.
- `naptien.php`: nạp tiền.
- `giaodich.php`: lịch sử giao dịch.
- `ketnoi.php`: kết nối và helper.
- `style.css`: giao diện.
- `database/quan_net.sql`: database và dữ liệu mẫu.

## Chức năng

- Đăng nhập, đăng xuất, phân quyền Admin/Nhân viên/Thu ngân.
- CRUD/tìm/lọc tài khoản và máy.
- Menu đồ ăn/đồ uống.
- Tạo đơn, cập nhật trạng thái và ghi thanh toán khi hoàn thành.
- Nạp tiền, cộng số dư, lưu lịch sử nạp và giao dịch.
- Lọc giao dịch theo tài khoản, loại, ngày.
- Tổng doanh thu trên trang chủ (Thanh toán/Sử dụng máy).

## Dữ liệu mẫu

- 24 tài khoản người chơi.
- 24 máy tính.
- 34 mục Menu tương ứng ảnh trong thư mục `images`.
- 20 đơn đặt đồ mẫu.
- 20 giao dịch mẫu.
- 20 lịch sử nạp tiền mẫu.
- 20 phiên sử dụng máy mẫu.

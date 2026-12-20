SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS quan_net CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE quan_net;

CREATE TABLE IF NOT EXISTS vai_tro (
    ma_vai_tro INT AUTO_INCREMENT PRIMARY KEY,
    ten_vai_tro VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tai_khoan (
    ma_tai_khoan INT AUTO_INCREMENT PRIMARY KEY,
    ten_dang_nhap VARCHAR(50) NOT NULL UNIQUE,
    mat_khau VARCHAR(255) NOT NULL,
    mat_khau_hien_thi VARCHAR(255),
    ho_ten VARCHAR(100) NOT NULL,
    so_dien_thoai VARCHAR(20),
    so_du DECIMAL(12,2) NOT NULL DEFAULT 0,
    trang_thai VARCHAR(20) NOT NULL DEFAULT 'Hoat dong',
    vai_tro VARCHAR(30) NOT NULL DEFAULT 'Nguoi choi',
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS may_tinh (
    ma_may INT AUTO_INCREMENT PRIMARY KEY,
    ten_may VARCHAR(50) NOT NULL,
    loai_may VARCHAR(30),
    trang_thai VARCHAR(30) NOT NULL DEFAULT 'Trong',
    cpu VARCHAR(100),
    ram VARCHAR(50),
    gpu VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS danh_muc (
    ma_danh_muc INT AUTO_INCREMENT PRIMARY KEY,
    ten_danh_muc VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS san_pham (
    ma_san_pham INT AUTO_INCREMENT PRIMARY KEY,
    ma_danh_muc INT,
    ma_mon VARCHAR(30) NOT NULL UNIQUE,
    ten_san_pham VARCHAR(150) NOT NULL,
    gia_ban DECIMAL(12,2) NOT NULL,
    so_luong INT NOT NULL DEFAULT 0,
    hinh_anh VARCHAR(255),
    trang_thai VARCHAR(20) NOT NULL DEFAULT 'Dang ban',
    FOREIGN KEY (ma_danh_muc) REFERENCES danh_muc(ma_danh_muc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS don_dat (
    ma_don INT AUTO_INCREMENT PRIMARY KEY,
    tai_khoan_id INT NULL,
    nhan_vien_id INT NULL,
    tong_tien DECIMAL(12,2) NOT NULL DEFAULT 0,
    trang_thai VARCHAR(30) NOT NULL DEFAULT 'Cho xu ly',
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tai_khoan_id) REFERENCES tai_khoan(ma_tai_khoan),
    FOREIGN KEY (nhan_vien_id) REFERENCES tai_khoan(ma_tai_khoan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS chi_tiet_don (
    ma_chi_tiet INT AUTO_INCREMENT PRIMARY KEY,
    don_id INT NOT NULL,
    san_pham_id INT NOT NULL,
    so_luong INT NOT NULL,
    don_gia DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (don_id) REFERENCES don_dat(ma_don) ON DELETE CASCADE,
    FOREIGN KEY (san_pham_id) REFERENCES san_pham(ma_san_pham)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS phien_su_dung_may (
    ma_phien INT AUTO_INCREMENT PRIMARY KEY,
    ma_may INT NOT NULL,
    tai_khoan_id INT NULL,
    bat_dau DATETIME NOT NULL,
    ket_thuc DATETIME NULL,
    tong_tien DECIMAL(12,2) NOT NULL DEFAULT 0,
    FOREIGN KEY (ma_may) REFERENCES may_tinh(ma_may),
    FOREIGN KEY (tai_khoan_id) REFERENCES tai_khoan(ma_tai_khoan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS lich_su_nap (
    ma_nap INT AUTO_INCREMENT PRIMARY KEY,
    tai_khoan_id INT NOT NULL,
    so_tien DECIMAL(12,2) NOT NULL,
    nhan_vien_id INT,
    ngay_nap DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tai_khoan_id) REFERENCES tai_khoan(ma_tai_khoan),
    FOREIGN KEY (nhan_vien_id) REFERENCES tai_khoan(ma_tai_khoan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS giao_dich (
    ma_giao_dich INT AUTO_INCREMENT PRIMARY KEY,
    tai_khoan_id INT NULL,
    loai VARCHAR(30) NOT NULL,
    so_tien DECIMAL(12,2) NOT NULL,
    mo_ta VARCHAR(255),
    nhan_vien_id INT NULL,
    ngay_giao_dich DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tai_khoan_id) REFERENCES tai_khoan(ma_tai_khoan),
    FOREIGN KEY (nhan_vien_id) REFERENCES tai_khoan(ma_tai_khoan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO vai_tro(ten_vai_tro) VALUES ('Admin'),('Nhan vien'),('Thu ngan');
INSERT IGNORE INTO tai_khoan(ten_dang_nhap,mat_khau,mat_khau_hien_thi,ho_ten,so_dien_thoai,so_du,trang_thai,vai_tro) VALUES
('admin','123456','123456','Quản trị viên','0900000001',0,'Hoat dong','Admin'),
('nhanvien','123456','123456','Nhân viên quán','0900000002',0,'Hoat dong','Nhan vien'),
('thungan','123456','123456','Thu ngân','0900000003',0,'Hoat dong','Thu ngan'),
('nguoichoi01','123456','123456','Nguyễn Văn An','0901000001',150000,'Hoat dong','Nguoi choi'),
('nguoichoi02','123456','123456','Trần Thị Bình','0901000002',75000,'Hoat dong','Nguoi choi'),
('nguoichoi03','123456','123456','Phạm Minh Đức','0901000003',200000,'Hoat dong','Nguoi choi'),
('nguoichoi04','123456','123456','Lê Thị Hương','0901000004',85000,'Bi khoa','Nguoi choi');

-- Thêm 20 tài khoản người chơi mẫu.
INSERT IGNORE INTO tai_khoan(ten_dang_nhap,mat_khau,mat_khau_hien_thi,ho_ten,so_dien_thoai,so_du,trang_thai,vai_tro) VALUES
('nguoichoi05','123456','123456','Hoàng Văn Nam','0901000005',320000,'Hoat dong','Nguoi choi'),
('nguoichoi06','123456','123456','Vũ Thị Lan','0901000006',120000,'Hoat dong','Nguoi choi'),
('nguoichoi07','123456','123456','Đặng Quốc Bảo','0901000007',95000,'Hoat dong','Nguoi choi'),
('nguoichoi08','123456','123456','Ngô Mỹ Linh','0901000008',410000,'Hoat dong','Nguoi choi'),
('nguoichoi09','123456','123456','Bùi Gia Huy','0901000009',60000,'Bi khoa','Nguoi choi'),
('nguoichoi10','123456','123456','Đỗ Thu Trang','0901000010',275000,'Hoat dong','Nguoi choi'),
('nguoichoi11','123456','123456','Trịnh Công Sơn','0901000011',180000,'Hoat dong','Nguoi choi'),
('nguoichoi12','123456','123456','Lý Hải Đăng','0901000012',225000,'Hoat dong','Nguoi choi'),
('nguoichoi13','123456','123456','Mai Anh Thư','0901000013',130000,'Hoat dong','Nguoi choi'),
('nguoichoi14','123456','123456','Phan Nhật Long','0901000014',99000,'Hoat dong','Nguoi choi'),
('nguoichoi15','123456','123456','Võ Thanh Hà','0901000015',360000,'Hoat dong','Nguoi choi'),
('nguoichoi16','123456','123456','Cao Bảo Ngọc','0901000016',155000,'Hoat dong','Nguoi choi'),
('nguoichoi17','123456','123456','Chu Minh Khang','0901000017',78000,'Bi khoa','Nguoi choi'),
('nguoichoi18','123456','123456','Tôn Nữ Khánh Vy','0901000018',290000,'Hoat dong','Nguoi choi'),
('nguoichoi19','123456','123456','Hà Quốc Anh','0901000019',115000,'Hoat dong','Nguoi choi'),
('nguoichoi20','123456','123456','Đinh Thanh Tâm','0901000020',245000,'Hoat dong','Nguoi choi'),
('nguoichoi21','123456','123456','Trương Bảo Châu','0901000021',175000,'Hoat dong','Nguoi choi'),
('nguoichoi22','123456','123456','Lâm Tiến Dũng','0901000022',88000,'Hoat dong','Nguoi choi'),
('nguoichoi23','123456','123456','Đặng Thu Hà','0901000023',190000,'Hoat dong','Nguoi choi'),
('nguoichoi24','123456','123456','Bùi Đức Minh','0901000024',140000,'Hoat dong','Nguoi choi');

INSERT IGNORE INTO may_tinh(ten_may,loai_may,trang_thai,cpu,ram,gpu) VALUES
('Máy 01','Vip','Trong','Core i7','32GB','RTX 4070'),
('Máy 02','Vip','Dang choi','Core i7','32GB','RTX 4070'),
('Máy 03','Thuong','Trong','Ryzen 5','16GB','RTX 3060'),
('Máy 04','Thuong','Bao tri','Core i5','16GB','GTX 1660');

-- Thêm 20 máy mới để dữ liệu ban đầu có 24 máy.
INSERT IGNORE INTO may_tinh(ten_may,loai_may,trang_thai,cpu,ram,gpu) VALUES
('Máy 05','Vip','Trong','Core i7','32GB','RTX 4070'),
('Máy 06','Vip','Trong','Core i7','32GB','RTX 4070'),
('Máy 07','Vip','Dang choi','Core i7','32GB','RTX 4070'),
('Máy 08','Vip','Bao tri','Core i7','32GB','RTX 4070'),
('Máy 09','Vip','Trong','Core i7','32GB','RTX 4070'),
('Máy 10','Vip','Trong','Core i7','32GB','RTX 4070'),
('Máy 11','Vip','Dang choi','Core i7','32GB','RTX 4070'),
('Máy 12','Vip','Trong','Core i7','32GB','RTX 4070'),
('Máy 13','Thuong','Trong','Ryzen 7','16GB','RTX 3060'),
('Máy 14','Thuong','Trong','Ryzen 7','16GB','RTX 3060'),
('Máy 15','Thuong','Dang choi','Ryzen 7','16GB','RTX 3060'),
('Máy 16','Thuong','Trong','Ryzen 7','16GB','RTX 3060'),
('Máy 17','Thuong','Trong','Core i5','16GB','GTX 1660'),
('Máy 18','Thuong','Dang choi','Core i5','16GB','GTX 1660'),
('Máy 19','Thuong','Trong','Core i5','16GB','GTX 1660'),
('Máy 20','Thuong','Trong','Core i5','16GB','GTX 1660'),
('Máy 21','Thuong','Bao tri','Core i5','16GB','GTX 1660'),
('Máy 22','Thuong','Trong','Core i5','16GB','GTX 1660'),
('Máy 23','Thuong','Dang choi','Core i5','16GB','GTX 1660'),
('Máy 24','Thuong','Trong','Core i5','16GB','GTX 1660');

INSERT IGNORE INTO danh_muc(ten_danh_muc) VALUES ('Đồ ăn'),('Nước uống');
INSERT IGNORE INTO san_pham(ma_danh_muc,ma_mon,ten_san_pham,gia_ban,so_luong,hinh_anh) VALUES
(1,'SP001','Mì tôm trứng',25000,50,'images/mi-tom-trung.jpg'),
(1,'SP002','Cơm rang',45000,30,'images/com-rang.jpg'),
(2,'SP003','Coca Cola',15000,100,'images/coca.jpg'),
(2,'SP004','Nước suối',10000,120,'images/nuoc-suoi.jpg');

-- Menu đầy đủ theo ảnh có sẵn trong thư mục images.
INSERT IGNORE INTO san_pham(ma_danh_muc,ma_mon,ten_san_pham,gia_ban,so_luong,hinh_anh) VALUES
(1,'FA001','Cơm gà xối mỡ',55000,35,'images/mon-1.jpg'),
(1,'FA002','Cơm bò lúc lắc',65000,30,'images/mon-2.jpg'),
(1,'FA003','Mì Ý bò băm',59000,25,'images/mon-3.jpg'),
(1,'FA004','Pizza xúc xích',79000,20,'images/mon-4.jpg'),
(1,'FA005','Hamburger bò',55000,40,'images/mon-5.jpg'),
(1,'FA006','Bánh mì thịt nướng',35000,45,'images/mon-6.jpg'),
(1,'FA007','Khoai tây chiên',30000,60,'images/mon-7.jpg'),
(1,'FA008','Gà rán giòn',69000,35,'images/mon-8.jpg'),
(1,'FA009','Phở bò tái',45000,30,'images/mon-9.jpg'),
(1,'FA010','Bún bò Huế',50000,30,'images/mon-10.jpg'),
(1,'FA011','Hủ tiếu Nam Vang',48000,28,'images/mon-11.jpg'),
(1,'FA012','Xôi thịt kho trứng',40000,35,'images/mon-12.jpg'),
(1,'FA013','Nem rán',35000,50,'images/mon-13.jpg'),
(1,'FA014','Sushi cá hồi',85000,20,'images/mon-14.jpg'),
(1,'FA015','Salad rau củ',39000,25,'images/mon-15.jpg'),
(2,'DR001','Trà đào cam sả',39000,70,'images/nuoc-1.jpg'),
(2,'DR002','Trà vải',39000,60,'images/nuoc-2.jpg'),
(2,'DR003','Cà phê sữa đá',35000,80,'images/nuoc-3.jpg'),
(2,'DR004','Cà phê đen',30000,70,'images/nuoc-4.jpg'),
(2,'DR005','Bạc xỉu',37000,65,'images/nuoc-5.jpg'),
(2,'DR006','Soda chanh',32000,55,'images/nuoc-6.jpg'),
(2,'DR007','Soda việt quất',35000,50,'images/nuoc-7.jpg'),
(2,'DR008','Sinh tố xoài',42000,45,'images/nuoc-8.jpg'),
(2,'DR009','Sinh tố dâu',42000,45,'images/nuoc-9.jpg'),
(2,'DR010','Nước ép cam',35000,60,'images/nuoc-10.jpg'),
(2,'DR011','Nước ép dưa hấu',35000,55,'images/nuoc-11.jpg'),
(2,'DR012','Chocolate đá xay',45000,40,'images/nuoc-12.jpg'),
(2,'DR013','Matcha latte',49000,40,'images/nuoc-13.jpg'),
(2,'DR014','Nước tăng lực',30000,100,'images/nuoc-14.jpg'),
(2,'DR015','Sữa tươi trân châu',45000,50,'images/nuoc-15.jpg');

-- Cập nhật lại ảnh cho database đã tồn tại (INSERT IGNORE không thay hinh_anh cũ).
UPDATE san_pham SET hinh_anh='images/mi-tom-trung.jpg' WHERE ma_mon='SP001';
UPDATE san_pham SET hinh_anh='images/com-rang.jpg' WHERE ma_mon='SP002';
UPDATE san_pham SET hinh_anh='images/coca.jpg' WHERE ma_mon='SP003';
UPDATE san_pham SET hinh_anh='images/nuoc-suoi.jpg' WHERE ma_mon='SP004';
UPDATE san_pham SET hinh_anh=CONCAT('images/mon-', SUBSTRING(ma_mon,3)+0, '.jpg') WHERE ma_mon LIKE 'FA%';
UPDATE san_pham SET hinh_anh=CONCAT('images/nuoc-', SUBSTRING(ma_mon,3)+0, '.jpg') WHERE ma_mon LIKE 'DR%';

-- 20 đơn đặt đồ mẫu.
INSERT IGNORE INTO don_dat(ma_don,tai_khoan_id,nhan_vien_id,tong_tien,trang_thai) VALUES
(1,4,2,55000,'Hoan thanh'),(2,5,2,90000,'Hoan thanh'),(3,6,2,65000,'Cho xu ly'),
(4,7,2,45000,'Da tiep nhan'),(5,8,2,79000,'Hoan thanh'),(6,9,2,35000,'Da huy'),
(7,10,2,120000,'Hoan thanh'),(8,11,2,78000,'Cho xu ly'),(9,12,2,84000,'Hoan thanh'),
(10,13,2,59000,'Da tiep nhan'),(11,14,2,69000,'Hoan thanh'),(12,15,2,74000,'Cho xu ly'),
(13,16,2,99000,'Hoan thanh'),(14,17,2,39000,'Da huy'),(15,18,2,80000,'Hoan thanh'),
(16,19,2,125000,'Cho xu ly'),(17,20,2,85000,'Da tiep nhan'),(18,21,2,48000,'Hoan thanh'),
(19,22,2,70000,'Cho xu ly'),(20,23,2,92000,'Hoan thanh');

-- Chi tiết đơn tương ứng tối thiểu một món cho 20 đơn.
INSERT IGNORE INTO chi_tiet_don(don_id,san_pham_id,so_luong,don_gia)
SELECT d.ma_don, ((d.ma_don - 1) % 34) + 1, 1,
       (SELECT gia_ban FROM san_pham s WHERE s.ma_san_pham=((d.ma_don - 1) % 34) + 1)
FROM don_dat d WHERE d.ma_don BETWEEN 1 AND 20;

-- 20 giao dịch mẫu: thanh toán/nạp tiền/sử dụng máy.
INSERT IGNORE INTO giao_dich(ma_giao_dich,tai_khoan_id,loai,so_tien,mo_ta,nhan_vien_id) VALUES
(1,4,'Thanh toan',55000,'Thanh toán đơn #1',2),(2,5,'Thanh toan',90000,'Thanh toán đơn #2',2),
(3,6,'Nap tien',100000,'Nạp tiền',3),(4,7,'Thanh toan',45000,'Thanh toán đơn #4',2),
(5,8,'Thanh toan',79000,'Thanh toán đơn #5',2),(6,9,'Nap tien',200000,'Nạp tiền',3),
(7,10,'Thanh toan',120000,'Thanh toán đơn #7',2),(8,11,'Su dung may',30000,'Phi su dung may',2),
(9,12,'Thanh toan',84000,'Thanh toán đơn #9',2),(10,13,'Nap tien',150000,'Nạp tiền',3),
(11,14,'Thanh toan',69000,'Thanh toán đơn #11',2),(12,15,'Su dung may',45000,'Phi su dung may',2),
(13,16,'Thanh toan',99000,'Thanh toán đơn #13',2),(14,17,'Nap tien',100000,'Nạp tiền',3),
(15,18,'Thanh toan',80000,'Thanh toán đơn #15',2),(16,19,'Su dung may',30000,'Phi su dung may',2),
(17,20,'Nap tien',250000,'Nạp tiền',3),(18,21,'Thanh toan',48000,'Thanh toán đơn #18',2),
(19,22,'Su dung may',60000,'Phi su dung may',2),(20,23,'Thanh toan',92000,'Thanh toán đơn #20',2);

-- 20 lịch sử nạp tiền mẫu.
INSERT IGNORE INTO lich_su_nap(ma_nap,tai_khoan_id,so_tien,nhan_vien_id) VALUES
(1,4,100000,3),(2,5,150000,3),(3,6,200000,3),(4,7,100000,3),(5,8,250000,3),
(6,9,80000,3),(7,10,120000,3),(8,11,180000,3),(9,12,90000,3),(10,13,300000,3),
(11,14,150000,3),(12,15,200000,3),(13,16,100000,3),(14,17,220000,3),(15,18,170000,3),
(16,19,130000,3),(17,20,250000,3),(18,21,200000,3),(19,22,110000,3),(20,23,160000,3);

-- 20 phiên sử dụng máy mẫu.
INSERT IGNORE INTO phien_su_dung_may(ma_phien,ma_may,tai_khoan_id,bat_dau,ket_thuc,tong_tien) VALUES
(1,1,4,'2026-12-20 08:00:00','2026-12-20 10:00:00',30000),
(2,2,5,'2026-12-20 08:30:00','2026-12-20 11:00:00',45000),
(3,3,6,'2026-12-20 09:00:00','2026-12-20 11:30:00',37500),
(4,5,7,'2026-12-20 09:30:00','2026-12-20 12:00:00',45000),
(5,6,8,'2026-12-20 10:00:00','2026-12-20 12:00:00',30000),
(6,7,9,'2026-12-20 10:30:00','2026-12-20 13:00:00',45000),
(7,9,10,'2026-12-20 11:00:00','2026-12-20 13:30:00',37500),
(8,10,11,'2026-12-20 12:00:00','2026-12-20 14:00:00',30000),
(9,13,12,'2026-12-20 12:30:00','2026-12-20 15:00:00',37500),
(10,14,13,'2026-12-20 13:00:00','2026-12-20 15:30:00',37500),
(11,15,14,'2026-12-20 13:30:00','2026-12-20 16:00:00',37500),
(12,16,15,'2026-12-20 14:00:00','2026-12-20 17:00:00',45000),
(13,17,16,'2026-12-20 14:30:00','2026-12-20 17:00:00',37500),
(14,18,17,'2026-12-20 15:00:00','2026-12-20 17:30:00',37500),
(15,19,18,'2026-12-20 15:30:00','2026-12-20 18:00:00',37500),
(16,20,19,'2026-12-20 16:00:00','2026-12-20 19:00:00',45000),
(17,21,20,'2026-12-20 16:30:00','2026-12-20 19:30:00',45000),
(18,22,21,'2026-12-20 17:00:00','2026-12-20 20:00:00',45000),
(19,23,22,'2026-12-20 17:30:00','2026-12-20 20:30:00',45000),
(20,24,23,'2026-12-20 18:00:00','2026-12-20 21:00:00',45000);

<?php
include 'ketnoi.php';
yeu_cau_dang_nhap();
$taiKhoan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) tong FROM tai_khoan WHERE vai_tro='Nguoi choi'"))['tong'];
$dangHoatDong = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) tong FROM tai_khoan WHERE vai_tro='Nguoi choi' AND trang_thai='Hoat dong'"))['tong'];
$may = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) tong FROM may_tinh"))['tong'];
$dangChoi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) tong FROM may_tinh WHERE trang_thai='Dang choi'"))['tong'];
$doanhThu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(so_tien),0) tong FROM giao_dich WHERE loai IN ('Thanh toan','Su dung may')"))['tong'];
dau_trang('Trang chủ');
menu('trangchu');
?>
<main class="main">
<header class="topbar"><div></div><div class="admin">● <?php echo e($_SESSION['nguoi_dung']['ho_ten']); ?></div></header>
<section class="content">
<div class="page-heading"><div><h1>Trang chủ</h1><p>Tổng quan hoạt động quán Net</p></div></div>
<div class="stats">
<div class="stat-card blue"><h2><?php echo $taiKhoan; ?></h2><p>Tài khoản người chơi</p></div>
<div class="stat-card green"><h2><?php echo $dangHoatDong; ?></h2><p>Đang hoạt động</p></div>
<div class="stat-card blue"><h2><?php echo $dangChoi; ?>/<?php echo $may; ?></h2><p>Máy đang sử dụng</p></div>
<a class="stat-card yellow" href="giaodich.php"><h2><?php echo number_format($doanhThu,0,",","."); ?> đ</h2><p>Tổng doanh thu</p></a>
</div>
</section>
</main></div>
</body></html>

<?php
include 'ketnoi.php';
yeu_cau_quyen(['Nguoi choi']);

$taiKhoanId = (int)$_SESSION['nguoi_dung']['ma'];

$stmt = mysqli_prepare($conn, "SELECT ho_ten, so_du FROM tai_khoan WHERE ma_tai_khoan = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $taiKhoanId);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

dau_trang('Trang chủ');
menu('trangchu');
?>
<main class="main">
<header class="topbar">
    <b>Trang chủ</b>
    <div class="admin">● <?php echo e($user['ho_ten'] ?? $_SESSION['nguoi_dung']['ho_ten']); ?></div>
</header>
<section class="content">
    <div class="stats">
        <div class="stat-card blue">
            <h2><?php echo e($user['ho_ten'] ?? ''); ?></h2>
            <p>Họ tên người chơi</p>
        </div>
        <div class="stat-card green">
            <h2><?php echo number_format((float)($user['so_du'] ?? 0), 0, ',', '.'); ?> đ</h2>
            <p>Số dư tài khoản</p>
        </div>
    </div>
</section>
</main></div></body></html>
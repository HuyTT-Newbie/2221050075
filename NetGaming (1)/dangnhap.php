<?php
include 'ketnoi.php';
$loi = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenDangNhap = trim($_POST['ten_dang_nhap'] ?? '');
    $matKhau = $_POST['mat_khau'] ?? '';
    $stmt = mysqli_prepare($conn, "SELECT * FROM tai_khoan WHERE ten_dang_nhap=? AND trang_thai='Hoat dong' LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $tenDangNhap);
    mysqli_stmt_execute($stmt);
    $nguoiDung = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($nguoiDung && (hash_equals((string)$nguoiDung['mat_khau'], $matKhau) || password_verify($matKhau, (string)$nguoiDung['mat_khau']))) {
        $_SESSION['nguoi_dung'] = [
            'ma' => $nguoiDung['ma_tai_khoan'],
            'ten_dang_nhap' => $nguoiDung['ten_dang_nhap'],
            'ho_ten' => $nguoiDung['ho_ten'],
            'vai_tro' => $nguoiDung['vai_tro'],
        ];
        if ($nguoiDung['vai_tro'] === 'Nguoi choi') {
            header('Location: trangchu_khach.php');
        } else {
            header('Location: trangchu.php');
        }
        exit;
    }
    $loi = 'Tên đăng nhập, mật khẩu hoặc trạng thái không hợp lệ.';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Đăng nhập - NET GAMING</title><link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="login-page">
<form class="login-box" method="post">
    <div style="display:flex">
        <div style="margin-left: 10px;margin-right: 5px" class="game-icon"><i class="fa-solid fa-gamepad"></i></div>
        <h1>NET GAMING</h1>
    </div>
    <p>Đăng nhập quản lý quán Net</p>
    <?php if ($loi): ?><div class="alert-error"><?php echo e($loi); ?></div><?php endif; ?>
    <label>Tên đăng nhập</label><input type="text" name="ten_dang_nhap" required autofocus>
    <label>Mật khẩu</label><input type="password" name="mat_khau" required>
    <button class="btn btn-blue" type="submit">Đăng nhập</button>
    <small>Tài khoản demo: admin / 123456</small>
</form>
</body>
</html>

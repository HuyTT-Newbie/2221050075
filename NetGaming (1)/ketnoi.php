<?php
$conn = mysqli_connect('localhost', 'root', '', 'quan_net');
if (!$conn) {
    die('Kết nối database thất bại: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function hien_thi($text)
{
    $mapping = [
        'Hoat dong' => 'Hoạt động',
        'Bi khoa' => 'Bị khóa',
        'Trong' => 'Trống',
        'Dang choi' => 'Đang chơi',
        'Bao tri' => 'Bảo trì',
        'Cho xu ly' => 'Chờ xử lý',
        'Da tiep nhan' => 'Đã tiếp nhận',
        'Hoan thanh' => 'Hoàn thành',
        'Da huy' => 'Đã hủy',
        'Nap tien' => 'Nạp tiền',
        'Thanh toan' => 'Thanh toán',
        'Su dung may' => 'Sử dụng máy',
        'Dang ban' => 'Đang bán',
        'Ngung ban' => 'Ngừng bán',
        'Admin' => 'Quản trị',
        'Nhan vien' => 'Nhân viên',
        'Thu ngan' => 'Thu ngân',
        'Nguoi choi' => 'Người chơi',
    ];
    return $mapping[(string)$text] ?? (string)$text;
}

function anh_san_pham($maMon, $hinhAnh='')
{
    $maMon = strtoupper(trim((string)$maMon));
    $coDinh = [
        'SP001'=>'images/mi-tom-trung.jpg', 'SP002'=>'images/com-rang.jpg',
        'SP003'=>'images/coca.jpg', 'SP004'=>'images/nuoc-suoi.jpg',
    ];
    if (isset($coDinh[$maMon])) return $coDinh[$maMon];
    if (preg_match('/^FA(\d{3})$/', $maMon, $m)) return 'images/mon-' . ((int)$m[1]) . '.jpg';
    if (preg_match('/^DR(\d{3})$/', $maMon, $m)) return 'images/nuoc-' . ((int)$m[1]) . '.jpg';
    $hinhAnh = trim((string)$hinhAnh);
    if ($hinhAnh !== '') {
        if (str_starts_with($hinhAnh, 'http://') || str_starts_with($hinhAnh, 'https://')) return $hinhAnh;
        if (str_starts_with($hinhAnh, 'images/')) return $hinhAnh;
    }
    return 'images/gaming.svg';
}

function yeu_cau_dang_nhap()
{
    if (!isset($_SESSION['nguoi_dung'])) {
        header('Location: dangnhap.php');
        exit;
    }
}

function yeu_cau_quyen($quyen)
{
    yeu_cau_dang_nhap();
    if (!in_array($_SESSION['nguoi_dung']['vai_tro'], $quyen, true)) {
        http_response_code(403);
        die('Bạn không có quyền truy cập trang này.');
    }
}

function menu($trang)
{
    $vaiTro = $_SESSION['nguoi_dung']['vai_tro'];
    ?>
    <div class="layout">
    <aside class="sidebar">
        <div class="brand"><div class="game-icon">🎮</div><div><h2>NET GAMING</h2><small>Quản lý quán Net</small></div></div>
        <nav class="menu">
            <?php if (in_array($vaiTro, ['Admin', 'Nhan vien'], true)): ?>
                <a class="menu-item <?php echo $trang === 'trangchu' ? 'active' : ''; ?>" href="trangchu.php"><i class="fa-solid fa-house"></i> Trang chủ</a>
                <a class="menu-item <?php echo $trang === 'taikhoan' ? 'active' : ''; ?>" href="taikhoan.php"><i class="fa-regular fa-user"></i> Tài khoản</a>
                <a class="menu-item <?php echo $trang === 'maytinh' ? 'active' : ''; ?>" href="maytinh.php"><i class="fa-solid fa-computer"></i> Máy tính</a>
            <?php endif; ?>
            <a class="menu-item <?php echo $trang === 'menu' ? 'active' : ''; ?>" href="menu.php"><i class="fa-solid fa-cart-shopping"></i> Menu</a>
            <?php if (in_array($vaiTro, ['Admin', 'Nhan vien'], true)): ?>
                <a class="menu-item <?php echo $trang === 'datdo' ? 'active' : ''; ?>" href="datdo.php"><i class="fa-solid fa-receipt"></i> Đặt đồ</a>
            <?php endif; ?>
            <?php if (in_array($vaiTro, ['Admin', 'Thu ngan'], true)): ?>
                <a class="menu-item <?php echo $trang === 'giaodich' ? 'active' : ''; ?>" href="giaodich.php"><i class="fa-solid fa-clock"></i> Giao dịch</a>
                <a class="menu-item <?php echo $trang === 'naptien' ? 'active' : ''; ?>" href="naptien.php"><i class="fa-solid fa-credit-card"></i> Nạp tiền</a>
                <a class="menu-item <?php echo $trang === 'duyetnap' ? 'active' : ''; ?>" href="admin_duyet_nap.php"><i class="fa-solid fa-check"></i> Duyệt nạp</a>
            <?php endif; ?>
            <?php if (in_array($vaiTro, ['Admin', 'Nhan vien'], true)): ?>
                <a class="menu-item <?php echo $trang === 'admin_chat' ? 'active' : ''; ?>" href="admin_chat.php"><i class="fa-regular fa-message"></i> Hỗ trợ khách</a>
            <?php endif; ?>
            <?php if (in_array($vaiTro, ['Nguoi choi'], true)): ?>
                <a class="menu-item <?php echo $trang === 'trangchu' ? 'active' : ''; ?>" href="trangchu_khach.php"><i class="fa-solid fa-house"></i> Trang chủ</a>
                <a class="menu-item <?php echo $trang === 'lichsunap' ? 'active' : ''; ?>" href="lichsunap_khach.php"><i class="fa-solid fa-clock"></i> Lịch sử nạp</a>
                <a class="menu-item <?php echo $trang === 'naptien' ? 'active' : ''; ?>" href="naptien_khach.php"><i class="fa-solid fa-credit-card"></i> Nạp tiền (QR)</a>
                <a class="menu-item <?php echo $trang === 'tinnhan' ? 'active' : ''; ?>" href="tinnhan.php"><i class="fa-regular fa-message"></i> Hỗ trợ</a>
            <?php endif; ?>
        </nav>
        <a class="menu-item logout" href="dangxuat.php"><span>➜</span> Thoát</a>
        <div class="sidebar-art"><i class="fa-solid fa-gamepad"></i></div>
    </aside>
    <?php
}

function dau_trang($tieuDe)
{
    ?>
    <!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo e($tieuDe); ?> - NET GAMING</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    </head>
    <body>
    <?php
}

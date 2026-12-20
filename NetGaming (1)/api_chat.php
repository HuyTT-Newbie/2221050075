<?php
include 'ketnoi.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['nguoi_dung'])) {
    echo json_encode(['ok' => false, 'msg' => 'Chưa đăng nhập']);
    exit;
}

$vaiTro = $_SESSION['nguoi_dung']['vai_tro'];
$laNhanVien = in_array($vaiTro, ['Admin', 'Nhan vien'], true);
$nguoiGui = $laNhanVien ? 'Nhan vien' : 'Nguoi choi';
$taiKhoanId = $laNhanVien ? (int)($_REQUEST['ma_tai_khoan'] ?? 0) : (int)$_SESSION['nguoi_dung']['ma'];
$action = $_REQUEST['action'] ?? '';

if ($action === 'load' && $taiKhoanId > 0) {
    $doiPhuong = $laNhanVien ? 'Nguoi choi' : 'Nhan vien';
    $u = mysqli_prepare($conn, "UPDATE tin_nhan SET trang_thai='Da doc' WHERE tai_khoan_id=? AND nguoi_gui=? AND trang_thai='Chua doc'");
    mysqli_stmt_bind_param($u, 'is', $taiKhoanId, $doiPhuong);
    mysqli_stmt_execute($u);

    $s = mysqli_prepare($conn, "SELECT ma_tin_nhan, tai_khoan_id, nguoi_gui, noi_dung, thoi_gian_gui, trang_thai
                                FROM tin_nhan
                                WHERE tai_khoan_id=?
                                ORDER BY thoi_gian_gui ASC, ma_tin_nhan ASC");
    mysqli_stmt_bind_param($s, 'i', $taiKhoanId);
    mysqli_stmt_execute($s);
    $res = mysqli_stmt_get_result($s);
    $messages = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $messages[] = $row;
    }
    echo json_encode(['ok' => true, 'messages' => $messages]);
    exit;
}

if ($action === 'send' && $taiKhoanId > 0) {
    $noiDung = trim($_POST['noi_dung'] ?? '');
    if ($noiDung === '') {
        echo json_encode(['ok' => false, 'msg' => 'Nội dung tin nhắn không được để trống']);
        exit;
    }
    $s = mysqli_prepare($conn, "INSERT INTO tin_nhan(tai_khoan_id, nguoi_gui, noi_dung, trang_thai) VALUES(?,?,?,'Chua doc')");
    mysqli_stmt_bind_param($s, 'iss', $taiKhoanId, $nguoiGui, $noiDung);
    mysqli_stmt_execute($s);
    echo json_encode(['ok' => true, 'ma_tin_nhan' => mysqli_insert_id($conn)]);
    exit;
}

if ($action === 'players' && $laNhanVien) {
    $sql = "SELECT t.ma_tai_khoan, t.ten_dang_nhap, t.ho_ten,
                   SUM(CASE WHEN m.nguoi_gui='Nguoi choi' AND m.trang_thai='Chua doc' THEN 1 ELSE 0 END) AS chua_doc,
                   MAX(m.thoi_gian_gui) AS tin_moi_nhat
            FROM tai_khoan t
            LEFT JOIN tin_nhan m ON t.ma_tai_khoan = m.tai_khoan_id
            WHERE t.vai_tro='Nguoi choi'
            GROUP BY t.ma_tai_khoan, t.ten_dang_nhap, t.ho_ten
            ORDER BY (chua_doc > 0) DESC, tin_moi_nhat DESC, t.ma_tai_khoan ASC";
    $res = mysqli_query($conn, $sql);
    $players = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $players[] = $row;
    }
    echo json_encode(['ok' => true, 'players' => $players]);
    exit;
}

echo json_encode(['ok' => false, 'msg' => 'Action không hợp lệ']);
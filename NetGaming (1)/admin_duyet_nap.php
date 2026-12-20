<?php
include 'ketnoi.php';
yeu_cau_quyen(['Admin', 'Thu ngan']);

$nvId = (int)$_SESSION['nguoi_dung']['ma'];
$msg = '';$isErr = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $maYc = (int)($_POST['ma_yeu_cau'] ?? 0);
    $hanhDong =$_POST['hanh_dong'] ?? '';
    $maGd = trim($_POST['ma_giao_dich'] ?? '');

    mysqli_begin_transaction($conn);
    try {
        $stmt = mysqli_prepare($conn, "SELECT * FROM yeu_cau_nap_tien WHERE ma_yeu_cau=? FOR UPDATE");
        mysqli_stmt_bind_param($stmt, 'i',$maYc);
        mysqli_stmt_execute($stmt);
        $yc = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$yc || $yc['trang_thai'] !== 'Cho xac nhan') {
            throw new Exception('Yêu cầu không tồn tại hoặc đã được xử lý trước đó.');
        }

        if ($hanhDong === 'tu_choi') {
            $u = mysqli_prepare($conn, "UPDATE yeu_cau_nap_tien SET trang_thai='That bai', thoi_gian_xac_nhan=NOW(), nhan_vien_id=? WHERE ma_yeu_cau=?");
            mysqli_stmt_bind_param($u, 'ii', $nvId,$maYc);
            mysqli_stmt_execute($u);
            $msg = "Đã từ chối yêu cầu nạp #$maYc.";
        } elseif ($hanhDong === 'duyet') {$tkId = (int)$yc['tai_khoan_id'];$tien = (float)$yc['so_tien'];$moTa = "Nap tien ({$yc['phuong_thuc']}) - YC #$maYc";
            $maGdDb = $maGd !== '' ?$maGd : null;

            // 1. Cập nhật trạng thái yêu cầu nạp
            $u = mysqli_prepare($conn, "UPDATE yeu_cau_nap_tien SET trang_thai='Thanh cong', ma_giao_dich=?, thoi_gian_xac_nhan=NOW(), nhan_vien_id=? WHERE ma_yeu_cau=?");
            mysqli_stmt_bind_param($u, 'sii',$maGdDb, $nvId,$maYc);
            mysqli_stmt_execute($u);

            // 2. Cộng số dư tài khoản người chơi
            $c = mysqli_prepare($conn, "UPDATE tai_khoan SET so_du=so_du+? WHERE ma_tai_khoan=?");
            mysqli_stmt_bind_param($c, 'di', $tien,$tkId);
            mysqli_stmt_execute($c);

            // 3. Ghi lịch sử nạp
            $l = mysqli_prepare($conn, "INSERT INTO lich_su_nap(tai_khoan_id, so_tien, nhan_vien_id) VALUES(?,?,?)");
            mysqli_stmt_bind_param($l, 'idi',$tkId, $tien,$nvId);
            mysqli_stmt_execute($l);

            // 4. Ghi lịch sử giao dịch
            $g = mysqli_prepare($conn, "INSERT INTO giao_dich(tai_khoan_id, loai, so_tien, mo_ta, nhan_vien_id) VALUES(?, 'Nap tien', ?, ?, ?)");
            mysqli_stmt_bind_param($g, 'idsi', $tkId,$tien, $moTa,$nvId);
            mysqli_stmt_execute($g);

            $msg = "Đã duyệt yêu cầu #$maYc và cộng " . number_format($tien, 0, ',', '.') . " đ vào tài khoản!";
        } else {
            throw new Exception('Hành động không hợp lệ.');
        }

        mysqli_commit($conn);
    } catch (Exception $e) {
        mysqli_rollback($conn);$isErr = true;
        $msg = 'Lỗi: ' . $e->getMessage();
    }
}

$rows = mysqli_query($conn, "SELECT y.*, t.ten_dang_nhap, t.ho_ten, t.so_du
                             FROM yeu_cau_nap_tien y
                             JOIN tai_khoan t ON y.tai_khoan_id = t.ma_tai_khoan
                             ORDER BY (y.trang_thai = 'Cho xac nhan') DESC, y.thoi_gian_tao DESC");
dau_trang('Duyệt nạp tiền');
menu('duyetnap');
?>
<main class="main">
<header class="topbar"><b>Duyệt yêu cầu nạp tiền</b><div class="admin">● <?php echo e($_SESSION['nguoi_dung']['ho_ten']); ?></div></header>
<section class="content">
    <?php if ($msg): ?>
        <div class="<?php echo $isErr ? 'alert-error' : 'table-panel'; ?>" style="margin-bottom:14px;padding:12px 16px;">
            <?php echo e($msg); ?>
        </div>
    <?php endif; ?>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Người chơi</th>
                    <th>Số tiền</th>
                    <th>Phương thức</th>
                    <th>Nội dung CK</th>
                    <th>Thời gian tạo</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($rows) === 0): ?>
                <tr><td colspan="8" style="text-align:center;color:#65676b;padding:24px;">Chưa có yêu cầu nạp tiền nào.</td></tr>
            <?php else: ?>
                <?php while ($r = mysqli_fetch_assoc($rows)): ?>
                    <tr>
                        <td>#<?php echo $r['ma_yeu_cau']; ?></td>
                        <td>
                            <b><?php echo e($r['ho_ten']); ?></b><br>
                            <small><?php echo e($r['ten_dang_nhap']); ?> (Dư: <?php echo number_format($r['so_du'], 0, ',', '.'); ?>đ)</small>
                        </td>
                        <td><b><?php echo number_format($r['so_tien'], 0, ',', '.'); ?> đ</b></td>
                        <td><?php echo e($r['phuong_thuc']); ?></td>
                        <td><?php echo e($r['noi_dung_chuyen_khoan'] ?? '-'); ?></td>
                        <td><?php echo e($r['thoi_gian_tao']); ?></td>
                        <td><?php echo e($r['trang_thai']); ?></td>
                        <td>
                            <?php if ($r['trang_thai'] === 'Cho xac nhan'): ?>
                                <form method="post" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;" onsubmit="return confirm('Xác nhận thực hiện thao tác này?')">
                                    <input type="hidden" name="ma_yeu_cau" value="<?php echo $r['ma_yeu_cau']; ?>">
                                    <?php if ($r['phuong_thuc'] === 'Chuyen khoan'): ?>
                                        <input type="text" name="ma_giao_dich" placeholder="Mã GD NH" style="width:110px;">
                                    <?php endif; ?>
                                    <button type="submit" name="hanh_dong" value="duyet" class="btn btn-blue">Duyệt</button>
                                    <button type="submit" name="hanh_dong" value="tu_choi" class="action-delete">Từ chối</button>
                                </form>
                            <?php else: ?>
                                <small>
                                    <?php echo e($r['thoi_gian_xac_nhan'] ?? 'Đã xử lý'); ?>
                                    <?php if (!empty($r['ma_giao_dich'])): ?>
                                        <br>Mã GD: <?php echo e($r['ma_giao_dich']); ?>
                                    <?php endif; ?>
                                </small>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
</main>
</div>
</body>
</html>
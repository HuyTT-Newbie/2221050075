<?php
include 'ketnoi.php';
yeu_cau_quyen(['Nguoi choi']);

$taiKhoanId = (int)$_SESSION['nguoi_dung']['ma'];

// 1. Lấy các yêu cầu nạp tiền (từ naptien_khach.php)
$stmtYc = mysqli_prepare($conn, "SELECT * FROM yeu_cau_nap_tien 
                                 WHERE tai_khoan_id = ? 
                                 ORDER BY ma_yeu_cau DESC");
mysqli_stmt_bind_param($stmtYc, 'i', $taiKhoanId);
mysqli_stmt_execute($stmtYc);
$yeuCauRows = mysqli_stmt_get_result($stmtYc);

// 2. Lấy lịch sử nạp đã hoàn tất (bảng lich_su_nap)
$stmtLs = mysqli_prepare($conn, "SELECT l.*, n.ho_ten AS nhan_vien
                                 FROM lich_su_nap l
                                 LEFT JOIN tai_khoan n ON n.ma_tai_khoan = l.nhan_vien_id
                                 WHERE l.tai_khoan_id = ?
                                 ORDER BY l.ma_nap DESC");
mysqli_stmt_bind_param($stmtLs, 'i', $taiKhoanId);
mysqli_stmt_execute($stmtLs);
$lichSuRows = mysqli_stmt_get_result($stmtLs);

dau_trang('Lịch sử nạp');
menu('lichsunap');
?>
<main class="main">
<header class="topbar">
    <b>Lịch sử nạp tiền</b>
    <div class="admin">● <?php echo e($_SESSION['nguoi_dung']['ho_ten']); ?></div>
</header>
<section class="content">
    <div class="table-panel" style="margin-bottom:20px;">
        <h2 style="margin-top:0;">Yêu cầu nạp tiền (Chờ duyệt / QR)</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Số tiền</th>
                        <th>Phương thức</th>
                        <th>Nội dung CK</th>
                        <th>Thời gian tạo</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($yeuCauRows) === 0): ?>
                    <tr><td colspan="6" style="text-align:center;color:#65676b;padding:20px;">Chưa có yêu cầu nạp tiền nào.</td></tr>
                <?php else: ?>
                    <?php while ($r = mysqli_fetch_assoc($yeuCauRows)): ?>
                        <tr>
                            <td>#<?php echo $r['ma_yeu_cau']; ?></td>
                            <td><b><?php echo number_format($r['so_tien'], 0, ',', '.'); ?> đ</b></td>
                            <td><?php echo e($r['phuong_thuc']); ?></td>
                            <td><?php echo e($r['noi_dung_chuyen_khoan'] ?? '-'); ?></td>
                            <td><?php echo e($r['thoi_gian_tao']); ?></td>
                            <td>
                                <?php
                                if ($r['trang_thai'] === 'Cho xac nhan') {
                                    echo '<span style="color:#b76e00;font-weight:600;">Chờ xác nhận</span>';
                                } elseif ($r['trang_thai'] === 'Thanh cong') {
                                    echo '<span style="color:#137333;font-weight:600;">Thành công</span>';
                                } else {
                                    echo '<span style="color:#c5221f;font-weight:600;">Thất bại</span>';
                                }
                                ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="table-panel">
        <h2 style="margin-top:0;">Lịch sử đã nạp thành công</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Mã nạp</th>
                        <th>Số tiền</th>
                        <th>Nhân viên duyệt</th>
                        <th>Thời gian nạp</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($lichSuRows) === 0): ?>
                    <tr><td colspan="4" style="text-align:center;color:#65676b;padding:20px;">Chưa có lịch sử nạp nào.</td></tr>
                <?php else: ?>
                    <?php while ($r = mysqli_fetch_assoc($lichSuRows)): ?>
                        <tr>
                            <td>#<?php echo $r['ma_nap']; ?></td>
                            <td style="color:#137333;"><b>+<?php echo number_format($r['so_tien'], 0, ',', '.'); ?> đ</b></td>
                            <td><?php echo e($r['nhan_vien'] ?? 'Hệ thống'); ?></td>
                            <td><?php echo e($r['ngay_nap']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
</main></div></body></html>
<?php
include 'ketnoi.php';
yeu_cau_quyen(['Nguoi choi']);

$taiKhoanId = (int)$_SESSION['nguoi_dung']['ma'];
$status = '';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $soTien = (float)($_POST['so_tien'] ?? 0);
    $phuongThuc = $_POST['phuong_thuc'] ?? 'Chuyen khoan';
    $noiDungCk = trim($_POST['noi_dung_chuyen_khoan'] ?? '');

    if ($soTien < 10000) {
        $status = 'error';
        $msg = 'Số tiền nạp tối thiểu là 10.000đ.';
    } elseif (!in_array($phuongThuc, ['Tien mat', 'Chuyen khoan'], true)) {
        $status = 'error';
        $msg = 'Phương thức thanh toán không hợp lệ.';
    } else {
        $noiDungDb = ($phuongThuc === 'Chuyen khoan')
            ? ($noiDungCk !== '' ? $noiDungCk : "NAP{$taiKhoanId}_" . time())
            : null;

        $stmt = mysqli_prepare($conn, "INSERT INTO yeu_cau_nap_tien (tai_khoan_id, so_tien, phuong_thuc, noi_dung_chuyen_khoan, trang_thai) VALUES (?, ?, ?, ?, 'Cho xac nhan')");
        mysqli_stmt_bind_param($stmt, 'idss', $taiKhoanId, $soTien, $phuongThuc, $noiDungDb);

        if (mysqli_stmt_execute($stmt)) {
            $status = 'success';
            $msg = ($phuongThuc === 'Chuyen khoan')
                ? "Đang xác thực, vui lòng đợi... Yêu cầu chuyển khoản nội dung <strong>" . e($noiDungDb) . "</strong> đã được ghi nhận."
                : "Đang xác thực, vui lòng đợi... Vui lòng thanh toán tiền mặt tại quầy để nhân viên duyệt.";
        } else {
            $status = 'error';
            $msg = 'Lỗi hệ thống: ' . mysqli_error($conn);
        }
    }
}

$noiDungMacDinh = "NAP{$taiKhoanId}_" . time();
dau_trang('Nạp tiền (QR)');
menu('naptien');
?>
<main class="main">
<header class="topbar"><b>Nạp tiền vào tài khoản</b><div class="admin">● <?php echo e($_SESSION['nguoi_dung']['ho_ten']); ?></div></header>
<section class="content">
    <?php if ($msg): ?>
        <div class="<?php echo $status === 'success' ? 'table-panel' : 'alert-error'; ?>" style="margin-bottom:16px;padding:12px 16px;">
            <?php echo $status === 'success' ? $msg : e($msg); ?>
            <?php if ($status === 'success'): ?>
                <br><a href="giaodich.php">Xem lịch sử giao dịch &rarr;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="table-panel form-panel">
        <h1>Tạo yêu cầu nạp tiền</h1>
        <form method="post" onsubmit="showLoading()">
            <input type="hidden" name="noi_dung_chuyen_khoan" id="noi_dung_ck" value="<?php echo e($noiDungMacDinh); ?>">

            <label>Số tiền muốn nạp (VNĐ)</label>
            <input type="number" id="so_tien" name="so_tien" min="10000" step="1000" value="50000" required oninput="updateQR()">

            <div style="display:flex;gap:8px;margin:8px 0 14px;flex-wrap:wrap;">
                <button type="button" class="btn" onclick="setAmount(20000)">20.000đ</button>
                <button type="button" class="btn" onclick="setAmount(50000)">50.000đ</button>
                <button type="button" class="btn" onclick="setAmount(100000)">100.000đ</button>
                <button type="button" class="btn" onclick="setAmount(200000)">200.000đ</button>
            </div>

            <label>Phương thức thanh toán</label>
            <select id="phuong_thuc" name="phuong_thuc" onchange="toggleQR()">
                <option value="Chuyen khoan">Chuyển khoản ngân hàng (VietQR)</option>
                <option value="Tien mat">Tiền mặt tại quầy</option>
            </select>

            <div id="vietqr_section" style="display:flex;gap:20px;align-items:center;background:#f8f9fa;border:1px dashed #1877f2;border-radius:10px;padding:16px;margin:16px 0;flex-wrap:wrap;">
                <img id="qr_image" src="" alt="VietQR" style="width:180px;height:180px;border-radius:8px;background:#fff;padding:4px;border:1px solid #ddd;">
                <div style="line-height:1.8;font-size:14px;">
                    <div><strong>Quét mã để chuyển khoản nhanh</strong></div>
                    <div>Ngân hàng: <strong id="bank_name_text">MB</strong></div>
                    <div>Số TK: <strong id="account_no_text">0123456789</strong></div>
                    <div>Chủ TK: <strong id="account_name_text">QUAN NET K6768</strong></div>
                    <div>Số tiền: <strong id="qr_amount_text">50.000 đ</strong></div>
                    <div>Nội dung CK: <code><?php echo e($noiDungMacDinh); ?></code></div>
                </div>
            </div>

            <button type="submit" class="btn btn-blue" id="btn_submit">Tôi đã chuyển khoản / Gửi yêu cầu</button>
        </form>
    </div>
</section>
</main>
</div>

<div id="loading_overlay" style="position:fixed;inset:0;background:rgba(0,0,0,0.45);display:none;justify-content:center;align-items:center;z-index:9999;">
    <div style="background:#fff;padding:24px 32px;border-radius:12px;text-align:center;">
        <div style="font-size:16px;font-weight:600;color:#1c1e21;">Đang xác thực, vui lòng đợi...</div>
        <div style="font-size:13px;color:#65676b;margin-top:4px;">Hệ thống đang gửi yêu cầu nạp tiền của bạn</div>
    </div>
</div>

<script>
const BANK_ID = 'MB', ACCOUNT_NO = '0123456789', ACCOUNT_NAME = 'QUAN NET K6768';
function setAmount(a) { document.getElementById('so_tien').value = a; updateQR(); }
function updateQR() {
    const amount = parseInt(document.getElementById('so_tien').value) || 0;
    const content = document.getElementById('noi_dung_ck').value;
    document.getElementById('qr_image').src = `https://img.vietqr.io/image/${BANK_ID}-${ACCOUNT_NO}-compact2.png?amount=${amount}&addInfo=${encodeURIComponent(content)}&accountName=${encodeURIComponent(ACCOUNT_NAME)}`;
    document.getElementById('qr_amount_text').textContent = amount.toLocaleString('vi-VN') + ' đ';
}
function toggleQR() {
    const m = document.getElementById('phuong_thuc').value;
    document.getElementById('vietqr_section').style.display = (m === 'Chuyen khoan') ? 'flex' : 'none';
    document.getElementById('btn_submit').textContent = (m === 'Chuyen khoan') ? 'Tôi đã chuyển khoản / Gửi yêu cầu' : 'Gửi yêu cầu nạp tiền mặt';
    if (m === 'Chuyen khoan') updateQR();
}
function showLoading() {
    const btn = document.getElementById('btn_submit');
    btn.disabled = true;
    btn.textContent = 'Đang xác thực, vui lòng đợi...';
    document.getElementById('loading_overlay').style.display = 'flex';
}
toggleQR();
</script>
</body></html>
<?php
include 'ketnoi.php';
yeu_cau_quyen(['Admin', 'Nhan vien']);

$id = 0;
if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
}

if ($id <= 0) {
    header('Location: maytinh.php');
    exit;
}

// Kiểm tra máy đã có lịch sử sử dụng chưa.
$sql_kiem_tra = "SELECT * FROM phien_su_dung_may WHERE ma_may = $id";
$lich_su = mysqli_query($conn, $sql_kiem_tra);

if (mysqli_num_rows($lich_su) > 0) {
    dau_trang('Không thể xóa máy');
    menu('maytinh');
    ?>
    <main class="main">
        <header class="topbar"><b>Quản lý máy tính</b></header>
        <section class="content">
            <div style="background-color:white; border:1px solid #dddddd; padding:20px; margin:20px;">
                <h2 style="color:red;">Không thể xóa máy tính</h2>
                <p style="margin-top:10px;">
                    Máy tính này đã có lịch sử sử dụng nên không thể xóa.
                </p>
                <p style="margin-top:10px;">
                    Bạn hãy giữ lại máy để không làm mất dữ liệu lịch sử.
                </p>
                <a class="btn btn-blue" href="maytinh.php" style="margin-top:15px;">Quay lại danh sách</a>
            </div>
        </section>
    </main>
    </div>
    </body>
    </html>
    <?php
} else {
    $sql_xoa = "DELETE FROM may_tinh WHERE ma_may = $id";
    mysqli_query($conn, $sql_xoa);

    header('Location: maytinh.php');
    exit;
}

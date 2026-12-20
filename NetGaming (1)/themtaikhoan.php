<?php
include 'ketnoi.php'; yeu_cau_quyen(['Admin','Nhan vien']);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $ten=trim($_POST['ten_dang_nhap']);
    $matKhau=$_POST['mat_khau'];
    $hoTen=trim($_POST['ho_ten']);
    $dienThoai=trim($_POST['so_dien_thoai']);
    $soDu=(float)$_POST['so_du'];
    $trangThai=$_POST['trang_thai'];
    $stmt=mysqli_prepare($conn,"INSERT INTO tai_khoan(ten_dang_nhap,mat_khau,mat_khau_hien_thi,ho_ten,so_dien_thoai,so_du,trang_thai,vai_tro) VALUES(?,?,?,?,?,?,?, 'Nguoi choi')");
    mysqli_stmt_bind_param($stmt,'sssssds',$ten,$matKhau,$matKhau,$hoTen,$dienThoai,$soDu,$trangThai);
    mysqli_stmt_execute($stmt);
    header('Location: taikhoan.php'); exit;
}
dau_trang('Thêm tài khoản'); menu('taikhoan');
?>
<main class="main"><header class="topbar"></header><section class="content"><div class="table-panel form-panel">
<h1>Thêm tài khoản</h1><form method="post">
<label>Tên đăng nhập</label><input name="ten_dang_nhap" required>
<label>Mật khẩu</label><input name="mat_khau" required>
<label>Họ tên</label><input name="ho_ten" required>
<label>Số điện thoại</label><input name="so_dien_thoai">
<label>Số dư</label><input type="number" name="so_du" value="0">
<label>Trạng thái</label><select name="trang_thai"><option value="Hoat dong">Hoạt động</option><option value="Bi khoa">Bị khóa</option></select>
<div class="form-actions"><button class="btn btn-blue">Lưu</button> <a class="btn btn-light" href="taikhoan.php">Hủy</a></div>
</form></div></section></main></div></body></html>

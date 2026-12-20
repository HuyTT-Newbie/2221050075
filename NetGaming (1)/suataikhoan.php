<?php
include 'ketnoi.php'; yeu_cau_quyen(['Admin','Nhan vien']);
$id=(int)($_GET['id'] ?? 0);
$row=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM tai_khoan WHERE ma_tai_khoan=$id"));
if (!$row) die('Không tìm thấy tài khoản.');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $ten=trim($_POST['ten_dang_nhap']);$matKhau=$_POST['mat_khau'];$hoTen=trim($_POST['ho_ten']);$dienThoai=trim($_POST['so_dien_thoai']);$soDu=(float)$_POST['so_du'];$trangThai=$_POST['trang_thai'];
    if ($matKhau==='') $matKhau=$row['mat_khau_hien_thi'];
    $stmt=mysqli_prepare($conn,"UPDATE tai_khoan SET ten_dang_nhap=?,mat_khau=?,mat_khau_hien_thi=?,ho_ten=?,so_dien_thoai=?,so_du=?,trang_thai=? WHERE ma_tai_khoan=?");
    mysqli_stmt_bind_param($stmt,'sssssdsi',$ten,$matKhau,$matKhau,$hoTen,$dienThoai,$soDu,$trangThai,$id);
    mysqli_stmt_execute($stmt); header('Location: taikhoan.php'); exit;
}
dau_trang('Sửa tài khoản'); menu('taikhoan');
?>
<main class="main"><header class="topbar"></header><section class="content"><div class="table-panel form-panel">
<h1>Sửa tài khoản</h1><form method="post">
<label>Tên đăng nhập</label><input name="ten_dang_nhap" value="<?php echo e($row['ten_dang_nhap']); ?>" required>
<label>Mật khẩu</label><input name="mat_khau" value="<?php echo e($row['mat_khau_hien_thi']); ?>">
<label>Họ tên</label><input name="ho_ten" value="<?php echo e($row['ho_ten']); ?>" required>
<label>Số điện thoại</label><input name="so_dien_thoai" value="<?php echo e($row['so_dien_thoai']); ?>">
<label>Số dư</label><input type="number" name="so_du" value="<?php echo e($row['so_du']); ?>">
<label>Trạng thái</label><select name="trang_thai"><option value="Hoat dong">Hoạt động</option><option value="Bi khoa" <?php echo $row['trang_thai']==='Bi khoa'?'selected':''; ?>>Bị khóa</option></select>
<div class="form-actions"><button class="btn btn-blue">Lưu</button> <a class="btn btn-light" href="taikhoan.php">Hủy</a></div>
</form></div></section></main></div></body></html>

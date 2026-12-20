<?php
include 'ketnoi.php';yeu_cau_dang_nhap();
$id=(int)($_GET['id']??0);$row=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM san_pham WHERE ma_san_pham=$id"));
if(!$row) die('Không tìm thấy món.');
if($_SERVER['REQUEST_METHOD']==='POST'){
 $ten=trim($_POST['ten_san_pham']);$gia=(float)$_POST['gia_ban'];$sl=(int)$_POST['so_luong'];$hinh=trim($_POST['hinh_anh']);$tt=$_POST['trang_thai'];
 $s=mysqli_prepare($conn,"UPDATE san_pham SET ten_san_pham=?,gia_ban=?,so_luong=?,hinh_anh=?,trang_thai=? WHERE ma_san_pham=?");
 mysqli_stmt_bind_param($s,'sdissi',$ten,$gia,$sl,$hinh,$tt,$id);mysqli_stmt_execute($s);header('Location: menu.php');exit;
}
dau_trang('Sửa món');menu('menu');
?>
<main class="main"><header class="topbar"></header><section class="content"><div class="table-panel form-panel"><h1>Sửa món</h1><form method="post">
<input name="ten_san_pham" value="<?php echo e($row['ten_san_pham']); ?>" required><input type="number" name="gia_ban" value="<?php echo e($row['gia_ban']); ?>" required><input type="number" name="so_luong" value="<?php echo e($row['so_luong']); ?>" required><input name="hinh_anh" value="<?php echo e($row['hinh_anh']); ?>">
<select name="trang_thai"><option value="Dang ban">Đang bán</option><option value="Ngung ban" <?php echo $row['trang_thai']==='Ngung ban'?'selected':''; ?>>Ngừng bán</option></select>
<div class="form-actions"><button class="btn btn-blue">Lưu</button> <a class="btn btn-light" href="menu.php">Hủy</a></div></form></div></section></main></div></body></html>

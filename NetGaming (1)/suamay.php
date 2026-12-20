<?php
include 'ketnoi.php'; yeu_cau_quyen(['Admin','Nhan vien']);
$id=(int)($_GET['id']??0);
$row=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM may_tinh WHERE ma_may=$id"));
if(!$row) die('Không tìm thấy máy.');
if($_SERVER['REQUEST_METHOD']==='POST'){
 $ten=trim($_POST['ten_may']);$loai=$_POST['loai_may'];$tt=$_POST['trang_thai'];$cpu=$_POST['cpu'];$ram=$_POST['ram'];$gpu=$_POST['gpu'];
 $s=mysqli_prepare($conn,"UPDATE may_tinh SET ten_may=?,loai_may=?,trang_thai=?,cpu=?,ram=?,gpu=? WHERE ma_may=?");
 mysqli_stmt_bind_param($s,'ssssssi',$ten,$loai,$tt,$cpu,$ram,$gpu,$id);mysqli_stmt_execute($s);header('Location: maytinh.php');exit;
}
dau_trang('Sửa máy');menu('maytinh');
?>
<main class="main"><header class="topbar"></header><section class="content"><div class="table-panel form-panel"><h1>Sửa máy</h1><form method="post">
<input name="ten_may" value="<?php echo e($row['ten_may']); ?>" required>
<select name="loai_may"><option>Vip</option><option <?php echo $row['loai_may']==='Thuong'?'selected':''; ?>>Thuong</option></select>
<select name="trang_thai"><option value="Trong">Trống</option><option value="Dang choi" <?php echo $row['trang_thai']==='Dang choi'?'selected':''; ?>>Đang chơi</option><option value="Bao tri" <?php echo $row['trang_thai']==='Bao tri'?'selected':''; ?>>Bảo trì</option></select>
<input name="cpu" value="<?php echo e($row['cpu']); ?>"><input name="ram" value="<?php echo e($row['ram']); ?>"><input name="gpu" value="<?php echo e($row['gpu']); ?>">
<div class="form-actions"><button class="btn btn-blue">Lưu</button> <a class="btn btn-light" href="maytinh.php">Hủy</a></div>
</form></div></section></main></div></body></html>

<?php
include 'ketnoi.php'; yeu_cau_dang_nhap();
$coQuyen=in_array($_SESSION['nguoi_dung']['vai_tro'],['Admin','Nhan vien','Thu ngan'],true);
if($_SERVER['REQUEST_METHOD']==='POST' && $coQuyen){
 $action=$_POST['action']??'';
 if($action==='them'){
  $ma=trim($_POST['ma_mon']);$ten=trim($_POST['ten_san_pham']);$gia=(float)$_POST['gia_ban'];$sl=(int)$_POST['so_luong'];$hinh=trim($_POST['hinh_anh']);
  $dm=(int)$_POST['ma_danh_muc'];
  $s=mysqli_prepare($conn,"INSERT INTO san_pham(ma_danh_muc,ma_mon,ten_san_pham,gia_ban,so_luong,hinh_anh,trang_thai) VALUES(?,?,?,?,?,?,'Dang ban')");
  mysqli_stmt_bind_param($s,'issdis',$dm,$ma,$ten,$gia,$sl,$hinh);mysqli_stmt_execute($s);
 }
 if($action==='xoa'){
  $id=(int)$_POST['id'];
  $dung=mysqli_query($conn,"SELECT 1 FROM chi_tiet_don WHERE san_pham_id=$id LIMIT 1");
  if(mysqli_num_rows($dung)>0){
   mysqli_query($conn,"UPDATE san_pham SET trang_thai='Ngung ban' WHERE ma_san_pham=$id");
  }else{
   mysqli_query($conn,"DELETE FROM san_pham WHERE ma_san_pham=$id");
  }
 }
 header('Location: menu.php');exit;
}
$rows=mysqli_query($conn,"SELECT * FROM san_pham ORDER BY ma_san_pham");
dau_trang('Menu');menu('menu');
?>
<main class="main"><header class="topbar"><b>Menu đồ ăn - đồ uống</b></header><section class="content">
<div class="page-heading"><h1>Menu</h1></div>
<?php if($coQuyen): ?><div class="table-panel form-panel"><form method="post"><input type="hidden" name="action" value="them">
<input name="ma_mon" placeholder="Mã món" required><input name="ten_san_pham" placeholder="Tên món" required>
<select name="ma_danh_muc"><option value="1">Đồ ăn</option><option value="2">Nước uống</option></select>
<input type="number" name="gia_ban" placeholder="Giá" required><input type="number" name="so_luong" value="0" required><input name="hinh_anh" placeholder="Ảnh (ví dụ: images/coca.svg)">
<div class="form-actions"><button class="btn btn-blue">Thêm món</button></div></form></div><?php endif; ?>
<div class="menu-grid">
<?php while($r=mysqli_fetch_assoc($rows)):
$hinh=anh_san_pham($r['ma_mon'],$r['hinh_anh']);
?><article class="menu-card"><img src="<?php echo e($hinh); ?>" onerror="this.src='images/gaming.svg'"><div><b><?php echo e($r['ten_san_pham']); ?></b><strong><?php echo number_format($r['gia_ban'],0,",","."); ?> đ</strong><small>Tồn: <?php echo $r['so_luong']; ?> · <?php echo e(hien_thi($r['trang_thai'])); ?></small>
<?php if($coQuyen): ?><div class="status-actions"><a class="action-edit" href="suamon.php?id=<?php echo $r['ma_san_pham']; ?>">Sửa</a>
<form method="post" onsubmit="return confirm('Xóa món này?')"><input type="hidden" name="action" value="xoa"><input type="hidden" name="id" value="<?php echo $r['ma_san_pham']; ?>"><button class="action-delete">Xóa</button></form></div><?php endif;?>
</div></article><?php endwhile;?>
</div></section></main></div></body></html>

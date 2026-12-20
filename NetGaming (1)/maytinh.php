<?php
include 'ketnoi.php'; yeu_cau_quyen(['Admin','Nhan vien']);
$tim=trim($_GET['tim'] ?? '');$trangThai=$_GET['trang_thai'] ?? '';
$where='1=1';
if($tim!==''){ $x=mysqli_real_escape_string($conn,$tim);$where.=" AND ten_may LIKE '%$x%'"; }
if($trangThai!==''){ $x=mysqli_real_escape_string($conn,$trangThai);$where.=" AND trang_thai='$x'"; }
$rows=mysqli_query($conn,"SELECT * FROM may_tinh WHERE $where ORDER BY ma_may");
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(($_POST['action']??'')==='xoa'){
  $id=(int)$_POST['id'];mysqli_query($conn,"DELETE FROM may_tinh WHERE ma_may=$id");header('Location: maytinh.php');exit;
 }
 $id=(int)($_POST['id']??0);$ten=trim($_POST['ten_may']);$loai=$_POST['loai_may'];$tt=$_POST['trang_thai'];$cpu=$_POST['cpu'];$ram=$_POST['ram'];$gpu=$_POST['gpu'];
 if($id){$s=mysqli_prepare($conn,"UPDATE may_tinh SET ten_may=?,loai_may=?,trang_thai=?,cpu=?,ram=?,gpu=? WHERE ma_may=?");mysqli_stmt_bind_param($s,'ssssssi',$ten,$loai,$tt,$cpu,$ram,$gpu,$id);}
 else{$s=mysqli_prepare($conn,"INSERT INTO may_tinh(ten_may,loai_may,trang_thai,cpu,ram,gpu) VALUES(?,?,?,?,?,?)");mysqli_stmt_bind_param($s,'ssssss',$ten,$loai,$tt,$cpu,$ram,$gpu);}
 mysqli_stmt_execute($s);header('Location: maytinh.php');exit;
}
dau_trang('Máy tính');menu('maytinh');
?>
<main class="main"><header class="topbar"><b>Quản lý máy tính</b></header><section class="content">
<div class="page-heading"><h1>Máy tính</h1></div>
<form class="search-row"><input name="tim" value="<?php echo e($tim); ?>" placeholder="Tìm số máy"><select name="trang_thai"><option value="">Tất cả trạng thái</option><option value="Trong">Trống</option><option value="Dang choi">Đang chơi</option><option value="Bao tri">Bảo trì</option></select><button class="btn btn-blue">Tìm</button></form>
<div class="add-row"><button class="action-add" type="button" onclick="document.getElementById('may-form').style.display='block'">＋ Thêm máy</button></div>
<form id="may-form" class="form-panel" method="post" style="display:none"><input type="hidden" name="id" value="0">
<input name="ten_may" placeholder="Tên máy: Máy 01" required><select name="loai_may"><option>Vip</option><option>Thuong</option></select>
<select name="trang_thai"><option value="Trong">Trống</option><option value="Dang choi">Đang chơi</option><option value="Bao tri">Bảo trì</option></select>
<input name="cpu" placeholder="CPU"><input name="ram" placeholder="RAM"><input name="gpu" placeholder="GPU"><button class="btn btn-blue">Lưu</button></form>
<div class="computer-legend" aria-label="Chú thích trạng thái máy">
  <span><i class="legend-dot trong"></i>Trống - máy có thể sử dụng</span>
  <span><i class="legend-dot dang-choi"></i>Đang chơi - máy đang có người sử dụng</span>
  <span><i class="legend-dot bao-tri"></i>Bảo trì - máy tạm dừng sử dụng</span>
</div>
<?php mysqli_data_seek($rows,0); $zones=['Vip'=>[],'Thuong'=>[]]; while($r=mysqli_fetch_assoc($rows)){$zone=$r['loai_may']==='Vip'?'Vip':'Thuong';$zones[$zone][]=$r;} ?>
<?php foreach($zones as $zone=>$machines): if(!$machines) continue; ?>
<section class="computer-zone">
  <div class="zone-heading"><h2><?php echo $zone==='Vip'?'Khu VIP':'Khu thường'; ?></h2><span><?php echo count($machines); ?> máy</span></div>
  <div class="computer-grid">
  <?php foreach($machines as $r):
    $statusClass=str_replace(' ','-',strtolower($r['trang_thai']));
  ?>
    <article class="computer-card <?php echo e($statusClass); ?>">
      <div class="computer-icon">▰</div>
      <h3><?php echo e($r['ten_may']); ?></h3>
      <span class="computer-status"><?php echo e(hien_thi($r['trang_thai'])); ?></span>
      <p><?php echo e($r['cpu']); ?></p>
      <p><?php echo e($r['ram'].' · '.$r['gpu']); ?></p>
      <div class="status-actions">
        <a class="action-edit" href="suamay.php?id=<?php echo $r['ma_may']; ?>">Sửa</a>
        <form method="post" onsubmit="return confirm('Xóa máy này?')"><input type="hidden" name="action" value="xoa"><input type="hidden" name="id" value="<?php echo $r['ma_may']; ?>"><button class="action-delete">Xóa</button></form>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php endforeach; ?>
</section></main></div></body></html>

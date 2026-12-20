<?php
include 'ketnoi.php'; yeu_cau_quyen(['Admin','Thu ngan']);
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)$_POST['ma_tai_khoan'];$tien=(float)$_POST['so_tien'];$nv=$_SESSION['nguoi_dung']['ma'];
 if($id>0&&$tien>0){mysqli_begin_transaction($conn);
 $u=mysqli_prepare($conn,"UPDATE tai_khoan SET so_du=so_du+? WHERE ma_tai_khoan=?");mysqli_stmt_bind_param($u,'di',$tien,$id);mysqli_stmt_execute($u);
 $l=mysqli_prepare($conn,"INSERT INTO lich_su_nap(tai_khoan_id,so_tien,nhan_vien_id) VALUES(?,?,?)");mysqli_stmt_bind_param($l,'idi',$id,$tien,$nv);mysqli_stmt_execute($l);
 $g=mysqli_prepare($conn,"INSERT INTO giao_dich(tai_khoan_id,loai,so_tien,mo_ta,nhan_vien_id) VALUES(?,'Nap tien',?, 'Nap tien',?)");mysqli_stmt_bind_param($g,'idi',$id,$tien,$nv);mysqli_stmt_execute($g);
 mysqli_commit($conn);
 }
}
$khach=mysqli_query($conn,"SELECT ma_tai_khoan,ho_ten,ten_dang_nhap,so_du FROM tai_khoan WHERE vai_tro='Nguoi choi'");
$lich=mysqli_query($conn,"SELECT l.*,t.ho_ten,n.ho_ten nhan_vien FROM lich_su_nap l JOIN tai_khoan t ON t.ma_tai_khoan=l.tai_khoan_id LEFT JOIN tai_khoan n ON n.ma_tai_khoan=l.nhan_vien_id ORDER BY l.ma_nap DESC");
dau_trang('Nạp tiền');menu('naptien');
?>
<main class="main"><header class="topbar"><b>Nạp tiền</b></header><section class="content"><div class="table-panel form-panel">
<h1>Nạp tiền</h1><form method="post"><select name="ma_tai_khoan"><?php while($k=mysqli_fetch_assoc($khach)):?><option value="<?php echo $k['ma_tai_khoan']; ?>"><?php echo e($k['ho_ten'].' - '.number_format($k['so_du'],0,",",".").' đ'); ?></option><?php endwhile;?></select><input type="number" name="so_tien" min="1000" required><button class="btn btn-blue">Nạp tiền</button></form></div>
<div class="table-wrap"><table><thead><tr><th>Tài khoản</th><th>Số tiền</th><th>Nhân viên</th><th>Thời gian</th></tr></thead><tbody><?php while($r=mysqli_fetch_assoc($lich)):?><tr><td><?php echo e($r['ho_ten']); ?></td><td><?php echo number_format($r['so_tien'],0,",","."); ?> đ</td><td><?php echo e($r['nhan_vien']); ?></td><td><?php echo e($r['ngay_nap']); ?></td></tr><?php endwhile;?></tbody></table></div>
</section></main></div></body></html>

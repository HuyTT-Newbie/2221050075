<?php
include 'ketnoi.php'; yeu_cau_quyen(['Admin','Nhan vien']);
if($_SERVER['REQUEST_METHOD']==='POST'){
 $action=$_POST['action']??'';
 if($action==='tao'){
  $taiKhoan=(int)$_POST['ma_tai_khoan'];$sanPham=(int)$_POST['ma_san_pham'];$soLuong=(int)$_POST['so_luong'];
  $p=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM san_pham WHERE ma_san_pham=$sanPham"));
  if($p && $soLuong>0){
   $tong=(float)$p['gia_ban']*$soLuong;$nv=$_SESSION['nguoi_dung']['ma'];
   if($taiKhoan>0){
    $s=mysqli_prepare($conn,"INSERT INTO don_dat(tai_khoan_id,nhan_vien_id,tong_tien,trang_thai) VALUES(?,?,?, 'Cho xu ly')");
    mysqli_stmt_bind_param($s,'iid',$taiKhoan,$nv,$tong);
   }else{
    $s=mysqli_prepare($conn,"INSERT INTO don_dat(tai_khoan_id,nhan_vien_id,tong_tien,trang_thai) VALUES(NULL,?,?, 'Cho xu ly')");
    mysqli_stmt_bind_param($s,'id',$nv,$tong);
   }
   mysqli_stmt_execute($s);
   $don=mysqli_insert_id($conn);$gia=(float)$p['gia_ban'];
   $d=mysqli_prepare($conn,"INSERT INTO chi_tiet_don(don_id,san_pham_id,so_luong,don_gia) VALUES(?,?,?,?)");
   mysqli_stmt_bind_param($d,'iiid',$don,$sanPham,$soLuong,$gia);mysqli_stmt_execute($d);
  }
 }
 if($action==='trangthai'){
  $id=(int)$_POST['id'];$tt=$_POST['trang_thai'];
  $u=mysqli_prepare($conn,"UPDATE don_dat SET trang_thai=? WHERE ma_don=?");mysqli_stmt_bind_param($u,'si',$tt,$id);mysqli_stmt_execute($u);
  if($tt==='Hoan thanh'){
   $don=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM don_dat WHERE ma_don=$id"));
   $moTa='Thanh toan don #'.$id;$nv=$_SESSION['nguoi_dung']['ma'];$tk=(int)$don['tai_khoan_id'];$tien=(float)$don['tong_tien'];
   $check=mysqli_query($conn,"SELECT ma_giao_dich FROM giao_dich WHERE mo_ta='".mysqli_real_escape_string($conn,$moTa)."'");
   if(mysqli_num_rows($check)==0){
    if(!empty($don['tai_khoan_id'])){
     $q=mysqli_prepare($conn,"INSERT INTO giao_dich(tai_khoan_id,loai,so_tien,mo_ta,nhan_vien_id) VALUES(?,'Thanh toan',?,?,?)");
     mysqli_stmt_bind_param($q,'idsi',$tk,$tien,$moTa,$nv);
    }else{
     $q=mysqli_prepare($conn,"INSERT INTO giao_dich(tai_khoan_id,loai,so_tien,mo_ta,nhan_vien_id) VALUES(NULL,'Thanh toan',?,?,?)");
     mysqli_stmt_bind_param($q,'dsi',$tien,$moTa,$nv);
    }
    mysqli_stmt_execute($q);
   }
  }
 }
 header('Location: datdo.php');exit;
}
$khach=mysqli_query($conn,"SELECT ma_tai_khoan,ho_ten FROM tai_khoan WHERE vai_tro='Nguoi choi' AND trang_thai='Hoat dong'");
$mon=mysqli_query($conn,"SELECT ma_san_pham,ten_san_pham,gia_ban,hinh_anh FROM san_pham WHERE trang_thai='Dang ban'");
$don=mysqli_query($conn,"SELECT d.*,t.ho_ten FROM don_dat d LEFT JOIN tai_khoan t ON t.ma_tai_khoan=d.tai_khoan_id ORDER BY d.ma_don DESC");
dau_trang('Đặt đồ');menu('datdo');
?>
<main class="main"><header class="topbar"><b>Đặt đồ</b></header><section class="content"><div class="table-panel form-panel">
<h1>Tạo đơn</h1><form method="post"><input type="hidden" name="action" value="tao">
<select name="ma_tai_khoan" required><option value="0">Khách lẻ</option><?php while($k=mysqli_fetch_assoc($khach)):?><option value="<?php echo $k['ma_tai_khoan']; ?>"><?php echo e($k['ho_ten']); ?></option><?php endwhile;?></select>
<select name="ma_san_pham" required><?php while($m=mysqli_fetch_assoc($mon)):?><option value="<?php echo $m['ma_san_pham']; ?>"><?php echo e($m['ten_san_pham'].' - '.number_format($m['gia_ban'],0,",",".").' đ'); ?></option><?php endwhile;?></select>
<input type="number" name="so_luong" value="1" min="1"><button class="btn btn-blue">Tạo đơn</button></form></div>
<div class="table-wrap"><table><thead><tr><th>Mã</th><th>Khách</th><th>Tổng tiền</th><th>Trạng thái</th><th>Cập nhật</th></tr></thead><tbody>
<?php while($r=mysqli_fetch_assoc($don)):?><tr><td>#<?php echo $r['ma_don']; ?></td><td><?php echo e($r['ho_ten'] ?: 'Khách lẻ'); ?></td><td><?php echo number_format($r['tong_tien'],0,",","."); ?> đ</td><td><?php echo e(hien_thi($r['trang_thai'])); ?></td>
<td><form method="post"><input type="hidden" name="action" value="trangthai"><input type="hidden" name="id" value="<?php echo $r['ma_don']; ?>"><select name="trang_thai"><option value="Cho xu ly">Chờ xử lý</option><option value="Da tiep nhan">Đã tiếp nhận</option><option value="Hoan thanh">Hoàn thành</option><option value="Da huy">Đã hủy</option></select><button class="btn btn-blue">Lưu</button></form></td></tr><?php endwhile;?></tbody></table></div>
</section></main></div></body></html>

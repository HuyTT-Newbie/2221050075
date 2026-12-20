<?php
include 'ketnoi.php';yeu_cau_dang_nhap();
$tim=trim($_GET['tim'] ?? '');$loai=$_GET['loai'] ?? '';$from=$_GET['tu_ngay'] ?? '';$to=$_GET['den_ngay'] ?? '';
$where='1=1';
if($tim!==''){ $x=mysqli_real_escape_string($conn,$tim);$where.=" AND (t.ten_dang_nhap LIKE '%$x%' OR t.ho_ten LIKE '%$x%')"; }
if($loai!==''){ $x=mysqli_real_escape_string($conn,$loai);$where.=" AND g.loai='$x'"; }
if($from!==''){ $x=mysqli_real_escape_string($conn,$from);$where.=" AND DATE(g.ngay_giao_dich)>='$x'"; }
if($to!==''){ $x=mysqli_real_escape_string($conn,$to);$where.=" AND DATE(g.ngay_giao_dich)<='$x'"; }
$rows=mysqli_query($conn,"SELECT g.*,t.ho_ten,t.ten_dang_nhap,n.ho_ten nhan_vien FROM giao_dich g LEFT JOIN tai_khoan t ON t.ma_tai_khoan=g.tai_khoan_id LEFT JOIN tai_khoan n ON n.ma_tai_khoan=g.nhan_vien_id WHERE $where ORDER BY g.ma_giao_dich DESC");
dau_trang('Giao dịch');menu('giaodich');
?>
<main class="main"><header class="topbar"><b>Lịch sử giao dịch</b></header><section class="content"><div class="table-panel">
<form class="search-row"><input name="tim" value="<?php echo e($tim); ?>" placeholder="Tài khoản"><select name="loai"><option value="">Tất cả</option><option value="Nap tien">Nạp tiền</option><option value="Thanh toan">Thanh toán</option><option value="Su dung may">Sử dụng máy</option></select><input type="date" name="tu_ngay" value="<?php echo e($from); ?>"><input type="date" name="den_ngay" value="<?php echo e($to); ?>"><button class="btn btn-blue">Lọc</button></form>
<div class="table-wrap"><table><thead><tr><th>Mã</th><th>Tài khoản</th><th>Loại</th><th>Số tiền</th><th>Mô tả</th><th>Nhân viên</th><th>Thời gian</th></tr></thead><tbody>
<?php while($r=mysqli_fetch_assoc($rows)):?><tr><td><?php echo $r['ma_giao_dich']; ?></td><td><?php echo e($r['ho_ten'] ?: 'Khách lẻ'); ?></td><td><?php echo e(hien_thi($r['loai'])); ?></td><td><?php echo number_format($r['so_tien'],0,",","."); ?> đ</td><td><?php echo e($r['mo_ta']); ?></td><td><?php echo e($r['nhan_vien']); ?></td><td><?php echo e($r['ngay_giao_dich']); ?></td></tr><?php endwhile;?>
</tbody></table></div></div></section></main></div></body></html>

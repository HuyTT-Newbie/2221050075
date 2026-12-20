<?php
include 'ketnoi.php';
yeu_cau_quyen(['Admin','Nhan vien']);
if($_SERVER['REQUEST_METHOD']==='POST'){
 $action=$_POST['action']??'';$id=(int)($_POST['id']??0);
 if($action==='xoa') mysqli_query($conn,"DELETE FROM tai_khoan WHERE ma_tai_khoan=$id AND vai_tro='Nguoi choi'");
 if($action==='trangthai') mysqli_query($conn,"UPDATE tai_khoan SET trang_thai=IF(trang_thai='Hoat dong','Bi khoa','Hoat dong') WHERE ma_tai_khoan=$id");
 header('Location: taikhoan.php');exit;
}
$tim = trim($_GET['tim'] ?? '');
$trangThai = $_GET['trang_thai'] ?? '';
$where = "vai_tro='Nguoi choi'";
if ($tim !== '') {
    $timDb = mysqli_real_escape_string($conn, $tim);
    $where .= " AND (ten_dang_nhap LIKE '%$timDb%' OR ho_ten LIKE '%$timDb%')";
}
if ($trangThai !== '') {
    $trangThaiDb = mysqli_real_escape_string($conn, $trangThai);
    $where .= " AND trang_thai='$trangThaiDb'";
}
$rows = mysqli_query($conn, "SELECT * FROM tai_khoan WHERE $where ORDER BY ma_tai_khoan ASC");
dau_trang('Tài khoản');
menu('taikhoan');
?>
<main class="main">
<header class="topbar"><div></div><div class="admin">● <?php echo e($_SESSION['nguoi_dung']['ho_ten']); ?> <span>⌄</span></div></header>
<section class="content">
<div class="page-heading"><div><h1>Quản lý tài khoản</h1><p>Thông tin người chơi</p></div></div>
<div class="table-panel">
<form class="search-row">
<input name="tim" value="<?php echo e($tim); ?>" placeholder="Tên đăng nhập hoặc họ tên">
<select name="trang_thai"><option value="">Tất cả trạng thái</option><option value="Hoat dong">Hoạt động</option><option value="Bi khoa">Bị khóa</option></select>
<button class="btn btn-blue">Tìm kiếm</button><a class="btn" href="taikhoan.php">Làm mới</a>
</form>
<div class="add-row"><a class="action-add" href="themtaikhoan.php">＋ Thêm tài khoản</a></div>
<div class="table-wrap"><table><thead><tr><th>STT</th><th>Tên đăng nhập</th><th>Mật khẩu</th><th>Họ tên</th><th>Điện thoại</th><th>Số dư</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
<tbody><?php $i=1; while($r=mysqli_fetch_assoc($rows)): ?>
<tr><td><?php echo $i++; ?></td><td><?php echo e($r['ten_dang_nhap']); ?></td><td><?php echo e($r['mat_khau_hien_thi']); ?></td><td><?php echo e($r['ho_ten']); ?></td><td><?php echo e($r['so_dien_thoai']); ?></td><td><?php echo number_format($r['so_du'],0,",","."); ?> đ</td><td><?php echo e(hien_thi($r['trang_thai'])); ?></td>
<td><div class="status-actions"><a class="action-edit" href="suataikhoan.php?id=<?php echo $r['ma_tai_khoan']; ?>">Sửa</a>
<form method="post"><input type="hidden" name="action" value="trangthai"><input type="hidden" name="id" value="<?php echo $r['ma_tai_khoan']; ?>"><button class="action-view">Khóa/Mở</button></form>
<form method="post" onsubmit="return confirm('Xóa tài khoản?')"><input type="hidden" name="action" value="xoa"><input type="hidden" name="id" value="<?php echo $r['ma_tai_khoan']; ?>"><button class="action-delete">Xóa</button></form></div></td></tr>
<?php endwhile; ?></tbody></table></div>
</div>
 </section></main></div></body></html>

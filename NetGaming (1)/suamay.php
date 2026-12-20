<?php
include 'ketnoi.php';
yeu_cau_quyen(['Admin', 'Nhan vien']);

$id = 0;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
}

$sql = "SELECT * FROM may_tinh WHERE ma_may = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die('Không tìm thấy máy tính.');
}

$thong_bao = "";

if (isset($_POST['sua'])) {
    $ten = trim($_POST['ten_may']);
    $loai = $_POST['loai_may'];
    $trang_thai = $_POST['trang_thai'];
    $cpu = trim($_POST['cpu']);
    $ram = trim($_POST['ram']);
    $gpu = trim($_POST['gpu']);

    $ten = mysqli_real_escape_string($conn, $ten);
    $loai = mysqli_real_escape_string($conn, $loai);
    $trang_thai = mysqli_real_escape_string($conn, $trang_thai);
    $cpu = mysqli_real_escape_string($conn, $cpu);
    $ram = mysqli_real_escape_string($conn, $ram);
    $gpu = mysqli_real_escape_string($conn, $gpu);

    $sql = "UPDATE may_tinh SET
            ten_may = '$ten',
            loai_may = '$loai',
            trang_thai = '$trang_thai',
            cpu = '$cpu',
            ram = '$ram',
            gpu = '$gpu'
            WHERE ma_may = $id";

    if (mysqli_query($conn, $sql)) {
        header('Location: maytinh.php');
        exit;
    } else {
        $thong_bao = "Cập nhật máy tính không thành công.";
    }
}

dau_trang('Sửa máy tính');
menu('maytinh');
?>

<style>
    .form-may {
        background-color: white;
        border: 1px solid #dddddd;
        padding: 20px;
        max-width: 550px;
        margin: 20px auto;
    }

    .form-may h1 {
        color: #203b78;
        margin-bottom: 15px;
    }

    .form-may label {
        display: block;
        margin-top: 12px;
        margin-bottom: 5px;
    }

    .form-may input, .form-may select {
        width: 100%;
    }

    .nut-luu {
        margin-top: 15px;
    }

    .thong-bao {
        color: red;
        margin-bottom: 10px;
    }
</style>

<main class="main">
    <header class="topbar"><b>Sửa máy tính</b></header>

    <section class="content">
        <div class="form-may">
            <h1>Sửa thông tin máy</h1>

            <?php if ($thong_bao != "") { ?>
                <p class="thong-bao"><?php echo $thong_bao; ?></p>
            <?php } ?>

            <form method="post">
                <label>Tên máy</label>
                <input type="text" name="ten_may" value="<?php echo e($row['ten_may']); ?>" required>

                <label>Loại máy</label>
                <select name="loai_may">
                    <option value="Vip" <?php if ($row['loai_may'] == 'Vip') echo 'selected'; ?>>VIP</option>
                    <option value="Thuong" <?php if ($row['loai_may'] == 'Thuong') echo 'selected'; ?>>Thường</option>
                </select>

                <label>Trạng thái</label>
                <select name="trang_thai">
                    <option value="Trong" <?php if ($row['trang_thai'] == 'Trong') echo 'selected'; ?>>Trống</option>
                    <option value="Dang choi" <?php if ($row['trang_thai'] == 'Dang choi') echo 'selected'; ?>>Đang chơi</option>
                    <option value="Bao tri" <?php if ($row['trang_thai'] == 'Bao tri') echo 'selected'; ?>>Bảo trì</option>
                </select>

                <label>CPU</label>
                <input type="text" name="cpu" value="<?php echo e($row['cpu']); ?>">

                <label>RAM</label>
                <input type="text" name="ram" value="<?php echo e($row['ram']); ?>">

                <label>GPU</label>
                <input type="text" name="gpu" value="<?php echo e($row['gpu']); ?>">

                <div class="nut-luu">
                    <button class="btn btn-blue" type="submit" name="sua">Lưu thay đổi</button>
                    <a class="btn btn-light" href="maytinh.php">Hủy</a>
                </div>
            </form>
        </div>
    </section>
</main>
</div>
</body>
</html>

<?php
include 'ketnoi.php';
yeu_cau_quyen(['Admin', 'Nhan vien']);

$thong_bao = "";

if (isset($_POST['them'])) {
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

    $sql = "INSERT INTO may_tinh (ten_may, loai_may, trang_thai, cpu, ram, gpu)
            VALUES ('$ten', '$loai', '$trang_thai', '$cpu', '$ram', '$gpu')";

    if (mysqli_query($conn, $sql)) {
        header('Location: maytinh.php');
        exit;
    } else {
        $thong_bao = "Thêm máy tính không thành công.";
    }
}

dau_trang('Thêm máy tính');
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
    <header class="topbar"><b>Thêm máy tính</b></header>

    <section class="content">
        <div class="form-may">
            <h1>Thêm máy tính</h1>

            <?php if ($thong_bao != "") { ?>
                <p class="thong-bao"><?php echo $thong_bao; ?></p>
            <?php } ?>

            <form method="post">
                <label>Tên máy</label>
                <input type="text" name="ten_may" placeholder="Ví dụ: Máy 25" required>

                <label>Loại máy</label>
                <select name="loai_may">
                    <option value="Vip">VIP</option>
                    <option value="Thuong">Thường</option>
                </select>

                <label>Trạng thái</label>
                <select name="trang_thai">
                    <option value="Trong">Trống</option>
                    <option value="Dang choi">Đang chơi</option>
                    <option value="Bao tri">Bảo trì</option>
                </select>

                <label>CPU</label>
                <input type="text" name="cpu" placeholder="Ví dụ: Core i5">

                <label>RAM</label>
                <input type="text" name="ram" placeholder="Ví dụ: 16GB">

                <label>GPU</label>
                <input type="text" name="gpu" placeholder="Ví dụ: RTX 3060">

                <div class="nut-luu">
                    <button class="btn btn-blue" type="submit" name="them">Thêm máy</button>
                    <a class="btn btn-light" href="maytinh.php">Quay lại</a>
                </div>
            </form>
        </div>
    </section>
</main>
</div>
</body>
</html>

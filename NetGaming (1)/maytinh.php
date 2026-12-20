<?php
include 'ketnoi.php';
yeu_cau_quyen(['Admin', 'Nhan vien']);

$tim = "";
if (isset($_GET['tim'])) {
    $tim = trim($_GET['tim']);
}

$tim_sql = mysqli_real_escape_string($conn, $tim);

$sql = "SELECT * FROM may_tinh WHERE ten_may LIKE '%$tim_sql%' ORDER BY ma_may";
$result = mysqli_query($conn, $sql);

dau_trang('Quản lý máy tính');
menu('maytinh');
?>

<style>
    .may-tinh-box {
        background-color: white;
        padding: 20px;
        border: 1px solid #dddddd;
        margin-top: 15px;
    }

    .may-tinh-box h1 {
        color: #203b78;
        margin-bottom: 15px;
    }

    .tim-kiem {
        margin-bottom: 15px;
    }

    .tim-kiem input {
        width: 250px;
    }

    .bang-may {
        width: 100%;
        border-collapse: collapse;
        background-color: white;
    }

    .bang-may th, .bang-may td {
        border: 1px solid #dddddd;
        padding: 10px;
        text-align: left;
    }

    .bang-may th {
        background-color: #eef3fb;
    }

    .nut-them {
        display: inline-block;
        background-color: #15965a;
        color: white;
        padding: 10px;
        text-decoration: none;
        margin-bottom: 15px;
    }

    .nut-sua {
        background-color: #fff2ce;
        color: #805d00;
        padding: 7px;
        text-decoration: none;
    }

    .nut-xoa {
        background-color: #fbe5e8;
        color: #a62e3b;
        padding: 7px;
        border: 0;
        cursor: pointer;
    }

    .trong {
        color: green;
    }

    .dang-choi {
        color: red;
    }

    .bao-tri {
        color: #b07800;
    }
</style>

<main class="main">
    <header class="topbar">
        <b>Quản lý máy tính</b>
    </header>

    <section class="content">
        <div class="may-tinh-box">
            <h1>Danh sách máy tính</h1>

            <form class="tim-kiem" method="get">
                <input type="text" name="tim" placeholder="Nhập tên máy cần tìm"
                    value="<?php echo e($tim); ?>">
                <button class="btn btn-blue" type="submit">Tìm kiếm</button>
                <a class="btn btn-light" href="maytinh.php">Làm mới</a>
            </form>

            <a class="nut-them" href="themmay.php">+ Thêm máy tính</a>

            <table class="bang-may">
                <tr>
                    <th>Mã máy</th>
                    <th>Tên máy</th>
                    <th>Loại máy</th>
                    <th>Trạng thái</th>
                    <th>CPU</th>
                    <th>RAM</th>
                    <th>GPU</th>
                    <th>Thao tác</th>
                </tr>

                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo $row['ma_may']; ?></td>
                        <td><?php echo e($row['ten_may']); ?></td>
                        <td><?php echo e($row['loai_may']); ?></td>
                        <td><?php echo e(hien_thi($row['trang_thai'])); ?></td>
                        <td><?php echo e($row['cpu']); ?></td>
                        <td><?php echo e($row['ram']); ?></td>
                        <td><?php echo e($row['gpu']); ?></td>
                        <td>
                            <a class="nut-sua" href="suamay.php?id=<?php echo $row['ma_may']; ?>">Sửa</a>

                            <form method="post" action="xoamay.php" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $row['ma_may']; ?>">
                                <button class="nut-xoa" type="submit"
                                    onclick="return confirm('Bạn có chắc muốn xóa máy này không?')">
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='8'>Không tìm thấy máy tính.</td></tr>";
                }
                ?>
            </table>
        </div>
    </section>
</main>
</div>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['nguoi_dung'])) {
    header('Location: dangnhap.php');
    exit;
}
header('Location: trangchu.php');

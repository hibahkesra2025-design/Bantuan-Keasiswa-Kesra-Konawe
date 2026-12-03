<?php
session_start();

if (empty($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

require 'config.php';

// Update Status Verifikasi
if (isset($_POST['update_status'])) {
    $id     = (int) $_POST['id'];
    $status = mysqli_real_escape_string($conn, $_POST['status_verifikasi']);
    mysqli_query($conn, "UPDATE pendaftar_beasiswa SET status_verifikasi = '$status' WHERE id = $id");
    header("Location: admin.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM pendaftar_beasiswa ORDER BY id DESC");
?>
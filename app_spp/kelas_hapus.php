<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $delete = mysqli_query($conn, "DELETE FROM tb_kelas WHERE id_kelas = '$id'");

    if ($delete) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='kelas_tampil.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location='kelas_tampil.php';</script>";
    }
} else {
    header("Location: kelas_tampil.php");
}
?>
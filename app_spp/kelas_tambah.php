<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $id_kelas      = $_POST['id_kelas'];
    $nama_kelas    = $_POST['nama_kelas'];
    $komp_keahlian = $_POST['komp_keahlian'];

    $insert = mysqli_query($conn, "INSERT INTO tb_kelas (id_kelas, nama_kelas, komp_keahlian) VALUES ('$id_kelas', '$nama_kelas', '$komp_keahlian')");

    if ($insert) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='kelas_tampil.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4" style="max-width: 600px;">
        <h2>Tambah Data Kelas</h2>
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">ID Kelas</label>
                <input type="text" name="id_kelas" class="form-control" placeholder="Contoh: KLS06" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Kelas</label>
                <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: XII-RPL3" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kompetensi Keahlian</label>
                <input type="text" name="komp_keahlian" class="form-control" placeholder="Contoh: Rekayasa Perangkat Lunak" required>
            </div>
            <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
            <a href="kelas_tampil.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
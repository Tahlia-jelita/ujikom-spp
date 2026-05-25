<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Ambil ID dari URL
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM tb_kelas WHERE id_kelas = '$id'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (mysqli_num_rows($query) < 1) {
    die("Data tidak ditemukan...");
}

if (isset($_POST['update'])) {
    $nama_kelas    = $_POST['nama_kelas'];
    $komp_keahlian = $_POST['komp_keahlian'];

    $update = mysqli_query($conn, "UPDATE tb_kelas SET nama_kelas='$nama_kelas', komp_keahlian='$komp_keahlian' WHERE id_kelas='$id'");

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='kelas_tampil.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4" style="max-width: 600px;">
        <h2>Edit Data Kelas</h2>
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">ID Kelas</label>
                <input type="text" class="form-control" value="<?= $data['id_kelas']; ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Kelas</label>
                <input type="text" name="nama_kelas" class="form-control" value="<?= $data['nama_kelas']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kompetensi Keahlian</label>
                <input type="text" name="komp_keahlian" class="form-control" value="<?= $data['komp_keahlian']; ?>" required>
            </div>
            <button type="submit" name="update" class="btn btn-warning">Perbarui</button>
            <a href="kelas_tampil.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
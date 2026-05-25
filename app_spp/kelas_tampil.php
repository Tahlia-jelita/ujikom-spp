<?php
session_start();
include 'koneksi.php'; 

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Data Kelas</h2>
            <a href="kelas_tambah.php" class="btn btn-primary">Tambah Data</a>
        </div>
        
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID Kelas</th>
                    <th>Nama Kelas</th>
                    <th>Kompetensi Keahlian</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($conn, "SELECT * FROM tb_kelas");
                while ($row = mysqli_fetch_assoc($query)) {
                    echo "<tr>
                            <td>{$row['id_kelas']}</td>
                            <td>{$row['nama_kelas']}</td>
                            <td>{$row['komp_keahlian']}</td>
                            <td>
                                <a href='kelas_edit.php?id={$row['id_kelas']}' class='btn btn-warning btn-sm'>Edit</a>
                                <a href='kelas_hapus.php?id={$row['id_kelas']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")'>Hapus</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

// --- PROSES TAMBAH PETUGAS ---
if (isset($_POST['tambah'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // Disarankan di-hash, tapi untuk UKK biasanya teks biasa
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_petugas']);
    $level    = $_POST['level'];

    mysqli_query($conn, "INSERT INTO tb_petugas (username, password, nama_petugas, level) VALUES ('$username', '$password', '$nama', '$level')");
    echo "<script>alert('Petugas berhasil ditambahkan'); window.location='petugas_tampil.php';</script>";
}

// --- PROSES HAPUS ---
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM tb_petugas WHERE id_petugas='".$_GET['hapus']."'");
    echo "<script>window.location='petugas_tampil.php';</script>";
}

$petugas = mysqli_query($conn, "SELECT * FROM tb_petugas");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Petugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 bg-dark text-white min-vh-100 p-3">
            <h5 class="mb-4">Admin SPP</h5>
            <ul class="nav flex-column">
                <li class="nav-item mb-2"><a href="index.php" class="nav-link text-white">Dashboard</a></li>
                <li class="nav-item mb-2"><a href="siswa.php" class="nav-link text-white">Data Siswa</a></li>
                <li class="nav-item mb-2"><a href="petugas_tampil.php" class="nav-link text-primary fw-bold">Data Petugas</a></li>
                <li class="nav-item"><a href="logout.php" class="nav-link text-danger">Keluar</a></li>
            </ul>
        </nav>

        <main class="col-md-10 p-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="m-0">Data Petugas</h5>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPetugas">+ Tambah Petugas</button>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr><th>No</th><th>Username</th><th>Nama Petugas</th><th>Level</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            <?php $no=1; while($row = mysqli_fetch_assoc($petugas)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $row['username'] ?></td>
                                <td><?= $row['nama_petugas'] ?></td>
                                <td><?= $row['level'] ?></td>
                                <td>
                                    <a href="?hapus=<?= $row['id_petugas'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</a>
                                    <a href="?edit=<?= $row['id_petugas'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Edit</a>

                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<div class="modal fade" id="addPetugas" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content p-3">
            <h5 class="mb-3">Tambah Petugas</h5>
            <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <input type="text" name="nama_petugas" class="form-control mb-2" placeholder="Nama Lengkap" required>
            <select name="level" class="form-select mb-2">
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
            </select>
            <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
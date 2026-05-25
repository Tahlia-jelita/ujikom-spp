<?php
// Wajib ada session_start di baris paling atas untuk akses data login
session_start();


include 'koneksi.php';

// Proteksi halaman: Jika belum login, tendang ke login.php
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// Menghitung data dari database
$q_lunas = mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_pembayaran WHERE status='Sudah Lunas'");
$lunas = mysqli_fetch_assoc($q_lunas)['total'];

$q_belum = mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_pembayaran WHERE status='Belum Lunas'");
$belum_lunas = mysqli_fetch_assoc($q_belum)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Aplikasi SPP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block bg-dark text-white min-vh-100 p-3">
            <h5 class="text-center py-2 border-bottom">Menu Admin</h5>
            <ul class="nav flex-column mt-3">
                <li class="nav-item mb-2"><a href="index.php" class="nav-link text-white bg-primary rounded px-3 py-2">🏠 Dashboard</a></li>
                <hr class="text-white">
                <li class="nav-item mb-2"><a href="siswa.php" class="nav-link text-white">👨‍🎓 Data Siswa</a></li>
                <li class="nav-item mb-2"><a href="kelas_tampil.php" class="nav-link text-white">🏫 Data Kelas</a></li>
                <li class="nav-item mb-2"><a href="petugas_tampil.php" class="nav-link text-white">👤 Data Petugas</a></li>
                <hr class="text-white">
                <li class="nav-item mb-2"><a href="cek_pembayaran.php" class="nav-link text-white">🔍 Cek Pembayaran</a></li>
                <li class="nav-item mb-2"><a href="pembayaran.php" class="nav-link text-white">💵 Detail Pembayaran</a></li>
                <hr class="text-white">
                <li class="nav-item mt-2"><a href="logout.php" class="nav-link text-danger fw-bold"> Keluar</a></li>
            </ul>
        </nav>

        <main class="col-md-10 ms-sm-auto px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-4 border-bottom">
                <h4>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama_petugas']); ?> </h4>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-start border-success border-4">
                        <div class="card-body">
                            <h6 class="text-muted small">Siswa Lunas</h6>
                            <h3 class="fw-bold text-success mb-0"><?php echo $lunas; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-start border-danger border-4">
                        <div class="card-body">
                            <h6 class="text-muted small">Siswa Belum Lunas</h6>
                            <h3 class="fw-bold text-danger mb-0"><?php echo $belum_lunas; ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-4 rounded shadow-sm border">
                <h5>Aplikasi Pembayaran SPP Sekolah</h5>
                
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
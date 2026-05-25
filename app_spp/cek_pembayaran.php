<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

$keyword = "";
if (isset($_POST['cari'])) {
    $keyword = mysqli_real_escape_string($conn, $_POST['keyword']);
    $query_string = "SELECT p.*, s.nama, s.no_telp FROM tb_pembayaran p JOIN tb_siswa s ON p.nisn = s.nisn WHERE s.nama LIKE '%$keyword%' OR p.nisn LIKE '%$keyword%'";
} else {
    $query_string = "SELECT p.*, s.nama, s.no_telp FROM tb_pembayaran p JOIN tb_siswa s ON p.nisn = s.nisn";
}
$result = mysqli_query($conn, $query_string);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Pembayaran - SPP Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block bg-dark text-white min-vh-100 p-3">
            <h5 class="text-center py-2 border-bottom">Menu Admin</h5>
            <ul class="nav flex-column mt-3">
                <li class="nav-item mb-2"><a href="index.php" class="nav-link text-white px-3 py-2">🏠 Dashboard</a></li>
                <li class="nav-item mb-2"><a href="siswa.php" class="nav-link text-white px-3 py-2">👨‍🎓 Data Siswa</a></li>
                <li class="nav-item mb-2"><a href="cek_pembayaran.php" class="nav-link text-white bg-primary rounded px-3 py-2">🔍 Cek Pembayaran</a></li>
                <li class="nav-item mt-4"><a href="logout.php" class="nav-link text-danger px-3 py-2 fw-bold">🚪 Keluar</a></li>
            </ul>
        </nav>

        <main class="col-md-10 ms-sm-auto px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
                <h4>Halaman Cek Pembayaran</h4>
                <a href="pembayaran.php" class="btn btn-primary btn-sm">+ Input Transaksi Baru</a>
            </div>

            <div class="card mb-4 border-0 shadow-sm bg-light">
                <div class="card-body">
                    <form action="" method="POST" class="row g-2 align-items-center">
                        <div class="col-md-6">
                            <input type="text" name="keyword" value="<?php echo htmlspecialchars($keyword); ?>" class="form-control" placeholder="Cari berdasarkan NISN atau Nama Siswa...">
                        </div>
                        <div class="col-auto">
                            <button type="submit" name="cari" class="btn btn-primary">Cari Data</button>
                        </div>
                    </form>
                </div>
            </div>

            <table class="table table-bordered table-hover shadow-sm bg-white align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>NISN</th>
                        <th>Nama Siswa</th>
                        <th>Tanggal Terakhir Bayar</th>
                        <th>Status</th>
                        <th>Jumlah Bulan</th>
                        <th>No Telpon</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['nisn']; ?></td>
                            <td class="fw-bold"><?php echo $row['nama']; ?></td>
                            <td><?php echo $row['tgl_bayar']; ?></td>
                            <td><span class="badge <?php echo ($row['status'] == 'Sudah Lunas') ? 'bg-success' : 'bg-danger'; ?>"><?php echo $row['status']; ?></span></td>
                            <td><?php echo $row['jumlah_bulan']; ?> Bulan</td>
                            <td><?php echo $row['no_telp']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-muted py-3">Data transaksi pembayaran tidak ditemukan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>
</div>
</body>
</html>
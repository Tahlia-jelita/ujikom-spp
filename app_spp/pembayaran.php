<?php
session_start();
include 'koneksi.php';

// Proteksi halaman login
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// Mengambil nama petugas dari session (sesuai teks "Selamat Datang, ..." di gambar)
$nama_petugas = isset($_SESSION['nama_petugas']) ? $_SESSION['nama_petugas'] : 'Petugas';

// Fitur pencarian berdasarkan Nama Siswa jika tombol cari ditekan
$where_clause = "";
if (isset($_GET['cari']) && !empty($_GET['keyword'])) {
    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
    $where_clause = " WHERE tb_siswa.nama LIKE '%$keyword%'";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan Riwayat Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .header-user {
            background-color: #d1dbe5;
            padding: 10px 20px;
            font-weight: bold;
            color: #333;
        }
        .title-section {
            background-color: #e9ecef;
            padding: 12px 20px;
            border-bottom: 2px solid #dee2e6;
            font-weight: bold;
            font-size: 1.2rem;
        }
        .table-container {
            background: #fff;
            padding: 20px;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .badge-id {
            background-color: #212529;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="header-user d-flex justify-content-between align-items-center">
        
        <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
    </div>

    <div class="title-section">
        Detail Laporan Riwayat Pembayaran
    </div>

    <div class="container-fluid mt-4 px-4">
        <div class="table-container">
            
            <div class="row align-items-center mb-3">
                <div class="col-md-6">
                    <p class="text-muted m-0">Menampilkan seluruh log transaksi pembayaran SPP masuk.</p>
                </div>
                <div class="col-md-6 text-end">
                    <form method="GET" action="" class="d-inline-flex justify-content-end w-70">
                        <input type="text" name="keyword" class="form-control form-control-sm me-2" placeholder="Cari Nama Siswa..." value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>" style="max-width: 250px;">
                        <button type="submit" name="cari" class="btn btn-sm btn-dark px-3">Cari</button>
                        <?php if(isset($_GET['cari'])): ?>
                            <a href="detail_pembayaran.php" class="btn btn-sm btn-secondary ms-1">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>ID BAYAR</th>
                            <th>NISN</th>
                            <th>NAMA SISWA</th>
                            <th>KELAS</th>
                            <th>BULAN DIBAYAR</th>
                            <th>JML BULAN</th>
                            <th>TOTAL BAYAR</th>
                            <th>TGL TRANSAKSI</th>
                            <th style="width: 10%;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        
                        // Query Gabungan menggunakan INNER JOIN untuk menyatukan data pembayaran, siswa, dan kelas
                        // Sesuaikan nama kolom penanda bulan & tanggal transaksi dengan struktur tabel tb_pembayaran Anda
                        $sql = "SELECT 
                                    p.id_pembayaran, 
                                    p.nisn, 
                                    s.nama AS nama_siswa, 
                                    k.nama_kelas, 
                                    p.tgl_bayar, 
                                    p.jumlah_bulan, 
                                    p.jumlah_bayar 
                                FROM tb_pembayaran p
                                INNER JOIN tb_siswa s ON p.nisn = s.nisn
                                INNER JOIN tb_kelas k ON s.id_kelas = k.id_kelas
                                $where_clause
                                ORDER BY p.tgl_bayar DESC";

                        $query = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_assoc($query)) {
                                
                                // Konversi nama bulan dari tanggal transaksi (Contoh: "Mei (2026)")
                                $timestamp = strtotime($row['tgl_bayar']);
                                $array_bulan = [
                                    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                                ];
                                $bulan_angka = (int)date('m', $timestamp);
                                $tahun = date('Y', $timestamp);
                                $bulan_dibayar = $array_bulan[$bulan_angka] . " (" . $tahun . ")";

                                // Format Tanggal Lengkap Waktu (25-05-2026 00:00)
                                $tgl_transaksi = date('d-m-Y H:i', $timestamp);
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>
                                        <span class="badge-id">#<?= $row['id_pembayaran']; ?></span>
                                    </td>
                                    <td class="fw-bold"><?= $row['nisn']; ?></td>
                                    <td class="text-start"><?= $row['nama_siswa']; ?></td>
                                    <td><?= $row['nama_kelas']; ?></td>
                                    <td><?= $bulan_dibayar; ?></td>
                                    <td class="text-primary fw-bold"><?= $row['jumlah_bulan']; ?> Bulan</td>
                                    <td class="text-end fw-bold">Rp <?= number_format($row['jumlah_bayar'], 0, ',', '.'); ?></td>
                                    <td class="small text-muted"><?= $tgl_transaksi; ?></td>
                                    <td>
                                        <a href="cetak_nota.php?id=<?= $row['id_pembayaran']; ?>" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2">
                                            <i class="fa fa-print"></i> Cetak
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='10' class='text-center py-4 text-muted'>Tidak ada data riwayat transaksi pembayaran ditemukan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
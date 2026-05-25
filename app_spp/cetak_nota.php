<?php
session_start();
include 'koneksi.php';

// Proteksi halaman login
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// Pastikan parameter ID ada di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID Pembayaran tidak ditemukan!'); window.close();</script>";
    exit;
}

$id_pembayaran = mysqli_real_escape_string($conn, $_GET['id']);

// Query lengkap untuk mengambil detail transaksi yang akan dicetak
$sql = "SELECT 
            p.*, 
            s.nama AS nama_siswa, 
            k.nama_kelas,
            spp.nominal AS nominal_spp
        FROM tb_pembayaran p
        INNER JOIN tb_siswa s ON p.nisn = s.nisn
        INNER JOIN tb_kelas k ON s.id_kelas = k.id_kelas
        INNER JOIN tb_spp spp ON p.id_spp = spp.id_spp
        WHERE p.id_pembayaran = '$id_pembayaran'";

$query = mysqli_query($conn, $sql);
$data  = mysqli_fetch_assoc($query);

// Jika data transaksi tidak ditemukan di database
if (mysqli_num_rows($query) < 1) {
    echo "<script>alert('Data transaksi tidak ditemukan!'); window.close();</script>";
    exit;
}

// Konversi format tanggal bayar
$timestamp = strtotime($data['tgl_bayar']);
$tgl_cetak = date('d-m-Y H:i', $timestamp);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Pembayaran SPP - #<?= $data['id_pembayaran']; ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace; /* Font kasir standar */
            font-size: 14px;
            color: #000;
            background-color: #fff;
            padding: 20px;
            margin: 0;
        }
        .nota-box {
            max-width: 400px;
            margin: 0 auto;
            border: 1px dashed #000;
            padding: 15px;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
        }
        .header h3 {
            margin: 0 0 5px 0;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            font-size: 12px;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        .info-table, .detail-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 3px 0;
            vertical-align: top;
        }
        .detail-table th {
            border-bottom: 1px dashed #000;
            text-align: left;
            padding: 5px 0;
        }
        .detail-table td {
            padding: 5px 0;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
        }
        /* Sembunyikan tombol cetak saat kertas diprint */
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="text-right no-print" style="max-width: 400px; margin: 0 auto 10px auto;">
        <button onclick="window.print()" style="padding: 5px 15px; cursor: pointer;">Cetak Uang</button>
        <button onclick="window.close()" style="padding: 5px 15px; cursor: pointer; background:#ccc; border:1px solid #999;">Tutup</button>
    </div>

    <div class="nota-box">
        <div class="header">
            <h3>Aplikasi SPP Sekolah</h3>
            <p>Bukti Pembayaran Transaksi Resmi</p>
            <p>Tanggal: <?= $tgl_cetak; ?></p>
        </div>

        <div class="divider"></div>

        <table class="info-table">
            <tr>
                <td style="width: 35%;">ID Transaksi</td>
                <td style="width: 5%;">:</td>
                <td><strong>#<?= $data['id_pembayaran']; ?></strong></td>
            </tr>
            <tr>
                <td>NISN</td>
                <td>:</td>
                <td><?= $data['nisn']; ?></td>
            </tr>
            <tr>
                <td>Nama Siswa</td>
                <td>:</td>
                <td><?= $data['nama_siswa']; ?></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td>:</td>
                <td><?= $data['nama_kelas']; ?></td>
            </tr>
        </table>

        <div class="divider"></div>

        <table class="detail-table">
            <thead>
                <tr>
                    <th>Item Pengeluaran</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        Pembayaran SPP<br>
                        <small>@ Rp <?= number_format($data['nominal_spp'], 0, ',', '.'); ?> x <?= $data['jumlah_bulan']; ?> Bulan</small>
                    </td>
                    <td class="text-right" style="vertical-align: bottom;">
                        Rp <?= number_format($data['jumlah_bayar'] - $data['kembalian'], 0, ',', '.'); ?>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><div class="divider"></div></td>
                </tr>
                <tr>
                    <td class="text-right"><strong>Total Tagihan:</strong></td>
                    <td class="text-right"><strong>Rp <?= number_format($data['jumlah_bayar'] - $data['kembalian'], 0, ',', '.'); ?></strong></td>
                </tr>
                <tr>
                    <td class="text-right">Jumlah Bayar (Tunai):</td>
                    <td class="text-right">Rp <?= number_format($data['jumlah_bayar'], 0, ',', '.'); ?></td>
                </tr>
                <tr>
                    <td class="text-right">Kembalian:</td>
                    <td class="text-right">Rp <?= number_format($data['kembalian'], 0, ',', '.'); ?></td>
                </tr>
            </tbody>
        </table>

        <div class="divider"></div>

        <table class="info-table">
            <tr>
                <td><strong>Status Pembayaran:</strong></td>
                <td class="text-right"><strong style="text-transform: uppercase;"><?= $data['status_bayar']; ?></strong></td>
            </tr>
        </table>

        <div class="footer">
            <p>Terima Kasih Atas Pembayaran Anda.</p>
            <p>--- Simpan struk ini sebagai bukti sah ---</p>
        </div>
    </div>

    <script>
        // Membuka jendela printer otomatis saat halaman selesai dimuat sepenuhnya
        window.onload = function() {
            window.print();
            
            // Opsional: Menutup tab otomatis setelah proses print selesai/dibatalkan
            // window.onafterprint = function() { window.close(); }
        }
    </script>
</body>
</html>
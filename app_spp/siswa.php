<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// Proses Input Data Siswa Baru
if (isset($_POST['tambah'])) {
    $nisn       = mysqli_real_escape_string($conn, $_POST['nisn']);
    $nis        = mysqli_real_escape_string($conn, $_POST['nis']);
    $nama       = mysqli_real_escape_string($conn, $_POST['nama']);
    $id_kelas   = $_POST['id_kelas'];
    $alamat     = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_telp    = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $id_spp     = $_POST['id_spp'];

    // Cari nama kelas secara otomatis berdasarkan ID yang dipilih
    $k = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_kelas FROM tb_kelas WHERE id_kelas='$id_kelas'"));
    $nama_kelas = $k['nama_kelas'];

    $insert = mysqli_query($conn, "INSERT INTO tb_siswa VALUES ('$nisn', '$nis', '$nama', '$id_kelas', '$nama_kelas', '$alamat', '$no_telp', '$id_spp')");
    if($insert) { 
        echo "<script>alert('Data siswa berhasil disimpan!'); window.location='siswa.php';</script>"; 
    }
}



// Ambil data untuk ditampilkan di tabel
$siswa = mysqli_query($conn, "SELECT * FROM tb_siswa");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa - SPP Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block bg-dark text-white min-vh-100 p-3">
            <h5 class="text-center py-2 border-bottom">Menu Admin</h5>
            <ul class="nav flex-column mt-3">
                <li class="nav-item mb-2"><a href="index.php" class="nav-link text-white px-3 py-2">🏠 Dashboard</a></li>
                <li class="nav-item mb-2"><a href="siswa.php" class="nav-link text-white bg-primary rounded px-3 py-2">👨‍🎓 Data Siswa</a></li>
                <li class="nav-item mb-2"><a href="cek_pembayaran.php" class="nav-link text-white px-3 py-2">🔍 Cek Pembayaran</a></li>
                <li class="nav-item mt-4"><a href="logout.php" class="nav-link text-danger px-3 py-2 fw-bold"> Keluar</a></li>
            </ul>
        </nav>

        <main class="col-md-10 ms-sm-auto px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
                <h4>Halaman Data Siswa</h4>
                <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">+ Tambah Siswa Baru</button>
            </div>
            <?php
            

            if (isset($_GET['nisn'])) {
                $nisn = $_GET['nisn'];
                mysqli_query($conn, "DELETE FROM tb_siswa WHERE nisn='$nisn'");
                header("Location: siswa_tampil.php");
            }
            ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover border shadow-sm align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>NISN</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>No Telp</th>
                            <th>Alamat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($siswa)): ?>
                        <tr>
                            <td><?php echo $row['nisn']; ?></td>
                            <td><?php echo $row['nis']; ?></td>
                            <td class="fw-bold"><?php echo $row['nama']; ?></td>
                            <td><?php echo $row['nama_kelas']; ?></td>
                            <td><?php echo $row['no_telp']; ?></td>
                            <td><?php echo $row['alamat']; ?></td>
                            <td class="text-center">
                                <a href="hapus_siswa.php?nisn=<?php echo $row['nisn']; ?>" class="btn btn-danger btn-sm py-0 px-2" onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')">Hapus</a>
                                <a href="edit_siswa.php?nisn=<?php echo $row['nisn']; ?>" class="btn btn-danger btn-sm py-0 px-2" onclick="return confirm('Apakah Anda yakin ingin edit data siswa ini?')">Edit</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Siswa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2"><label class="small">NISN</label><input type="text" name="nisn" class="form-control" required></div>
        <div class="mb-2"><label class="small">NIS</label><input type="text" name="nis" class="form-control" required></div>
        <div class="mb-2"><label class="small">Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
        <div class="mb-2">
            <label class="small">Kelas</label>
            <select name="id_kelas" class="form-select" required>
                <option value="">-- Pilih Kelas --</option>
                <?php 
                $kls = mysqli_query($conn, "SELECT * FROM tb_kelas");
                while($k = mysqli_fetch_assoc($kls)) echo "<option value='".$k['id_kelas']."'>".$k['nama_kelas']."</option>";
                ?>
            </select>
        </div>
        <div class="mb-2"><label class="small">No. Telp</label><input type="text" name="no_telp" class="form-control" required></div>
        <div class="mb-2"><label class="small">Alamat</label><textarea name="alamat" class="form-control" rows="2" required></textarea></div>
        <div class="mb-2">
            <label class="small">Paket SPP</label>
            <select name="id_spp" class="form-select" required>
                <option value="">-- Pilih SPP --</option>
                <?php 
                $spp = mysqli_query($conn, "SELECT * FROM tb_spp");
                while($s = mysqli_fetch_assoc($spp)) echo "<option value='".$s['id_spp']."'>Tahun ".$s['tahun']." - Rp.".$s['nominal']."</option>";
                ?>
            </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
        <button type="submit" name="tambah" class="btn btn-primary btn-sm">Simpan Data</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
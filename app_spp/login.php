<?php
// Tetap mengarah ke dalam folder config tempat file koneksi.php berada
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Mencocokkan data login dengan password teks biasa (Tanpa MD5)
    $query = mysqli_query($conn, "SELECT * FROM tb_petugas WHERE username='$username' AND password='$password'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        
        // Menyimpan data login petugas ke dalam session
        $_SESSION['login'] = true;
        $_SESSION['username'] = $data['username'];
        $_SESSION['nama_petugas'] = $data['nama_petugas'];
        
        // Setelah sukses login, langsung dialihkan ke halaman dashboard utama (index.php)
        header("Location: index.php");
        exit;
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi SPP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f3f4f6; /* Warna abu-abu soft untuk background luar */
            height: 100vh;
            margin: 0;
        }
        /* Membuat container pembungkus berada tepat di tengah layar */
        .main-container {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* Mengatur kotak form login agar melayang di tengah */
        .login-box {
            width: 100%;
            max-width: 420px;
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>

    <div class="container main-container">
        <div class="login-box">
            
            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary m-0" style="letter-spacing: 1px;">APLIKASI SPP</h3>
                <p class="text-muted small mt-1">Silakan masuk menggunakan akun petugas Anda</p>
            </div>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger text-center py-2 small">Username atau Password salah!</div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Username</label>
                    <input type="text" name="username" class="form-control py-2" required placeholder="Masukkan username...">
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Password</label>
                    <input type="password" name="password" class="form-control py-2" required placeholder="Masukkan password...">
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">Masuk ke Sistem</button>
            </form>
            
        </div>
    </div>

</body>
</html>
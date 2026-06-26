<?php
session_start();
include 'config.php'; // Sesuaikan jika nama file koneksi kamu 'koneksi.php' atau 'config.php'

$alert_script = "";

if (isset($_POST['register'])) {
    // 1. Ambil & Sanitize Data
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 2. Validasi Password
    if ($password !== $confirm_password) {
        $alert_script = "<script>Swal.fire('Gagal!', 'Konfirmasi password tidak cocok.', 'error');</script>";
    } else {
        // 3. Cek Email Kembar
        $cek_email = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");
        
        if (mysqli_num_rows($cek_email) > 0) {
            $alert_script = "<script>Swal.fire('Gagal!', 'Email sudah terdaftar. Silakan login.', 'warning');</script>";
        } else {
            // 4. Hash Password (Keamanan)
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // 5. Insert Data
            // Asumsi tabel users punya kolom: id, nama, email, password, no_hp
            $query = "INSERT INTO users (nama, email, password, no_hp) VALUES ('$nama', '$email', '$password_hash', '$no_hp')";
            
            if (mysqli_query($conn, $query)) {
                $alert_script = "
                <script>
                    Swal.fire({
                        title: 'Registrasi Berhasil!',
                        text: 'Silakan login dengan akun baru Anda.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location = 'login_user.php';
                    });
                </script>";
            } else {
                $error_msg = mysqli_error($conn);
                $alert_script = "<script>Swal.fire('Error!', 'Gagal mendaftar: $error_msg', 'error');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Daftar Akun Baru - Invity</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="style_user.css"> 
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="login-container">
        
        <div class="login-image">
            <img src="images/logo.png" alt="Join Us">
        </div>

        <div class="login-form">
            <h1 class="brand">INVITY</h1>
            <h2>Buat Akun Baru</h2>
            <p style="margin-bottom: 20px; color: #666;">Lengkapi data diri untuk mulai memesan undangan.</p>
            
            <form action="" method="POST">
                <div class="input-group">
                    <input type="text" name="nama" placeholder="Nama Lengkap" required>
                </div>
                
                <div class="input-group">
                    <input type="email" name="email" placeholder="Alamat Email" required>
                </div>

                <div class="input-group">
                    <input type="number" name="no_hp" placeholder="Nomor WhatsApp" required>
                </div>

                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <div class="input-group">
                    <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
                </div>

                <button type="submit" name="register" class="btn-black" style="background: #E68C36; border: none;">Daftar Sekarang</button>
            </form>

            <p style="margin-top: 20px; text-align: center;">
                Sudah punya akun? <a href="login_user.php">Login disini</a>
            </p>
        </div>

    </div>

    <?php echo $alert_script; ?>
</body>
</html>
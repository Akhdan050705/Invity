<?php
session_start();
include 'config.php'; // Pastikan path koneksi benar

$alert_script = ""; // Variabel untuk menampung script SweetAlert

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        if (password_verify($password, $data['password'])) {
            // SET SESSION
            $_SESSION['user_status'] = "login_user";
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['user_nama'] = $data['nama'];
            $_SESSION['user_email'] = $data['email'];

            // SWAL SUKSES
            $alert_script = "
            <script>
                Swal.fire({
                    title: 'Login Berhasil!',
                    text: 'Selamat datang kembali, " . $data['nama'] . "',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location = 'index.php';
                });
            </script>";
        } else {
            // SWAL PASSWORD SALAH
            $alert_script = "<script>Swal.fire('Gagal!', 'Password salah.', 'error');</script>";
        }
    } else {
        // SWAL EMAIL TIDAK DITEMUKAN
        $alert_script = "<script>Swal.fire('Gagal!', 'Email tidak terdaftar.', 'error');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login Customer - Invity</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="style_user.css"> 
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="login-container">
        <div class="login-form">
            <h1 class="brand">INVITY</h1>
            <h2>Customer Login</h2>
            
            <form action="" method="POST">
                <div class="input-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" name="login" class="btn-black">Log in</button>
            </form>
            <p style="margin-top: 20px;">Belum punya akun? <a href="register.php">Daftar disini</a></p>
        </div>
        <div class="login-image">
            <img src="images/logo.png" alt="Welcome">
        </div>
    </div>

    <?php echo $alert_script; ?>
</body>
</html>
<?php
session_start();
include '../config.php'; // Pastikan path ini benar (bisa jadi '../koneksi.php' tergantung struktur folder)
$alert_script = "";

if (isset($_POST['login'])) {
    // PERBAIKAN 1: Tangkap data sebagai 'email' sesuai form di bawah
    $email = $_POST['email']; 
    $password = $_POST['password'];

    // Cek ke database berdasarkan kolom 'email'
    $cek = mysqli_query($conn, "SELECT * FROM admin WHERE email = '$email'");
    
    if(mysqli_num_rows($cek) > 0){
        $data = mysqli_fetch_assoc($cek);
        if(password_verify($password, $data['password'])){
            $_SESSION['status'] = "login_berhasil";
            $_SESSION['a_global'] = $data;
            
            $alert_script = "
            <script>
                Swal.fire({
                    title: 'Login Admin Berhasil!',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location = 'dashboard.php';
                });
            </script>";
        } else {
            $alert_script = "<script>Swal.fire('Gagal!', 'Password Admin salah.', 'error');</script>";
        }
    } else {
        $alert_script = "<script>Swal.fire('Gagal!', 'Email tidak ditemukan.', 'error');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body style="background: #f0f2f5; display:flex; justify-content:center; align-items:center; height:100vh;">
    <div class="login-box" style="background:white; padding:40px; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,0.1); width:100%; max-width:400px;">
        <h2 style="text-align:center; margin-bottom:20px;">Admin Panel</h2>
        <form action="" method="POST">
            <input type="email" name="email" class="input-control" placeholder="Email Admin" required style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ddd; border-radius:5px;">
            
            <input type="password" name="password" class="input-control" placeholder="Password" required style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ddd; border-radius:5px;">
            <input type="submit" name="login" value="Login" style="width:100%; padding:10px; background:#434343; color:white; border:none; border-radius:5px; cursor:pointer;">
        </form>
    </div>
    <?php echo $alert_script; ?>
</body>
</html>
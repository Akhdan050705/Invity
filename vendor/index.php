<?php
session_start();
include '../config.php';
$alert_script = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $cek = mysqli_query($conn, "SELECT * FROM vendors WHERE email = '$email'");
    if (mysqli_num_rows($cek) > 0) {
        $data = mysqli_fetch_assoc($cek);
        if (password_verify($password, $data['password'])) {
            $_SESSION['vendor_status'] = "login_vendor";
            $_SESSION['vendor_nama'] = $data['nama_vendor'];
            
            $alert_script = "
            <script>
                Swal.fire({
                    title: 'Halo Vendor!',
                    text: '" . $data['nama_vendor'] . "',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location = 'pesanan.php';
                });
            </script>";
        } else {
            $alert_script = "<script>Swal.fire('Gagal!', 'Password Vendor salah.', 'error');</script>";
        }
    } else {
        $alert_script = "<script>Swal.fire('Gagal!', 'Email Vendor tidak terdaftar.', 'error');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Vendor</title>
    <link rel="stylesheet" href="../admin/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body style="background: #f0f2f5; display:flex; justify-content:center; align-items:center; height:100vh;">
    <div class="login-form" style="width: 400px; padding:30px; background:white; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; margin-bottom: 20px;">Portal Vendor Cetak</h2>
        
        <form action="" method="POST">
            <div class="input-group" style="margin-bottom:15px;">
                <input type="email" name="email" placeholder="Email Vendor" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
            </div>
            <div class="input-group" style="margin-bottom:20px;">
                <input type="password" name="password" placeholder="Password" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
            </div>
            <button type="submit" name="login" class="btn-black" style="background: #E68C36; width:100%; padding:10px; border:none; color:white; border-radius:5px; font-weight:bold; cursor:pointer;">Masuk Portal</button>
        </form>
    </div>
    <?php echo $alert_script; ?>
</body>
</html>
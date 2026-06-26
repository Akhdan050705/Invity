<?php
include 'config.php';

$email = "admin@invity.com";
$pass_asli = "admin123";
$pass_hash = password_hash($pass_asli, PASSWORD_DEFAULT);
$nama = "Super Admin";

// Hapus admin lama biar tidak duplikat
mysqli_query($conn, "DELETE FROM admin WHERE email='$email'");

// Input admin baru
$query = "INSERT INTO admin (email, password, nama) VALUES ('$email', '$pass_hash', '$nama')";

if(mysqli_query($conn, $query)){
    echo "<h1>Berhasil!</h1>";
    echo "Admin dibuat.<br>";
    echo "Email: <b>$email</b><br>";
    echo "Password: <b>$pass_asli</b><br>";
    echo "<br><a href='index.php'>Ke Halaman Login</a>";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>
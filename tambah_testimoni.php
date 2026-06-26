<?php
session_start();
include 'config.php';
include 'header.php';

// Variabel untuk menampung script alert
$sweet_alert = "";

// 1. CEK LOGIN
if (!isset($_SESSION['user_status'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location='login_user.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// 2. CEK APAKAH PERNAH ORDER? (Validasi Keamanan)
$cek_order = mysqli_query($conn, "SELECT id FROM orders WHERE user_id = '$user_id' LIMIT 1");

if (mysqli_num_rows($cek_order) == 0) {
    // Jika belum pernah order, tendang ke home dengan Alert Error
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Akses Ditolak',
                text: 'Fitur ulasan hanya untuk pelanggan yang sudah pernah bertransaksi.',
                icon: 'warning',
                confirmButtonColor: '#E68C36'
            }).then(() => {
                window.location = 'index.php';
            });
        });
    </script>";
    exit;
}

// 3. PROSES SIMPAN ULASAN
if (isset($_POST['kirim_ulasan'])) {
    $rating = $_POST['rating'];
    $komentar = mysqli_real_escape_string($conn, $_POST['komentar']);
    
    // Gunakan NOW() untuk tanggal saat ini
    $query = "INSERT INTO testimonials (user_id, rating, komentar, tanggal) VALUES ('$user_id', '$rating', '$komentar', NOW())";
    
    if (mysqli_query($conn, $query)) {
        // SUKSES: Isi variabel alert
        $sweet_alert = "
        <script>
            Swal.fire({
                title: 'Terima Kasih!',
                text: 'Ulasan Anda berhasil dikirim dan akan tampil di halaman depan.',
                icon: 'success',
                confirmButtonColor: '#E68C36',
                confirmButtonText: 'Kembali ke Beranda'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = 'index.php';
                }
            });
        </script>";
    } else {
        // GAGAL
        $error_msg = mysqli_error($conn);
        $sweet_alert = "<script>Swal.fire('Gagal', 'Terjadi kesalahan: $error_msg', 'error');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tulis Ulasan - Invity</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style_user.css">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        .review-container { max-width: 600px; margin: 50px auto; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; }
        
        /* Star Rating CSS */
        .star-rating { direction: rtl; display: inline-block; padding: 20px; }
        .star-rating input[type="radio"] { display: none; }
        .star-rating label { color: #ddd; font-size: 40px; padding: 0; cursor: pointer; transition: all 0.2s; }
        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input[type="radio"]:checked ~ label { color: #ffc107; }
        
        textarea { width: 100%; padding: 15px; border: 1px solid #ddd; border-radius: 10px; margin-top: 10px; resize: vertical; min-height: 100px; font-family: sans-serif; }
        .btn-submit { background: #E68C36; color: white; border: none; padding: 12px 30px; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 20px; width: 100%; transition: 0.3s; }
        .btn-submit:hover { background: #d68230; transform: translateY(-2px); }
    </style>
</head>
<body style="background: #f9f9f9;">

<div class="review-container">
    <h2 style="margin-bottom: 10px; color: #333;">Bagaimana Pengalaman Anda?</h2>
    <p style="color: #666; margin-bottom: 30px;">Berikan penilaian jujur Anda mengenai layanan dan kualitas undangan Invity.</p>
    
    <form action="" method="POST">
        
        <div class="star-rating">
            <input type="radio" id="star5" name="rating" value="5" required /><label for="star5" title="Sempurna">★</label>
            <input type="radio" id="star4" name="rating" value="4" /><label for="star4" title="Bagus">★</label>
            <input type="radio" id="star3" name="rating" value="3" /><label for="star3" title="Biasa">★</label>
            <input type="radio" id="star2" name="rating" value="2" /><label for="star2" title="Buruk">★</label>
            <input type="radio" id="star1" name="rating" value="1" /><label for="star1" title="Sangat Buruk">★</label>
        </div>

        <div style="text-align: left; margin-top: 20px;">
            <label style="font-weight: bold; color: #333;">Ceritakan pengalamanmu</label>
            <textarea name="komentar" placeholder="Contoh: Admin ramah, hasil cetak tajam, pengiriman cepat..." required></textarea>
        </div>

        <button type="submit" name="kirim_ulasan" class="btn-submit">Kirim Ulasan</button>
        <a href="riwayat_pesanan.php" style="display: block; margin-top: 15px; color: #888; text-decoration: none; font-size: 14px;">Batal & Kembali</a>
    </form>
</div>

<?php echo $sweet_alert; ?>

</body>
</html>
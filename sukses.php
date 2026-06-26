<?php
session_start();
include 'header.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pesanan Berhasil - Invity</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style_user.css">
    <style>
        .success-card {
            background: white;
            max-width: 600px;
            margin: 80px auto;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .icon-check {
            width: 80px;
            height: 80px;
            background: #4CAF50;
            color: white;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body style="background: #F9F9F9;">

<div class="container">
    <div class="success-card">
        <div class="icon-check">✓</div>
        <h2 style="margin-bottom: 10px;">Pesanan Berhasil Dibuat!</h2>
        <p style="color: #666; margin-bottom: 30px;">
            Terima kasih telah memesan di INVITY. Tim kami akan segera menghubungi Anda via WhatsApp untuk konfirmasi pembayaran dan proses desain.
        </p>
        
        <div style="display: flex; gap: 10px; justify-content: center;">
            <a href="index.php" class="btn-nav" style="background: #444;">Kembali ke Home</a>
            <a href="riwayat_pesanan.php" class="btn-nav">Lihat Pesanan Saya</a>
        </div>
    </div>
</div>

</body>
</html>
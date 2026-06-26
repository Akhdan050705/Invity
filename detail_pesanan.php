<?php
session_start();
include 'config.php';

// 1. Cek Login
if (!isset($_SESSION['user_status'])) {
    header("Location: login_user.php");
    exit;
}

$id_order = $_GET['id'];
$user_id = $_SESSION['user_id'];

// 2. Ambil Detail Pesanan (Pastikan milik user yang login)
$query = "SELECT orders.*, templates.nama_produk, templates.gambar 
          FROM orders 
          LEFT JOIN templates ON orders.template_id = templates.id 
          WHERE orders.id = '$id_order' AND orders.user_id = '$user_id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Pesanan tidak ditemukan atau Anda tidak memiliki akses.";
    exit;
}

// 3. LOGIC CHAT: Cek apakah ini Pesanan DIGITAL?
$is_digital = ($data['kategori_pesanan'] == 'Digital');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail Pesanan #<?php echo $data['id']; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style_user.css">
    <style>
        body {
            background: #f9f9f9;
            font-family: sans-serif;
        }
        .detail-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            max-width: 800px;
            margin: 40px auto;
        }
        .header-order {
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 20px; 
            border-bottom: 1px solid #eee; 
            padding-bottom: 15px;
        }
        .status-badge {
            background: #e3f2fd; 
            color: #1565c0; 
            padding: 5px 15px; 
            border-radius: 20px; 
            font-weight: bold; 
            font-size: 14px;
        }
        .product-info {
            display: flex; 
            gap: 20px; 
            margin-bottom: 20px;
        }
        .product-img {
            width: 100px; 
            height: 140px; 
            object-fit: cover; 
            border-radius: 10px;
        }
        .shipping-info {
            background: #f8f9fa; 
            padding: 15px; 
            border-radius: 8px; 
            margin-bottom: 20px;
        }
        /* Style Khusus Chat Notice */
        .chat-notice {
            background: #e8f5e9; 
            border: 1px solid #c8e6c9; 
            color: #2e7d32;
            padding: 20px; 
            border-radius: 8px; 
            margin-top: 20px;
            display: flex; 
            align-items: center; 
            justify-content: space-between; /* Agar tombol ada di kanan */
            gap: 15px;
        }
        .btn-chat {
            background: #075e54; 
            color: white; 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 5px; 
            font-weight: bold;
            white-space: nowrap;
        }
        .btn-chat:hover {
            background: #054c44;
        }
        .notice-physical {
            background: #fff3e0; 
            padding: 15px; 
            border-radius: 8px; 
            color: #e65100; 
            font-size: 14px;
            margin-top: 20px;
        }
        .action-buttons {
            margin-top: 30px; 
            text-align: center;
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <div class="detail-card">
            
            <div class="header-order">
                <h2 style="margin:0;">Order #<?php echo $data['id']; ?></h2>
                <span class="status-badge"><?php echo $data['status']; ?></span>
            </div>

            <div class="product-info">
                <img src="uploads/<?php echo $data['gambar']; ?>" class="product-img" alt="Produk">
                <div>
                    <h3 style="margin: 0 0 10px 0;"><?php echo $data['nama_produk']; ?></h3>
                    <p style="margin: 5px 0; color: #666;">Kategori: <b><?php echo $data['kategori_pesanan']; ?></b></p>
                    <p style="margin: 5px 0; color: #666;">Paket: <b><?php echo $data['paket']; ?></b></p>
                    
                    <?php if(!$is_digital): ?>
                        <p style="margin: 5px 0; color: #666;">Jumlah: <b><?php echo $data['jumlah']; ?> pcs</b></p>
                    <?php endif; ?>
                    
                    <h4 style="color: #E68C36; margin-top: 10px;">
                        Total: Rp <?php echo number_format($data['total_harga'] + $data['ongkir']); ?>
                    </h4>
                </div>
            </div>

            <?php if(!$is_digital): ?>
                <div class="shipping-info">
                    <strong>Alamat Pengiriman:</strong><br>
                    <p style="color: #555; margin-top: 5px;"><?php echo $data['alamat_pengiriman']; ?></p>
                </div>
            <?php endif; ?>

            <div class="chat-notice">
                <div style="display: flex; gap: 15px; align-items: center;">
                    <span style="font-size: 28px;">💬</span>
                    <div>
                        <strong>Butuh Bantuan?</strong><br>
                        <span style="font-size: 14px;">Hubungi Admin untuk konfirmasi pembayaran, revisi desain, atau cek status pengiriman.</span>
                    </div>
                </div>
                <a href="chat_room.php?order_id=<?php echo $data['id']; ?>" class="btn-chat">
                    Buka Chat
                </a>
            </div>

            <div class="action-buttons">
                <a href="riwayat_pesanan.php" class="btn-nav" style="background: #444; color: white;">&larr; Kembali</a>
                
                <?php if($data['status'] == 'Menunggu Pembayaran'): ?>
                    <a href="bayar.php?id=<?php echo $data['id']; ?>" class="btn-nav">Bayar Sekarang</a>
                <?php endif; ?>
            </div>

        </div>
    </div>

</body>
</html>
<?php
session_start();
include 'config.php';
include 'header.php'; // Header logic chat akan kita taruh di sini nanti

// Cek Login
if (!isset($_SESSION['user_status'])) {
    header("Location: login_user.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$query = "SELECT orders.*, templates.nama_produk, templates.gambar 
          FROM orders 
          LEFT JOIN templates ON orders.template_id = templates.id 
          WHERE orders.user_id = '$user_id' 
          ORDER BY orders.id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pesanan Saya - Invity</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style_user.css">
</head>
<body style="background: #F9F9F9;">

<div class="container" style="margin-top: 50px; margin-bottom: 50px;">
    <h2 class="section-title">Riwayat Pesanan</h2>
    
    <?php if(mysqli_num_rows($result) > 0): ?>
        <div class="options-section" style="padding: 0; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr style="background: #434343; color: white;">
                    <th style="padding: 15px;">No. Order</th>
                    <th>Produk</th>
                    <th>Detail</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 15px;">#<?php echo $row['id']; ?></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <img src="uploads/<?php echo $row['gambar']; ?>" width="50" style="border-radius: 5px;">
                            <div>
                                <b><?php echo $row['nama_produk']; ?></b><br>
                                <span style="font-size: 12px; color: #888;"><?php echo $row['kategori_pesanan']; ?></span>
                            </div>
                        </div>
                    </td>
                    <td style="font-size: 14px;">
                        Paket: <?php echo $row['paket']; ?><br>
                        Qty: <?php echo $row['jumlah']; ?>
                    </td>
                    <td style="font-weight: bold; color: #E68C36;">
                        Rp <?php echo number_format($row['total_harga'] + $row['ongkir']); ?>
                    </td>
                    <td>
                        <span style="padding: 5px 10px; background: #e3f2fd; color: #1565c0; border-radius: 20px; font-size: 12px; font-weight: bold;">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>
                    <td>
                        <a href="detail_pesanan.php?id=<?php echo $row['id']; ?>" class="btn-nav" style="background: #434343; font-size: 12px; padding: 5px 15px;">Detail</a>
                        <?php if($row['status'] == 'Menunggu Pembayaran'): ?>
                            <a href="bayar.php?id=<?php echo $row['id']; ?>" class="btn-nav" style="font-size: 12px; padding: 5px 15px; margin-left: 5px;">Bayar</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 50px;">
            <p>Belum ada pesanan.</p>
            <a href="index.php#koleksi" class="btn-nav">Pesan Sekarang</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
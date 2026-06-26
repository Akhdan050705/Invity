<?php
// Pastikan file config sudah benar
include '../config.php'; 

// --- LOGIC STATISTIK ---
// Total Pesanan
$total_pesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders"))['total'];
// Total Pendapatan
$pendapatan_query = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_harga) as total FROM orders WHERE status != 'Dibatalkan'"));
$total_pendapatan = $pendapatan_query['total'] ?? 0;
// Total Pelanggan
$total_pelanggan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];

// --- LOGIC PESANAN TERBARU (5 DATA) ---
$query_terbaru = "SELECT orders.*, users.nama, templates.nama_produk 
                  FROM orders 
                  LEFT JOIN users ON orders.user_id = users.id 
                  LEFT JOIN templates ON orders.template_id = templates.id 
                  ORDER BY orders.id DESC LIMIT 5";
$result_terbaru = mysqli_query($conn, $query_terbaru);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Admin - Invity</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        
        <div class="page-header">
            <h2 class="page-title">Dashboard Overview</h2>
        </div>

        <div class="stats-grid">
            <a href="pesanan.php">
                <div class="card bg-blue">
                    <h3>Total Pesanan</h3>
                    <div class="value"><?php echo $total_pesanan; ?></div>
                    <i class="fas fa-shopping-cart card-icon-bg"></i> </div>
            </a>
            
            <div class="card bg-orange">
                <h3>Pendapatan</h3>
                <div class="value">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></div>
                <i class="fas fa-money-bill-wave card-icon-bg"></i>
            </div>

            <a href="chat.php">
                <div class="card bg-pink">
                    <h3>Pelanggan</h3>
                    <div class="value"><?php echo $total_pelanggan; ?></div>
                    <i class="fas fa-users card-icon-bg"></i>
                </div>
            </a>
        </div>

        <div class="table-container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3>Pesanan Terbaru</h3>
                <a href="pesanan.php" style="font-size: 12px; font-weight: bold; color: var(--accent); border: 1px solid var(--accent); padding: 5px 15px; border-radius: 20px; transition:0.2s;">
                    Lihat Semua
                </a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Kategori</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($result_terbaru) > 0){
                        while($row = mysqli_fetch_assoc($result_terbaru)) { 
                            // Tentukan warna badge status
                            $status_class = 'badge-warning'; // Default (Menunggu)
                            if($row['status'] == 'Selesai' || $row['status'] == 'Sedang Dicetak') $status_class = 'badge-success';
                            if($row['status'] == 'Dalam Proses' || $row['status'] == 'Dalam Pengiriman') $status_class = 'badge-info';
                            if($row['status'] == 'Dibatalkan') $status_class = 'badge-danger'; // Tambahkan CSS merah jika perlu

                            // PERBAIKAN UTAMA: Cegah error substr pada data kosong
                            // Jika nama_produk kosong (NULL), ganti dengan string kosong ''
                            $nama_produk = isset($row['nama_produk']) ? $row['nama_produk'] : '';
                            $tampil_produk = (strlen($nama_produk) > 20) ? substr($nama_produk, 0, 20) . '...' : $nama_produk;
                            
                            // Fallback jika produk dihapus
                            if(empty($tampil_produk)) $tampil_produk = "<i style='color:#ccc'>Produk tidak tersedia</i>";
                    ?>
                    <tr>
                        <td style="font-weight:bold;">#<?php echo $row['id']; ?></td>
                        <td>
                            <div style="font-weight:bold; font-size:14px;"><?php echo $row['nama']; ?></div>
                            <div style="font-size:12px; color:#999; margin-top:2px;"><?php echo $tampil_produk; ?></div>
                        </td>
                        <td><?php echo date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                        <td style="font-weight:bold;">Rp <?php echo number_format($row['total_harga']); ?></td>
                        <td>
                            <?php if($row['kategori_pesanan'] == 'Digital'): ?>
                                <span style="color:#6c5ce7; font-weight:bold; font-size:12px;">Digital</span>
                            <?php else: ?>
                                <span style="color:#E68C36; font-weight:bold; font-size:12px;">Fisik</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?php echo $status_class; ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center; padding: 30px; color:#999;'>Belum ada pesanan masuk.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>
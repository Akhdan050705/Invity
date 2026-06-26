<?php
include '../config.php';

// --- 1. LOGIKA FILTER ---
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$where_clause = "";

// Cek filter yang dipilih user
switch ($filter) {
    case 'digital_elegant':
        $where_clause = "WHERE orders.kategori_pesanan = 'Digital' AND orders.paket = 'Elegant'";
        break;
    case 'digital_exclusive':
        $where_clause = "WHERE orders.kategori_pesanan = 'Digital' AND orders.paket = 'Exclusive'";
        break;
    case 'fisik_elegant':
        $where_clause = "WHERE orders.kategori_pesanan = 'Fisik' AND orders.paket = 'Elegant'";
        break;
    case 'fisik_exclusive':
        $where_clause = "WHERE orders.kategori_pesanan = 'Fisik' AND orders.paket = 'Exclusive'";
        break;
    default:
        $where_clause = ""; // Tampilkan semua
        break;
}

// --- 2. QUERY UTAMA DENGAN FILTER ---
$query = "SELECT orders.*, users.nama, users.email, users.no_hp, templates.nama_produk 
          FROM orders 
          LEFT JOIN users ON orders.user_id = users.id 
          LEFT JOIN templates ON orders.template_id = templates.id 
          $where_clause
          ORDER BY orders.id DESC";
$result = mysqli_query($conn, $query);

// --- 3. QUERY REKAPITULASI (Statik untuk Dashboard Bawah) ---
// Kita ambil statistik global (tidak terpengaruh filter) agar user tetap bisa lihat overview
$stats = [
    'Fisik' => ['Elegant' => ['qty'=>0,'income'=>0], 'Exclusive' => ['qty'=>0,'income'=>0]],
    'Digital' => ['Elegant' => ['qty'=>0,'income'=>0], 'Exclusive' => ['qty'=>0,'income'=>0]]
];
$query_stats = mysqli_query($conn, "SELECT kategori_pesanan, paket, COUNT(*) as total_qty, SUM(total_harga) as total_income 
                                    FROM orders GROUP BY kategori_pesanan, paket");
while($row = mysqli_fetch_assoc($query_stats)) {
    if(isset($stats[$row['kategori_pesanan']][$row['paket']])) {
        $stats[$row['kategori_pesanan']][$row['paket']]['qty'] = $row['total_qty'];
        $stats[$row['kategori_pesanan']][$row['paket']]['income'] = $row['total_income'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Manajemen Pesanan - Invity</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        
        <div style="margin-bottom: 25px;">
            <h2 class="page-title" style="margin-bottom: 5px;">Daftar Pesanan Masuk</h2>
            <p style="color: #666; font-size: 14px;">Kelola semua transaksi fisik dan digital pelanggan Anda.</p>
        </div>

        <div class="filter-box">
            <a href="pesanan.php?filter=all" class="btn-filter <?php echo ($filter == 'all') ? 'active' : ''; ?>">
                <i class="fas fa-list"></i> Semua
            </a>
            <a href="pesanan.php?filter=digital_elegant" class="btn-filter <?php echo ($filter == 'digital_elegant') ? 'active' : ''; ?>">
                <i class="fas fa-laptop"></i> Digital (Elegant)
            </a>
            <a href="pesanan.php?filter=digital_exclusive" class="btn-filter <?php echo ($filter == 'digital_exclusive') ? 'active' : ''; ?>">
                <i class="fas fa-gem"></i> Digital (Exclusive)
            </a>
            <a href="pesanan.php?filter=fisik_elegant" class="btn-filter <?php echo ($filter == 'fisik_elegant') ? 'active' : ''; ?>">
                <i class="fas fa-print"></i> Fisik (Elegant)
            </a>
            <a href="pesanan.php?filter=fisik_exclusive" class="btn-filter <?php echo ($filter == 'fisik_exclusive') ? 'active' : ''; ?>">
                <i class="fas fa-box-open"></i> Fisik (Exclusive)
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th width="12%">ID ORDER</th>
                        <th width="22%">PELANGGAN</th>
                        <th width="25%">DETAIL ITEM & DESAIN</th>
                        <th width="15%">INFO PENGIRIMAN</th>
                        <th>TOTAL</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) { 
                            // Style Status
                            $st = $row['status'];
                            $css_status = 'status-menunggu';
                            if($st == 'Dalam Proses' || $st == 'Sedang Dicetak') $css_status = 'status-proses';
                            if($st == 'Selesai' || $st == 'Dalam Pengiriman') $css_status = 'status-selesai';
                            if($st == 'Dibatalkan') $css_status = 'status-batal';

                            // Data Helper
                            $hp = !empty($row['no_hp']) ? $row['no_hp'] : '-';
                            $alamat = !empty($row['alamat_pengiriman']) ? $row['alamat_pengiriman'] : '';
                            // Cegah error substr pada alamat kosong
                            $alamat_short = (strlen($alamat) > 25) ? substr($alamat, 0, 25).'...' : $alamat;
                    ?>
                    <tr>
                        <td>
                            <span class="row-title">#<?php echo $row['id']; ?></span>
                            <span class="row-sub"><?php echo date('d/m/y', strtotime($row['tanggal'])); ?></span>
                        </td>

                        <td>
                            <span class="row-title"><?php echo $row['nama']; ?></span>
                            <span class="row-sub"><i class="fab fa-whatsapp"></i> <?php echo $hp; ?></span>
                        </td>

                        <td>
                            <span class="row-title"><?php echo $row['nama_produk']; ?></span>
                            <span class="row-sub">
                                <?php echo $row['kategori_pesanan']; ?> &bull; <?php echo $row['paket']; ?>
                                <?php if($row['kategori_pesanan'] == 'Fisik'): ?>
                                    &bull; <b><?php echo $row['jumlah']; ?> pcs</b>
                                <?php endif; ?>
                            </span>
                        </td>

                        <td>
                            <?php if($row['kategori_pesanan'] == 'Digital'): ?>
                                <div class="btn-shipment"><i class="fas fa-cloud-download-alt"></i> Digital</div>
                            <?php else: ?>
                                <span class="row-title" style="font-size:12px; font-weight:500;">
                                    <i class="fas fa-map-marker-alt" style="color:#e74c3c;"></i> <?php echo $alamat_short; ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <span class="row-title">Rp <?php echo number_format($row['total_harga']); ?></span>
                        </td>

                        <td>
                            <span class="badge-status <?php echo $css_status; ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>

                        <td>
                            <a href="edit_pesanan.php?id=<?php echo $row['id']; ?>" class="btn-update">
                                <i class="fas fa-pen"></i> Update
                            </a>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align:center; padding: 50px; color:#999;'>Tidak ada data pesanan untuk filter ini.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 40px; margin-bottom: 10px;">
            <h3 style="font-size: 18px; color: #333;">Ringkasan Penjualan</h3>
        </div>

        <div class="summary-container">
            <div class="stat-card">
                <div class="stat-header">
                    <i class="fas fa-box-open" style="color: #E68C36; font-size: 24px;"></i>
                    <span>Penjualan Fisik</span>
                </div>
                <table style="border:none;">
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding:10px 0; color:#666;">Elegant</td>
                        <td style="padding:10px 0; font-weight:bold; text-align:center;"><?php echo $stats['Fisik']['Elegant']['qty']; ?></td>
                        <td style="padding:10px 0; font-weight:bold; text-align:right;">Rp <?php echo number_format($stats['Fisik']['Elegant']['income']); ?></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding:10px 0; color:#666;">Exclusive</td>
                        <td style="padding:10px 0; font-weight:bold; text-align:center;"><?php echo $stats['Fisik']['Exclusive']['qty']; ?></td>
                        <td style="padding:10px 0; font-weight:bold; text-align:right;">Rp <?php echo number_format($stats['Fisik']['Exclusive']['income']); ?></td>
                    </tr>
                </table>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <i class="fas fa-laptop-code" style="color: #3498db; font-size: 24px;"></i>
                    <span>Penjualan Digital</span>
                </div>
                <table style="border:none;">
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding:10px 0; color:#666;">Elegant</td>
                        <td style="padding:10px 0; font-weight:bold; text-align:center;"><?php echo $stats['Digital']['Elegant']['qty']; ?></td>
                        <td style="padding:10px 0; font-weight:bold; text-align:right;">Rp <?php echo number_format($stats['Digital']['Elegant']['income']); ?></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding:10px 0; color:#666;">Exclusive</td>
                        <td style="padding:10px 0; font-weight:bold; text-align:center;"><?php echo $stats['Digital']['Exclusive']['qty']; ?></td>
                        <td style="padding:10px 0; font-weight:bold; text-align:right;">Rp <?php echo number_format($stats['Digital']['Exclusive']['income']); ?></td>
                    </tr>
                </table>
            </div>
        </div>

    </div>
</body>
</html>
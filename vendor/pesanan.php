<?php
session_start();
include '../config.php';

if (!isset($_SESSION['vendor_status'])) {
    header("Location: index.php");
    exit;
}

// UPDATE STATUS OLEH VENDOR
if(isset($_POST['update_status'])){
    $id_order = $_POST['order_id'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id='$id_order'");
    echo "<script>alert('Status Updated'); window.location='pesanan.php';</script>";
}

// QUERY: HANYA ORDER FISIK
// Catatan: Sebaiknya tambahkan filter "AND templates.vendor_id = '$_SESSION[vendor_id]'" 
// agar vendor hanya melihat pesanannya sendiri. Tapi saya ikuti kode asli Anda dulu.
$query = "SELECT orders.*, users.nama as nama_pelanggan, templates.nama_produk, templates.gambar 
          FROM orders 
          JOIN users ON orders.user_id = users.id
          JOIN templates ON orders.template_id = templates.id
          WHERE orders.kategori_pesanan = 'Fisik' 
          ORDER BY orders.id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Vendor Dashboard - Invity</title>
    <link rel="stylesheet" href="../admin/style.css">
    <style>
        .vendor-badge { background: #E68C36; color: white; padding: 5px 10px; border-radius: 5px; font-size: 12px; }
        
        /* Sidebar Flexbox Layout */
        .sidebar-vendor { 
            width: 250px; 
            background: white; 
            height: 100vh; 
            position: fixed; 
            border-right: 1px solid #ddd; 
            padding: 20px;
            display: flex;            
            flex-direction: column;    
            justify-content: space-between; 
        }
        
        .menu-bottom {
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        
        .logout-link {
            display: block;
            color: #d32f2f; 
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
        }
        .logout-link:hover { color: #b71c1c; }

        /* Style Tombol Chat Baru */
        .btn-chat {
            display: inline-block;
            background-color: #075e54; /* Warna Hijau Chat */
            color: white;
            text-decoration: none;
            padding: 8px 10px;
            border-radius: 5px;
            font-size: 12px;
            margin-top: 5px;
            width: 100%; 
            text-align: center;
            box-sizing: border-box;
            transition: 0.2s;
        }
        .btn-chat:hover {
            background-color: #054c44;
        }
    </style>
</head>
<body style="background: #f4f6f9;">

    <div class="sidebar-vendor">
        
        <div class="menu-top">
            <h2 class="brand" style="margin-bottom: 30px;">INVITY <span style="font-size: 14px; color: #666;">Vendor</span></h2>
            
            <a href="pesanan.php" class="menu-item active" style="background:#f4f4f4; color:#333; display:block; padding:10px; border-radius:5px; text-decoration:none; font-weight:bold;">
                📦 Daftar Cetak
            </a>
        </div>
        
        <div class="menu-bottom">
            <a href="logout.php" class="logout-link">
                🚪 Logout
            </a>

            <div>
                <small style="color:#888;">Login sebagai:</small><br>
                <b style="color:#333; font-size:14px;"><?php echo isset($_SESSION['vendor_nama']) ? $_SESSION['vendor_nama'] : 'Vendor'; ?></b>
            </div>
        </div>

    </div>

    <div class="main-content" style="margin-left: 250px;">
        <h2 class="page-title">Daftar Pesanan Cetak (Fisik)</h2>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID Order</th>
                        <th>Tgl</th>
                        <th>File/Desain</th>
                        <th>Detail Cetak</th>
                        <th>Alamat Kirim</th>
                        <th>Status Saat Ini</th>
                        <th>Aksi</th> </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td><?php echo $row['tanggal']; ?></td>
                        <td>
                            <b><?php echo $row['nama_produk']; ?></b><br>
                            <small><?php echo $row['paket']; ?></small>
                        </td>
                        <td>
                            Jumlah: <b><?php echo $row['jumlah']; ?> lembar</b>
                        </td>
                        <td style="font-size: 12px; max-width: 200px;">
                            <?php echo $row['alamat_pengiriman']; ?>
                        </td>
                        <td>
                            <span class="vendor-badge"><?php echo $row['status']; ?></span>
                        </td>
                        <td width="160"> <form action="" method="POST" style="display: flex; gap: 5px; margin-bottom: 5px;">
                                <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                <select name="status" style="padding: 5px; border-radius: 5px; width: 100px;">
                                    <option value="Dalam Proses" <?php if($row['status']=='Dalam Proses') echo 'selected'; ?>>Proses</option>
                                    <option value="Sedang Dicetak" <?php if($row['status']=='Sedang Dicetak') echo 'selected'; ?>>Cetak</option>
                                    <option value="Dalam Pengiriman" <?php if($row['status']=='Dalam Pengiriman') echo 'selected'; ?>>Kirim</option>
                                </select>
                                <button type="submit" name="update_status" style="background: #333; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer;">OK</button>
                            </form>

                            <a href="chat_room.php?order_id=<?php echo $row['id']; ?>" class="btn-chat">
                                💬 Chat Admin
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
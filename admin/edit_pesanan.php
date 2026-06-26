<?php
include '../config.php';

// Cek ID di URL
if(!isset($_GET['id'])){
    header("Location: pesanan.php");
    exit;
}

$id = $_GET['id'];

// PROSES UPDATE STATUS
if(isset($_POST['update_status'])){
    $status_baru = $_POST['status'];
    
    $query_update = "UPDATE orders SET status = '$status_baru' WHERE id = '$id'";
    if(mysqli_query($conn, $query_update)){
        echo "<script>alert('Status berhasil diperbarui!'); window.location='pesanan.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// AMBIL DATA PESANAN SEKARANG
$query = "SELECT orders.*, users.nama FROM orders 
          JOIN users ON orders.user_id = users.id 
          WHERE orders.id = '$id'";
$data = mysqli_fetch_assoc(mysqli_query($conn, $query));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Status Pesanan - Invity</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <h2 class="page-title">Edit Status Pesanan #<?php echo $data['id']; ?></h2>
        
        <div class="form-container">
            <div style="background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #eee;">
                <p><strong>Pelanggan:</strong> <?php echo $data['nama']; ?></p>
                <p><strong>Tanggal Order:</strong> <?php echo $data['tanggal']; ?></p>
                <p><strong>Total:</strong> Rp <?php echo number_format($data['total_harga']); ?></p>
                <p><strong>Status Saat Ini:</strong> <span style="font-weight:bold; color:blue;"><?php echo $data['status']; ?></span></p>
            </div>

            <form action="" method="POST">
                <label class="form-label">Pilih Status Baru</label>
                <select name="status" class="form-control">
                    <option value="Dalam Proses" <?php if($data['status']=='Dalam Proses') echo 'selected'; ?>>Dalam Proses</option>
                    <option value="Dalam Pengiriman" <?php if($data['status']=='Dalam Pengiriman') echo 'selected'; ?>>Dalam Pengiriman</option>
                    <option value="Selesai" <?php if($data['status']=='Selesai') echo 'selected'; ?>>Selesai</option>
                </select>

                <div style="margin-top: 20px;">
                    <button type="submit" name="update_status" class="btn-save">Simpan Perubahan</button>
                    <a href="pesanan.php" class="btn-reset" style="text-decoration: none;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
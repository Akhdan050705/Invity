<?php
session_start();
include 'config.php'; // Sesuaikan nama file koneksi kamu
include 'config_api.php';

// Cek Login
if (!isset($_SESSION['user_status'])) {
    header("Location: login_user.php");
    exit;
}

// Cek ID Order
if (!isset($_GET['id'])) {
    header("Location: riwayat_pesanan.php");
    exit;
}

$id_order = $_GET['id'];
$user_id = $_SESSION['user_id'];

// QUERY YANG DIPERBAIKI (JOIN)
// Kita ambil data produk juga agar bisa ditampilkan gambarnya
$query = "SELECT orders.*, templates.nama_produk, templates.gambar 
          FROM orders 
          JOIN templates ON orders.template_id = templates.id 
          WHERE orders.id = '$id_order' AND orders.user_id = '$user_id'";
$data_order = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($data_order);

if (!$data) {
    echo "<script>alert('Pesanan tidak ditemukan!'); window.location='riwayat_pesanan.php';</script>";
    exit;
}

// Hitung total bayar
$total_bayar = $data['total_harga'] + $data['ongkir'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pembayaran - Invity</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script type="text/javascript"
      src="<?php echo MT_IS_PRODUCTION ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js'; ?>"
      data-client-key="<?php echo MT_CLIENT_KEY; ?>"></script>

    <style>
        * { box-sizing: border-box; font-family: 'Inter', sans-serif; }
        
        body {
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .payment-card {
            background: white;
            width: 100%;
            max-width: 450px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
            position: relative;
        }

        .card-header {
            background: #434343;
            padding: 20px;
            text-align: center;
            color: white;
        }

        .card-header h2 { margin: 0; font-size: 18px; font-weight: 600; }
        .order-id { font-size: 13px; opacity: 0.8; margin-top: 5px; }

        .card-body { padding: 30px; }

        /* Product Info */
        .product-summary {
            display: flex;
            gap: 15px;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px dashed #ddd;
        }

        .product-img {
            width: 70px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        .product-details h3 { margin: 0 0 5px 0; font-size: 16px; color: #333; }
        .product-details p { margin: 0; font-size: 13px; color: #666; }

        /* Cost Breakdown */
        .cost-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
            color: #555;
        }

        .cost-row.total {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            font-size: 18px;
            font-weight: 700;
            color: #333;
        }

        .price-tag { color: #E68C36; }

        /* Button */
        .btn-pay {
            background-color: #E68C36;
            color: white;
            border: none;
            width: 100%;
            padding: 15px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 25px;
            box-shadow: 0 4px 15px rgba(230, 140, 54, 0.3);
        }

        .btn-pay:hover {
            background-color: #d67c29;
            transform: translateY(-2px);
        }

        .status-badge {
            display: block;
            text-align: center;
            padding: 15px;
            background: #e8f5e9;
            color: #2e7d32;
            border-radius: 10px;
            font-weight: bold;
            margin-top: 20px;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #888;
            text-decoration: none;
            font-size: 13px;
        }
        .back-link:hover { color: #333; }

    </style>
</head>
<body>

    <div class="payment-card">
        <div class="card-header">
            <h2>Konfirmasi Pembayaran</h2>
            <div class="order-id">Order ID: #<?php echo $data['id']; ?></div>
        </div>

        <div class="card-body">
            <div class="product-summary">
                <img src="uploads/<?php echo $data['gambar']; ?>" alt="Produk" class="product-img">
                <div class="product-details">
                    <h3><?php echo $data['nama_produk']; ?></h3>
                    <p>Paket: <b><?php echo $data['paket']; ?></b></p>
                    <p>Tipe: <?php echo $data['kategori_pesanan']; ?></p>
                    <?php if($data['kategori_pesanan'] == 'Fisik'): ?>
                        <p>Qty: <?php echo $data['jumlah']; ?> pcs</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="cost-row">
                <span>Subtotal Produk</span>
                <span>Rp <?php echo number_format($data['total_harga']); ?></span>
            </div>
            
            <div class="cost-row">
                <span>Ongkos Kirim</span>
                <span>Rp <?php echo number_format($data['ongkir']); ?></span>
            </div>

            <div class="cost-row total">
                <span>Total Tagihan</span>
                <span class="price-tag">Rp <?php echo number_format($total_bayar); ?></span>
            </div>

            <?php if($data['status'] == 'Menunggu Pembayaran'): ?>
                <button id="pay-button" class="btn-pay">BAYAR SEKARANG &rarr;</button>
            <?php else: ?>
                <div class="status-badge">
                    Status: <?php echo $data['status']; ?>
                </div>
            <?php endif; ?>

            <a href="riwayat_pesanan.php" class="back-link">Batal & Kembali ke Riwayat Pesanan</a>
        </div>
    </div>

    <script type="text/javascript">
      var payButton = document.getElementById('pay-button');
      if(payButton){
          payButton.onclick = function () {
            
            // Trigger Snap Popup
            window.snap.pay('<?php echo $data['snap_token']; ?>', {
              
              // 1. PEMBAYARAN SUKSES
              onSuccess: function(result){
                // Redirect ke file checker untuk verifikasi server-side & update database
                Swal.fire({
                    title: 'Pembayaran Diproses!',
                    text: 'Sedang memverifikasi pembayaran...',
                    icon: 'info',
                    showConfirmButton: false,
                    allowOutsideClick: false
                });
                
                // Redirect membawa ID internal & ID Midtrans
                window.location = "cek_pembayaran.php?id=<?php echo $id_order; ?>&order_id=" + result.order_id;
              },

              // 2. PEMBAYARAN PENDING (User tutup popup tapi belum bayar)
              onPending: function(result){
                Swal.fire('Menunggu Pembayaran', 'Silakan selesaikan pembayaran Anda.', 'warning')
                .then(() => {
                    window.location = "riwayat_pesanan.php";
                });
              },

              // 3. PEMBAYARAN GAGAL
              onError: function(result){
                Swal.fire('Pembayaran Gagal', 'Terjadi kesalahan saat memproses pembayaran.', 'error')
                .then(() => {
                    location.reload();
                });
              },
              
              // 4. POPUP DITUTUP TANPA BAYAR
              onClose: function(){
                Swal.fire('Dibatalkan', 'Anda menutup popup tanpa menyelesaikan pembayaran.', 'question');
              }
            });
          };
      }
    </script>

</body>
</html>
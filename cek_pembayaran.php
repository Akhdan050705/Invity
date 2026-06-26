<?php
session_start();
include 'config.php';
include 'config_api.php';

// Pastikan ada parameter ID dari URL
if (!isset($_GET['id']) || !isset($_GET['order_id'])) {
    header("Location: index.php");
    exit;
}

$internal_id = $_GET['id'];       // ID Database (Angka, misal: 10)
$midtrans_id = $_GET['order_id']; // ID Midtrans (String, misal: INV-172938...)

// 1. SIAPKAN URL API MIDTRANS (Cek Status)
$url_api = MT_IS_PRODUCTION 
    ? "https://api.midtrans.com/v2/$midtrans_id/status" 
    : "https://api.sandbox.midtrans.com/v2/$midtrans_id/status";

// 2. KIRIM REQUEST KE MIDTRANS (Cek status real-time)
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url_api);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
    'Authorization: Basic ' . base64_encode(MT_SERVER_KEY . ':') // Server Key dari Config
]);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

// 3. LOGIKA UPDATE DATABASE
// Status 'settlement' = Sukses (VA, E-Wallet)
// Status 'capture'    = Sukses (Kartu Kredit)
if (isset($data['transaction_status']) && 
   ($data['transaction_status'] == 'settlement' || $data['transaction_status'] == 'capture')) {
    
    // Update status jadi 'Dalam Proses'
    $query = "UPDATE orders SET status = 'Dalam Proses' WHERE id = '$internal_id'";
    mysqli_query($conn, $query);

    // Redirect ke halaman detail pesanan dengan pesan sukses
    echo "<script>
        alert('Pembayaran Berhasil Terverifikasi! Pesanan sedang diproses.');
        window.location = 'detail_pesanan.php?id=$internal_id';
    </script>";

} elseif (isset($data['transaction_status']) && $data['transaction_status'] == 'pending') {
    
    // Jika masih pending
    echo "<script>
        alert('Pembayaran belum selesai. Silakan selesaikan pembayaran.');
        window.location = 'bayar.php?id=$internal_id';
    </script>";

} else {
    // Jika gagal/expire/cancel
    echo "<script>
        alert('Status pembayaran: " . ($data['transaction_status'] ?? 'Gagal') . "');
        window.location = 'riwayat_pesanan.php';
    </script>";
}
?>
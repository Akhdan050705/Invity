<?php
// FILE: proses_bayar.php
session_start();
include 'config.php';
include 'config_api.php';

// Set Header agar browser tahu ini respon JSON
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. TANGKAP DATA
    $user_id = $_SESSION['user_id'];
    $template_id = $_POST['template_id'];
    $tipe = $_POST['tipe'];
    $paket = $_POST['paket'];
    $jumlah = $_POST['jumlah'];
    
    $nama_pemesan = $_POST['nama_pemesan'];
    $no_wa = $_POST['no_wa'];
    $harga_barang = $_POST['total_harga'];
    
    // Ongkir & Grand Total
    $ongkir = isset($_POST['ongkir_value']) ? $_POST['ongkir_value'] : 0;
    $grand_total = $harga_barang + $ongkir;
    
    // Alamat
    if ($tipe == 'Fisik') {
        $alamat = $_POST['alamat'];
        $nama_kota = $_POST['nama_kota'];
        $kode_pos = $_POST['kode_pos'];
        $kurir = $_POST['kurir'];
        $kota_id = $_POST['kota_id'];
        $alamat_pengiriman = "$alamat, $nama_kota, Kode Pos $kode_pos (Kurir: $kurir) | Penerima: $nama_pemesan ($no_wa)";
    } else {
        $alamat_pengiriman = "Digital (WA: $no_wa)";
        $kota_id = 0;
        $kurir = "-";
    }

    $tanggal = date('Y-m-d');
    // Kita buat ID Order DB dulu agar bisa dipakai untuk Order ID Midtrans
    // Tapi karena AUTO_INCREMENT, kita generate string unik dulu
    $order_id_midtrans = "INV-" . time() . "-" . rand(100,999); 

    // 2. REQUEST TOKEN MIDTRANS
    $snap_token = null;
    
    try {
        $transaction_details = [
            'order_id' => $order_id_midtrans,
            'gross_amount' => $grand_total, 
        ];

        $customer_details = [
            'first_name' => $nama_pemesan,
            'email' => $_SESSION['user_email'], // Pastikan session email ada
            'phone' => $no_wa,
        ];

        $midtrans_params = [
            'transaction_details' => $transaction_details,
            'customer_details' => $customer_details,
        ];

        // cURL ke Midtrans
        $url = MT_IS_PRODUCTION 
            ? 'https://app.midtrans.com/snap/v1/transactions' 
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($midtrans_params));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Basic ' . base64_encode(MT_SERVER_KEY . ':')
        ]);
        
        $result = curl_exec($ch);
        curl_close($ch);
        
        $response = json_decode($result, true);
        $snap_token = $response['token'] ?? null;

    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal koneksi Midtrans']);
        exit;
    }

    if(!$snap_token) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal generate Token Midtrans']);
        exit;
    }

    // 3. SIMPAN KE DATABASE
    $query = "INSERT INTO orders 
              (user_id, template_id, tanggal, total_harga, ongkir, kategori_pesanan, paket, jumlah, alamat_pengiriman, kota_id, kurir, status, snap_token) 
              VALUES 
              ('$user_id', '$template_id', '$tanggal', '$harga_barang', '$ongkir', '$tipe', '$paket', '$jumlah', '$alamat_pengiriman', '$kota_id', '$kurir', 'Menunggu Pembayaran', '$snap_token')";

    if (mysqli_query($conn, $query)) {
        $last_id = mysqli_insert_id($conn);
        
        // BERHASIL: Kirim Token & ID ke Javascript
        echo json_encode([
            'status' => 'success',
            'snap_token' => $snap_token,
            'order_id_db' => $last_id,
            'order_id_midtrans' => $order_id_midtrans
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . mysqli_error($conn)]);
    }
}
?>
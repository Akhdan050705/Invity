<?php
// MATIKAN ERROR REPORTING AGAR TIDAK MERUSAK JSON
error_reporting(0); 
ini_set('display_errors', 0);

include 'config_api.php';

$type = isset($_GET['type']) ? $_GET['type'] : '';

function callRajaOngkir($endpoint, $postData = null) {
    $curl = curl_init();
    $url = RO_BASE_URL . $endpoint;

    $options = [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_HTTPHEADER => [
            "key: " . RO_API_KEY, // API Key v2 (Komerce)
            "content-type: application/x-www-form-urlencoded"
        ],
    ];

    if ($postData) {
        $options[CURLOPT_CUSTOMREQUEST] = "POST";
        $options[CURLOPT_POSTFIELDS] = http_build_query($postData);
    } else {
        $options[CURLOPT_CUSTOMREQUEST] = "GET";
    }

    curl_setopt_array($curl, $options);
    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) return json_encode(['meta' => ['code' => 500, 'message' => 'cURL Error: ' . $err]]);
    return $response;
}

// Set Header JSON agar browser tahu ini data JSON
header('Content-Type: application/json');

// 1. AMBIL PROVINSI
if ($type == 'province') {
    echo callRajaOngkir("/destination/province");
}

// 2. AMBIL KOTA
if ($type == 'city') {
    $province_id = isset($_GET['prov_id']) ? $_GET['prov_id'] : '';
    echo callRajaOngkir("/destination/city/" . $province_id);
}

// 3. AMBIL KECAMATAN (DISTRICT)
if ($type == 'district') {
    $city_id = isset($_GET['city_id']) ? $_GET['city_id'] : '';
    echo callRajaOngkir("/destination/district/" . $city_id);
}

// 4. HITUNG ONGKIR (POST)
if ($type == 'cost') {
    // Validasi input agar tidak error undefined key
    if (!isset($_POST['destination']) || !isset($_POST['courier'])) {
        echo json_encode(['meta' => ['code' => 400, 'message' => 'Data tujuan atau kurir tidak lengkap']]);
        exit;
    }

    $destination = $_POST['destination']; // ID Kecamatan
    $courier = $_POST['courier'];
    $weight = 1000; 

    // Payload Komerce v2 (Wajib Origin & Destination District)
    $data = [
        'origin' => 1391,       // Pastikan ini ID Kecamatan Toko Anda
        'originType' => 'district',
        'destination' => $destination,
        'destinationType' => 'district',
        'weight' => $weight,
        'courier' => $courier
    ];
    
    echo callRajaOngkir("/calculate/district/domestic-cost", $data);
}
?>
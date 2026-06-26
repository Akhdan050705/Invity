<?php
session_start();
include '../config.php'; 

// --- 1. LOGIKA UTAMA (TIDAK BERUBAH DARI YANG SUDAH BERHASIL) ---

// Cek Login
if (!isset($_SESSION['vendor_status'])) {
    header("Location: index.php"); 
    exit;
}

// Auto-detect Vendor ID
if (!isset($_SESSION['vendor_id'])) {
    $nama_vendor = $_SESSION['vendor_nama'];
    // Sesuaikan nama tabel 'vendors' dan kolom 'nama_vendor' sesuai database Anda
    $q_cari = mysqli_query($conn, "SELECT id FROM vendors WHERE nama_vendor = '$nama_vendor'"); 
    if ($d_cari = mysqli_fetch_assoc($q_cari)) {
        $_SESSION['vendor_id'] = $d_cari['id'];
        $vendor_id = $d_cari['id'];
    } else {
        $vendor_id = 0; 
    }
} else {
    $vendor_id = $_SESSION['vendor_id'];
}

// Validasi URL
if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    echo "<script>alert('Order ID tidak ditemukan!'); window.location='pesanan.php';</script>";
    exit;
}
$order_id = $_GET['order_id'];

// Cek Akses
$query_cek = "SELECT orders.id, templates.vendor_id as owner_id, templates.nama_produk, orders.status 
              FROM orders 
              JOIN templates ON orders.template_id = templates.id 
              WHERE orders.id = '$order_id'";
              
$cek_akses = mysqli_query($conn, $query_cek);
$data_order = mysqli_fetch_assoc($cek_akses);

if (!$data_order) die("<h3>Error: Data Order tidak ditemukan.</h3>");
if ($data_order['owner_id'] != $vendor_id) {
    echo "<script>alert('Akses Ditolak! Produk ini bukan milik Anda.'); window.location='pesanan.php';</script>";
    exit;
}

// Kirim Pesan
if (isset($_POST['kirim'])) {
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    if(!empty(trim($pesan))){
        $query_kirim = "INSERT INTO chat_messages (order_id, message, sender_role) VALUES ('$order_id', '$pesan', 'vendor')";
        mysqli_query($conn, $query_kirim);
    }
    header("Location: chat_room.php?order_id=$order_id");
    exit;
}

// Ambil Pesan
$q_chat = mysqli_query($conn, "SELECT * FROM chat_messages WHERE order_id = '$order_id' ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Admin - Order #<?php echo $order_id; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* --- RESET & BASE STYLES --- */
        * { box-sizing: border-box; }
        body { 
            margin: 0; 
            font-family: 'Inter', sans-serif; 
            background-color: #f0f2f5; 
            height: 100vh;
            display: flex;
            justify-content: center;
        }

        /* --- CONTAINER UTAMA (LAYAR HP/CHAT) --- */
        .chat-container { 
            width: 100%;
            max-width: 600px; /* Batas lebar agar rapi di desktop */
            background: #fff; 
            display: flex; 
            flex-direction: column; 
            height: 100%;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
            position: relative;
        }

        /* --- HEADER MODERN --- */
        .chat-header { 
            background: linear-gradient(135deg, #E68C36, #d87622); /* Gradient Vendor Orange */
            padding: 15px 20px; 
            display: flex; 
            align-items: center; 
            gap: 15px; 
            color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 10;
        }

        .btn-back { 
            color: white; 
            text-decoration: none; 
            font-size: 18px; 
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: 0.2s;
            background: rgba(255,255,255,0.15);
        }
        .btn-back:hover { background: rgba(255,255,255,0.3); }

        .header-info h2 { margin: 0; font-size: 16px; font-weight: 600; }
        .header-info p { margin: 2px 0 0; font-size: 12px; opacity: 0.9; font-weight: 400; }
        
        .header-status {
            margin-left: auto;
            background: rgba(255,255,255,0.2);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 500;
        }

        /* --- AREA CHAT (SCROLLABLE) --- */
        .chat-box { 
            flex: 1; 
            overflow-y: auto; 
            padding: 20px; 
            background-color: #eef1f5; 
            /* Pattern Background Halus (Opsional) */
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 20px 20px;
            display: flex; 
            flex-direction: column; 
            gap: 8px; 
        }

        /* --- BUBBLE CHAT --- */
        .message-row {
            display: flex;
            flex-direction: column;
            max-width: 80%;
            margin-bottom: 5px;
        }

        .message-bubble { 
            padding: 12px 16px; 
            border-radius: 16px; 
            font-size: 14px; 
            line-height: 1.5; 
            position: relative; 
            word-wrap: break-word;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        
        .message-info {
            font-size: 11px;
            margin-bottom: 4px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Vendor (Saya) -> Kanan */
        .message-row.me { 
            align-self: flex-end; 
            align-items: flex-end;
        }
        .message-row.me .message-bubble { 
            background-color: #E68C36; /* Warna Vendor */
            color: white; 
            border-bottom-right-radius: 4px; /* Efek sudut */
        }
        .message-row.me .message-time { color: rgba(255,255,255,0.8); }

        /* Admin/User (Orang Lain) -> Kiri */
        .message-row.other { 
            align-self: flex-start; 
            align-items: flex-start;
        }
        .message-row.other .message-bubble { 
            background-color: white; 
            color: #333; 
            border-bottom-left-radius: 4px; /* Efek sudut */
        }
        .message-row.other .message-time { color: #999; }

        .message-time { 
            font-size: 10px; 
            text-align: right; 
            margin-top: 5px; 
            display: block;
        }

        /* --- INPUT AREA --- */
        .input-area { 
            background: #fff; 
            padding: 15px 20px; 
            border-top: 1px solid #eee; 
            display: flex; 
            align-items: center; 
            gap: 12px; 
        }
        
        .input-wrapper {
            flex: 1;
            position: relative;
        }

        .input-text { 
            width: 100%;
            padding: 14px 20px; 
            padding-right: 50px;
            border-radius: 30px; 
            border: 1px solid #ddd; 
            outline: none; 
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            background: #f9f9f9;
            transition: 0.3s;
        }
        .input-text:focus { border-color: #E68C36; background: #fff; }

        .send-btn { 
            background: #E68C36; 
            color: white; 
            border: none; 
            width: 45px; 
            height: 45px; 
            border-radius: 50%; 
            cursor: pointer; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            font-size: 18px; 
            transition: transform 0.2s;
            box-shadow: 0 4px 10px rgba(230, 140, 54, 0.3);
        }
        .send-btn:hover { transform: scale(1.05); background: #d87622; }
        /* --- DATE DIVIDER STYLE --- */
        .date-divider {
            text-align: center;
            margin: 20px 0;
            position: relative;
            z-index: 1;
        }

        .date-divider span {
            background-color: #e0f7fa; /* Warna latar biru muda lembut */
            color: #555;
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <div class="chat-container">
        
        <div class="chat-header">
            <a href="pesanan.php" class="btn-back">
                <i class="fas fa-arrow-left"></i>
            </a>
            
            <div style="position: relative;">
                <div style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                    A
                </div>
                <div style="width: 10px; height: 10px; background: #2ecc71; border-radius: 50%; position: absolute; bottom: 0; right: 0; border: 2px solid #E68C36;"></div>
            </div>

            <div class="header-info">
                <h2>Admin Invity</h2>
                <p>Diskusi Produk: <?php echo substr($data_order['nama_produk'], 0, 20); ?>...</p>
            </div>

            <div class="header-status">
                <?php echo $data_order['status']; ?>
            </div>
        </div>

        <div class="chat-box" id="chatBox">
            <?php 
            if(mysqli_num_rows($q_chat) > 0) {
                
                $last_date = '';

                while($chat = mysqli_fetch_assoc($q_chat)) {
                    // --- LOGIKA TANGGAL ---
                    $msg_date = date('Y-m-d', strtotime($chat['created_at']));
                    if($msg_date != $last_date){
                        if($msg_date == date('Y-m-d')) $tampil_tanggal = "Hari Ini";
                        elseif($msg_date == date('Y-m-d', strtotime("-1 days"))) $tampil_tanggal = "Kemarin";
                        else $tampil_tanggal = date('d M Y', strtotime($msg_date));
                        
                        // Style inline untuk vendor agar aman jika css belum load
                        echo "<div style='text-align:center; margin:15px 0;'><span style='background:#fff9c4; color:#777; padding:5px 10px; border-radius:10px; font-size:10px; font-weight:bold;'>$tampil_tanggal</span></div>";
                        $last_date = $msg_date;
                    }
                    // -----------------------

                    $is_me = ($chat['sender_role'] == 'vendor');
                    $css_row = $is_me ? 'me' : 'other';
                    
                    $sender_name = "Anda";
                    $icon = "";
                    if(!$is_me) {
                        if($chat['sender_role'] == 'admin') { 
                            $sender_name = "Admin"; 
                            $icon = "<i class='fas fa-headset' style='color:#007bff'></i>";
                        }
                        elseif($chat['sender_role'] == 'user') { 
                            $sender_name = "Customer"; 
                            $icon = "<i class='fas fa-user' style='color:#555'></i>";
                        }
                    }
                    $waktu = isset($chat['created_at']) ? date('H:i', strtotime($chat['created_at'])) : '';
                    ?>

                    <div class="message-row <?php echo $css_row; ?>">
                        <?php if(!$is_me): ?>
                            <div class="message-info">
                                <?php echo $icon . " " . $sender_name; ?>
                            </div>
                        <?php endif; ?>

                        <div class="message-bubble">
                            <?php echo nl2br(htmlspecialchars($chat['message'])); ?>
                            <span class="message-time"><?php echo $waktu; ?></span>
                        </div>
                    </div>

                    <?php
                }
            } else {
                echo '<div style="text-align:center; padding:40px 20px; color:#888;">Belum ada percakapan.</div>';
            }
            ?>
        </div>

        <form method="POST" action="" class="input-area">
            <input type="text" name="pesan" class="input-text" placeholder="Ketik pesan..." required autocomplete="off">
            <button type="submit" name="kirim" class="send-btn">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>

    </div>

    <script>
        // Auto scroll ke bawah
        var chatBox = document.getElementById("chatBox");
        if(chatBox) chatBox.scrollTop = chatBox.scrollHeight;
    </script>

</body>
</html>
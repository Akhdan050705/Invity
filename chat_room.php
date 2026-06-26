<?php
session_start();
include 'config.php';

// 1. Cek Login User
if (!isset($_SESSION['user_status'])) {
    header("Location: login_user.php");
    exit;
}

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user_id'];

// 2. Validasi Keamanan: Pastikan user hanya bisa lihat chat order miliknya sendiri
$cek_order = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$order_id' AND user_id = '$user_id'");
if (mysqli_num_rows($cek_order) == 0) {
    echo "<script>alert('Anda tidak memiliki akses ke pesanan ini!'); window.location='riwayat_pesanan.php';</script>";
    exit;
}

// 3. PROSES KIRIM PESAN (User)
if (isset($_POST['kirim'])) {
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    
    // Simpan dengan sender_role = 'user'
    $query_kirim = "INSERT INTO chat_messages (order_id, message, sender_role) VALUES ('$order_id', '$pesan', 'user')";
    mysqli_query($conn, $query_kirim);
    
    // Refresh halaman
    header("Location: chat_room.php?order_id=$order_id");
    exit;
}

// 4. AMBIL DATA PESAN
// Urutkan berdasarkan ID agar pesan lama di atas, pesan baru di bawah
$q_chat = mysqli_query($conn, "SELECT * FROM chat_messages WHERE order_id = '$order_id' ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Admin - Order #<?php echo $order_id; ?></title>
    <style>
        /* Reset & Layout */
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #e5ddd5; }
        .chat-container { display: flex; flex-direction: column; height: 100vh; max-width: 600px; margin: 0 auto; background: #fff; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        
        /* Header */
        .chat-header { background-color: #075e54; color: white; padding: 15px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); z-index: 10; }
        .back-btn { color: white; text-decoration: none; font-size: 24px; }
        .admin-info h3 { margin: 0; font-size: 16px; }
        .admin-info p { margin: 2px 0 0; font-size: 12px; opacity: 0.8; }
        
        /* Area Chat */
        .chat-box { flex: 1; overflow-y: auto; padding: 20px; background-color: #efe7dd; background-image: url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png'); /* Background ala WA */ display: flex; flex-direction: column; gap: 8px; }
        
        /* Bubble Chat Logic */
        .message { padding: 8px 12px; border-radius: 8px; max-width: 75%; font-size: 14px; line-height: 1.4; position: relative; box-shadow: 0 1px 2px rgba(0,0,0,0.1); word-wrap: break-word; }
        
        /* Jika Pengirim = USER (Saya) -> Kanan, Hijau */
        .message.user { align-self: flex-end; background-color: #dcf8c6; color: #333; border-top-right-radius: 0; }
        
        /* Jika Pengirim = ADMIN (Dia) -> Kiri, Putih */
        .message.admin { align-self: flex-start; background-color: #fff; color: #333; border-top-left-radius: 0; }
        
        .msg-time { display: block; font-size: 10px; color: #999; text-align: right; margin-top: 4px; }
        
        /* Input Area */
        .input-area { background: #f0f0f0; padding: 10px; display: flex; align-items: center; gap: 10px; }
        .input-text { flex: 1; padding: 12px 15px; border-radius: 25px; border: none; outline: none; font-size: 15px; }
        .send-btn { background: #075e54; color: white; border: none; width: 45px; height: 45px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 18px; transition: 0.2s; }
        .send-btn:hover { background: #054c44; transform: scale(1.05); }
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
            <a href="detail_pesanan.php?id=<?php echo $order_id; ?>" class="back-btn">&larr;</a>
            <div class="admin-info">
                <h3>Admin Invity</h3>
                <p>Diskusi Order #<?php echo $order_id; ?></p>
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
                        
                        echo "<div style='text-align:center; margin:15px 0;'><span style='background:#e1f5fe; color:#555; padding:5px 10px; border-radius:10px; font-size:10px; font-weight:bold;'>$tampil_tanggal</span></div>";
                        $last_date = $msg_date;
                    }
                    // -----------------------

                    $tipe_bubble = ($chat['sender_role'] == 'user') ? 'user' : 'admin';
                    $waktu = isset($chat['created_at']) ? date('H:i', strtotime($chat['created_at'])) : '';
                    ?>
                    
                    <div class="message <?php echo $tipe_bubble; ?>">
                        <?php echo nl2br(htmlspecialchars($chat['message'])); ?>
                        <span class="msg-time"><?php echo $waktu; ?></span>
                    </div>
                    
                    <?php
                }
            } else {
                echo '<div style="text-align:center; padding:20px; color:#888; font-size:12px;">Belum ada pesan.</div>';
            }
            ?>
        </div>

        <form method="POST" action="" class="input-area">
            <input type="text" name="pesan" class="input-text" placeholder="Ketik pesan..." required autocomplete="off">
            <button type="submit" name="kirim" class="send-btn">➤</button>
        </form>
    </div>

    <script>
        // Auto scroll ke bawah saat halaman dibuka
        var chatBox = document.getElementById("chatBox");
        chatBox.scrollTop = chatBox.scrollHeight;
    </script>

</body>
</html>
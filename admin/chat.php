<?php
session_start();
include '../config.php';
include 'cek_login.php';
include 'sidebar.php';

// --- LOGIK 1: KIRIM PESAN ---
if (isset($_POST['kirim_balasan'])) {
    $order_id = $_POST['order_id'];
    $user_id = $_POST['user_id']; // Kita butuh User ID untuk chat pra-sales (order_id=0)
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    
    // Simpan chat
    // Jika order_id 0, pastikan user_id tersimpan
    $query_kirim = "INSERT INTO chat_messages (order_id, user_id, message, sender_role, created_at) 
                    VALUES ('$order_id', '$user_id', '$pesan', 'admin', NOW())";
    mysqli_query($conn, $query_kirim);
    
    // Redirect kembali ke chat yang sama
    // Jika order_id 0, kita pakai parameter user_id di URL agar tetap unik
    if($order_id == 0) {
        header("Location: chat.php?user_id=$user_id");
    } else {
        header("Location: chat.php?order_id=$order_id");
    }
    exit;
}

// --- LOGIK 2: LIST SIDEBAR (GABUNGAN ORDER & PRA-SALES) ---
/*
   Kita perlu mengambil daftar unik user yang pernah chat.
   Ada 2 kemungkinan:
   1. User chat dari Order (order_id > 0)
   2. User chat dari Customize (order_id = 0)
   
   Query ini agak kompleks karena kita harus menggabungkan keduanya.
   Agar simpel dan performa terjaga, kita ambil dari tabel `chat_messages` lalu GROUP BY user_id.
*/

$query_list = "SELECT 
                cm.user_id,
                MAX(cm.order_id) as latest_order_id,
                u.nama as nama_pelanggan,
                (SELECT message FROM chat_messages WHERE user_id = cm.user_id ORDER BY id DESC LIMIT 1) as last_msg,
                MAX(cm.created_at) as last_time
               FROM chat_messages cm
               JOIN users u ON cm.user_id = u.id
               WHERE cm.sender_role != 'admin' OR cm.sender_role = 'admin' -- Ambil semua interaksi
               GROUP BY cm.user_id
               ORDER BY last_time DESC";

$result_list = mysqli_query($conn, $query_list);

// --- LOGIK 3: DETEKSI CHAT YANG AKTIF ---
$active_user_id = null;
$active_order_id = null;
$chat_target_name = ""; 
$chat_subtitle = "";
$result_chat = null;

// Cek parameter URL (prioritas user_id untuk menghandle chat tanpa order)
if (isset($_GET['user_id'])) {
    $active_user_id = $_GET['user_id'];
    // Cari order_id terakhir user ini (jika ada), atau set 0
    // Tapi untuk chat view, kita lebih baik load semua history chat user tersebut
    
} elseif (isset($_GET['order_id'])) {
    // Jika akses via order_id, cari user_id nya
    $oid = $_GET['order_id'];
    $q_u = mysqli_query($conn, "SELECT user_id FROM orders WHERE id='$oid'");
    if($r_u = mysqli_fetch_assoc($q_u)){
        $active_user_id = $r_u['user_id'];
    }
}

// JIKA ADA USER YANG DIPILIH
if ($active_user_id) {
    // Ambil Info User
    $q_user = mysqli_query($conn, "SELECT nama FROM users WHERE id='$active_user_id'");
    $d_user = mysqli_fetch_assoc($q_user);
    $chat_target_name = $d_user['nama'];
    
    // Cek apakah user ini punya order aktif?
    $q_cek_order = mysqli_query($conn, "SELECT id, status FROM orders WHERE user_id='$active_user_id' ORDER BY id DESC LIMIT 1");
    $d_order = mysqli_fetch_assoc($q_cek_order);
    
    if($d_order) {
        $active_order_id = $d_order['id']; // Gunakan ID order terbaru untuk reply
        $chat_subtitle = "Pelanggan • Order #" . $d_order['id'] . " (" . $d_order['status'] . ")";
    } else {
        $active_order_id = 0; // Belum ada order
        $chat_subtitle = "Calon Pelanggan (Bertanya Produk)";
    }

    // AMBIL SEMUA HISTORY CHAT USER INI (Baik yang ada order_id maupun 0)
    // Agar percakapan nyambung terus
    $query_chat = "SELECT * FROM chat_messages 
                   WHERE user_id = '$active_user_id' 
                   ORDER BY created_at ASC";
    $result_chat = mysqli_query($conn, $query_chat);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Chat User - Admin Panel</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    
    <div class="main-content">
        <div class="chat-container">
            
            <div class="chat-sidebar">
                <div class="chat-sidebar-header" style="background: #6c5ce7;"> 
                    <i class="fas fa-users"></i> Inbox Pelanggan
                </div>
                <div class="contact-list">
                    <?php if(mysqli_num_rows($result_list) > 0) : ?>
                        <?php while($row = mysqli_fetch_assoc($result_list)) : ?>
                            <?php 
                                $isAct = ($active_user_id == $row['user_id']) ? 'active' : '';
                                $preview_msg = substr($row['last_msg'], 0, 25) . '...';
                                
                                // Cek status order sekilas
                                $status_badge = "";
                                if($row['latest_order_id'] > 0){
                                    $status_badge = '<i class="fas fa-shopping-bag" style="color:#2ecc71; font-size:10px;" title="Sudah Order"></i>';
                                } else {
                                    $status_badge = '<i class="far fa-question-circle" style="color:#f1c40f; font-size:10px;" title="Bertanya"></i>';
                                }
                            ?>
                            <a href="chat.php?user_id=<?php echo $row['user_id']; ?>" class="contact-item <?php echo $isAct; ?>">
                                <div class="contact-name">
                                    <i class="fas fa-user-circle" style="color:#555; margin-right:5px;"></i> 
                                    <?php echo $row['nama_pelanggan']; ?>
                                    <span style="float:right;"><?php echo $status_badge; ?></span>
                                </div>
                                <div class="contact-info">
                                    <span style="color:#888; font-style:italic;"><?php echo $preview_msg; ?></span>
                                </div>
                            </a>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="padding:20px; text-align:center; color:#999; font-size:12px;">Belum ada chat.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="chat-area">
                <?php if ($active_user_id): ?>
                    <div class="chat-header">
                        <div>
                            <h3 style="margin:0; font-size:16px;"><?php echo $chat_target_name; ?></h3>
                            <small style="color:#666;"><?php echo $chat_subtitle; ?></small>
                        </div>
                        <?php if($active_order_id > 0): ?>
                            <a href="detail_pesanan.php?id=<?php echo $active_order_id; ?>" target="_blank" style="text-decoration:none; color:#007bff; font-size:12px;">
                                <i class="fas fa-external-link-alt"></i> Lihat Order
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="chat-messages" id="chatBox">
                        <?php 
                        if($result_chat && mysqli_num_rows($result_chat) > 0) {
                            $last_date = '';
                            while($chat = mysqli_fetch_assoc($result_chat)) {
                                // Date Divider
                                $msg_date = date('Y-m-d', strtotime($chat['created_at']));
                                if($msg_date != $last_date){
                                    if($msg_date == date('Y-m-d')) $tampil_tanggal = "Hari Ini";
                                    elseif($msg_date == date('Y-m-d', strtotime("-1 days"))) $tampil_tanggal = "Kemarin";
                                    else $tampil_tanggal = date('d M Y', strtotime($msg_date));
                                    echo "<div class='date-divider'><span>$tampil_tanggal</span></div>";
                                    $last_date = $msg_date;
                                }

                                $role = $chat['sender_role'];
                                $css = ($role == 'admin') ? 'admin' : 'user';
                                $waktu = isset($chat['created_at']) ? date('H:i', strtotime($chat['created_at'])) : '';
                                ?>
                                <div class="message <?php echo $css; ?>">
                                    <?php echo nl2br(htmlspecialchars($chat['message'])); ?>
                                    <span class="msg-time"><?php echo $waktu; ?></span>
                                </div>
                                <?php
                            }
                        } else {
                            echo '<div style="text-align:center; margin-top:50px; color:#999; font-size:12px;">Mulai percakapan dengan pelanggan ini.</div>';
                        }
                        ?>
                    </div>

                    <div class="chat-input-area">
                        <form method="POST" action="">
                            <input type="hidden" name="order_id" value="<?php echo $active_order_id; ?>">
                            <input type="hidden" name="user_id" value="<?php echo $active_user_id; ?>">
                            
                            <div class="input-group">
                                <input type="text" name="pesan" class="chat-input" placeholder="Tulis balasan..." required autocomplete="off">
                                <button type="submit" name="kirim_balasan" class="btn-send" style="background:#6c5ce7;">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                
                <?php else: ?>
                    <div class="no-chat-selected">
                        <i class="fas fa-comments" style="color:#6c5ce7;"></i>
                        <h3>Pilih Customer</h3>
                        <p>Pilih percakapan dari sidebar kiri.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        var chatBox = document.getElementById("chatBox");
        if(chatBox){ chatBox.scrollTop = chatBox.scrollHeight; }
    </script>
</body>
</html>
<?php
session_start();
include '../config.php';
include 'cek_login.php';
include 'sidebar.php';

// --- LOGIK 1: KIRIM PESAN ---
if (isset($_POST['kirim_balasan'])) {
    $order_id = $_POST['order_id'];
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    
    // Simpan chat sebagai 'admin'
    $query_kirim = "INSERT INTO chat_messages (order_id, message, sender_role) VALUES ('$order_id', '$pesan', 'admin')";
    mysqli_query($conn, $query_kirim);
    
    header("Location: chat_vendor.php?order_id=$order_id");
    exit;
}

// --- LOGIK 2: LIST SIDEBAR (HANYA FISIK / VENDOR) ---
// Filter: WHERE kategori_pesanan = 'Fisik'
$query_list = "SELECT 
                orders.id as order_id, 
                orders.status, 
                vendors.nama_vendor, 
                templates.nama_produk
               FROM orders 
               LEFT JOIN templates ON orders.template_id = templates.id
               LEFT JOIN vendors ON templates.vendor_id = vendors.id
               WHERE orders.kategori_pesanan = 'Fisik'
               ORDER BY orders.id DESC"; 

$result_list = mysqli_query($conn, $query_list);

// --- LOGIK 3: ISI CHAT ---
$active_order_id = null;
$chat_target_name = ""; 
$result_chat = null;

if (isset($_GET['order_id'])) {
    $active_order_id = $_GET['order_id'];
    
    // Ambil Nama Vendor
    $q_header = "SELECT vendors.nama_vendor 
                 FROM orders 
                 LEFT JOIN templates ON orders.template_id = templates.id
                 LEFT JOIN vendors ON templates.vendor_id = vendors.id
                 WHERE orders.id = '$active_order_id'";
    $exec_header = mysqli_query($conn, $q_header);
    $d_header = mysqli_fetch_assoc($exec_header);

    $chat_target_name = !empty($d_header['nama_vendor']) ? $d_header['nama_vendor'] : "Vendor (Tanpa Nama)";

    // Ambil pesan
    $query_chat = "SELECT * FROM chat_messages WHERE order_id = '$active_order_id' ORDER BY id ASC";
    $result_chat = mysqli_query($conn, $query_chat);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Chat Vendor - Admin Panel</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    
    <div class="main-content">
        <div class="chat-container">
            
            <div class="chat-sidebar">
                <div class="chat-sidebar-header" style="background: #E68C36;"> <i class="fas fa-store"></i> Inbox Vendor
                </div>
                <div class="contact-list">
                    <?php if(mysqli_num_rows($result_list) > 0) : ?>
                        <?php while($row = mysqli_fetch_assoc($result_list)) : ?>
                            <?php 
                                $isActive = ($active_order_id == $row['order_id']) ? 'active' : ''; 
                                $tampil_nama = !empty($row['nama_vendor']) ? $row['nama_vendor'] : "Vendor (Belum Diset)";
                                $nama_produk = isset($row['nama_produk']) ? $row['nama_produk'] : "Tanpa Nama";
                            ?>
                            <a href="chat_vendor.php?order_id=<?php echo $row['order_id']; ?>" class="contact-item <?php echo $isActive; ?>">
                                <div class="contact-name">
                                    <i class="fas fa-industry" style="color:#E68C36; margin-right:5px;"></i> 
                                    <?php echo $tampil_nama; ?>
                                </div>
                                <div class="contact-info">
                                    <span>#<?php echo $row['order_id']; ?> - <?php echo substr($nama_produk, 0, 15); ?>...</span>
                                </div>
                            </a>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="padding:20px; text-align:center; color:#999; font-size:12px;">Belum ada chat vendor.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="chat-area">
                <?php if ($active_order_id): ?>
                    <div class="chat-header">
                        <div>
                            <h3 style="margin:0; font-size:16px;"><?php echo $chat_target_name; ?></h3>
                            <small style="color:#666;">Mitra Vendor - Order #<?php echo $active_order_id; ?></small>
                        </div>
                        <a href="detail_pesanan.php?id=<?php echo $active_order_id; ?>" target="_blank" style="text-decoration:none; color:#007bff; font-size:12px;">
                            <i class="fas fa-external-link-alt"></i> Detail
                        </a>
                    </div>

                    <div class="chat-messages" id="chatBox">
                        <?php 
                        if($result_chat && mysqli_num_rows($result_chat) > 0) {
                            
                            $last_date = ''; // Reset pelacak tanggal

                            while($chat = mysqli_fetch_assoc($result_chat)) {
                                // --- LOGIKA TANGGAL ---
                                $msg_date = date('Y-m-d', strtotime($chat['created_at']));
                                
                                if($msg_date != $last_date){
                                    if($msg_date == date('Y-m-d')){
                                        $tampil_tanggal = "Hari Ini";
                                    } elseif($msg_date == date('Y-m-d', strtotime("-1 days"))){
                                        $tampil_tanggal = "Kemarin";
                                    } else {
                                        $tampil_tanggal = date('d M Y', strtotime($msg_date));
                                    }
                                    echo "<div class='date-divider'><span>$tampil_tanggal</span></div>";
                                    $last_date = $msg_date;
                                }
                                // -----------------------

                                $role = $chat['sender_role'];
                                // CSS khusus Vendor
                                $css = ($role == 'admin') ? 'admin' : 'vendor';
                                $waktu = isset($chat['created_at']) ? date('H:i', strtotime($chat['created_at'])) : '';
                                ?>
                                <div class="message <?php echo $css; ?>">
                                    <?php echo nl2br(htmlspecialchars($chat['message'])); ?>
                                    <span class="msg-time"><?php echo $waktu; ?></span>
                                </div>
                                <?php
                            }
                        } else {
                            echo '<div style="text-align:center; margin-top:50px; color:#999; font-size:12px;">Belum ada pesan.</div>';
                        }
                        ?>
                    </div>

                    <div class="chat-input-area">
                        <form method="POST" action="">
                            <input type="hidden" name="order_id" value="<?php echo $active_order_id; ?>">
                            <div class="input-group">
                                <input type="text" name="pesan" class="chat-input" placeholder="Balas ke Vendor..." required autocomplete="off">
                                <button type="submit" name="kirim_balasan" class="btn-send" style="background:#E68C36;">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                
                <?php else: ?>
                    <div class="no-chat-selected">
                        <i class="fas fa-store" style="color:#E68C36;"></i>
                        <h3>Pilih Vendor</h3>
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
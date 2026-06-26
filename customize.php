<?php
session_start();
include 'config.php';

// 1. Cek Login
if (!isset($_SESSION['user_status'])) {
    header("Location: login_user.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// --- LOGIKA 1: KIRIM PESAN (AJAX) ---
if(isset($_POST['ajax_chat_msg'])) {
    $msg = mysqli_real_escape_string($conn, $_POST['ajax_chat_msg']);
    $query_chat = "INSERT INTO chat_messages (order_id, user_id, message, sender_role, created_at) 
                   VALUES ('0', '$user_id', '$msg', 'user', NOW())";
    mysqli_query($conn, $query_chat);
    exit;
}

// --- LOGIKA 2: LOAD PESAN OTOMATIS (AJAX FETCH) ---
if(isset($_POST['ajax_load_chat'])) {
    // Ambil semua chat untuk user ini (Order ID 0 = Pra-sales)
    $q_chat = mysqli_query($conn, "SELECT * FROM chat_messages WHERE user_id='$user_id' ORDER BY created_at ASC");
    
    if(mysqli_num_rows($q_chat) > 0) {
        $last_date = '';
        while($chat = mysqli_fetch_assoc($q_chat)) {
            // Logic Date Divider
            $msg_date = date('Y-m-d', strtotime($chat['created_at']));
            if($msg_date != $last_date){
                if($msg_date == date('Y-m-d')) $tampil_tanggal = "Hari Ini";
                elseif($msg_date == date('Y-m-d', strtotime("-1 days"))) $tampil_tanggal = "Kemarin";
                else $tampil_tanggal = date('d M Y', strtotime($msg_date));
                
                echo "<div style='text-align:center; margin:10px 0;'><span style='font-size:10px; background:#eee; padding:3px 8px; border-radius:10px; color:#777;'>$tampil_tanggal</span></div>";
                $last_date = $msg_date;
            }

            // Tentukan Class CSS (Admin/User)
            $role = $chat['sender_role'];
            $css_class = ($role == 'admin') ? 'admin' : 'user';
            
            // Format Waktu
            $waktu = date('H:i', strtotime($chat['created_at']));

            echo '<div class="chat-msg '.$css_class.'">
                    '.nl2br(htmlspecialchars($chat['message'])).'
                    <div style="font-size:10px; opacity:0.7; margin-top:3px; text-align:right;">'.$waktu.'</div>
                  </div>';
        }
    } else {
        echo '<div style="text-align:center; margin-top:20px; color:#999; font-size:12px;">Mulai percakapan dengan admin.</div>';
    }
    exit; // Stop agar tidak me-load seluruh halaman HTML
}

// 2. Ambil Data Template
$id_template = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM templates WHERE id='$id_template'"));

// PROSES ARRAY GAMBAR
$gambar_array = explode(',', $data['gambar']);
$main_image = $gambar_array[0]; 

// 3. AMBIL HARGA DARI DB
$q_harga = mysqli_query($conn, "SELECT * FROM tbl_harga WHERE kategori='Fisik'");
$design_fees = [];
$categories = ['Elegant', 'Exclusive'];
$types = ['Template', 'Custom Upload', 'Custom Build'];

foreach ($categories as $cat) { foreach ($types as $type) { $design_fees[$cat][$type] = 0; } }

while($row = mysqli_fetch_assoc($q_harga)) {
    if ($row['tipe_desain'] == 'Custom Upload') { 
        $design_fees[$row['paket']][$row['tipe_desain']] = 0; 
    } else { 
        $design_fees[$row['paket']][$row['tipe_desain']] = $row['harga']; 
    }
}
$json_design_fees = json_encode($design_fees);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kustomisasi Pesanan - Invity</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style_user.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; color: #333; }

        /* --- LAYOUT UTAMA --- */
        .customize-container {
            max-width: 1200px; 
            margin: 40px auto;
            padding: 0 20px;
        }

        .customize-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr; 
            gap: 40px;
            align-items: start;
        }

        /* --- BAGIAN KIRI (GALERI) --- */
        .gallery-wrapper {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            text-align: center;
            position: sticky;
            top: 100px;
        }

        .main-img {
            width: 100%;
            height: auto;
            max-height: 650px; 
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .thumb-grid {
            display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; margin-bottom: 20px;
        }

        .thumb-img {
            width: 70px; height: 70px; object-fit: cover; border-radius: 8px; cursor: pointer; border: 2px solid transparent; opacity: 0.7; transition: 0.2s;
        }
        .thumb-img:hover, .thumb-img.active { opacity: 1; border-color: #E68C36; transform: translateY(-2px); }

        /* --- BAGIAN KANAN (FORM) --- */
        .form-wrapper {
            background: white; padding: 35px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        h3 { font-size: 18px; margin-bottom: 15px; color: #222; }

        .option-card {
            border: 2px solid #eee; padding: 15px; border-radius: 12px; margin-bottom: 15px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; background: #fff;
        }
        .option-card:hover { border-color: #ddd; background: #fafafa; }
        
        input[type="radio"]:checked + .option-card { border-color: #E68C36; background: #fff8e1; }
        input[type="radio"]:checked + .option-card .option-content b,
        input[type="radio"]:checked + .option-card .price-tag { color: #E68C36; }

        .option-content { font-size: 14px; }
        .option-content span { font-size: 12px; color: #777; display: block; margin-top: 3px; }
        .price-tag { font-size: 14px; font-weight: 700; color: #555; }

        #upload-container { display: none; margin-top: 20px; animation: fadeIn 0.3s ease; }
        .upload-box {
            border: 2px dashed #ccc; border-radius: 12px; padding: 20px; text-align: center; background: #fdfdfd; cursor: pointer; transition: 0.3s;
        }
        .upload-box:hover, .upload-box.active { border-color: #E68C36; background: #fff8e1; }
        .upload-icon { font-size: 30px; color: #E68C36; margin-bottom: 10px; }
        .upload-text { font-size: 13px; color: #555; margin: 0; }
        
        #file-preview {
            display: none; margin-top: 15px; padding: 10px 15px; background: #e8f5e9; border: 1px solid #c8e6c9; border-radius: 8px; color: #2e7d32; font-size: 13px; align-items: center; gap: 10px;
        }

        .form-control {
            width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 14px; margin-top: 5px;
        }
        .btn-submit {
            background: #000; color: white; border: none; padding: 15px 40px; border-radius: 50px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; width: 100%; display: block;
        }
        .btn-submit:hover { background: #333; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

        @media (max-width: 900px) {
            .customize-grid { grid-template-columns: 1fr; gap: 30px; }
            .gallery-wrapper { position: relative; top: 0; }
            .main-img { max-height: 400px; }
        }

        /* --- STYLE CHAT FLOATING --- */
        .chat-widget { position: fixed; bottom: 30px; right: 30px; z-index: 1000; }
        .chat-btn {
            width: 60px; height: 60px; background: #E68C36; color: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 28px; cursor: pointer; box-shadow: 0 5px 15px rgba(230, 140, 54, 0.4);
            transition: all 0.3s;
        }
        .chat-btn:hover { transform: scale(1.1); }
        
        .chat-window {
            position: absolute; bottom: 80px; right: 0; width: 350px; height: 450px;
            background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            display: none; flex-direction: column; overflow: hidden;
            transform-origin: bottom right; animation: popUp 0.3s ease; border: 1px solid #eee;
        }
        .chat-window.active { display: flex; }
        
        .chat-header {
            background: #E68C36; color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center;
        }
        .close-chat { cursor: pointer; font-size: 18px; }
        
        .chat-body {
            flex: 1; padding: 15px; overflow-y: auto; background: #fff;
            display: flex; flex-direction: column; gap: 10px;
        }
        .chat-msg {
            max-width: 80%; padding: 10px 15px; border-radius: 10px; font-size: 13px; line-height: 1.4;
        }
        .chat-msg.admin { align-self: flex-start; background: #f1f1f1; color: #333; border-bottom-left-radius: 0; }
        .chat-msg.user { align-self: flex-end; background: #E68C36; color: white; border-bottom-right-radius: 0; }
        
        .chat-footer {
            padding: 10px; border-top: 1px solid #eee; display: flex; gap: 10px; background: #f9f9f9;
        }
        .chat-input {
            flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 20px; outline: none; font-size: 13px;
        }
        .send-btn {
            background: #E68C36; color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer;
        }

        @keyframes popUp { from { transform: scale(0); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="customize-container">
        <form action="checkout.php" method="POST" enctype="multipart/form-data" class="customize-grid" id="formCustomize">
            
            <input type="hidden" name="template_id" value="<?php echo $data['id']; ?>">
            <input type="hidden" name="nama_template" value="<?php echo $data['nama_produk']; ?>">
            <input type="hidden" name="gambar_template" value="<?php echo $main_image; ?>">
            <input type="hidden" name="tipe" value="Fisik">
            <input type="hidden" name="total_harga" id="input_total_harga" value="0">

            <div class="gallery-wrapper">
                <img src="uploads/<?php echo $main_image; ?>" class="main-img" id="mainImage">
                <?php if(count($gambar_array) > 1): ?>
                <div class="thumb-grid">
                    <?php foreach($gambar_array as $index => $img): ?>
                        <img src="uploads/<?php echo $img; ?>" 
                             class="thumb-img <?php echo ($index==0)?'active':''; ?>" 
                             onclick="changeImage(this, '<?php echo $img; ?>')">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <h2 style="margin-top: 15px; font-size:22px;"><?php echo $data['nama_produk']; ?></h2>
                <span style="background: #E68C36; color: white; padding: 5px 15px; border-radius: 20px; font-size: 13px; font-weight: bold;">
                    <?php echo $data['kategori']; ?>
                </span>
            </div>

            <div class="form-wrapper">
                <h3>1. Pilih Bahan Kertas</h3>
                <div style="margin-bottom: 25px;">
                    <label style="display:block; margin-bottom:10px;">
                        <input type="radio" name="paket" value="Elegant" checked hidden onchange="updateCalculations()">
                        <div class="option-card" id="card-elegant">
                            <div class="option-content"><b>✨ Elegant (Ivory)</b><span>Standar, halus, tebal.</span></div>
                            <div class="price-tag">Rp 4.000/pcs</div>
                        </div>
                    </label>
                    <label style="display:block;">
                        <input type="radio" name="paket" value="Exclusive" hidden onchange="updateCalculations()">
                        <div class="option-card" id="card-exclusive">
                            <div class="option-content"><b>💎 Exclusive (Linen)</b><span>Bertekstur mewah, premium.</span></div>
                            <div class="price-tag">Rp 7.000/pcs</div>
                        </div>
                    </label>
                </div>

                <h3>2. Opsi Desain</h3>
                <div style="margin-bottom: 25px;">
                    <label style="display:block; margin-bottom:10px;">
                        <input type="radio" name="tipe_desain" value="Template" checked hidden onchange="toggleUpload(false); updateCalculations();">
                        <div class="option-card"><div class="option-content"><b>Gunakan Template Ini</b><span>Terima beres.</span></div><div class="price-tag" id="price-label-template">+ Rp 0</div></div>
                    </label>
                    <label style="display:block; margin-bottom:10px;">
                        <input type="radio" name="tipe_desain" value="Custom Upload" hidden onchange="toggleUpload(true); updateCalculations();">
                        <div class="option-card"><div class="option-content"><b>Custom Upload</b><span>File siap cetak.</span></div><div class="price-tag" id="price-label-upload">+ Rp 0</div></div>
                    </label>
                    <label style="display:block;">
                        <input type="radio" name="tipe_desain" value="Custom Build" hidden onchange="toggleUpload(true); updateCalculations();">
                        <div class="option-card"><div class="option-content"><b>Custom Build</b><span>Desain baru dari nol.</span></div><div class="price-tag" id="price-label-build">+ Rp 0</div></div>
                    </label>

                    <div id="upload-container">
                        <div class="upload-box" id="drop-zone"><i class="fas fa-cloud-upload-alt upload-icon"></i><p class="upload-text" id="drop-text">Drag & Drop file</p><input type="file" name="file_desain" id="file-input" hidden accept=".pdf,.jpg,.zip"></div>
                        <div id="file-preview"><i class="fas fa-check-circle"></i> <span id="file-name"></span></div>
                    </div>
                </div>

                <h3>3. Jumlah Pesanan</h3>
                <div style="background: #f9f9f9; padding: 20px; border-radius: 12px; margin-bottom: 30px;">
                    <div style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 120px;">
                            <label style="font-weight:600; font-size:13px;">Jumlah Cetak (pcs)</label>
                            <input type="number" name="jumlah" id="input_jumlah" value="100" min="50" class="form-control" required oninput="updateCalculations()">
                            <small style="color:#888; font-size:11px;">*Minimal 50 pcs</small>
                        </div>
                        <div style="flex: 1.5; text-align: right; min-width: 150px;">
                             <div style="font-size: 13px; color: #666;">Estimasi Total</div>
                             <div style="font-size: 24px; font-weight: 800; color: #E68C36;" id="display_total">Rp 0</div>
                             <div style="font-size: 11px; color: #999;" id="detail_rumus"></div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Lanjut ke Checkout &rarr;</button>
            </div>
        </form>
    </div>

    <div class="chat-widget">
        <div class="chat-btn" onclick="toggleChat()">
            <i class="fas fa-comments"></i>
        </div>
        
        <div class="chat-window" id="chatWindow">
            <div class="chat-header">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <img src="images/logo.png" width="30" style="background: white; border-radius: 50%; padding: 2px;">
                    <div>
                        <h4 style="margin:0;">Admin Invity</h4>
                        <small style="font-size: 11px; opacity: 0.8;">Online</small>
                    </div>
                </div>
                <span class="close-chat" onclick="toggleChat()">&times;</span>
            </div>
            
            <div class="chat-body" id="chatBody">
                </div>
            
            <div class="chat-footer">
                <input type="text" id="chatInput" class="chat-input" placeholder="Tulis pesan..." onkeypress="handleEnter(event)">
                <button onclick="sendMessage()" class="send-btn"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>

    <script>
        // --- SCRIPT CHAT (REALTIME LOAD) ---
        function toggleChat() {
            const chatWin = document.getElementById('chatWindow');
            chatWin.classList.toggle('active');
            if(chatWin.classList.contains('active')){
                loadChat(); // Load chat saat dibuka
            }
        }

        function handleEnter(e) {
            if (e.key === 'Enter') sendMessage();
        }

        function loadChat() {
            const formData = new FormData();
            formData.append('ajax_load_chat', 1);

            fetch('customize.php?id=<?php echo $id_template; ?>', { 
                method: 'POST', 
                body: formData 
            })
            .then(response => response.text())
            .then(html => {
                document.getElementById('chatBody').innerHTML = html;
            });
        }

        function sendMessage() {
            const input = document.getElementById('chatInput');
            const msg = input.value.trim();

            if (msg !== "") {
                input.value = ""; // Clear input dulu biar responsif

                const formData = new FormData();
                formData.append('ajax_chat_msg', msg);

                fetch('customize.php?id=<?php echo $id_template; ?>', { 
                    method: 'POST', 
                    body: formData 
                })
                .then(response => {
                    loadChat(); // Reload chat setelah kirim
                });
            }
        }

        // Auto Refresh Chat setiap 3 detik
        setInterval(() => {
            const chatWin = document.getElementById('chatWindow');
            if(chatWin.classList.contains('active')){
                loadChat();
            }
        }, 3000);


        // --- SCRIPT GALERI & HARGA ---
        function changeImage(thumb, src) {
            document.getElementById('mainImage').src = 'uploads/' + src;
            document.querySelectorAll('.thumb-img').forEach(img => img.classList.remove('active'));
            thumb.classList.add('active');
        }

        const dbDesignFees = <?php echo $json_design_fees; ?>;
        const paperPrices = { 'Elegant': 4000, 'Exclusive': 7000 };

        function updateCalculations() {
            const paket = document.querySelector('input[name="paket"]:checked').value; 
            const tipe = document.querySelector('input[name="tipe_desain"]:checked').value; 
            const jumlah = parseInt(document.getElementById('input_jumlah').value) || 0;
            const hargaKertasPerPcs = paperPrices[paket]; 
            const biayaJasaDesain = parseInt(dbDesignFees[paket][tipe]); 
            const totalHarga = (hargaKertasPerPcs * jumlah) + biayaJasaDesain;

            document.getElementById('display_total').innerText = "Rp " + totalHarga.toLocaleString('id-ID');
            document.getElementById('input_total_harga').value = totalHarga;
            document.getElementById('detail_rumus').innerText = `(${hargaKertasPerPcs.toLocaleString()} x ${jumlah}) + Biaya Desain Rp ${biayaJasaDesain.toLocaleString()}`;
            
            document.getElementById('price-label-template').innerText = "+ Rp " + parseInt(dbDesignFees[paket]['Template']).toLocaleString('id-ID');
            document.getElementById('price-label-upload').innerText = "+ Rp " + parseInt(dbDesignFees[paket]['Custom Upload']).toLocaleString('id-ID');
            document.getElementById('price-label-build').innerText = "+ Rp " + parseInt(dbDesignFees[paket]['Custom Build']).toLocaleString('id-ID');
            
            selectPaketUI(paket.toLowerCase());
        }

        function selectPaketUI(type) {
            document.getElementById('card-elegant').style.borderColor = '#eee';
            document.getElementById('card-elegant').style.backgroundColor = '#fff';
            document.getElementById('card-exclusive').style.borderColor = '#eee';
            document.getElementById('card-exclusive').style.backgroundColor = '#fff';
            document.getElementById('card-' + type).style.borderColor = '#E68C36';
            document.getElementById('card-' + type).style.backgroundColor = '#fff8e1';
        }

        function toggleUpload(show) {
            document.getElementById('upload-container').style.display = show ? 'block' : 'none';
        }

        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('file-input');
        const dropText = document.getElementById('drop-text');
        const filePreview = document.getElementById('file-preview');
        const fileNameDisplay = document.getElementById('file-name');

        dropZone.addEventListener('click', () => fileInput.click());
        dropZone.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.classList.add('active'); });
        dropZone.addEventListener('dragleave', () => { dropZone.classList.remove('active'); });
        dropZone.addEventListener('drop', (e) => {
            e.preventDefault(); dropZone.classList.remove('active');
            if (e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files; showFileName(e.dataTransfer.files[0].name);
            }
        });
        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) showFileName(this.files[0].name);
        });
        function showFileName(name) {
            filePreview.style.display = 'flex';
            fileNameDisplay.textContent = name;
            dropText.innerHTML = "File terpilih.";
        }

        updateCalculations();
    </script>

</body>
</html>
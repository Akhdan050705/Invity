<?php
session_start();
include 'header.php'; 
include 'config_api.php'; // Butuh Client Key Midtrans

// 1. Cek Login
if (!isset($_SESSION['user_status'])) {
    echo "<script>alert('Silahkan Login terlebih dahulu!'); window.location='login_user.php';</script>";
    exit;
}

// 2. Cek Akses via POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: index.php"); 
    exit;
}

// 3. Tangkap Data
$template_id = $_POST['template_id'];
$nama_template = $_POST['nama_template'];
$gambar_template = $_POST['gambar_template'];
$tipe = $_POST['tipe'];
$paket = $_POST['paket'];
$jumlah = $_POST['jumlah'];
$total_harga = $_POST['total_harga'];
$total_formatted = number_format($total_harga, 0, ',', '.');

$is_digital = ($tipe == 'Digital');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Checkout - Invity</title>
    <script type="text/javascript"
      src="<?php echo MT_IS_PRODUCTION ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js'; ?>"
      data-client-key="<?php echo MT_CLIENT_KEY; ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style_user.css">

    <style>
        /* CSS Tambahan Khusus Checkout */
        body { background: #f4f7f6; }
        .checkout-container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        
        .checkout-grid { 
            display: grid; 
            grid-template-columns: 1.8fr 1.2fr; 
            gap: 30px; 
            align-items: start; 
        }

        .card { 
            background: white; 
            border-radius: 12px; 
            padding: 30px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.03); 
        }

        .section-header { 
            font-size: 18px; 
            font-weight: 700; 
            margin-bottom: 20px; 
            color: #333; 
            padding-bottom: 15px; 
            border-bottom: 1px solid #eee; 
            display: flex; align-items: center; gap: 10px;
        }

        /* Styling Form */
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px; color: #555; }
        .form-control { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            font-size: 14px; 
            transition: 0.3s;
        }
        .form-control:focus { border-color: #E68C36; outline: none; box-shadow: 0 0 0 3px rgba(230,140,54,0.1); }

        /* Digital Badge Info */
        .digital-info-box {
            background: #e3f2fd; 
            border: 1px solid #bbdefb; 
            border-radius: 10px; 
            padding: 20px; 
            margin-bottom: 25px;
            display: flex; 
            gap: 15px; 
            align-items: flex-start;
        }
        .digital-icon { font-size: 24px; color: #1976d2; }
        .digital-text h4 { margin: 0 0 5px 0; color: #1565c0; font-size: 15px; }
        .digital-text p { margin: 0; font-size: 13px; color: #555; line-height: 1.5; }

        /* Payment Method */
        .payment-option {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.2s;
        }
        .payment-option:hover { background: #f9f9f9; }
        .payment-option.active { border-color: #E68C36; background: #fff8f0; }
        .payment-option input { accent-color: #E68C36; width: 18px; height: 18px; }

        /* Summary Right */
        .product-preview { display: flex; gap: 15px; margin-bottom: 20px; }
        .product-preview img { width: 70px; height: 90px; object-fit: cover; border-radius: 8px; }
        .badge-tipe { background: #E68C36; color: white; padding: 3px 8px; border-radius: 4px; font-size: 11px; text-transform: uppercase; font-weight: bold; }
        
        .price-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px; color: #666; }
        .total-row { display: flex; justify-content: space-between; margin-top: 20px; padding-top: 20px; border-top: 2px dashed #eee; font-weight: bold; font-size: 18px; color: #333; }
        .total-price { color: #E68C36; }

        .btn-pay {
            background: #E68C36; color: white; width: 100%; border: none; padding: 15px;
            border-radius: 10px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 25px;
            transition: 0.3s;
        }
        .btn-pay:hover { background: #d37c2a; transform: translateY(-2px); }

        /* Responsive */
        @media (max-width: 768px) {
            .checkout-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2 style="margin-bottom: 30px; color: #333;">Checkout Pesanan</h2>
    
    <form id="checkoutForm">
        <input type="hidden" name="template_id" value="<?php echo $template_id; ?>">
        <input type="hidden" name="tipe" value="<?php echo $tipe; ?>">
        <input type="hidden" name="paket" value="<?php echo $paket; ?>">
        <input type="hidden" name="jumlah" value="<?php echo $jumlah; ?>">
        <input type="hidden" name="total_harga" value="<?php echo $total_harga; ?>">
        <input type="hidden" name="nama_template" value="<?php echo $nama_template; ?>">
        <input type="hidden" name="ongkir_value" id="ongkir_value" value="0">

        <div class="checkout-grid">
            
            <div class="card">
                <div class="section-header">
                    <span>👤</span> Informasi Pemesan
                </div>

                <?php if($is_digital): ?>
                    <div class="digital-info-box">
                        <div class="digital-icon">📱</div>
                        <div class="digital-text">
                            <h4>Pengiriman Digital (WhatsApp)</h4>
                            <p>Undangan website akan dikirimkan langsung ke nomor WhatsApp yang Anda masukkan di bawah ini. Pastikan nomor aktif.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_pemesan" class="form-control" value="<?php echo $_SESSION['user_nama']; ?>" required placeholder="Masukkan nama Anda">
                </div>

                <div class="form-group">
                    <label class="form-label">Nomor WhatsApp (Wajib Aktif)</label>
                    <input type="number" name="no_wa" class="form-control" required placeholder="Contoh: 08123456789">
                    <small style="color: #888; font-size: 12px;">Kami akan menghubungi nomor ini untuk proses selanjutnya.</small>
                </div>

                <?php if(!$is_digital): ?>
                    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
                        <div class="section-header"><span>📍</span> Alamat Pengiriman</div>
                        
                        <div class="form-group">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="2" required placeholder="Nama Jalan, No. Rumah, RT/RW"></textarea>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label class="form-label">Provinsi</label>
                                <select id="select_provinsi" class="form-control" required><option value="">Loading...</option></select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kota/Kabupaten</label>
                                <select id="select_kota" class="form-control" required disabled><option value="">Pilih Provinsi</option></select>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label class="form-label">Kecamatan</label>
                                <select name="kota_id" id="select_kecamatan" class="form-control" required disabled><option value="">Pilih Kota</option></select>
                                <input type="hidden" name="nama_kota" id="nama_lokasi_text">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kode Pos</label>
                                <input type="number" name="kode_pos" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Pilih Kurir Pengiriman</label>
                            <select name="kurir" id="select_kurir" class="form-control" required disabled>
                                <option value="">Pilih Kecamatan Dulu</option>
                                <option value="jne">JNE</option>
                                <option value="sicepat">SiCepat</option>
                                <option value="jnt">J&T</option>
                            </select>
                        </div>

                        <div class="form-group" id="ongkir-result" style="display:none; background:#f0f7ff; padding:15px; border-radius:8px; border:1px dashed #1976d2;">
                            <label class="form-label" style="color:#1565c0;">Pilih Layanan Ongkir:</label>
                            <select name="service_ongkir" id="select_service" class="form-control"></select>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div style="margin-top: 30px;">
                    <div class="section-header"><span>💳</span> Metode Pembayaran</div>
                    <label class="payment-option active">
                        <input type="radio" name="payment" value="midtrans" checked>
                        <div>
                            <strong>Pembayaran Otomatis (Midtrans)</strong><br>
                            <span style="font-size: 12px; color: #666;">QRIS, GoPay, ShopeePay, Virtual Account (BCA, Mandiri, BRI, BNI)</span>
                        </div>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment" value="transfer">
                        <div>
                            <strong>Transfer Manual</strong><br>
                            <span style="font-size: 12px; color: #666;">Transfer ke Rekening BCA Admin (Verifikasi Manual via WA)</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="card" style="position: sticky; top: 20px;">
                <div class="section-header">
                    <span>🛍️</span> Ringkasan Pesanan
                </div>

                <div class="product-preview">
                    <img src="uploads/<?php echo $gambar_template; ?>" alt="Produk">
                    <div>
                        <div style="font-weight: bold; margin-bottom: 5px;"><?php echo $nama_template; ?></div>
                        <span class="badge-tipe"><?php echo $tipe; ?></span> 
                        <span style="font-size: 12px; color: #666;">• Paket <?php echo $paket; ?></span>
                    </div>
                </div>

                <div class="price-row">
                    <span>Subtotal</span>
                    <span>
                        <?php 
                            // REVISI: Tampilkan harga total penuh, tanpa dibagi jumlah
                            echo "Rp " . $total_formatted;
                        ?>
                    </span>
                </div>
                
                <div class="price-row">
                    <span>Jumlah</span>
                    <span><?php echo $jumlah; ?> pcs</span>
                </div>

                <?php if(!$is_digital): ?>
                <div class="price-row">
                    <span>Ongkos Kirim</span>
                    <span id="display_ongkir" style="font-weight: bold;">-</span>
                </div>
                <?php endif; ?>

                <div class="total-row">
                    <span>Total Bayar</span>
                    <span class="total-price" id="display_total">Rp <?php echo $total_formatted; ?></span>
                </div>

                <button type="button" id="btn-pay" class="btn-pay">
                    Bayar Sekarang ➔
                </button>
                
                <div style="text-align: center; margin-top: 15px; font-size: 12px; color: #999;">
                    🔒 Transaksi Aman & Terenkripsi
                </div>
            </div>

        </div>
    </form>
</div>

<script>
// --- VARIABEL UTAMA ---
const selectProvinsi = document.getElementById('select_provinsi');
const selectKota = document.getElementById('select_kota');
const selectKecamatan = document.getElementById('select_kecamatan');
const selectKurir = document.getElementById('select_kurir');
const inputLokasi = document.getElementById('nama_lokasi_text');
const selectService = document.getElementById('select_service');
const displayTotal = document.getElementById('display_total'); 
const displayOngkir = document.getElementById('display_ongkir');
const inputOngkir = document.getElementById('ongkir_value');
const baseTotal = <?php echo isset($total_harga) ? $total_harga : 0; ?>;
const payButton = document.getElementById('btn-pay');
const formCheckout = document.getElementById('checkoutForm');

// --- INTERAKSI TOMBOL PEMBAYARAN ---
// Ganti style aktif pada radio button
const paymentRadios = document.querySelectorAll('input[name="payment"]');
paymentRadios.forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.payment-option').forEach(opt => opt.classList.remove('active'));
        this.closest('.payment-option').classList.add('active');
    });
});

// --- LOGIC BAYAR (SAMA SEPERTI SEBELUMNYA) ---
if(payButton){
    payButton.addEventListener('click', function(e){
        e.preventDefault();
        
        // Cek Validasi Form HTML
        if(!formCheckout.checkValidity()){
            formCheckout.reportValidity();
            return;
        }

        payButton.innerHTML = "Memproses...";
        payButton.disabled = true;

        const formData = new FormData(formCheckout);

        fetch('proses_bayar.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            payButton.innerHTML = "Bayar Sekarang ➔";
            payButton.disabled = false;

            if(data.status === 'success'){
                window.snap.pay(data.snap_token, {
                    onSuccess: function(result){
                        window.location = "cek_pembayaran.php?id=" + data.order_id_db + "&order_id=" + data.order_id_midtrans;
                    },
                    onPending: function(result){
                        Swal.fire('Menunggu Pembayaran', 'Silakan cek riwayat pesanan.', 'info')
                        .then(() => window.location = "riwayat_pesanan.php");
                    },
                    onError: function(result){
                        Swal.fire('Gagal', 'Pembayaran gagal.', 'error');
                    },
                    onClose: function(){
                        Swal.fire('Dibatalkan', 'Anda belum menyelesaikan pembayaran.', 'question')
                        .then(() => window.location = "riwayat_pesanan.php");
                    }
                });
            } else {
                Swal.fire('Gagal', data.message, 'error');
            }
        })
        .catch(err => {
            console.error(err);
            payButton.innerHTML = "Bayar Sekarang ➔";
            payButton.disabled = false;
            Swal.fire('Error', 'Terjadi kesalahan sistem.', 'error');
        });
    });
}

// --- LOGIC RAJAONGKIR (Hanya Jalan Jika Elemen Ada / Produk Fisik) ---
if(selectProvinsi) {
    fetch('api_rajaongkir.php?type=province').then(res=>res.json()).then(data=>{
        let opt='<option value="">Pilih Provinsi</option>';
        (data.data||[]).forEach(p=>opt+=`<option value="${p.id}">${p.name}</option>`);
        selectProvinsi.innerHTML=opt;
    });

    selectProvinsi.addEventListener('change', function(){
        selectKota.innerHTML='<option>Loading...</option>'; selectKota.disabled=true;
        selectKecamatan.innerHTML='<option>Pilih Kota Dulu</option>'; selectKecamatan.disabled=true;
        fetch('api_rajaongkir.php?type=city&prov_id='+this.value).then(res=>res.json()).then(data=>{
            let opt='<option value="">Pilih Kota</option>';
            (data.data||[]).forEach(c=>opt+=`<option value="${c.id}">${c.name}</option>`);
            selectKota.innerHTML=opt; selectKota.disabled=false;
        });
    });

    selectKota.addEventListener('change', function(){
        selectKecamatan.innerHTML='<option>Loading...</option>'; selectKecamatan.disabled=true;
        fetch('api_rajaongkir.php?type=district&city_id='+this.value).then(res=>res.json()).then(data=>{
            let opt='<option value="">Pilih Kecamatan</option>';
            (data.data||[]).forEach(d=>opt+=`<option value="${d.id}" data-nama="${d.name}">${d.name}</option>`);
            selectKecamatan.innerHTML=opt; selectKecamatan.disabled=false;
        });
    });

    selectKecamatan.addEventListener('change', function(){
        let nama=this.options[this.selectedIndex].getAttribute('data-nama');
        inputLokasi.value="Kec. "+nama; selectKurir.disabled=false;
    });

    selectKurir.addEventListener('change', function(){
        let dest=selectKecamatan.value, kurir=this.value;
        if(dest&&kurir){
            selectService.innerHTML='<option>Loading...</option>';
            document.getElementById('ongkir-result').style.display='block';
            let p=new URLSearchParams(); p.append('destination',dest); p.append('courier',kurir);
            fetch('api_rajaongkir.php?type=cost',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:p})
            .then(res=>res.json()).then(data=>{
                let c=data.data||[], opt='<option value="0">Pilih Layanan</option>';
                if(c.length>0) c.forEach(l=>opt+=`<option value="${l.cost}">${l.service} - Rp ${parseInt(l.cost).toLocaleString()} (${l.etd} hari)</option>`);
                else opt='<option value="0">Tidak tersedia</option>';
                selectService.innerHTML=opt;
            })
            .catch(err => { selectService.innerHTML='<option value="0">Gagal Memuat</option>'; });
        }
    });

    if(selectService){
        selectService.addEventListener('change', function(){
            let ongkir=parseInt(this.value), total=baseTotal+ongkir;
            if(displayOngkir) displayOngkir.innerText="Rp "+ongkir.toLocaleString('id-ID');
            if(displayTotal) displayTotal.innerText="Rp "+total.toLocaleString('id-ID');
            if(inputOngkir) inputOngkir.value=ongkir;
        });
    }
}
</script>

</body>
</html>
<?php
include 'config.php';
// --- LOGIKA FILTER KATEGORI ---
$kategori_dipilih = isset($_GET['kategori']) ? $_GET['kategori'] : 'Semua';

$query_sql = "SELECT * FROM templates";
if ($kategori_dipilih != 'Semua') {
    $query_sql .= " WHERE kategori = '$kategori_dipilih'";
}
$query_sql .= " ORDER BY id DESC LIMIT 9"; // Tampilkan 9 biar rapi

$templates = mysqli_query($conn, $query_sql);

// Ambil Iklan Aktif
$ad_query = mysqli_query($conn, "SELECT * FROM ads WHERE status='aktif' ORDER BY id DESC LIMIT 1");
$ad_data = mysqli_fetch_assoc($ad_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>INVITY - Undangan Pernikahan Digital & Fisik</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="style_user.css"> <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body>

    <?php if($ad_data): ?>
    <div id="popup-overlay" class="popup-overlay">
        <div class="popup-content">
            <span class="close-btn" onclick="closePopup()">&times;</span>
            <img src="uploads/<?php echo $ad_data['gambar']; ?>" alt="Promo Spesial">
        </div>
    </div>
    <?php endif; ?>

    <?php include 'header.php'; ?>

    <header class="hero">
        <div class="container hero-content">
            <div class="hero-text">
                <h1>Selamat Datang<br>di <span>INVITY</span></h1>
                <p>Platform pembuatan undangan pernikahan digital dan fisik terlengkap, elegan, dan eksklusif untuk momen spesialmu.</p>
                <a href="#koleksi" class="btn-orange">Lihat Desain</a>
            </div>
            <div class="hero-img">
                <img src="images/logo.png" alt="Invity Hero">
            </div>
        </div>
    </header>

    <section class="services container">
        
        <div class="service-item">
            <div class="desc">
                <h3>Undangan Digital</h3>
                <p>Bagikan momen bahagiamu tanpa batas jarak. Undangan website yang interaktif, dilengkapi fitur galeri foto, peta lokasi, musik latar, dan ucapan real-time. Hemat biaya dan ramah lingkungan.</p>
                <a href="contoh_undangan.php" class="btn-nav">Lihat Contoh</a>
            </div>
            <div class="img">
                <img src="images/digital.png" alt="Undangan Digital">
            </div>
        </div>

        <div class="service-item">
            <div class="img">
                <img src="images/custom.png" alt="Undangan Fisik">
            </div>
            <div class="desc">
                <h3>Undangan Fisik</h3>
                <p>Sentuhan elegan yang nyata untuk tamu istimewa. Menggunakan bahan kertas premium (Ivory/Linen) dengan kualitas cetak tinggi. Tersedia berbagai desain eksklusif dari minimalis hingga luxury.</p>
                <a href="#" class="btn-nav">Lihat Paket</a>
            </div>
        </div>
        
    </section>

    <section id="koleksi" class="collection">
        <div class="container">
            <h2 class="section-title">Koleksi Desain Undangan</h2>
            
            <p class="section-subtitle">
                Pilih dari berbagai desain eksklusif kami
            </p>

            <div class="category-filter" style="text-align: center; margin-bottom: 30px;">
                <?php 
                $cats = ['Semua', 'Modern', 'Klasik', 'Minimalis', 'Luxury'];
                foreach($cats as $c){
                    $activeClass = ($kategori_dipilih == $c) ? 'active' : '';
                    echo "<a href='index.php?kategori=$c#koleksi' class='$activeClass'>$c</a>";
                }
                ?>
            </div>

            <div class="gallery-grid">
                <?php
                if(mysqli_num_rows($templates) > 0){
                    while($t = mysqli_fetch_assoc($templates)){
                        // EXPLODE GAMBAR (Ambil yang pertama saja untuk thumbnail)
                        $gambar_array = explode(',', $t['gambar']);
                        $thumbnail = $gambar_array[0];
                ?>
                <div class="card-product">
                    <img src="uploads/<?php echo $thumbnail; ?>" alt="<?php echo $t['nama_produk']; ?>" style="height: 250px; object-fit: cover;">
                    <div class="card-body">
                        <h4><?php echo $t['nama_produk']; ?></h4>
                        <span class="badge"><?php echo $t['kategori']; ?></span>
                        <a href="customize.php?id=<?php echo $t['id']; ?>" class="btn-customize">🎨 Customize Desain</a>
                    </div>
                </div>
                <?php 
                    } 
                } else {
                    echo "<p style='text-align:center; width:100%; grid-column:1/-1;'>Belum ada desain untuk kategori ini.</p>";
                }
                ?>
            </div>
        </div>
    </section>

    <section id="pricelist" class="pricing container">
        <h2 class="section-title">Price List</h2>

        <div class="price-box">
            <h3>Undangan Digital</h3>
            <table>
                <tr class="head-orange">
                    <th>Paket</th><th>Fitur</th><th>Harga</th>
                </tr>
                <?php
                $q_digi = mysqli_query($conn, "SELECT * FROM tbl_harga WHERE kategori='Digital' ORDER BY harga ASC");
                while($d = mysqli_fetch_assoc($q_digi)){
                ?>
                <tr>
                    <td style="font-weight:bold;"><?php echo $d['paket']; ?></td>
                    <td><?php echo $d['fitur']; ?></td>
                    <td style="font-weight:bold; color:#E68C36;">Rp <?php echo number_format($d['harga']); ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>

        <div class="price-box">
            <h3>Undangan Fisik - Elegant (Ivory)</h3>
            <table>
                <tr class="head-orange">
                    <th>Tipe Desain</th><th>Fitur</th><th>Harga</th>
                </tr>
                <?php
                $q_fe = mysqli_query($conn, "SELECT * FROM tbl_harga WHERE kategori='Fisik' AND paket='Elegant' ORDER BY harga ASC");
                while($fe = mysqli_fetch_assoc($q_fe)){
                ?>
                <tr>
                    <td><?php echo $fe['tipe_desain']; ?></td>
                    <td><?php echo $fe['fitur']; ?></td>
                    <td>Rp <?php echo number_format($fe['harga']); ?>/lbr</td>
                </tr>
                <?php } ?>
            </table>
        </div>

        <div class="price-box">
            <h3>Undangan Fisik - Exclusive (Linen)</h3>
            <table>
                <tr class="head-orange">
                    <th>Tipe Desain</th><th>Fitur</th><th>Harga</th>
                </tr>
                <?php
                $q_fx = mysqli_query($conn, "SELECT * FROM tbl_harga WHERE kategori='Fisik' AND paket='Exclusive' ORDER BY harga ASC");
                while($fx = mysqli_fetch_assoc($q_fx)){
                ?>
                <tr>
                    <td><?php echo $fx['tipe_desain']; ?></td>
                    <td><?php echo $fx['fitur']; ?></td>
                    <td>Rp <?php echo number_format($fx['harga']); ?>/lbr</td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </section>

    <section id="testimoni" style="padding: 60px 20px; background: white; text-align: center;">
        <h2 class="section-title">Kata Mereka</h2>
        <p style="color: #666; margin-bottom: 40px;">Apa kata pelanggan yang telah mempercayakan momen bahagianya pada Invity?</p>

        <div class="testi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; max-width: 1100px; margin: 0 auto;">
            
            <?php
            // Ambil 3 Testimoni Terbaru
            // Kita JOIN dengan tabel users untuk mengambil Nama User
            $q_testi = mysqli_query($conn, "SELECT t.*, u.nama 
                                            FROM testimonials t 
                                            JOIN users u ON t.user_id = u.id 
                                            ORDER BY t.id DESC LIMIT 3");
            
            if(mysqli_num_rows($q_testi) > 0) {
                while($t = mysqli_fetch_assoc($q_testi)) {
                    // Logika Bintang Kuning
                    $bintang = "";
                    for($i=0; $i<$t['rating']; $i++) { $bintang .= "★"; }
            ?>
            
            <div class="testi-card" style="background: #f9f9f9; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: left;">
                <div style="color: #ffc107; font-size: 24px; margin-bottom: 10px;"><?php echo $bintang; ?></div>
                <p style="font-style: italic; color: #555; line-height: 1.6; min-height: 60px;">"<?php echo $t['komentar']; ?>"</p>
                
                <div style="display: flex; align-items: center; gap: 15px; margin-top: 20px;">
                    <div style="width: 40px; height: 40px; background: #E68C36; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                        <?php echo substr($t['nama'], 0, 1); ?>
                    </div>
                    <div>
                        <h4 style="margin: 0; color: #333;"><?php echo $t['nama']; ?></h4>
                        <span style="font-size: 12px; color: #999;"><?php echo date('d M Y', strtotime($t['tanggal'])); ?></span>
                    </div>
                </div>
            </div>

            <?php 
                } 
            } else {
                echo "<p style='grid-column: 1/-1; color:#999;'>Belum ada ulasan saat ini.</p>";
            }
            ?>

        </div>
        
        <?php if(isset($_SESSION['user_status'])): ?>
            <div style="margin-top: 40px;">
                <a href="tambah_testimoni.php" class="btn-nav" style="background: #434343; padding: 12px 25px;">Tulis Ulasan Anda</a>
            </div>
        <?php endif; ?>

    </section>

    <footer style="text-align: center; padding: 20px; background: #333; color: white; margin-top: 50px;">
        <p>&copy; 2025 INVITY. All Rights Reserved.</p>
    </footer>

    <script>
        function closePopup() {
            document.getElementById('popup-overlay').style.display = 'none';
        }
        
        // Tampilkan popup saat load (hanya jika elemen ada)
        window.onload = function() {
            var popup = document.getElementById('popup-overlay');
            if(popup) {
                popup.style.display = 'flex';
            }
        }
    </script>
</body>
</html>
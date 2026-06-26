<?php
include 'cek_login.php';
include '../config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Harga - Invity</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        
        <div style="margin-bottom: 30px;">
            <h2 class="page-title" style="margin-bottom: 5px;">Kelola Pricelist</h2>
            <p style="color: #666; font-size: 14px;">Atur harga paket dan fitur layanan.</p>
        </div>
        
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th width="15%">KATEGORI</th>
                        <th width="15%">PAKET</th>
                        <th width="20%">SUB-KATEGORI</th>
                        <th width="15%">HARGA</th>
                        <th>FITUR / DESKRIPSI</th>
                        <th width="10%" style="text-align: center;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Pastikan tabel tbl_harga ada dan memiliki kolom yang sesuai
                    $query = mysqli_query($conn, "SELECT * FROM tbl_harga ORDER BY kategori ASC, paket ASC, harga ASC");
                    
                    if(mysqli_num_rows($query) > 0) {
                        while($row = mysqli_fetch_assoc($query)) {
                            // Style Badge Paket
                            $badge_class = ($row['paket'] == 'Elegant') ? 'paket-elegant' : 'paket-exclusive';

                            // Format Fitur menjadi List (Memecah baris baru \n atau <br>)
                            $fitur_raw = $row['fitur']; 
                            // Ganti <br> jadi newline, lalu explode by newline
                            $fitur_raw = str_replace('<br>', "\n", $fitur_raw);
                            $fitur_list = explode("\n", $fitur_raw);
                    ?>
                    <tr>
                        <td style="font-weight: 700; color: #333;">
                            <?php echo $row['kategori']; ?>
                        </td>

                        <td>
                            <span class="badge-paket <?php echo $badge_class; ?>">
                                <?php echo $row['paket']; ?>
                            </span>
                        </td>

                        <td style="color: #666; font-size: 14px;">
                            <?php echo $row['tipe_desain']; ?>
                        </td>

                        <td style="font-weight: 700; font-size: 15px; color: #333;">
                            Rp <?php echo number_format($row['harga']); ?>
                        </td>

                        <td>
                            <ul class="feature-list">
                                <?php foreach($fitur_list as $f): 
                                    $f = trim($f);
                                    if(!empty($f)): ?>
                                        <li><?php echo $f; ?></li>
                                <?php endif; endforeach; ?>
                            </ul>
                        </td>

                        <td style="text-align: center;">
                            <a href="edit_harga.php?id=<?php echo $row['id']; ?>" class="btn-edit-price">
                                <i class="fas fa-pencil-alt"></i> Edit
                            </a>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center; padding: 40px; color:#999;'>Belum ada data harga.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
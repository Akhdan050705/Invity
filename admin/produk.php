<?php
include 'cek_login.php';
include '../config.php';

// --- LOGIC: TAMBAH PRODUK (MULTI UPLOAD) ---
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kategori = $_POST['kategori'];
    
    // Siapkan array untuk menampung nama file
    $uploaded_images = [];
    
    // Cek jumlah file yang diupload
    $total_files = count($_FILES['gambar']['name']);
    
    if ($total_files > 5) {
        echo "<script>alert('Maksimal upload 5 foto!');</script>";
    } else {
        // Looping upload file
        for($i = 0; $i < $total_files; $i++) {
            $filename = $_FILES['gambar']['name'][$i];
            $tmp_name = $_FILES['gambar']['tmp_name'][$i];
            
            if(!empty($filename)){
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                // Nama unik: time + index + ext
                $new_filename = time() . "_{$i}." . $ext; 
                $target = "../uploads/" . $new_filename;
                
                if(move_uploaded_file($tmp_name, $target)){
                    $uploaded_images[] = $new_filename;
                }
            }
        }

        // Jika ada gambar yang berhasil diupload
        if(count($uploaded_images) > 0){
            // Gabungkan nama file dengan koma (img1.jpg,img2.jpg)
            $gambar_string = implode(',', $uploaded_images);
            
            $query = "INSERT INTO templates (nama_produk, kategori, gambar) VALUES ('$nama', '$kategori', '$gambar_string')";
            
            if(mysqli_query($conn, $query)){
                echo "<script>alert('Produk Berhasil Ditambahkan'); window.location='produk.php';</script>";
            } else {
                echo "<script>alert('Gagal simpan ke database');</script>";
            }
        } else {
            echo "<script>alert('Gagal upload gambar atau tidak ada gambar dipilih');</script>";
        }
    }
}

// --- LOGIC: HAPUS PRODUK ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $data_lama = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM templates WHERE id='$id'"));
    
    // Hapus Fisik File (Looping karena multi file)
    if ($data_lama) {
        $files = explode(',', $data_lama['gambar']);
        foreach($files as $f){
            if(file_exists("../uploads/" . $f)){
                unlink("../uploads/" . $f);
            }
        }
    }
    
    mysqli_query($conn, "DELETE FROM templates WHERE id='$id'");
    echo "<script>alert('Produk Dihapus'); window.location='produk.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Produk - Invity</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <h2 class="page-title" style="margin-bottom: 25px;">Produk</h2>
        
        <div class="form-wrapper">
            <form action="" method="POST" enctype="multipart/form-data">
                
                <div class="form-grid-2">
                    <div>
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Undangan Bunga Elegan" required autocomplete="off">
                    </div>
                    <div>
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-control">
                            <option value="Modern">Modern</option>
                            <option value="Klasik">Klasik</option>
                            <option value="Minimalis">Minimalis</option>
                            <option value="Luxury">Luxury</option>
                        </select>
                    </div>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <label class="form-label">Upload Gambar (Max 5 Foto)</label>
                    
                    <div class="drag-area">
                        <div class="content-text" style="text-align: center;">
                            <div class="icon"><i class="fas fa-images"></i></div>
                            <header>Drag & Drop Banyak Gambar Disini</header>
                            <span>ATAU</span>
                            <button type="button">Pilih File (Max 5)</button>
                        </div>
                        
                        <input type="file" name="gambar[]" id="fileInput" hidden multiple accept="image/*">
                        
                        <div id="preview-container" style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap; margin-top:15px;"></div>
                    </div>
                    <div style="font-size: 12px; color: #999; margin-top: 5px;">Format: JPG, PNG (Max 2MB per file). Bisa pilih lebih dari 1.</div>
                </div>

                <div class="btn-group-right">
                    <button type="reset" class="btn-reset-outline" id="btnReset">Reset</button>
                    <button type="submit" name="simpan" class="btn-save-solid">Simpan</button>
                </div>

            </form>
        </div>

        <h3 style="margin-bottom: 15px; font-size: 18px;">Daftar Produk</h3>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th width="50">ID</th>
                        <th width="100">THUMBNAIL</th>
                        <th>NAMA PRODUK</th>
                        <th>KATEGORI</th>
                        <th width="100" style="text-align: center;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $templates = mysqli_query($conn, "SELECT * FROM templates ORDER BY id DESC");
                    if(mysqli_num_rows($templates) > 0){
                        while($t = mysqli_fetch_assoc($templates)) {
                            // Ambil gambar pertama untuk thumbnail
                            $imgs = explode(',', $t['gambar']);
                            $thumb = $imgs[0];
                            $count_img = count($imgs);
                    ?>
                    <tr>
                        <td style="font-weight:bold; color:#888;">#<?php echo $t['id']; ?></td>
                        <td>
                            <div style="position:relative; width:60px;">
                                <img src="../uploads/<?php echo $thumb; ?>" class="img-thumb" alt="Preview" style="width:60px; height:60px; object-fit:cover; border-radius:5px;">
                                <?php if($count_img > 1): ?>
                                    <span style="position:absolute; top:-5px; right:-5px; background:red; color:white; border-radius:50%; width:20px; height:20px; font-size:10px; display:flex; align-items:center; justify-content:center;">
                                        <?php echo $count_img; ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td style="font-weight: 600; color: #333; font-size: 14px;">
                            <?php echo $t['nama_produk']; ?>
                        </td>
                        <td>
                            <span style="background: #f0f2f5; color: #555; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                <?php echo $t['kategori']; ?>
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="edit_produk.php?id=<?php echo $t['id']; ?>" class="btn-sm-action btn-edit"><i class="fas fa-pencil-alt"></i></a>
                                <a href="produk.php?hapus=<?php echo $t['id']; ?>" onclick="return confirm('Hapus produk ini?')" class="btn-sm-action btn-delete"><i class="fas fa-trash-alt"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; padding: 40px; color:#999;'>Belum ada produk.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const dropArea = document.querySelector(".drag-area");
        const button = dropArea.querySelector("button");
        const input = document.querySelector("#fileInput");
        const previewContainer = document.querySelector("#preview-container");

        button.onclick = () => input.click();
        dropArea.onclick = (e) => { if(e.target !== button) input.click(); }

        input.addEventListener("change", function(){
            handleFiles(this.files);
        });

        function handleFiles(files) {
            previewContainer.innerHTML = ""; // Clear previous
            if(files.length > 5) {
                alert("Maksimal 5 Foto!");
                input.value = ""; // Reset
                return;
            }
            
            Array.from(files).forEach(file => {
                if(file.type.startsWith('image/')){
                    let reader = new FileReader();
                    reader.onload = (e) => {
                        let img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.width = "60px";
                        img.style.height = "60px";
                        img.style.objectFit = "cover";
                        img.style.borderRadius = "5px";
                        img.style.border = "1px solid #ddd";
                        previewContainer.appendChild(img);
                    }
                    reader.readAsDataURL(file);
                }
            });
            dropArea.classList.add("has-image");
        }
    </script>
</body>
</html>
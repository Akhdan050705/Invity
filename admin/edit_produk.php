<?php
include 'cek_login.php';
include '../config.php';

// Cek ID
if(!isset($_GET['id'])){
    header("Location: produk.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM templates WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

// Jika tombol Update ditekan
if(isset($_POST['update'])){
    $nama = $_POST['nama_produk'];
    $kategori = $_POST['kategori'];
    $gambar_lama = $_POST['gambar_lama'];
    
    // Cek apakah user upload gambar baru
    if($_FILES['gambar']['name'] != "") {
        $gambar = $_FILES['gambar']['name'];
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $nama_gambar_baru = time() . '_' . $gambar;
        $target = "../uploads/" . $nama_gambar_baru;
        
        // Upload gambar baru
        if(move_uploaded_file($file_tmp, $target)){
            // Hapus gambar lama agar hemat storage
            if(file_exists("../uploads/".$gambar_lama)){
                unlink("../uploads/".$gambar_lama);
            }
            $gambar_final = $nama_gambar_baru;
        } else {
            echo "<script>alert('Gagal upload gambar baru!');</script>";
            $gambar_final = $gambar_lama; // Balik ke lama jika gagal
        }
    } else {
        // Jika tidak upload, pakai gambar lama
        $gambar_final = $gambar_lama;
    }
    
    $query_update = "UPDATE templates SET nama_produk='$nama', kategori='$kategori', gambar='$gambar_final' WHERE id='$id'";
    
    if(mysqli_query($conn, $query_update)){
        echo "<script>alert('Data Berhasil Diupdate!'); window.location='produk.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Produk - Invity</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <h2 class="page-title">Edit Template</h2>
        
        <div class="form-container">
            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="gambar_lama" value="<?php echo $data['gambar']; ?>">
                
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" value="<?php echo $data['nama_produk']; ?>" required>

                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-control">
                    <option value="Pernikahan" <?php if($data['kategori'] == 'Pernikahan') echo 'selected'; ?>>Pernikahan</option>
                    <option value="Ulang Tahun" <?php if($data['kategori'] == 'Ulang Tahun') echo 'selected'; ?>>Ulang Tahun</option>
                    <option value="Khitanan" <?php if($data['kategori'] == 'Khitanan') echo 'selected'; ?>>Khitanan</option>
                </select>

                <label class="form-label">Gambar Saat Ini</label>
                <br>
                <img src="../uploads/<?php echo $data['gambar']; ?>" width="150" style="border-radius: 10px; margin-bottom: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                
                <div style="border: 1px solid #ccc; padding: 10px; border-radius: 8px; margin-bottom: 20px; background: #fff;">
                    <p style="font-size: 12px; color: #666; margin-bottom: 5px;">Upload gambar baru jika ingin mengganti:</p>
                    <input type="file" name="gambar" accept="image/*">
                </div>

                <div style="overflow: hidden;">
                    <button type="submit" name="update" class="btn-save">Simpan Perubahan</button>
                    <a href="produk.php" class="btn-reset" style="text-decoration: none;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
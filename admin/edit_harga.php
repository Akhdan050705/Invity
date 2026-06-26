<?php
include 'cek_login.php';
include '../config.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tbl_harga WHERE id='$id'"));

if(isset($_POST['update'])){
    $harga = $_POST['harga'];
    $fitur = $_POST['fitur'];

    $query = "UPDATE tbl_harga SET harga='$harga', fitur='$fitur' WHERE id='$id'";
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Harga Berhasil Diupdate'); window.location='harga.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Harga - Invity</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <h2 class="page-title">Edit Harga</h2>
        <div class="form-container">
            <div style="background: #f4f4f4; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <strong>Item:</strong> <?php echo $data['kategori'] . " - " . $data['paket'] . " (" . $data['tipe_desain'] . ")"; ?>
            </div>

            <form action="" method="POST">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="<?php echo $data['harga']; ?>" required>

                <label class="form-label">Deskripsi Fitur</label>
                <textarea name="fitur" class="form-control" rows="5" required><?php echo $data['fitur']; ?></textarea>
                <small style="color:#666;">Gunakan koma (,) untuk memisahkan fitur jika ingin ditampilkan sebagai list.</small>

                <div style="margin-top:20px;">
                    <button type="submit" name="update" class="btn-save">Simpan Perubahan</button>
                    <a href="harga.php" class="btn-reset" style="text-decoration:none;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
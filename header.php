<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar">
    <div class="container nav-wrapper">
        <a href="index.php" class="logo">INVITY</a>
        
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="#koleksi">Koleksi</a></li>
            <li><a href="#pricelist">Harga</a></li>
            
            <?php if (isset($_SESSION['user_status']) && $_SESSION['user_status'] == 'login_user'): ?>
                <li><a href="riwayat_pesanan.php">Pesanan Saya</a></li>
                <li><a href="logout.php" class="btn-nav">Logout (<?php echo $_SESSION['user_nama']; ?>)</a></li>
            <?php else: ?>
                <li><a href="login_user.php" class="btn-nav">Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
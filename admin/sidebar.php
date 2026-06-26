<div class="sidebar">
    <div class="brand">
        <i class="fas fa-robot"></i> INVITY
    </div>

    <?php $page = basename($_SERVER['PHP_SELF']); ?>

    <a href="dashboard.php" class="menu-item <?php echo ($page == 'dashboard.php') ? 'active' : ''; ?>">
        <i class="fas fa-th-large"></i> Dashboard
    </a>
    
    <a href="pesanan.php" class="menu-item <?php echo ($page == 'pesanan.php') ? 'active' : ''; ?>">
        <i class="fas fa-shopping-cart"></i> Pesanan
    </a>

    <a href="kelola_iklan.php" class="menu-item <?php echo ($page == 'kelola_iklan.php') ? 'active' : ''; ?>">
        <i class="fas fa-bullhorn"></i> Kelola Iklan
    </a>

    <div style="font-size: 11px; color: #999; margin: 10px 0 5px 15px; font-weight: bold;">KOMUNIKASI</div>

    <a href="chat.php" class="menu-item <?php echo ($page == 'chat.php') ? 'active' : ''; ?>">
        <i class="fas fa-comments"></i> Chat User
    </a>

    <a href="chat_vendor.php" class="menu-item <?php echo ($page == 'chat_vendor.php') ? 'active' : ''; ?>">
        <i class="fas fa-store"></i> Chat Vendor
    </a>

    <a href="produk.php" class="menu-item <?php echo ($page == 'produk.php') ? 'active' : ''; ?>">
        <i class="fas fa-box"></i> Produk
    </a>
    
    <a href="harga.php" class="menu-item <?php echo ($page == 'harga.php') ? 'active' : ''; ?>">
        <i class="fas fa-tag"></i> Harga
    </a>

    <div class="menu-bottom">
        <a href="logout.php" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>
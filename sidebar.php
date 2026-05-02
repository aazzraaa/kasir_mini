<?php
// sidebar.php — Komponen sidebar, dipakai ulang di semua halaman
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

 $avatarLetter = strtoupper(substr($_SESSION['username'], 0, 1));
 $userName     = htmlspecialchars($_SESSION['username']);
 $userRole     = htmlspecialchars($_SESSION['role'] ?? 'Kasir');

function navItem($icon, $label, $page, $extraClass = '') {
    $active = (basename($_SERVER['PHP_SELF']) === $page . '.php') ? ' active' : '';
    echo '<a href="' . $page . '.php" class="nav-item' . $active . $extraClass . '">';
    echo '<i data-lucide="' . $icon . '"></i>';
    echo $label;
    echo '</a>';
}
?>

<!-- Mobile toggle -->
<button class="mobile-toggle" id="mobileToggle" aria-label="Menu">
    <i data-lucide="menu"></i>
</button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i data-lucide="store"></i></div>
        <span>Kasir Mini</span>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Menu</div>

        <?php navItem('layout-dashboard',   'Dashboard',          'dashboard'); ?>
        <?php navItem('shopping-cart',       'Transaksi Baru',     'transaksi'); ?>
        <?php navItem('scroll-text',         'Riwayat Transaksi',  'tampil_transaksi'); ?>

        <?php
        // Menu Kelola Barang hanya muncul untuk admin
        if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'):
            navItem('package', 'Kelola Barang', 'barang');
        endif;
        ?>
    </nav>

    <a href="logout.php" class="nav-item nav-logout" onclick="return confirm('Yakin ingin logout?')">
        <i data-lucide="log-out"></i>
        Logout
    </a>

    <div class="sidebar-user">
        <div class="avatar"><?= $avatarLetter ?></div>
        <div class="user-info">
            <div class="user-name"><?= $userName ?></div>
            <div class="user-role"><?= $userRole ?></div>
        </div>
    </div>
</aside>
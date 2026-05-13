<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="brand-logo">
            <div class="qris-icon">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
                    <rect x="2" y="2" width="11" height="11" rx="2" fill="white" opacity="0.9"/>
                    <rect x="15" y="2" width="11" height="11" rx="2" fill="white" opacity="0.9"/>
                    <rect x="2" y="15" width="11" height="11" rx="2" fill="white" opacity="0.9"/>
                    <rect x="17" y="17" width="3" height="3" fill="white"/>
                    <rect x="22" y="17" width="4" height="3" fill="white"/>
                    <rect x="17" y="22" width="9" height="4" rx="1" fill="white"/>
                    <rect x="4" y="4" width="7" height="7" rx="1" fill="#2563eb"/>
                    <rect x="17" y="4" width="7" height="7" rx="1" fill="#2563eb"/>
                    <rect x="4" y="17" width="7" height="7" rx="1" fill="#2563eb"/>
                </svg>
            </div>
            <div>
                <span class="brand-title">QRIS Dashboard</span>
                <span class="brand-sub">Transaksi Digital</span>
            </div>
        </div>
        <button class="sidebar-toggle-btn" id="sidebarToggleInner">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="user-info-sidebar">
        <div class="user-avatar-sm">
            <i class="bi bi-person-fill"></i>
        </div>
        <div>
            <div class="user-name-sm"><?= htmlspecialchars($_SESSION['user_nama'] ?? 'Admin') ?></div>
            <div class="user-role-sm"><?= ucfirst($_SESSION['user_role'] ?? 'admin') ?></div>
        </div>
    </div>

    <div class="sidebar-menu">
        <div class="menu-label">MENU UTAMA</div>
        <a href="dashboard.php" class="menu-item <?= $current == 'dashboard.php' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>
        <a href="tambah.php" class="menu-item <?= $current == 'tambah.php' ? 'active' : '' ?>">
            <i class="bi bi-plus-circle-fill"></i>
            <span>Tambah Transaksi</span>
        </a>
        <a href="riwayat.php" class="menu-item <?= $current == 'riwayat.php' ? 'active' : '' ?>">
            <i class="bi bi-clock-history"></i>
            <span>Riwayat Transaksi</span>
        </a>

        <div class="menu-label mt-3">AKUN</div>
        <a href="logout.php" class="menu-item menu-logout">
            <i class="bi bi-box-arrow-left"></i>
            <span>Logout</span>
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="footer-badge">
            <i class="bi bi-shield-check-fill"></i>
            Sistem Terenkripsi SSL
        </div>
    </div>
</nav>
<!-- OVERLAY for mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

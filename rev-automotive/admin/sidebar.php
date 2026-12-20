<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <h2>REV <span>ADMIN</span></h2>
        <small>STREET JDM COMMAND</small>
    </div>
    <nav class="sidebar-nav">
        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a href="edit_profile.php" class="<?= $currentPage === 'edit_profile.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-building"></i> Identitas & Latar Belakang
        </a>
        <a href="manage_services.php" class="<?= $currentPage === 'manage_services.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-layer-group"></i> Bidang Usaha
        </a>
        <a href="manage_projects.php" class="<?= $currentPage === 'manage_projects.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-car-burst"></i> Project Modifikasi
        </a>
        <a href="manage_team.php" class="<?= $currentPage === 'manage_team.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-users-gear"></i> Struktur Perusahaan
        </a>
        <a href="account_settings.php" class="<?= $currentPage === 'account_settings.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-key"></i> Pengaturan Akun
        </a>
    </nav>
    <div class="sidebar-footer">
        <a href="../index.php" target="_blank" class="btn-view-site">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Website
        </a>
        <a href="logout.php" class="btn-logout">
            <i class="fa-solid fa-power-off"></i> Logout
        </a>
    </div>
</aside>

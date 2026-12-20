<?php
require_once 'auth.php';
require_once '../config/database.php';

$totalServices = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$totalProjects = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$totalTeam     = $pdo->query("SELECT COUNT(*) FROM team_structure")->fetchColumn();
$company       = $pdo->query("SELECT company_name, updated_at FROM company_info LIMIT 1")->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — REV AUTOMOTIVE</title>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:ital,wght@0,600;0,700;1,700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-layout">
    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <header class="topbar">
            <div>
                <h1>GARAGE DASHBOARD</h1>
                <p>Selamat datang kembali, <strong><?= htmlspecialchars($_SESSION['admin_name']) ?></strong></p>
            </div>
            <span class="status-pill"><i class="fa-solid fa-circle"></i> SYSTEM ONLINE</span>
        </header>

        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-icon red"><i class="fa-solid fa-car-burst"></i></div>
                <div>
                    <h3><?= $totalProjects ?></h3>
                    <p>Total Project Modifikasi</p>
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-icon cyan"><i class="fa-solid fa-layer-group"></i></div>
                <div>
                    <h3><?= $totalServices ?></h3>
                    <p>Bidang Usaha & Layanan</p>
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-icon gold"><i class="fa-solid fa-users"></i></div>
                <div>
                    <h3><?= $totalTeam ?></h3>
                    <p>Anggota Struktur Tim</p>
                </div>
            </div>
        </div>

        <div class="panel-card">
            <h2><i class="fa-solid fa-bolt"></i> AKSI CEPAT PENGELOLAAN COMPANY PROFILE</h2>
            <p class="muted-text">Perubahan yang kamu simpan di panel ini akan langsung tampil secara real-time di halaman depan <strong><?= htmlspecialchars($company['company_name']) ?></strong>.</p>
            <div class="quick-actions">
                <a href="edit_profile.php" class="btn-admin btn-outline"><i class="fa-solid fa-pen"></i> Edit Latar Belakang & Nama Perusahaan</a>
                <a href="manage_projects.php" class="btn-admin btn-red"><i class="fa-solid fa-plus"></i> Tambah Project Mobil Baru</a>
                <a href="manage_team.php" class="btn-admin btn-outline"><i class="fa-solid fa-crown"></i> Update Nama CEO / Tim</a>
            </div>
        </div>
    </main>
</div>
</body>
</html>

<?php
require_once 'auth.php';
require_once '../config/database.php';

$msg = '';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM team_structure WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    header("Location: manage_team.php?msg=deleted");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id         = $_POST['id'] ?? '';
    $full_name  = trim($_POST['full_name']);
    $role_title = trim($_POST['role_title']);
    $division   = trim($_POST['division']);
    $bio        = trim($_POST['bio']);
    $sort_order = (int)$_POST['sort_order'];
    $photo_url  = $_POST['existing_photo'] ?? 'default_avatar.jpg';

    if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $newFilename = 'crew_' . time() . '_' . rand(100,999) . '.' . $ext;
            $uploadDir = '../assets/uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $newFilename)) {
                $photo_url = $newFilename;
            }
        }
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE team_structure SET full_name=?, role_title=?, division=?, bio=?, sort_order=?, photo_url=? WHERE id=?");
        $stmt->execute([$full_name, $role_title, $division, $bio, $sort_order, $photo_url, $id]);
        $msg = 'Struktur organisasi berhasil diperbarui!';
    } else {
        $stmt = $pdo->prepare("INSERT INTO team_structure (full_name, role_title, division, bio, sort_order, photo_url) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$full_name, $role_title, $division, $bio, $sort_order, $photo_url]);
        $msg = 'Anggota tim baru berhasil ditambahkan!';
    }
}

if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $msg = 'Anggota struktur perusahaan berhasil dihapus.';
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM team_structure WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editData = $stmt->fetch();
}

$team = $pdo->query("SELECT * FROM team_structure ORDER BY sort_order ASC, id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Struktur Perusahaan — REV AUTOMOTIVE</title>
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
                <h1>STRUKTUR PERUSAHAAN</h1>
                <p>Atur posisi CEO (Urutan 1) dan jajaran kepala divisi REV AUTOMOTIVE</p>
            </div>
        </header>

        <?php if ($msg): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <div class="panel-card">
            <h2><?= $editData ? 'EDIT ANGGOTA STRUKTUR' : 'TAMBAH ANGGOTA STRUKTUR' ?></h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
                <input type="hidden" name="existing_photo" value="<?= htmlspecialchars($editData['photo_url'] ?? 'default_avatar.jpg') ?>">

                <div class="form-row-3">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="full_name" value="<?= htmlspecialchars($editData['full_name'] ?? '') ?>" placeholder="Masukkan namamu sebagai CEO" required>
                    </div>
                    <div class="form-group">
                        <label>Jabatan (Role Title)</label>
                        <input type="text" name="role_title" value="<?= htmlspecialchars($editData['role_title'] ?? '') ?>" placeholder="Chief Executive Officer (CEO)" required>
                    </div>
                    <div class="form-group">
                        <label>Divisi</label>
                        <input type="text" name="division" value="<?= htmlspecialchars($editData['division'] ?? '') ?>" placeholder="Executive Board / Aero & Bodywork" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Urutan Tampil (Isi <code>1</code> untuk posisi CEO paling atas/kiri)</label>
                        <input type="number" name="sort_order" value="<?= htmlspecialchars($editData['sort_order'] ?? 2) ?>" min="1" max="99" required>
                    </div>
                    <div class="form-group">
                        <label>Upload Foto Profil (Opsional)</label>
                        <input type="file" name="photo" accept="image/*">
                    </div>
                </div>

                <div class="form-group">
                    <label>Bio / Tugas Singkat</label>
                    <input type="text" name="bio" value="<?= htmlspecialchars($editData['bio'] ?? '') ?>" placeholder="Contoh: Pendiri REV AUTOMOTIVE & pengarah desain body kit">
                </div>

                <button type="submit" class="btn-admin btn-red">
                    <i class="fa-solid fa-floppy-disk"></i> <?= $editData ? 'UPDATE STRUKTUR' : 'SIMPAN STRUKTUR' ?>
                </button>
                <?php if ($editData): ?>
                    <a href="manage_team.php" class="btn-admin btn-outline">Batal</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="panel-card">
            <h2>HIERARKI STRUKTUR SAAT INI</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Urutan</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Divisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($team as $t): ?>
                        <tr>
                            <td><strong>#<?= $t['sort_order'] ?></strong></td>
                            <td>
                                <strong><?= htmlspecialchars($t['full_name']) ?></strong>
                                <?php if ($t['sort_order'] == 1): ?>
                                    <span class="tag-pill red">CEO</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($t['role_title']) ?></td>
                            <td><?= htmlspecialchars($t['division']) ?></td>
                            <td class="action-cell">
                                <a href="?edit=<?= $t['id'] ?>" class="btn-sm btn-edit"><i class="fa-solid fa-pen"></i></a>
                                <a href="?delete=<?= $t['id'] ?>" class="btn-sm btn-del" onclick="return confirm('Hapus anggota ini?')"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>

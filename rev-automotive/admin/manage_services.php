<?php
require_once 'auth.php';
require_once '../config/database.php';

$msg = '';

// Hapus layanan
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    header("Location: manage_services.php?msg=deleted");
    exit;
}

// Tambah atau Update layanan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $icon_code = trim($_POST['icon_code']) ?: 'fa-car';

    if ($id) {
        $stmt = $pdo->prepare("UPDATE services SET title=?, category=?, description=?, icon_code=? WHERE id=?");
        $stmt->execute([$title, $category, $description, $icon_code, $id]);
        $msg = 'Bidang usaha berhasil diperbarui!';
    } else {
        $stmt = $pdo->prepare("INSERT INTO services (title, category, description, icon_code) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $category, $description, $icon_code]);
        $msg = 'Bidang usaha baru berhasil ditambahkan!';
    }
}

if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $msg = 'Bidang usaha telah dihapus.';
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editData = $stmt->fetch();
}

$services = $pdo->query("SELECT * FROM services ORDER BY id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Bidang Usaha — REV AUTOMOTIVE</title>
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
                <h1>KELOLA BIDANG USAHA</h1>
                <p>Atur lini bisnis, custom body kit, dan layanan bengkel</p>
            </div>
        </header>

        <?php if ($msg): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <div class="panel-card">
            <h2><?= $editData ? 'EDIT BIDANG USAHA' : 'TAMBAH BIDANG USAHA BARU' ?></h2>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
                <div class="form-row-3">
                    <div class="form-group">
                        <label>Nama Bidang Usaha / Layanan</label>
                        <input type="text" name="title" value="<?= htmlspecialchars($editData['title'] ?? '') ?>" placeholder="Contoh: Custom Widebody Kit" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" name="category" value="<?= htmlspecialchars($editData['category'] ?? '') ?>" placeholder="Contoh: Aero & Exterior" required>
                    </div>
                    <div class="form-group">
                        <label>Icon FontAwesome (Opsional)</label>
                        <input type="text" name="icon_code" value="<?= htmlspecialchars($editData['icon_code'] ?? 'fa-layer-group') ?>" placeholder="fa-car, fa-gauge-high, fa-users">
                    </div>
                </div>
                <div class="form-group">
                    <label>Deskripsi Layanan</label>
                    <textarea name="description" rows="3" required><?= htmlspecialchars($editData['description'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn-admin btn-red">
                    <i class="fa-solid fa-floppy-disk"></i> <?= $editData ? 'UPDATE LAYANAN' : 'TAMBAH LAYANAN' ?>
                </button>
                <?php if ($editData): ?>
                    <a href="manage_services.php" class="btn-admin btn-outline">Batal</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="panel-card">
            <h2>DAFTAR BIDANG USAHA AKTIF</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Icon</th>
                            <th>Nama Layanan</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($services as $s): ?>
                        <tr>
                            <td><i class="fa-solid <?= htmlspecialchars($s['icon_code']) ?> text-red"></i></td>
                            <td><strong><?= htmlspecialchars($s['title']) ?></strong></td>
                            <td><span class="tag-pill"><?= htmlspecialchars($s['category']) ?></span></td>
                            <td><?= htmlspecialchars($s['description']) ?></td>
                            <td class="action-cell">
                                <a href="?edit=<?= $s['id'] ?>" class="btn-sm btn-edit"><i class="fa-solid fa-pen"></i></a>
                                <a href="?delete=<?= $s['id'] ?>" class="btn-sm btn-del" onclick="return confirm('Hapus bidang usaha ini?')"><i class="fa-solid fa-trash"></i></a>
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

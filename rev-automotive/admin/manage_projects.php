<?php
require_once 'auth.php';
require_once '../config/database.php';

$msg = '';

// Hapus project
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    header("Location: manage_projects.php?msg=deleted");
    exit;
}

// Tambah atau Edit project
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id           = $_POST['id'] ?? '';
    $project_name = trim($_POST['project_name']);
    $car_model    = trim($_POST['car_model']);
    $category     = $_POST['category'];
    $year_built   = (int)$_POST['year_built'];
    $specs        = trim($_POST['specs']);
    $description  = trim($_POST['description']);
    $image_url    = $_POST['existing_image'] ?? 'default_car.jpg';

    // Handle Upload Gambar Mobil
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $newFilename = 'build_' . time() . '_' . rand(100,999) . '.' . $ext;
            $uploadDir = '../assets/uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newFilename)) {
                $image_url = $newFilename;
            }
        }
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE projects SET project_name=?, car_model=?, category=?, year_built=?, specs=?, description=?, image_url=? WHERE id=?");
        $stmt->execute([$project_name, $car_model, $category, $year_built, $specs, $description, $image_url, $id]);
        $msg = 'Data project modifikasi berhasil diperbarui!';
    } else {
        $stmt = $pdo->prepare("INSERT INTO projects (project_name, car_model, category, year_built, specs, description, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$project_name, $car_model, $category, $year_built, $specs, $description, $image_url]);
        $msg = 'Project modifikasi baru berhasil ditambahkan!';
    }
}

if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $msg = 'Project modifikasi berhasil dihapus.';
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editData = $stmt->fetch();
}

$projects = $pdo->query("SELECT * FROM projects ORDER BY year_built DESC, id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Project Modifikasi — REV AUTOMOTIVE</title>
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
                <h1>PROJECT MODIFIKASI</h1>
                <p>Kelola portofolio mobil JDM, custom body kit, dan spec sheet</p>
            </div>
        </header>

        <?php if ($msg): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <div class="panel-card">
            <h2><?= $editData ? 'EDIT PROJECT MODIFIKASI' : 'TAMBAH PROJECT BARU' ?></h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
                <input type="hidden" name="existing_image" value="<?= htmlspecialchars($editData['image_url'] ?? 'default_car.jpg') ?>">

                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Julukan Project</label>
                        <input type="text" name="project_name" value="<?= htmlspecialchars($editData['project_name'] ?? '') ?>" placeholder="Contoh: SHIBUYA PHANTOM S15" required>
                    </div>
                    <div class="form-group">
                        <label>Basis Mobil (Car Model)</label>
                        <input type="text" name="car_model" value="<?= htmlspecialchars($editData['car_model'] ?? '') ?>" placeholder="Contoh: Nissan Silvia S15 Spec-R" required>
                    </div>
                </div>

                <div class="form-row-3">
                    <div class="form-group">
                        <label>Kategori Modifikasi</label>
                        <select name="category" required>
                            <?php 
                            $cats = ['Full Build', 'Body Kit', 'Engine & Tuning', 'Restomod'];
                            foreach ($cats as $c): 
                                $sel = (($editData['category'] ?? '') === $c) ? 'selected' : '';
                            ?>
                                <option value="<?= $c ?>" <?= $sel ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tahun Pembuatan</label>
                        <input type="number" name="year_built" value="<?= htmlspecialchars($editData['year_built'] ?? date('Y')) ?>" min="1980" max="2030" required>
                    </div>
                    <div class="form-group">
                        <label>Upload Foto Mobil (JPG/PNG/WEBP)</label>
                        <input type="file" name="image" accept="image/*">
                    </div>
                </div>

                <div class="form-group">
                    <label>Technical Spec Sheet (Pisahkan tiap bagian dengan tanda <code>|</code>)</label>
                    <input type="text" name="specs" value="<?= htmlspecialchars($editData['specs'] ?? '') ?>" placeholder="Engine: 2JZ-GTE | Body Kit: REV Carbon Widebody | Wheels: Volk TE37" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi Singkat Project</label>
                    <textarea name="description" rows="3" required><?= htmlspecialchars($editData['description'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn-admin btn-red">
                    <i class="fa-solid fa-floppy-disk"></i> <?= $editData ? 'UPDATE PROJECT' : 'SIMPAN PROJECT' ?>
                </button>
                <?php if ($editData): ?>
                    <a href="manage_projects.php" class="btn-admin btn-outline">Batal</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="panel-card">
            <h2>DAFTAR PROJECT TERDAFTAR</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama Project</th>
                            <th>Mobil</th>
                            <th>Kategori</th>
                            <th>Tahun</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($projects as $p): 
                            $imgPath = '../assets/uploads/' . $p['image_url'];
                            $thumb = (file_exists($imgPath) && $p['image_url'] !== 'default_car.jpg')
                                ? $imgPath
                                : 'https://images.unsplash.com/photo-1614200187524-dc4b892acf16?auto=format&fit=crop&w=200&q=60';
                        ?>
                        <tr>
                            <td><img src="<?= htmlspecialchars($thumb) ?>" class="table-thumb" alt="Car"></td>
                            <td><strong><?= htmlspecialchars($p['project_name']) ?></strong></td>
                            <td><?= htmlspecialchars($p['car_model']) ?></td>
                            <td><span class="tag-pill"><?= htmlspecialchars($p['category']) ?></span></td>
                            <td><?= htmlspecialchars($p['year_built']) ?></td>
                            <td class="action-cell">
                                <a href="?edit=<?= $p['id'] ?>" class="btn-sm btn-edit"><i class="fa-solid fa-pen"></i></a>
                                <a href="?delete=<?= $p['id'] ?>" class="btn-sm btn-del" onclick="return confirm('Hapus project ini?')"><i class="fa-solid fa-trash"></i></a>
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

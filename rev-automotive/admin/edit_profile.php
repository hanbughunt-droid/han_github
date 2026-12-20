<?php
require_once 'auth.php';
require_once '../config/database.php';

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE company_info SET 
        company_name = ?, 
        tagline = ?, 
        background_story = ?, 
        vision = ?, 
        mission = ?, 
        address = ?, 
        whatsapp = ?, 
        instagram = ? 
        WHERE id = 1");
    $stmt->execute([
        $_POST['company_name'],
        $_POST['tagline'],
        $_POST['background_story'],
        $_POST['vision'],
        $_POST['mission'],
        $_POST['address'],
        $_POST['whatsapp'],
        $_POST['instagram']
    ]);
    $success = 'Identitas dan latar belakang perusahaan berhasil diperbarui!';
}

$info = $pdo->query("SELECT * FROM company_info WHERE id = 1")->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Perusahaan — REV AUTOMOTIVE</title>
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
                <h1>IDENTITAS & LATAR BELAKANG</h1>
                <p>Kelola informasi utama perusahaan REV AUTOMOTIVE</p>
            </div>
        </header>

        <?php if ($success): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= $success ?></div>
        <?php endif; ?>

        <div class="panel-card">
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Perusahaan</label>
                        <input type="text" name="company_name" value="<?= htmlspecialchars($info['company_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Tagline Utama</label>
                        <input type="text" name="tagline" value="<?= htmlspecialchars($info['tagline']) ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Latar Belakang Perusahaan (Cerita Garasi & Komunitas)</label>
                    <textarea name="background_story" rows="6" required><?= htmlspecialchars($info['background_story']) ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Visi Perusahaan</label>
                        <textarea name="vision" rows="3" required><?= htmlspecialchars($info['vision']) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Misi Utama</label>
                        <textarea name="mission" rows="3" required><?= htmlspecialchars($info['mission']) ?></textarea>
                    </div>
                </div>

                <div class="form-row-3">
                    <div class="form-group">
                        <label>Alamat Workshop</label>
                        <input type="text" name="address" value="<?= htmlspecialchars($info['address']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>No. WhatsApp (Format 628xxx)</label>
                        <input type="text" name="whatsapp" value="<?= htmlspecialchars($info['whatsapp']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Instagram (@username)</label>
                        <input type="text" name="instagram" value="<?= htmlspecialchars($info['instagram']) ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn-admin btn-red">
                    <i class="fa-solid fa-floppy-disk"></i> SIMPAN PERUBAHAN
                </button>
            </form>
        </div>
    </main>
</div>
</body>
</html>

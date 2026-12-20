<?php
require_once 'auth.php';
require_once '../config/database.php';

$success = '';
$error = '';

$stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$admin = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_username = trim($_POST['username'] ?? '');
    $new_fullname = trim($_POST['full_name'] ?? '');
    $current_pw   = $_POST['current_password'] ?? '';
    $new_pw       = $_POST['new_password'] ?? '';
    $confirm_pw   = $_POST['confirm_password'] ?? '';

    if (!$new_username || !$new_fullname || !$current_pw) {
        $error = 'Username, Nama Lengkap, dan Password Lama wajib diisi untuk verifikasi keamanan.';
    } elseif (!password_verify($current_pw, $admin['password'])) {
        $error = 'Password lama yang kamu masukkan salah!';
    } else {
        // Cek apakah username baru sudah dipakai admin lain
        $check = $pdo->prepare("SELECT id FROM admins WHERE username = ? AND id != ?");
        $check->execute([$new_username, $_SESSION['admin_id']]);
        if ($check->fetch()) {
            $error = 'Username tersebut sudah digunakan, pilih username lain.';
        } else {
            if (!empty($new_pw)) {
                if ($new_pw !== $confirm_pw) {
                    $error = 'Konfirmasi password baru tidak cocok!';
                } elseif (strlen($new_pw) < 5) {
                    $error = 'Password baru minimal 5 karakter.';
                } else {
                    $hashed = password_hash($new_pw, PASSWORD_DEFAULT);
                    $upd = $pdo->prepare("UPDATE admins SET username = ?, full_name = ?, password = ? WHERE id = ?");
                    $upd->execute([$new_username, $new_fullname, $hashed, $_SESSION['admin_id']]);
                    $_SESSION['admin_name'] = $new_fullname;
                    $success = 'Username, profil, dan password baru berhasil disimpan!';
                }
            } else {
                $upd = $pdo->prepare("UPDATE admins SET username = ?, full_name = ? WHERE id = ?");
                $upd->execute([$new_username, $new_fullname, $_SESSION['admin_id']]);
                $_SESSION['admin_name'] = $new_fullname;
                $success = 'Username dan nama admin berhasil diperbarui!';
            }

            // Refresh data admin
            $stmt->execute([$_SESSION['admin_id']]);
            $admin = $stmt->fetch();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun Admin — REV AUTOMOTIVE</title>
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
                <h1>PENGATURAN AKUN ADMIN</h1>
                <p>Ubah username dan password login Dashboard REV AUTOMOTIVE</p>
            </div>
        </header>

        <?php if ($success): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="panel-card" style="max-width: 680px;">
            <h2><i class="fa-solid fa-shield-halved"></i> KREDENSIAL LOGIN</h2>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Username Login</label>
                        <input type="text" name="username" value="<?= htmlspecialchars($admin['username']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Tampilan Admin</label>
                        <input type="text" name="full_name" value="<?= htmlspecialchars($admin['full_name']) ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Password Saat Ini (Wajib diisi untuk menyimpan perubahan)</label>
                    <div class="password-wrapper">
                        <input type="password" name="current_password" id="curPw" required placeholder="Masukkan password lama">
                        <button type="button" class="toggle-pw-btn" onclick="togglePassword('curPw', this)">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Password Baru (Kosongkan jika tidak ingin ganti)</label>
                        <div class="password-wrapper">
                            <input type="password" name="new_password" id="newPw" placeholder="Minimal 5 karakter">
                            <button type="button" class="toggle-pw-btn" onclick="togglePassword('newPw', this)">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <div class="password-wrapper">
                            <input type="password" name="confirm_password" id="confPw" placeholder="Ulangi password baru">
                            <button type="button" class="toggle-pw-btn" onclick="togglePassword('confPw', this)">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-admin btn-red">
                    <i class="fa-solid fa-key"></i> SIMPAN PENGATURAN AKUN
                </button>
            </form>
        </div>
    </main>
</div>

<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
</body>
</html>

<?php
session_start();
if (isset($_SESSION['user_id'])) { header("Location: dashboard.php"); exit(); }
require_once 'includes/koneksi.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama']      ?? '');
    $email    = trim($_POST['email']     ?? '');
    $username = trim($_POST['username']  ?? '');
    $password = $_POST['password']       ?? '';
    $konfirm  = $_POST['konfirmasi']     ?? '';
    $role     = $_POST['role']           ?? 'user';

    if (empty($nama) || empty($email) || empty($username) || empty($password)) {
        $error = 'Semua field wajib diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } elseif ($password !== $konfirm) {
        $error = 'Password dan konfirmasi password tidak cocok!';
    } else {
        $cek = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
        $cek->bind_param("ss", $username, $email);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $error = 'Username atau email sudah digunakan!';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (nama, email, username, password, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nama, $email, $username, $hash, $role);
            if ($stmt->execute()) {
                $success = 'Akun berhasil dibuat! Silakan login.';
            } else {
                $error = 'Gagal membuat akun: ' . $conn->error;
            }
            $stmt->close();
        }
        $cek->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | QRIS Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/css/register.css" rel="stylesheet">
</head>
<body>
<div class="bg-wrap"></div>

<div class="register-wrap">
    <div class="register-card">
        <div class="register-logo">
            <svg width="34" height="34" viewBox="0 0 28 28" fill="none">
                <rect x="2" y="2" width="11" height="11" rx="2" fill="white" opacity="0.9"/>
                <rect x="15" y="2" width="11" height="11" rx="2" fill="white" opacity="0.9"/>
                <rect x="2" y="15" width="11" height="11" rx="2" fill="white" opacity="0.9"/>
                <rect x="4" y="4" width="7" height="7" rx="1" fill="#2563eb"/>
                <rect x="17" y="4" width="7" height="7" rx="1" fill="#2563eb"/>
                <rect x="4" y="17" width="7" height="7" rx="1" fill="#2563eb"/>
                <rect x="17" y="17" width="3" height="3" fill="white"/>
                <rect x="22" y="17" width="4" height="3" fill="white"/>
                <rect x="17" y="22" width="9" height="4" rx="1" fill="white"/>
            </svg>
        </div>
        <div class="register-title">Buat Akun Baru</div>
        <div class="register-subtitle">Daftarkan diri untuk mengakses QRIS Dashboard</div>

        <?php if ($error): ?>
        <div class="alert-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <?= $success ?>
        </div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST" action="register.php">
            <label class="form-label-custom">Nama Lengkap</label>
            <div class="input-wrap">
                <i class="bi bi-person"></i>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap"
                    value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
            </div>

            <label class="form-label-custom">Email</label>
            <div class="input-wrap">
                <i class="bi bi-envelope"></i>
                <input type="email" name="email" placeholder="Masukkan email"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>

            <label class="form-label-custom">Username</label>
            <div class="input-wrap">
                <i class="bi bi-at"></i>
                <input type="text" name="username" placeholder="Buat username"
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
            </div>

            <div class="divider">Password</div>

            <label class="form-label-custom">Password</label>
            <div class="input-wrap">
                <i class="bi bi-lock"></i>
                <input type="password" name="password" placeholder="Minimal 6 karakter" required>
            </div>

            <label class="form-label-custom">Konfirmasi Password</label>
            <div class="input-wrap">
                <i class="bi bi-lock-fill"></i>
                <input type="password" name="konfirmasi" placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="register-btn">
                <i class="bi bi-person-plus-fill me-2"></i>Buat Akun
            </button>
        </form>
        <?php endif; ?>

        <div class="login-link">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>

        <div class="register-footer">&copy; 2025 QRIS Dashboard &mdash; Transaksi Digital</div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

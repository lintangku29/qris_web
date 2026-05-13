<?php
require_once 'includes/session.php';
require_once 'includes/koneksi.php';

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode        = generateKode($conn);
    $tanggal     = $_POST['tanggal'] ?? '';
    $waktu       = $_POST['waktu']   ?? date('H:i:s');
    $jenis       = $_POST['jenis']   ?? '';
    $metode      = $_POST['metode']  ?? '';
    $nominal     = (float)str_replace(['.', ',', 'Rp', ' '], '', $_POST['nominal'] ?? '');
    $keterangan  = trim($_POST['keterangan'] ?? '');
    $status      = $_POST['status'] ?? 'sukses';

    if (empty($tanggal) || empty($jenis) || empty($metode) || $nominal <= 0) {
        $error = 'Semua field wajib diisi dengan benar!';
    } else {
        $user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("INSERT INTO transaksi (user_id, kode_transaksi, tanggal, waktu, jenis, metode, nominal, keterangan, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isssssdss", $user_id, $kode, $tanggal, $waktu, $jenis, $metode, $nominal, $keterangan, $status);
        if ($stmt->execute()) {
            $success = "Transaksi <strong>$kode</strong> berhasil ditambahkan!";
        } else {
            $error = 'Gagal menyimpan: ' . $conn->error;
        }
        $stmt->close();
    }
}
$today = date('Y-m-d');
$now   = date('H:i');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Transaksi | QRIS Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap');

* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f0f4ff; color: #1e293b; min-height: 100vh; }

.sidebar {
    position: fixed; left: 0; top: 0; bottom: 0; width: 260px;
    background: linear-gradient(160deg, #0f172a 0%, #1e3a8a 60%, #1e40af 100%);
    z-index: 1000; display: flex; flex-direction: column;
    transition: transform 0.3s ease; overflow-y: auto;
}
.sidebar-header {
    padding: 1.5rem 1.25rem 1rem;
    display: flex; align-items: center; justify-content: space-between;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
.brand-logo { display: flex; align-items: center; gap: 0.75rem; }
.qris-icon {
    width: 44px; height: 44px;
    background: linear-gradient(135deg, #2563eb, #06b6d4);
    border-radius: 12px; display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 12px rgba(37,99,235,0.4);
}
.brand-title { display: block; font-family: 'Space Grotesk',sans-serif; font-weight: 700; font-size: 0.95rem; color: white; }
.brand-sub   { display: block; font-size: 0.7rem; color: rgba(255,255,255,0.5); }
.sidebar-toggle-btn {
    background: rgba(255,255,255,0.1); border: none; color: white;
    width: 30px; height: 30px; border-radius: 8px; cursor: pointer; display: none;
    align-items: center; justify-content: center;
}
.user-info-sidebar {
    padding: 1rem 1.25rem; display: flex; align-items: center; gap: 0.75rem;
    border-bottom: 1px solid rgba(255,255,255,0.08);
}
.user-avatar-sm {
    width: 36px; height: 36px; background: linear-gradient(135deg,#06b6d4,#2563eb);
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    font-size: 1rem; color: white; flex-shrink: 0;
}
.user-name-sm { font-size: 0.82rem; font-weight: 600; color: white; }
.user-role-sm { font-size: 0.68rem; color: rgba(255,255,255,0.45); }
.sidebar-menu { flex: 1; padding: 1rem 0.75rem; }
.menu-label {
    font-size: 0.65rem; font-weight: 700; color: rgba(255,255,255,0.3);
    letter-spacing: 0.12em; text-transform: uppercase; padding: 0.5rem 0.75rem; margin-bottom: 0.25rem;
}
.menu-item {
    display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem;
    color: rgba(255,255,255,0.65); text-decoration: none; border-radius: 12px;
    font-size: 0.875rem; font-weight: 500; transition: all 0.2s; margin-bottom: 0.25rem;
}
.menu-item:hover { background: rgba(255,255,255,0.1); color: white; transform: translateX(2px); }
.menu-item.active {
    background: linear-gradient(90deg, rgba(37,99,235,0.8), rgba(6,182,212,0.5));
    color: white; box-shadow: 0 4px 12px rgba(37,99,235,0.3);
}
.menu-item.menu-logout { color: rgba(251,113,133,0.8); }
.menu-item.menu-logout:hover { background: rgba(239,68,68,0.15); color: #fb7185; }
.sidebar-footer { padding: 1rem 1.25rem; border-top: 1px solid rgba(255,255,255,0.08); font-size: 0.7rem; color: rgba(255,255,255,0.35); }
.sidebar-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 999; display: none; }
.sidebar-overlay.show { display: block; }

.main-wrapper { margin-left: 260px; min-height: 100vh; }
.topbar {
    position: sticky; top: 0; z-index: 100;
    background: rgba(255,255,255,0.9); backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(255,255,255,0.5);
    padding: 0.875rem 2rem; display: flex; align-items: center; justify-content: space-between;
}
.topbar-left { display: flex; align-items: center; gap: 1rem; }
.topbar-hamburger { background: none; border: none; font-size: 1.3rem; color: #1e293b; cursor: pointer; display: none; }
.page-title { font-family: 'Space Grotesk',sans-serif; font-weight: 700; font-size: 1.2rem; color: #0f172a; }
.page-subtitle { font-size: 0.75rem; color: #64748b; }
.page-content { padding: 2rem; }

.form-card { background: white; border-radius: 16px; box-shadow: 0 4px 24px rgba(37,99,235,0.10); padding: 2rem; }
.form-section-title {
    font-family: 'Space Grotesk',sans-serif; font-weight: 700; font-size: 0.9rem;
    color: #2563eb; text-transform: uppercase; letter-spacing: 0.08em;
    margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;
}
.form-section-title::after { content: ''; flex: 1; height: 1px; background: linear-gradient(90deg, #dbeafe, transparent); }
.form-label-custom { font-size: 0.82rem; font-weight: 600; color: #374151; margin-bottom: 0.4rem; display: block; }
.form-control-custom {
    width: 100%; padding: 0.65rem 1rem; border: 1.5px solid #e2e8f0;
    border-radius: 10px; font-family: 'Plus Jakarta Sans',sans-serif;
    font-size: 0.875rem; color: #1e293b; transition: all 0.2s; background: white;
    appearance: none;
}
.form-control-custom:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }

.btn-primary-custom {
    background: linear-gradient(135deg, #2563eb, #06b6d4); color: white; border: none;
    padding: 0.75rem 1.75rem; border-radius: 12px; font-family: 'Plus Jakarta Sans',sans-serif;
    font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: all 0.2s;
    display: inline-flex; align-items: center; gap: 0.5rem;
    box-shadow: 0 4px 12px rgba(37,99,235,0.3); text-decoration: none;
}
.btn-primary-custom:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(37,99,235,0.4); color: white; }
.btn-secondary-custom {
    background: #f1f5f9; color: #475569; border: 1.5px solid #e2e8f0;
    padding: 0.75rem 1.5rem; border-radius: 12px; font-family: 'Plus Jakarta Sans',sans-serif;
    font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: all 0.2s;
    display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none;
}
.btn-secondary-custom:hover { background: #e2e8f0; color: #1e293b; }

.alert-custom {
    padding: 0.875rem 1.25rem; border-radius: 12px;
    display: flex; align-items: center; gap: 0.75rem;
    font-size: 0.875rem; font-weight: 500; margin-bottom: 1.5rem;
    animation: slideDown 0.3s ease;
}
.alert-custom.success { background: #d1fae5; color: #065f46; border-left: 4px solid #10b981; }
.alert-custom.error   { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }
@keyframes slideDown { from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:translateY(0); } }

@media (max-width: 992px) {
    .sidebar { transform: translateX(-100%); }
    .sidebar.open { transform: translateX(0); }
    .sidebar-toggle-btn { display: flex; }
    .topbar-hamburger { display: block; }
    .main-wrapper { margin-left: 0; }
    .page-content { padding: 1.25rem; }
}
</style>
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<div class="main-wrapper">
    <div class="topbar">
        <div class="topbar-left">
            <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
            <div>
                <div class="page-title">Tambah Transaksi</div>
                <div class="page-subtitle">Input data transaksi baru</div>
            </div>
        </div>
        <div class="topbar-right">
            <a href="riwayat.php" class="btn-secondary-custom" style="padding:0.45rem 1rem;font-size:0.8rem;">
                <i class="bi bi-list-ul"></i> Lihat Riwayat
            </a>
        </div>
    </div>

    <div class="page-content">
        <div class="form-card">
            <?php if ($success): ?>
            <div class="alert-custom success">
                <i class="bi bi-check-circle-fill"></i><?= $success ?>
                <a href="tambah.php" style="margin-left:auto;color:inherit;font-weight:700;text-decoration:none;">+ Tambah Lagi</a>
            </div>
            <?php endif; ?>
            <?php if ($error): ?>
            <div class="alert-custom error"><i class="bi bi-exclamation-circle-fill"></i><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" action="tambah.php" id="formTambah">
                <div class="form-section-title"><i class="bi bi-info-circle"></i> Informasi Dasar</div>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label-custom">Tanggal Transaksi *</label>
                        <input type="date" name="tanggal" class="form-control-custom"
                            value="<?= $_POST['tanggal'] ?? $today ?>" max="<?= $today ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Waktu Transaksi *</label>
                        <input type="time" name="waktu" class="form-control-custom"
                            value="<?= $_POST['waktu'] ?? $now ?>" required>
                    </div>
                </div>

                <div class="form-section-title"><i class="bi bi-credit-card"></i> Jenis &amp; Metode</div>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label-custom">Jenis Transaksi *</label>
                        <select name="jenis" class="form-control-custom" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="masuk"  <?= ($_POST['jenis']??'')==='masuk' ?'selected':'' ?>>Masuk (Pendapatan)</option>
                            <option value="keluar" <?= ($_POST['jenis']??'')==='keluar'?'selected':'' ?>>Keluar (Pengeluaran)</option>
                            <option value="refund" <?= ($_POST['jenis']??'')==='refund'?'selected':'' ?>>Refund</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Metode Pembayaran *</label>
                        <select name="metode" class="form-control-custom" required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="GoPay">GoPay</option>
                            <option value="OVO">OVO</option>
                            <option value="Dana">Dana</option>
                            <option value="ShopeePay">ShopeePay</option>
                            <option value="LinkAja">LinkAja</option>
                            <option value="Tunai">Tunai / Cash</option>
                        </select>
                    </div>
                </div>

                <div class="form-section-title"><i class="bi bi-cash-coin"></i> Nominal &amp; Keterangan</div>
                <div class="row g-3 mb-4">
                    <div class="col-md-7">
                        <label class="form-label-custom">Nominal (Rupiah) *</label>
                        <div style="position:relative;">
                            <span style="position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:#64748b;font-weight:700;font-size:0.85rem;">Rp</span>
                            <input type="text" name="nominal" id="nominalInput" class="form-control-custom"
                                style="padding-left:2.5rem;" placeholder="0" required autocomplete="off"
                                value="<?= $_POST['nominal'] ?? '' ?>">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label-custom">Status Transaksi</label>
                        <select name="status" class="form-control-custom">
                            <option value="sukses">Sukses</option>
                            <option value="pending">Pending</option>
                            <option value="gagal">Gagal</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label-custom">Keterangan / Deskripsi</label>
                        <textarea name="keterangan" class="form-control-custom" rows="3"
                            placeholder="Contoh: Pembayaran makan siang, Bayar supplier..."
                            style="resize:vertical;"><?= htmlspecialchars($_POST['keterangan'] ?? '') ?></textarea>
                    </div>
                </div>

                <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-plus-circle-fill"></i> Simpan Transaksi
                    </button>
                    <a href="dashboard.php" class="btn-secondary-custom">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
const nominalInput = document.getElementById('nominalInput');
nominalInput.addEventListener('input', function () {
    let val = this.value.replace(/\D/g, '');
    this.value = val ? parseInt(val).toLocaleString('id-ID') : '';
});
document.getElementById('formTambah').addEventListener('submit', function () {
    nominalInput.value = nominalInput.value.replace(/\./g, '');
});
</script>
</body>
</html>

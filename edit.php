<?php
require_once 'includes/session.php';
require_once 'includes/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header("Location: riwayat.php");
    exit();
}

$uid = (int)$_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM transaksi WHERE id = ? AND user_id = ? LIMIT 1");
$stmt->bind_param("ii", $id, $uid);
$stmt->execute();
$trx = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$trx) {
    header("Location: riwayat.php?error=notfound");
    exit();
}

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal     = $_POST['tanggal'] ?? '';
    $waktu       = $_POST['waktu']   ?? '';
    $jenis       = $_POST['jenis']   ?? '';
    $metode      = $_POST['metode']  ?? '';
    $nominal_raw = str_replace(['.', ',', 'Rp', ' '], '', $_POST['nominal'] ?? '');
    $nominal     = (float)$nominal_raw;
    $keterangan  = trim($_POST['keterangan'] ?? '');
    $status      = $_POST['status'] ?? 'sukses';

    if (empty($tanggal) || empty($jenis) || empty($metode) || $nominal <= 0) {
        $error = 'Semua field wajib diisi!';
    } else {
        $uid = (int)$_SESSION['user_id'];
       $stmt = $conn->prepare("UPDATE transaksi SET tanggal=?, waktu=?, jenis=?, metode=?, nominal=?, keterangan=?, status=? WHERE id=? AND user_id=?");
$stmt->bind_param("ssssdssii", $tanggal, $waktu, $jenis, $metode, $nominal, $keterangan, $status, $id, $uid);
        if ($stmt->execute()) {
            $success = 'Transaksi berhasil diperbarui!';
            
            $stmt2 = $conn->prepare("SELECT * FROM transaksi WHERE id = ? LIMIT 1");
            $stmt2->bind_param("i", $id);
            $stmt2->execute();
            $trx = $stmt2->get_result()->fetch_assoc();
            $stmt2->close();
        } else {
            $error = 'Gagal memperbarui: ' . $conn->error;
        }
        $stmt->close();
    }
}

$metodeList = ['QRIS','Transfer Bank','GoPay','OVO','Dana','ShopeePay','LinkAja','Tunai'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi | QRIS Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/edit.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<div class="main-wrapper">
    <div class="topbar">
        <div class="topbar-left">
            <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
            <div>
                <div class="page-title">Edit Transaksi</div>
                <div class="page-subtitle"><?= $trx['kode_transaksi'] ?></div>
            </div>
        </div>
        <div class="topbar-right">
            <a href="riwayat.php" class="btn-secondary-custom" style="padding:0.45rem 1rem;font-size:0.8rem;">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="page-content">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="form-card">

                    <div class="alert-custom info" style="margin-bottom:1.5rem;">
                        <i class="bi bi-info-circle-fill"></i>
                        Mengedit transaksi: <strong><?= $trx['kode_transaksi'] ?></strong>
                        &mdash; dibuat pada <?= formatTanggal($trx['tanggal']) ?>
                    </div>

                    <?php if ($success): ?>
                    <div class="alert-custom success"><i class="bi bi-check-circle-fill"></i><?= $success ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                    <div class="alert-custom error"><i class="bi bi-exclamation-circle-fill"></i><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST" action="edit.php?id=<?= $id ?>" id="formEdit">

                        <div class="form-section-title"><i class="bi bi-info-circle"></i> Informasi Dasar</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label-custom">Tanggal Transaksi *</label>
                                <input type="date" name="tanggal" class="form-control-custom"
                                    value="<?= $trx['tanggal'] ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Waktu Transaksi *</label>
                                <input type="time" name="waktu" class="form-control-custom"
                                    value="<?= substr($trx['waktu'],0,5) ?>" required>
                            </div>
                        </div>

                        <div class="form-section-title"><i class="bi bi-credit-card"></i> Jenis & Metode</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label-custom">Jenis Transaksi *</label>
                                <select name="jenis" class="form-control-custom" required>
                                    <option value="masuk"  <?= $trx['jenis']==='masuk'?'selected':''  ?>> Masuk (Pendapatan)</option>
                                    <option value="keluar" <?= $trx['jenis']==='keluar'?'selected':'' ?>> Keluar (Pengeluaran)</option>
                                    <option value="refund" <?= $trx['jenis']==='refund'?'selected':'' ?>> Refund</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Metode Pembayaran *</label>
                                <select name="metode" class="form-control-custom" required>
                                    <?php foreach ($metodeList as $m): ?>
                                    <option value="<?= $m ?>" <?= $trx['metode']===$m?'selected':'' ?>><?= $m ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-section-title"><i class="bi bi-cash-coin"></i> Nominal & Keterangan</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-7">
                                <label class="form-label-custom">Nominal (Rupiah) *</label>
                                <div style="position:relative;">
                                    <span style="position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:#64748b;font-weight:700;font-size:0.85rem;">Rp</span>
                                    <input type="text" name="nominal" id="nominalInput" class="form-control-custom"
                                        style="padding-left:2.5rem;"
                                        value="<?= number_format($trx['nominal'], 0, ',', '.') ?>"
                                        required autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label-custom">Status Transaksi</label>
                                <select name="status" class="form-control-custom">
                                    <option value="sukses"  <?= $trx['status']==='sukses'?'selected':''  ?>> Sukses</option>
                                    <option value="pending" <?= $trx['status']==='pending'?'selected':'' ?>> Pending</option>
                                    <option value="gagal"   <?= $trx['status']==='gagal'?'selected':''   ?>> Gagal</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label-custom">Keterangan</label>
                                <textarea name="keterangan" class="form-control-custom" rows="3"
                                    style="resize:vertical;"><?= htmlspecialchars($trx['keterangan']) ?></textarea>
                            </div>
                        </div>

                        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                            <button type="submit" class="btn-primary-custom">
                                <i class="bi bi-check-circle-fill"></i> Simpan Perubahan
                            </button>
                            <a href="riwayat.php" class="btn-secondary-custom">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>

                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card-glass">
                    <div class="card-header-custom">
                        <div class="card-title-custom"><i class="bi bi-clock-history"></i> Info Transaksi</div>
                    </div>
                    <div style="padding:1.25rem;font-size:0.83rem;">
                        <?php
                        $fields = [
                            'Kode' => $trx['kode_transaksi'],
                            'Dibuat' => formatTanggal($trx['tanggal']) . ' ' . substr($trx['waktu'],0,5),
                            'Terakhir diubah' => date('d M Y H:i', strtotime($trx['updated_at'])),
                        ];
                        foreach ($fields as $k => $v):
                        ?>
                        <div style="display:flex;justify-content:space-between;padding:0.5rem 0;border-bottom:1px solid #f1f5f9;">
                            <span style="color:#94a3b8;font-weight:500;"><?= $k ?></span>
                            <span style="font-weight:600;color:#1e293b;"><?= $v ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
const nominalInput = document.getElementById('nominalInput');
nominalInput.addEventListener('input', function() {
    let val = this.value.replace(/\D/g, '');
    this.value = val ? parseInt(val).toLocaleString('id-ID') : '';
});
document.getElementById('formEdit').addEventListener('submit', function() {
    nominalInput.value = nominalInput.value.replace(/\./g, '');
});
</script>
</body>
</html>

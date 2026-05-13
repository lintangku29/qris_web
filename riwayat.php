<?php
require_once 'includes/session.php';
require_once 'includes/koneksi.php';

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
       $uid = (int)$_SESSION['user_id'];
$stmt = $conn->prepare("DELETE FROM transaksi WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $uid);
        if ($stmt->execute()) {
            $success = 'Transaksi berhasil dihapus.';
        } else {
            $error = 'Gagal menghapus transaksi.';
        }
        $stmt->close();
    }
}

$search    = trim($_GET['search'] ?? '');
$filter_j  = $_GET['jenis']   ?? '';
$filter_m  = $_GET['metode']  ?? '';
$filter_s  = $_GET['status']  ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to   = $_GET['date_to']   ?? '';

$per_page    = 10;
$page        = max(1, (int)($_GET['page'] ?? 1));
$offset      = ($page - 1) * $per_page;

$uid = (int)$_SESSION['user_id'];
$where = ["user_id = $uid"]; $params = []; $types = '';
if ($search) {
    $where[] = "(kode_transaksi LIKE ? OR keterangan LIKE ?)";
    $s = "%$search%";
    $params[] = $s; $params[] = $s;
    $types .= 'ss';
}
if ($filter_j) { $where[] = "jenis = ?"; $params[] = $filter_j; $types .= 's'; }
if ($filter_m) { $where[] = "metode = ?"; $params[] = $filter_m; $types .= 's'; }
if ($filter_s) { $where[] = "status = ?"; $params[] = $filter_s; $types .= 's'; }
if ($date_from) { $where[] = "tanggal >= ?"; $params[] = $date_from; $types .= 's'; }
if ($date_to)   { $where[] = "tanggal <= ?"; $params[] = $date_to;   $types .= 's'; }

$whereStr = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countQ = "SELECT COUNT(*) as total FROM transaksi $whereStr";
if ($params) {
    $stmt = $conn->prepare($countQ);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $total_rows = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();
} else {
    $total_rows = $conn->query($countQ)->fetch_assoc()['total'];
}
$total_pages = ceil($total_rows / $per_page);

$dataQ = "SELECT * FROM transaksi $whereStr ORDER BY tanggal DESC, waktu DESC LIMIT $per_page OFFSET $offset";
if ($params) {
    $stmt = $conn->prepare($dataQ);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $rows = $stmt->get_result();
    $stmt->close();
} else {
    $rows = $conn->query($dataQ);
}

$metodeList = ['QRIS','Transfer Bank','GoPay','OVO','Dana','ShopeePay','LinkAja','Tunai'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi | QRIS Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/riwayat.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<div class="main-wrapper">
    <div class="topbar">
        <div class="topbar-left">
            <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
            <div>
                <div class="page-title">Riwayat Transaksi</div>
                <div class="page-subtitle">Total <?= number_format($total_rows) ?> data ditemukan</div>
            </div>
        </div>
        <div class="topbar-right">
            <a href="tambah.php" class="btn-primary-custom" style="padding:0.45rem 1rem;font-size:0.8rem;">
                <i class="bi bi-plus-lg"></i> Tambah Baru
            </a>
        </div>
    </div>

    <div class="page-content">

        <?php if ($success): ?>
        <div class="alert-custom success"><i class="bi bi-check-circle-fill"></i><?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert-custom error"><i class="bi bi-exclamation-circle-fill"></i><?= $error ?></div>
        <?php endif; ?>

        <div class="card-glass">

            <div class="card-header-custom" style="flex-direction:column;align-items:stretch;gap:0.75rem;">
                <form method="GET" action="riwayat.php">
                    <div class="filter-bar">
                        <!-- Search -->
                        <div class="search-input-wrapper">
                            <i class="bi bi-search"></i>
                            <input type="text" name="search" class="search-input"
                                placeholder="Cari kode atau keterangan..."
                                value="<?= htmlspecialchars($search) ?>">
                        </div>
                        <!-- Jenis -->
                        <select name="jenis" class="filter-select">
                            <option value="">Semua Jenis</option>
                            <option value="masuk"  <?= $filter_j==='masuk'?'selected':''  ?>>📥 Masuk</option>
                            <option value="keluar" <?= $filter_j==='keluar'?'selected':'' ?>>📤 Keluar</option>
                            <option value="refund" <?= $filter_j==='refund'?'selected':'' ?>>🔄 Refund</option>
                        </select>
                        <!-- Metode -->
                        <select name="metode" class="filter-select">
                            <option value="">Semua Metode</option>
                            <?php foreach ($metodeList as $m): ?>
                            <option value="<?= $m ?>" <?= $filter_m===$m?'selected':'' ?>><?= $m ?></option>
                            <?php endforeach; ?>
                        </select>
                        <!-- Status -->
                        <select name="status" class="filter-select" style="min-width:120px;">
                            <option value="">Semua Status</option>
                            <option value="sukses"  <?= $filter_s==='sukses'?'selected':''  ?>>✅ Sukses</option>
                            <option value="pending" <?= $filter_s==='pending'?'selected':'' ?>>⏳ Pending</option>
                            <option value="gagal"   <?= $filter_s==='gagal'?'selected':''   ?>>❌ Gagal</option>
                        </select>
                        <!-- Date range -->
                        <input type="date" name="date_from" class="filter-select" value="<?= $date_from ?>" style="min-width:140px;" title="Dari tanggal">
                        <input type="date" name="date_to" class="filter-select" value="<?= $date_to ?>" style="min-width:140px;" title="Sampai tanggal">
                        <!-- Submit -->
                        <button type="submit" class="btn-primary-custom" style="padding:0.6rem 1.25rem;font-size:0.85rem;">
                            <i class="bi bi-funnel-fill"></i> Filter
                        </button>
                        <?php if ($search || $filter_j || $filter_m || $filter_s || $date_from || $date_to): ?>
                        <a href="riwayat.php" class="btn-secondary-custom" style="padding:0.6rem 1rem;font-size:0.85rem;">
                            <i class="bi bi-x"></i> Reset
                        </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- TABLE -->
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Metode</th>
                            <th>Keterangan</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($rows->num_rows === 0): ?>
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <p>Tidak ada transaksi ditemukan.</p>
                                </div>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php $no = $offset + 1; while ($row = $rows->fetch_assoc()): ?>
                        <tr>
                            <td style="color:#94a3b8;font-size:0.8rem;"><?= $no++ ?></td>
                            <td><span class="kode-trx"><?= $row['kode_transaksi'] ?></span></td>
                            <td>
                                <div style="font-weight:600;font-size:0.82rem;"><?= formatTanggal($row['tanggal']) ?></div>
                                <div style="font-size:0.72rem;color:#94a3b8;"><?= substr($row['waktu'],0,5) ?></div>
                            </td>
                            <td>
                                <?php $jicons = ['masuk'=>'bi-arrow-down-left','keluar'=>'bi-arrow-up-right','refund'=>'bi-arrow-counterclockwise']; ?>
                                <span class="badge-jenis <?= $row['jenis'] ?>">
                                    <i class="bi <?= $jicons[$row['jenis']] ?>"></i>
                                    <?= ucfirst($row['jenis']) ?>
                                </span>
                            </td>
                            <td><span class="badge-metode"><i class="bi bi-credit-card-2-front"></i><?= $row['metode'] ?></span></td>
                            <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:#64748b;font-size:0.82rem;" title="<?= htmlspecialchars($row['keterangan']) ?>">
                                <?= htmlspecialchars($row['keterangan'] ?: '-') ?>
                            </td>
                            <td>
                                <span class="nominal-text <?= $row['jenis'] ?>">
                                    <?= $row['jenis']==='keluar'?'-':($row['jenis']==='refund'?'~':'+') ?>
                                    <?= formatRupiah($row['nominal']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge-status <?= $row['status'] ?>">
                                    <i class="bi bi-circle-fill" style="font-size:0.45rem;"></i>
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            <td>
                                <div style="display:flex;gap:0.375rem;">
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn-action edit" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <button class="btn-action del" title="Hapus"
                                        onclick="confirmDelete(<?= $row['id'] ?>, '<?= $row['kode_transaksi'] ?>')">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            <?php if ($total_pages > 1): ?>
            <div style="padding:1rem 1.5rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;border-top:1px solid #f1f5f9;">
                <div style="font-size:0.8rem;color:#64748b;">
                    Menampilkan <?= $offset+1 ?>–<?= min($offset+$per_page, $total_rows) ?> dari <?= number_format($total_rows) ?> data
                </div>
                <div class="pagination-custom">
                    <!-- Prev -->
                    <?php $q = http_build_query(array_merge($_GET,['page'=>$page-1])); ?>
                    <a href="?<?= $q ?>" class="page-btn <?= $page<=1?'disabled':'' ?>">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                    <!-- Pages -->
                    <?php for ($p = max(1,$page-2); $p <= min($total_pages,$page+2); $p++): ?>
                    <?php $q = http_build_query(array_merge($_GET,['page'=>$p])); ?>
                    <a href="?<?= $q ?>" class="page-btn <?= $p===$page?'active':'' ?>"><?= $p ?></a>
                    <?php endfor; ?>
                    <!-- Next -->
                    <?php $q = http_build_query(array_merge($_GET,['page'=>$page+1])); ?>
                    <a href="?<?= $q ?>" class="page-btn <?= $page>=$total_pages?'disabled':'' ?>">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<!-- MODAL HAPUS -->
<div id="deleteModal" class="modal-backdrop-custom" style="display:none;">
    <div class="modal-box">
        <div class="modal-icon"><i class="bi bi-trash-fill"></i></div>
        <div class="modal-title-custom">Hapus Transaksi?</div>
        <div class="modal-desc" id="deleteDesc">Data transaksi akan dihapus permanen dan tidak bisa dikembalikan.</div>
        <form method="POST" id="deleteForm">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" id="deleteId">
            <div class="modal-actions">
                <button type="button" class="btn-secondary-custom" onclick="closeModal()">
                    <i class="bi bi-x-circle"></i> Batal
                </button>
                <button type="submit" class="btn-danger-custom">
                    <i class="bi bi-trash-fill"></i> Ya, Hapus
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
function confirmDelete(id, kode) {
    document.getElementById('deleteId').value = id;
    document.getElementById('deleteDesc').textContent = `Transaksi ${kode} akan dihapus permanen.`;
    document.getElementById('deleteModal').style.display = 'flex';
}
function closeModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>
</body>
</html>

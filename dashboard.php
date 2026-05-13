<?php
require_once 'includes/session.php';
require_once 'includes/koneksi.php';
$uid = (int)$_SESSION['user_id'];

$r = $conn->query("SELECT COUNT(*) as total, SUM(nominal) as sum FROM transaksi WHERE status='sukses' AND user_id=$uid");
$all = $r->fetch_assoc();

$r = $conn->query("SELECT SUM(nominal) as sum, COUNT(*) as cnt FROM transaksi WHERE jenis='masuk' AND status='sukses' AND user_id=$uid");
$masuk = $r->fetch_assoc();

$r = $conn->query("SELECT SUM(nominal) as sum, COUNT(*) as cnt FROM transaksi WHERE jenis='keluar' AND status='sukses' AND user_id=$uid");
$keluar = $r->fetch_assoc();

$saldo = ($masuk['sum'] ?? 0) - ($keluar['sum'] ?? 0);

$recent = $conn->query("SELECT * FROM transaksi WHERE user_id=$uid ORDER BY tanggal DESC, waktu DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | QRIS Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/css/dashboard.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<div class="main-wrapper">
    <div class="topbar">
        <div class="topbar-left">
            <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
            <div>
                <div class="page-title">Dashboard</div>
                <div class="page-subtitle">Ringkasan transaksi QRIS & digital</div>
            </div>
        </div>
        <div class="topbar-right">
            <div class="topbar-date"><i class="bi bi-calendar3 me-1"></i><?= date('d M Y') ?></div>
            <div class="topbar-badge"><i class="bi bi-person-fill"></i></div>
        </div>
    </div>

    <div class="page-content">

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card blue">
                    <div class="stat-icon blue"><i class="bi bi-wallet2"></i></div>
                    <div class="stat-value"><?= formatRupiah($saldo) ?></div>
                    <div class="stat-label">Saldo</div>
                    <div class="stat-change up"><i class="bi bi-arrow-up"></i><?= $all['total'] ?> transaksi</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card green">
                    <div class="stat-icon green"><i class="bi bi-arrow-down-circle-fill"></i></div>
                    <div class="stat-value"><?= formatRupiah($masuk['sum'] ?? 0) ?></div>
                    <div class="stat-label">Total Masuk</div>
                    <div class="stat-change up"><i class="bi bi-arrow-up"></i><?= $masuk['cnt'] ?> transaksi</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card red">
                    <div class="stat-icon red"><i class="bi bi-arrow-up-circle-fill"></i></div>
                    <div class="stat-value"><?= formatRupiah($keluar['sum'] ?? 0) ?></div>
                    <div class="stat-label">Total Keluar</div>
                    <div class="stat-change down"><i class="bi bi-arrow-down"></i><?= $keluar['cnt'] ?> transaksi</div>
                </div>
            </div>
        </div>

        <div class="card-glass">
            <div class="card-header-custom">
                <div class="card-title-custom">
                    <i class="bi bi-list-check"></i>
                    Transaksi Terbaru
                </div>
                <a href="riwayat.php" class="btn-secondary-custom" style="padding:0.45rem 1rem;font-size:0.8rem;">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Metode</th>
                            <th>Keterangan</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $recent->fetch_assoc()): ?>
                    <?php $icons = ['masuk'=>'bi-arrow-down-left','keluar'=>'bi-arrow-up-right','refund'=>'bi-arrow-counterclockwise']; ?>
                    <tr>
                        <td><span class="kode-trx"><?= $row['kode_transaksi'] ?></span></td>
                        <td>
                            <div style="font-weight:600;font-size:0.82rem;"><?= formatTanggal($row['tanggal']) ?></div>
                            <div style="font-size:0.72rem;color:#94a3b8;"><?= substr($row['waktu'],0,5) ?></div>
                        </td>
                        <td>
                            <span class="badge-jenis <?= $row['jenis'] ?>">
                                <i class="bi <?= $icons[$row['jenis']] ?>"></i>
                                <?= ucfirst($row['jenis']) ?>
                            </span>
                        </td>
                        <td><span class="badge-metode"><i class="bi bi-credit-card-2-front"></i><?= $row['metode'] ?></span></td>
                        <td style="color:#64748b;font-size:0.82rem;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            <?= htmlspecialchars($row['keterangan']) ?>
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
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html> 
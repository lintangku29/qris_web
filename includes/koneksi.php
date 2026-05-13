<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        
define('DB_PASS', '');            
define('DB_NAME', 'qris_transaksi');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("
    <div style='font-family:sans-serif;padding:2rem;background:#fee2e2;border:1px solid #f87171;border-radius:8px;margin:2rem;'>
        <h2>❌ Koneksi Database Gagal</h2>
        <p>" . $conn->connect_error . "</p>
        <p>Pastikan:</p>
        <ul>
            <li>XAMPP/Laragon sudah berjalan</li>
            <li>MySQL service aktif</li>
            <li>Database <strong>qris_transaksi</strong> sudah dibuat</li>
            <li>Username & password di <code>koneksi.php</code> sudah benar</li>
        </ul>
    </div>
    ");
}

$conn->set_charset("utf8mb4");

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function formatTanggal($tanggal) {
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
    $d = explode('-', $tanggal);
    return $d[2] . ' ' . $bulan[(int)$d[1]] . ' ' . $d[0];
}

function generateKode($conn) {
    $tahun = date('Y');
    $result = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE YEAR(tanggal) = $tahun");
    $row = $result->fetch_assoc();
    $no = str_pad($row['total'] + 1, 3, '0', STR_PAD_LEFT);
    return "TRX-$tahun-$no";
}
?>

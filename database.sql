CREATE DATABASE IF NOT EXISTS qris_transaksi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE qris_transaksi;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'kasir') DEFAULT 'kasir',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(20) NOT NULL UNIQUE,
    tanggal DATE NOT NULL,
    waktu TIME NOT NULL,
    jenis ENUM('masuk', 'keluar', 'refund') NOT NULL,
    metode ENUM('QRIS', 'Transfer Bank', 'GoPay', 'OVO', 'Dana', 'ShopeePay', 'LinkAja', 'Tunai') NOT NULL,
    nominal DECIMAL(15,2) NOT NULL,
    keterangan VARCHAR(255),
    status ENUM('sukses', 'pending', 'gagal') DEFAULT 'sukses',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO users (nama, username, password, role) VALUES
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Budi Kasir', 'kasir1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'kasir');

INSERT INTO transaksi (kode_transaksi, tanggal, waktu, jenis, metode, nominal, keterangan, status) VALUES
('TRX-2025-001', '2025-01-05', '08:30:00', 'masuk', 'QRIS', 150000.00, 'Pembayaran kopi & snack', 'sukses'),
('TRX-2025-002', '2025-01-05', '09:15:00', 'masuk', 'GoPay', 85000.00, 'Pembelian minuman', 'sukses'),
('TRX-2025-003', '2025-01-05', '10:00:00', 'keluar', 'Transfer Bank', 500000.00, 'Bayar supplier bahan baku', 'sukses'),
('TRX-2025-004', '2025-01-06', '08:00:00', 'masuk', 'QRIS', 320000.00, 'Penjualan paket lunch', 'sukses'),
('TRX-2025-005', '2025-01-06', '11:30:00', 'masuk', 'OVO', 75000.00, 'Penjualan minuman segar', 'sukses'),
('TRX-2025-006', '2025-01-06', '14:00:00', 'refund', 'QRIS', 50000.00, 'Refund pesanan salah', 'sukses'),
('TRX-2025-007', '2025-01-07', '09:00:00', 'masuk', 'Dana', 200000.00, 'Penjualan makanan berat', 'sukses'),
('TRX-2025-008', '2025-01-07', '10:30:00', 'masuk', 'QRIS', 125000.00, 'Pembelian dessert', 'sukses'),
('TRX-2025-009', '2025-01-07', '13:00:00', 'keluar', 'Transfer Bank', 250000.00, 'Bayar listrik & air', 'sukses'),
('TRX-2025-010', '2025-01-08', '08:30:00', 'masuk', 'ShopeePay', 180000.00, 'Penjualan paket sarapan', 'sukses'),
('TRX-2025-011', '2025-01-08', '11:00:00', 'masuk', 'QRIS', 95000.00, 'Penjualan jus buah', 'sukses'),
('TRX-2025-012', '2025-01-08', '15:00:00', 'masuk', 'GoPay', 270000.00, 'Penjualan paket dinner', 'sukses'),
('TRX-2025-013', '2025-01-09', '08:00:00', 'masuk', 'QRIS', 310000.00, 'Penjualan paket makan siang', 'sukses'),
('TRX-2025-014', '2025-01-09', '10:00:00', 'keluar', 'Tunai', 150000.00, 'Pembelian bahan habis pakai', 'sukses'),
('TRX-2025-015', '2025-01-09', '16:00:00', 'masuk', 'LinkAja', 60000.00, 'Penjualan snack', 'sukses'),
('TRX-2025-016', '2025-01-10', '09:30:00', 'masuk', 'QRIS', 450000.00, 'Catering acara kantor', 'sukses'),
('TRX-2025-017', '2025-01-10', '12:00:00', 'masuk', 'Transfer Bank', 1200000.00, 'Pesanan catering besar', 'sukses'),
('TRX-2025-018', '2025-01-10', '14:30:00', 'keluar', 'Transfer Bank', 800000.00, 'Gaji karyawan mingguan', 'sukses'),
('TRX-2025-019', '2025-01-11', '08:15:00', 'masuk', 'OVO', 130000.00, 'Penjualan paket sarapan', 'sukses'),
('TRX-2025-020', '2025-01-11', '10:45:00', 'masuk', 'QRIS', 225000.00, 'Penjualan paket makan', 'sukses'),
('TRX-2025-021', '2025-01-11', '13:30:00', 'refund', 'GoPay', 85000.00, 'Refund pembatalan order', 'sukses'),
('TRX-2025-022', '2025-01-12', '09:00:00', 'masuk', 'Dana', 175000.00, 'Penjualan makanan & minuman', 'sukses'),
('TRX-2025-023', '2025-01-12', '11:15:00', 'masuk', 'QRIS', 520000.00, 'Pesanan katering mini', 'sukses'),
('TRX-2025-024', '2025-01-12', '15:45:00', 'keluar', 'Transfer Bank', 300000.00, 'Bayar packaging & supplies', 'sukses'),
('TRX-2025-025', '2025-01-13', '08:00:00', 'masuk', 'ShopeePay', 95000.00, 'Penjualan breakfast set', 'sukses'),
('TRX-2025-026', '2025-01-13', '10:30:00', 'masuk', 'QRIS', 380000.00, 'Penjualan paket lunch premium', 'sukses'),
('TRX-2025-027', '2025-01-13', '14:00:00', 'masuk', 'Transfer Bank', 750000.00, 'Pembayaran event catering', 'pending'),
('TRX-2025-028', '2025-01-14', '09:15:00', 'masuk', 'QRIS', 210000.00, 'Penjualan harian', 'sukses'),
('TRX-2025-029', '2025-01-14', '12:30:00', 'keluar', 'Tunai', 200000.00, 'Belanja bahan segar pasar', 'sukses'),
('TRX-2025-030', '2025-01-14', '17:00:00', 'masuk', 'GoPay', 145000.00, 'Penjualan sore hari', 'sukses');

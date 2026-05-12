<?php
require 'koneksi.php';
include 'header.php';

// Ambil statistik dari database
// 1. Total Barang
$query_barang = mysqli_query($koneksi, "SELECT COUNT(*) AS total_barang FROM barang");
$data_barang = mysqli_fetch_assoc($query_barang);
$total_barang = $data_barang['total_barang'] ?? 0;

// 2. Total Stok
$query_stok = mysqli_query($koneksi, "SELECT SUM(stok) AS total_stok FROM barang");
$data_stok = mysqli_fetch_assoc($query_stok);
$total_stok = $data_stok['total_stok'] ?? 0;

// 3. Total Transaksi
$query_trx = mysqli_query($koneksi, "SELECT COUNT(*) AS total_trx FROM transaksi");
$data_trx = mysqli_fetch_assoc($query_trx);
$total_transaksi = $data_trx['total_trx'] ?? 0;

// 4. Total Keuntungan
$query_untung = mysqli_query($koneksi, "SELECT SUM(keuntungan) AS total_untung FROM detail_transaksi");
$data_untung = mysqli_fetch_assoc($query_untung);
$total_keuntungan = $data_untung['total_untung'] ?? 0;
?>

<div class="topbar-title">Dashboard Overview</div>

<div class="stats-grid">
    <!-- Card Total Barang -->
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fa-solid fa-box-open"></i>
        </div>
        <div class="stat-details">
            <h3>Total Macam Barang</h3>
            <p><?= number_format($total_barang, 0, ',', '.'); ?></p>
        </div>
    </div>

    <!-- Card Total Stok -->
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fa-solid fa-layer-group"></i>
        </div>
        <div class="stat-details">
            <h3>Total Seluruh Stok</h3>
            <p><?= number_format($total_stok, 0, ',', '.'); ?> Item</p>
        </div>
    </div>

    <!-- Card Total Transaksi -->
    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fa-solid fa-receipt"></i>
        </div>
        <div class="stat-details">
            <h3>Total Transaksi</h3>
            <p><?= number_format($total_transaksi, 0, ',', '.'); ?></p>
        </div>
    </div>

    <!-- Card Total Keuntungan -->
    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fa-solid fa-wallet"></i>
        </div>
        <div class="stat-details">
            <h3>Total Keuntungan</h3>
            <p>Rp <?= number_format($total_keuntungan, 0, ',', '.'); ?></p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 style="font-size: 18px; color: var(--dark);">Selamat Datang di Sistem Point of Sale Klinik</h3>
    </div>
    <div class="card-body" style="color: var(--text-secondary);">
        <p>Gunakan menu di sebelah kiri untuk melakukan navigasi ke manajemen barang, melakukan transaksi kasir, atau melihat laporan penjualan.</p>
        <br>
        <p><i class="fa-solid fa-circle-info" style="color: var(--primary);"></i> Sistem otomatis mencatat pengurangan stok serta mengkalkulasi keuntungan dari setiap transaksi yang berhasil disimpan.</p>
    </div>
</div>

<?php include 'footer.php'; ?>

<?php
// laporan.php
require 'koneksi.php';
include 'header.php';

// Filter Tanggal
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01'); // Default awal bulan
$end_date   = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');   // Default akhir bulan

// Tambahkan " 23:59:59" pada end_date agar mencakup seluruh hari tsb
$end_date_full = $end_date . ' 23:59:59';

// Query Transaksi Utama
$query = "SELECT t.*, 
                 (SELECT SUM(keuntungan) FROM detail_transaksi WHERE id_transaksi = t.id) as untung_trx 
          FROM transaksi t
          WHERE t.tanggal BETWEEN '$start_date 00:00:00' AND '$end_date_full'
          ORDER BY t.tanggal DESC";
$result = mysqli_query($koneksi, $query);

// Hitung akumulasi
$total_penjualan = 0;
$total_keuntungan = 0;

?>

<div class="topbar-title">Laporan Penjualan & Keuntungan</div>

<div class="card">
    <div class="card-header">
        <h3>Filter Laporan</h3>
    </div>
    <form action="" method="get" class="flex" style="gap: 15px; align-items: flex-end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label>Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control" value="<?= $start_date; ?>" required>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label>Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control" value="<?= $end_date; ?>" required>
        </div>
        <button type="submit" class="btn btn-primary" style="height: 40px;"><i class="fa-solid fa-filter"></i> Tampilkan</button>
        <a href="laporan.php" class="btn btn-secondary" style="height: 40px; line-height: 20px;"><i class="fa-solid fa-sync"></i> Reset</a>
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No. Transaksi</th>
                    <th>Waktu</th>
                    <th>Items (Barang)</th>
                    <th class="text-right">Total Transaksi</th>
                    <th class="text-right">Keuntungan</th>
                    <th class="text-center">Struk</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): 
                    $total_penjualan += $row['total'];
                    $total_keuntungan += $row['untung_trx'];
                    
                    // Ambil detail barang utk kolom Items
                    $q_detail = mysqli_query($koneksi, "SELECT b.nama_barang, dt.jumlah FROM detail_transaksi dt JOIN barang b ON dt.id_barang = b.id WHERE dt.id_transaksi = '{$row['id']}'");
                    $items_arr = [];
                    while($d = mysqli_fetch_assoc($q_detail)){
                        $items_arr[] = $d['nama_barang'] . " (" . $d['jumlah'] . "x)";
                    }
                    $items_str = implode(", ", $items_arr);
                ?>
                <tr>
                    <td style="font-weight: 500;">#<?= $row['id']; ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                    <td style="font-size: 13px; color: var(--text-secondary); max-width: 250px; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;" title="<?= $items_str; ?>">
                        <?= $items_str; ?>
                    </td>
                    <td class="text-right" style="font-weight: 600; color: var(--primary);">Rp <?= number_format($row['total'], 0, ',', '.'); ?></td>
                    <td class="text-right" style="font-weight: 600; color: var(--secondary);">Rp <?= number_format($row['untung_trx'], 0, ',', '.'); ?></td>
                    <td class="text-center">
                        <a href="struk.php?id=<?= $row['id']; ?>" target="_blank" class="btn btn-sm btn-secondary" title="Lihat Struk">
                            <i class="fa-solid fa-print"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                
                <?php if(mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="6" class="text-center">Tidak ada transaksi pada rentang tanggal ini.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Summary Cards for Reports -->
<div class="stats-grid" style="margin-top: 20px;">
    <div class="stat-card" style="background: linear-gradient(135deg, #4F46E5, #818CF8); color: white;">
        <div class="stat-details">
            <h3 style="color: #E0E7FF;">Total Penjualan</h3>
            <p style="color: white;">Rp <?= number_format($total_penjualan, 0, ',', '.'); ?></p>
        </div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #10B981, #34D399); color: white;">
        <div class="stat-details">
            <h3 style="color: #D1FAE5;">Total Keuntungan Profit</h3>
            <p style="color: white;">Rp <?= number_format($total_keuntungan, 0, ',', '.'); ?></p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

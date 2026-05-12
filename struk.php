<?php
// struk.php
require 'koneksi.php';
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID Transaksi tidak ditemukan!";
    exit;
}

$id_transaksi = (int)$_GET['id'];

$query_trx = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id='$id_transaksi'");
$trx = mysqli_fetch_assoc($query_trx);

if (!$trx) {
    echo "Transaksi tidak valid!";
    exit;
}

$query_detail = mysqli_query($koneksi, "
    SELECT dt.*, b.nama_barang, b.harga_jual 
    FROM detail_transaksi dt
    JOIN barang b ON dt.id_barang = b.id
    WHERE dt.id_transaksi = '$id_transaksi'
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran #<?= $id_transaksi; ?></title>
    <!-- Gunakan monospace atau sans serif sederhana untuk struk -->
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background: #e0e0e0;
            margin: 0;
            padding: 20px;
            font-size: 14px;
            color: #000;
        }
        .struk-card {
            background: #fff;
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .divider { border-top: 1px dashed #000; margin: 10px 0; }
        .store-name { font-size: 18px; font-weight: bold; margin-bottom: 5px; }
        .store-address { font-size: 12px; margin-bottom: 10px; }
        
        table { width: 100%; }
        td { padding: 2px 0; vertical-align: top; }
        h4 { margin: 10px 0 5px 0; }

        .btn-print-box { text-align: center; margin-top: 20px; }
        .btn { padding: 10px 20px; background: #4F46E5; color: #fff; text-decoration:none; border-radius: 5px; font-family: sans-serif; cursor: pointer; border: none; }
        .btn-secondary { background: #64748B; margin-left: 10px; }

        @media print {
            body { background: #fff; padding: 0; font-family: 'Helvetica', sans-serif; }
            .struk-card { box-shadow: none; max-width: 100%; padding: 0; margin: 0; border: none; }
            .btn-print-box { display: none; }
        }
    </style>
</head>
<body>

    <div class="struk-card">
        <div class="text-center store-name">KLINIK SEHAT SELALU</div>
        <div class="text-center store-address">Jl. Merdeka No. 45, Jakarta<br>Telp: 0812-3456-7890</div>
        
        <div class="divider"></div>
        <table>
            <tr>
                <td>Tanggal</td>
                <td class="text-right"><?= date('d/m/Y H:i', strtotime($trx['tanggal'])); ?></td>
            </tr>
            <tr>
                <td>No. Trx</td>
                <td class="text-right">#<?= $trx['id']; ?></td>
            </tr>
            <tr>
                <td>Kasir</td>
                <td class="text-right"><?= htmlspecialchars($_SESSION['username']); ?></td>
            </tr>
        </table>
        <div class="divider"></div>
        
        <!-- Rincian Barang -->
        <table style="margin-bottom: 10px;">
            <?php while ($row = mysqli_fetch_assoc($query_detail)): ?>
            <tr>
                <td colspan="2" style="font-weight: bold;"><?= htmlspecialchars($row['nama_barang']); ?></td>
            </tr>
            <tr>
                <td><?= $row['jumlah']; ?> x <?= number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                <td class="text-right"><?= number_format($row['subtotal'], 0, ',', '.'); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>

        <div class="divider"></div>
        
        <!-- Totalan -->
        <table>
            <tr>
                <td style="font-weight: bold;">Total Belanja</td>
                <td class="text-right" style="font-weight: bold; font-size: 16px;">Rp <?= number_format($trx['total'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Tunai / Bayar</td>
                <td class="text-right">Rp <?= number_format($trx['bayar'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Kembalian</td>
                <td class="text-right">Rp <?= number_format($trx['kembalian'], 0, ',', '.'); ?></td>
            </tr>
        </table>
        
        <div class="divider"></div>
        <div class="text-center" style="font-size: 12px; margin-top: 15px;">
            Terima Kasih Atas Kunjungan Anda<br>
            Semoga Lekas Sembuh
        </div>
    </div>

    <!-- Area tombol print tidak akan tercetak (diatur via CSS @media print) -->
    <div class="btn-print-box">
        <button onclick="window.print()" class="btn">🖨️ Cetak Struk</button>
        <a href="transaksi.php" class="btn btn-secondary">Kembali Kasir</a>
    </div>

    <script>
        // Opsional: print otomatis saat load (uncomment jika perlu)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>

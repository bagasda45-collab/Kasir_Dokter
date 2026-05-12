<?php
// barang.php
require 'koneksi.php';
include 'header.php';

// --- PROSES CRUD --- //

// 1. TAMBAH BARANG
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_barang'];
    $beli = $_POST['harga_beli'];
    $jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];

    $query = "INSERT INTO barang (nama_barang, harga_beli, harga_jual, stok) VALUES ('$nama', '$beli', '$jual', '$stok')";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Barang berhasil ditambahkan!'); window.location='barang.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah barang: " . mysqli_error($koneksi) . "');</script>";
    }
}

// 2. EDIT BARANG
if (isset($_POST['edit'])) {
    $id = $_POST['id_barang'];
    $nama = $_POST['nama_barang'];
    $beli = $_POST['harga_beli'];
    $jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];

    $query = "UPDATE barang SET nama_barang='$nama', harga_beli='$beli', harga_jual='$jual', stok='$stok' WHERE id='$id'";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Barang berhasil diedit!'); window.location='barang.php';</script>";
    } else {
        echo "<script>alert('Gagal mengedit barang: " . mysqli_error($koneksi) . "');</script>";
    }
}

// 3. HAPUS BARANG
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    // Validasi apakah barang sudah ada di detail transaksi (krn FK restrict, tidak bisa dihapus jika ada transaksi, tapi dikasih exception / alert fallback)
    $query = "DELETE FROM barang WHERE id='$id'";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Barang berhasil dihapus!'); window.location='barang.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus barang, mungkin barang ini sudah memiliki riwayat transaksi.'); window.location='barang.php';</script>";
    }
}

// --- END PROSES CRUD --- //

$action = $_GET['action'] ?? 'list';
$edit_data = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $res = mysqli_query($koneksi, "SELECT * FROM barang WHERE id='$id'");
    $edit_data = mysqli_fetch_assoc($res);
}

?>

<div class="topbar-title">Manajemen Barang</div>

<?php if ($action == 'list'): ?>
    <!-- Halaman Tampil Daftar Barang -->
    <div class="card">
        <div class="card-header">
            <h3>Daftar Barang Klinik</h3>
            <a href="barang.php?action=tambah" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Barang</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query_barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id DESC");
                    while ($row = mysqli_fetch_assoc($query_barang)):
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td style="font-weight: 500; color: var(--dark);"><?= htmlspecialchars($row['nama_barang']); ?></td>
                            <td>Rp <?= number_format($row['harga_beli'], 0, ',', '.'); ?></td>
                            <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                            <td>
                                <?php if ($row['stok'] <= 10): ?>
                                    <span style="color:red; font-weight: bold;"><?= $row['stok']; ?></span>
                                <?php else: ?>
                                    <span style="color:var(--secondary); font-weight: bold;"><?= $row['stok']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center" style="display: flex; gap: 5px; justify-content: center;">
                                <a href="barang.php?action=edit&id=<?= $row['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <a href="barang.php?hapus=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus barang ini?');" class="btn btn-danger btn-sm" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if (mysqli_num_rows($query_barang) == 0): ?>
                        <tr><td colspan="6" class="text-center">Belum ada data barang.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($action == 'tambah'): ?>
    <!-- Halaman Tambah Barang -->
    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h3><i class="fa-solid fa-plus-circle" style="color: var(--primary);"></i> Tambah Barang Baru</h3>
            <a href="barang.php" class="btn btn-secondary btn-sm"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        </div>
        <form action="" method="post">
            <div class="form-group">
                <label>Nama Barang / Obat</label>
                <input type="text" name="nama_barang" class="form-control" required autofocus>
            </div>
            <div class="form-group">
                <label>Harga Beli (Rp)</label>
                <input type="number" name="harga_beli" class="form-control" min="0" required>
            </div>
            <div class="form-group">
                <label>Harga Jual (Rp)</label>
                <input type="number" name="harga_jual" class="form-control" min="0" required>
            </div>
            <div class="form-group">
                <label>Stok Awal</label>
                <input type="number" name="stok" class="form-control" min="0" required>
            </div>
            <button type="submit" name="tambah" class="btn btn-primary" style="margin-top: 10px;"><i class="fa-solid fa-save"></i> Simpan Barang</button>
        </form>
    </div>

<?php elseif ($action == 'edit' && $edit_data): ?>
    <!-- Halaman Edit Barang -->
    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h3><i class="fa-solid fa-edit" style="color: var(--warning);"></i> Edit Data Barang</h3>
            <a href="barang.php" class="btn btn-secondary btn-sm"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        </div>
        <form action="" method="post">
            <input type="hidden" name="id_barang" value="<?= $edit_data['id']; ?>">
            <div class="form-group">
                <label>Nama Barang / Obat</label>
                <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($edit_data['nama_barang']); ?>" required autofocus>
            </div>
            <div class="form-group">
                <label>Harga Beli (Rp)</label>
                <input type="number" name="harga_beli" class="form-control" min="0" value="<?= $edit_data['harga_beli']; ?>" required>
            </div>
            <div class="form-group">
                <label>Harga Jual (Rp)</label>
                <input type="number" name="harga_jual" class="form-control" min="0" value="<?= $edit_data['harga_jual']; ?>" required>
            </div>
            <div class="form-group">
                <label>Stok Tersedia</label>
                <input type="number" name="stok" class="form-control" min="0" value="<?= $edit_data['stok']; ?>" required>
            </div>
            <button type="submit" name="edit" class="btn btn-warning" style="margin-top: 10px;"><i class="fa-solid fa-save"></i> Update Barang</button>
        </form>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>

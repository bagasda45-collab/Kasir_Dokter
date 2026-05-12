<?php
// transaksi.php
require 'koneksi.php';
include 'header.php';
?>

<div class="topbar-title">Kasir / Point of Sale</div>

<div class="pos-layout">
    <!-- Panel Kiri: Daftar Barang -->
    <div class="products-panel">
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header" style="margin-bottom: 0;">
                <h3 style="font-size: 16px;">Pilih Produk</h3>
                <input type="text" id="searchInput" class="form-control" placeholder="Cari obat/barang..." style="width: 200px; padding: 6px 12px;" onkeyup="searchProduct()">
            </div>
            <div class="product-grid" id="productGrid">
                <?php
                $query = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang ASC");
                while ($row = mysqli_fetch_assoc($query)):
                    $isDisabled = ($row['stok'] <= 0) ? 'opacity: 0.5; cursor: not-allowed;' : '';
                ?>
                    <div class="product-card" style="<?= $isDisabled; ?>" data-name="<?= strtolower($row['nama_barang']); ?>" 
                         onclick="<?= ($row['stok'] > 0) ? "addToCart({$row['id']}, '{$row['nama_barang']}', {$row['harga_jual']}, {$row['stok']})" : "alert('Stok habis!')"; ?>">
                        <div class="product-name"><?= htmlspecialchars($row['nama_barang']); ?></div>
                        <div class="product-price">Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?></div>
                        <div class="product-stock" id="stok_<?= $row['id']; ?>">Stok: <?= $row['stok']; ?></div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <!-- Panel Kanan: Keranjang -->
    <div class="cart-panel">
        <div class="cart-header">
            Keranjang Belanja
        </div>
        <div class="cart-items" id="cartItems">
            <!-- Data keranjang akan di-render oleh JavaScript -->
            <div style="text-align:center; color: var(--text-secondary); margin-top: 50px;">
                <i class="fa-solid fa-cart-arrow-down" style="font-size: 48px; margin-bottom: 10px; opacity: 0.3;"></i>
                <p>Keranjang masih kosong</p>
            </div>
        </div>
        <div class="cart-summary">
            <div class="summary-row">
                <span>Subtotal</span>
                <span id="displaySubtotal">Rp 0</span>
            </div>
            
            <form action="simpan_transaksi.php" method="post" id="formTransaksi">
                <!-- Input hidden untuk data keranjang berformat JSON -->
                <input type="hidden" name="cart_data" id="cartDataInput">
                <input type="hidden" name="total" id="inputTotal">

                <div class="form-group" style="margin-top: 10px;">
                    <label>Bayar (Rp)</label>
                    <input type="number" name="bayar" id="inputBayar" class="form-control" min="0" required onkeyup="calculateChange()" placeholder="0">
                </div>
                <div class="summary-row total" style="margin-top: 10px;">
                    <span>Total</span>
                    <span id="displayTotal">Rp 0</span>
                </div>
                <div class="summary-row" style="margin-top: 10px;">
                    <span>Kembalian</span>
                    <span id="displayKembalian" style="font-weight: 600;">Rp 0</span>
                </div>

                <button type="button" class="btn btn-primary checkout-btn" id="btnProses" onclick="submitTransaction()">
                    <i class="fa-solid fa-money-bill-wave"></i> Proses Pembayaran
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Sertakan external JS khusus untuk form Kasir -->
<script src="script.js"></script>

<?php include 'footer.php'; ?>

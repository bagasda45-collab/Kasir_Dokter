<?php
// simpan_transaksi.php
require 'koneksi.php';
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cart_data'])) {
    
    $cart_data = json_decode($_POST['cart_data'], true);
    $total = (int)$_POST['total'];
    $bayar = (int)$_POST['bayar'];
    
    if (empty($cart_data)) {
        echo "<script>alert('Keranjang kosong!'); window.location='transaksi.php';</script>";
        exit;
    }

    if ($bayar < $total) {
        echo "<script>alert('Uang pembayaran kurang!'); window.history.back();</script>";
        exit;
    }

    $kembalian = $bayar - $total;
    $tanggal = date('Y-m-d H:i:s');

    // Mulai transaction MySQLi
    mysqli_begin_transaction($koneksi);

    try {
        // 1. Insert ke tabel transaksi
        $query_transaksi = "INSERT INTO transaksi (tanggal, total, bayar, kembalian) VALUES ('$tanggal', '$total', '$bayar', '$kembalian')";
        mysqli_query($koneksi, $query_transaksi);
        
        $id_transaksi = mysqli_insert_id($koneksi);

        // 2. Loop detail_transaksi & Update barang
        foreach ($cart_data as $item) {
            $id_barang = (int)$item['id'];
            $jumlah = (int)$item['qty'];
            $subtotal = (int)$item['subtotal'];
            
            // Ambil detail riil barang (untuk mengekstrak harga_beli & stok real di database)
            $res_barang = mysqli_query($koneksi, "SELECT harga_beli, stok FROM barang WHERE id='$id_barang'");
            $db_barang = mysqli_fetch_assoc($res_barang);
            
            if (!$db_barang || $db_barang['stok'] < $jumlah) {
                throw new Exception("Stok untuk salah satu barang tidak cukup.");
            }

            $harga_beli = (int)$db_barang['harga_beli'];
            // Harga jual saat transaksi adalah subtotal / jumlah 
            // (kita fetch real karena JS payload bisa dimodifikasi user iseng)
            $res_harga_jual = mysqli_query($koneksi, "SELECT harga_jual FROM barang WHERE id='$id_barang'");
            $db_jual = mysqli_fetch_assoc($res_harga_jual);
            $harga_jual_real = (int)$db_jual['harga_jual'];
            
            $subtotal_real = $harga_jual_real * $jumlah;
            $keuntungan = ($harga_jual_real - $harga_beli) * $jumlah;

            // Insert ke tabel detail_transaksi
            $query_detail = "INSERT INTO detail_transaksi (id_transaksi, id_barang, jumlah, subtotal, keuntungan) VALUES ('$id_transaksi', '$id_barang', '$jumlah', '$subtotal_real', '$keuntungan')";
            mysqli_query($koneksi, $query_detail);

            // Update stok barang
            $new_stok = $db_barang['stok'] - $jumlah;
            mysqli_query($koneksi, "UPDATE barang SET stok='$new_stok' WHERE id='$id_barang'");
        }

        // Jika semua lancar, commit
        mysqli_commit($koneksi);
        
        // Cek total_real vs total post security measure
        // (optional, here we rely on standard calculation)

        // Redirect ke halaman struk
        header("Location: struk.php?id=" . $id_transaksi);
        exit;

    } catch (Exception $e) {
        // Rollback transaksi jika gagal
        mysqli_rollback($koneksi);
        echo "<script>alert('Transaksi gagal: " . $e->getMessage() . "'); window.history.back();</script>";
        exit;
    }
} else {
    // Apabila diakses langsung
    header("Location: transaksi.php");
    exit;
}
?>

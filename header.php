<?php
// header.php
session_start();

// Cek autentikasi
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// Mendapatkan nama file yang sedang aktif untuk penanda menu
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem POS Klinik</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="fa-solid fa-clinic-medical" style="font-size: 24px; color: var(--primary);"></i>
            <h2>POS Klinik</h2>
        </div>
        <ul class="nav-links">
            <li>
                <a href="dashboard.php" class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="barang.php" class="<?= ($current_page == 'barang.php') ? 'active' : '' ?>">
                    <i class="fa-solid fa-box"></i>
                    <span>Manajemen Barang</span>
                </a>
            </li>
            <li>
                <a href="transaksi.php" class="<?= ($current_page == 'transaksi.php') ? 'active' : '' ?>">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span>Kasir / Transaksi</span>
                </a>
            </li>
            <li>
                <a href="laporan.php" class="<?= ($current_page == 'laporan.php') ? 'active' : '' ?>">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    <span>Laporan Penjualan</span>
                </a>
            </li>
            <li style="margin-top: auto; position: absolute; bottom: 20px; width: 100%; padding-right: 20px;">
                <a href="logout.php" style="color: var(--danger);">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Topbar -->
        <header class="topbar">
            <div>
                <!-- Kosong untuk spasi kiri -->
            </div>
            <div class="user-info">
                <img src="https://ui-avatars.com/api/?name=Admin&background=4F46E5&color=fff&rounded=true" alt="Admin" width="32" height="32">
                <span>Halo, <?= htmlspecialchars($_SESSION['username']); ?></span>
            </div>
        </header>

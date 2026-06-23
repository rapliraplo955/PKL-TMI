<?php

$page = $_GET['page'] ?? 'dashboard';

switch ($page) {

    // Dashboard
    case 'dashboard':
        $content = 'views/dashboard/index.php';
        break;

    // Kategori
    case 'kategori':
        $content = 'views/kategori/index.php';
        break;

    case 'kategori_tambah':
        $content = 'views/kategori/tambah.php';
        break;

    case 'kategori_edit':
        $content = 'views/kategori/edit.php';
        break;

    // Produk
    case 'produk':
        $content = 'views/produk/index.php';
        break;

    case 'produk_tambah':
        $content = 'views/produk/tambah.php';
        break;

    case 'produk_edit':
        $content = 'views/produk/edit.php';
        break;

        case 'transaksi':
    $content = 'views/transaksi/index.php';
    break;

    case 'riwayat_transaksi':
    $content = 'views/transaksi/riwayat.php';
    break;

    // Default
    default:
        $content = 'views/dashboard/index.php';
        break;
}

// tampilkan layout utama
include 'views/layouts/main.php';

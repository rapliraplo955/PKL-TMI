<?php

require_once 'config/database.php';

$id = $_GET['id'] ?? 0;

$qTransaksi = mysqli_query($conn,"
SELECT *
FROM transaksi
WHERE id='$id'
");

$trx = mysqli_fetch_assoc($qTransaksi);

if(!$trx){
    die("Data transaksi tidak ditemukan");
}

$qDetail = mysqli_query($conn,"
SELECT
    d.*,
    p.nama_produk
FROM detail_transaksi d
JOIN produk p
    ON d.produk_id = p.id
WHERE d.transaksi_id='$id'
");

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<title>Struk RafiMart</title>

<style>

body{
    font-family: monospace;
    width:250px;
    margin:auto;
    font-size:12px;
}

.center{
    text-align:center;
}

.line{
    border-top:1px dashed #000;
    margin:8px 0;
}

.item{
    margin-bottom:6px;
}

.right{
    float:right;
}

.clear{
    clear:both;
}

.btn-area{
    margin-top:15px;
    text-align:center;
}

.btn{
    display:inline-block;
    padding:8px 12px;
    margin:3px;
    text-decoration:none;
    border-radius:4px;
    color:white;
    border:none;
    cursor:pointer;
}

.btn-dashboard{
    background:#007bff;
}

.btn-transaksi{
    background:#28a745;
}

.btn-print{
    background:#ffc107;
    color:black;
}

@media print{

    .no-print{
        display:none;
    }

    body{
        width:100%;
    }

}

</style>

</head>

<body>

<div class="center">

    <h3>RAFIMART</h3>

    Jl. RafiMart No.1<br>
    Telp : 0812-3456-7890

</div>

<div class="line"></div>

No Faktur : <?= $trx['no_faktur']; ?>

<br>

Tanggal :
<?= date('d-m-Y H:i:s', strtotime($trx['tanggal'])); ?>

<div class="line"></div>

<?php while($row = mysqli_fetch_assoc($qDetail)){ ?>

<div class="item">

    <?= $row['nama_produk']; ?>

    <br>

    <?= $row['qty']; ?>

    x

    <?= number_format($row['harga']); ?>

    <span class="right">

        <?= number_format($row['subtotal']); ?>

    </span>

    <div class="clear"></div>

</div>

<?php } ?>

<div class="line"></div>

<div>

    TOTAL

    <span class="right">

        Rp <?= number_format($trx['total']); ?>

    </span>

</div>

<div class="clear"></div>

<div>

    BAYAR

    <span class="right">

        Rp <?= number_format($trx['bayar']); ?>

    </span>

</div>

<div class="clear"></div>

<div>

    KEMBALI

    <span class="right">

        Rp <?= number_format($trx['kembali']); ?>

    </span>

</div>

<div class="line"></div>

<div class="center">

    Terima Kasih<br>
    Selamat Berbelanja

</div>

<div class="line"></div>

<div class="center">

    Kasir : ADMIN

    <br>

    <?= date('H:i:s'); ?>

</div>

<!-- Tombol -->

<div class="btn-area no-print">

    <a
    href="index.php"
    class="btn btn-dashboard">

        Dashboard

    </a>

    <a
    href="index.php?page=transaksi"
    class="btn btn-transaksi">

        Transaksi Baru

    </a>

    <button
    onclick="window.print()"
    class="btn btn-print">

        Cetak

    </button>

</div>

</body>
</html>
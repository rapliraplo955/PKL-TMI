<?php

require_once __DIR__.'/../../config/database.php';

$qProduk = mysqli_query($conn,
"SELECT COUNT(*) total FROM produk");

$totalProduk =
mysqli_fetch_assoc($qProduk)['total'];

$qKategori = mysqli_query($conn,
"SELECT COUNT(*) total FROM kategori");

$totalKategori =
mysqli_fetch_assoc($qKategori)['total'];

?>

<div class="container-fluid">

<div class="row">

<div class="col-lg-3">

<div class="small-box bg-info">

<div class="inner">

<h3><?= $totalProduk ?></h3>

<p>Total Produk</p>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="small-box bg-success">

<div class="inner">

<h3><?= $totalKategori ?></h3>

<p>Total Kategori</p>

</div>

</div>

</div>

</div>

</div>
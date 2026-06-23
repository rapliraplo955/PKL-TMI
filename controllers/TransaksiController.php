<?php

require_once __DIR__ . '/../config/database.php';

$produk_id = $_POST['produk_id'];
$qty       = $_POST['qty'];
$bayar     = $_POST['bayar'];

$qProduk = mysqli_query($conn,"
SELECT *
FROM produk
WHERE id='$produk_id'
");

$produk = mysqli_fetch_assoc($qProduk);

$harga = $produk['harga_jual'];

$total = $harga * $qty;

$kembali = $bayar - $total;

if($bayar < $total){

    echo "
    <script>
    alert('Uang bayar kurang');
    history.back();
    </script>
    ";

    exit;
}

$nofaktur =
'TRX'.date('YmdHis');

mysqli_query($conn,"
INSERT INTO transaksi
(
    no_faktur,
    tanggal,
    total,
    bayar,
    kembali
)
VALUES
(
    '$nofaktur',
    NOW(),
    '$total',
    '$bayar',
    '$kembali'
)
");

$transaksi_id =
mysqli_insert_id($conn);

mysqli_query($conn,"
INSERT INTO detail_transaksi
(
    transaksi_id,
    produk_id,
    qty,
    harga,
    subtotal
)
VALUES
(
    '$transaksi_id',
    '$produk_id',
    '$qty',
    '$harga',
    '$total'
)
");

header(
"Location: ../cetak_struk.php?id=".$transaksi_id
);

exit;
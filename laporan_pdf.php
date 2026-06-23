<?php

require_once 'config/database.php';

$data = mysqli_query($conn,"
SELECT *
FROM transaksi
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Laporan Penjualan RafiMart</title>

<style>

body{
    font-family: Arial, sans-serif;
    margin:30px;
}

h2{
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:1px solid #000;
    padding:8px;
}

.text-right{
    text-align:right;
}

.no-print{
    margin-bottom:20px;
}

.btn{
    padding:10px 15px;
    border:none;
    cursor:pointer;
    text-decoration:none;
    color:white;
    border-radius:5px;
}

.btn-print{
    background:#28a745;
}

.btn-back{
    background:#007bff;
}

@media print{

    .no-print{
        display:none;
    }

}

</style>

</head>

<body>

<div class="no-print">

    <a href="index.php?page=riwayat_transaksi"
    class="btn btn-back">

        Kembali

    </a>

    <button
    onclick="window.print()"
    class="btn btn-print">

        Cetak / Save PDF

    </button>

</div>

<h2>LAPORAN PENJUALAN RAFIMART</h2>

<p>
Tanggal Cetak :
<?= date('d-m-Y H:i:s'); ?>
</p>

<table>

<thead>

<tr>

    <th>No</th>
    <th>No Faktur</th>
    <th>Tanggal</th>
    <th>Total</th>
    <th>Bayar</th>
    <th>Kembali</th>

</tr>

</thead>

<tbody>

<?php

$no=1;
$total_semua=0;

while($row=mysqli_fetch_assoc($data))
{

$total_semua += $row['total'];

?>

<tr>

    <td><?= $no++; ?></td>

    <td><?= $row['no_faktur']; ?></td>

    <td><?= $row['tanggal']; ?></td>

    <td class="text-right">
        <?= number_format($row['total']); ?>
    </td>

    <td class="text-right">
        <?= number_format($row['bayar']); ?>
    </td>

    <td class="text-right">
        <?= number_format($row['kembali']); ?>
    </td>

</tr>

<?php } ?>

<tr>

    <th colspan="3">
        TOTAL PENJUALAN
    </th>

    <th class="text-right">
        <?= number_format($total_semua); ?>
    </th>

    <th colspan="2"></th>

</tr>

</tbody>

</table>

</body>
</html>
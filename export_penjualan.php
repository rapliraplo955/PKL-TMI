<?php

require_once 'config/database.php';

/*
|--------------------------------------------------------------------------
| Header Download Excel
|--------------------------------------------------------------------------
*/

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Penjualan_RafiMart.xls");
header("Pragma: no-cache");
header("Expires: 0");

/*
|--------------------------------------------------------------------------
| Ambil Data Transaksi
|--------------------------------------------------------------------------
*/

$data = mysqli_query($conn,"
SELECT *
FROM transaksi
ORDER BY id DESC
");

$total_penjualan = 0;

?>

<html>

<head>

<meta charset="utf-8">

<title>Laporan Penjualan RafiMart</title>

</head>

<body>

<h2>
LAPORAN PENJUALAN RAFIMART
</h2>

<p>
Tanggal Export :
<?= date('d-m-Y H:i:s'); ?>
</p>

<table border="1">

<thead>

<tr style="font-weight:bold;">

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

$no = 1;

while($row = mysqli_fetch_assoc($data))
{

$total_penjualan += $row['total'];

?>

<tr>

    <td>
        <?= $no++; ?>
    </td>

    <td>
        <?= $row['no_faktur']; ?>
    </td>

    <td>
        <?= $row['tanggal']; ?>
    </td>

    <td>
        <?= $row['total']; ?>
    </td>

    <td>
        <?= $row['bayar']; ?>
    </td>

    <td>
        <?= $row['kembali']; ?>
    </td>

</tr>

<?php } ?>

<tr>

    <td colspan="3">

        <b>TOTAL PENJUALAN</b>

    </td>

    <td>

        <b>
        <?= $total_penjualan; ?>
        </b>

    </td>

    <td colspan="2"></td>

</tr>

</tbody>

</table>

</body>

</html>
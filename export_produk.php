<?php

require_once 'config/database.php';

header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Produk_RafiMart.xls");

?>

<table border="1">

<tr>

<th>ID</th>
<th>Nama Produk</th>
<th>Kategori</th>
<th>Harga Beli</th>
<th>Harga Jual</th>
<th>Stok</th>

</tr>

<?php

$data = mysqli_query($conn,"
SELECT
p.*,
k.nama_kategori
FROM produk p
LEFT JOIN kategori k
ON p.kategori_id=k.id
");

while($row=mysqli_fetch_assoc($data))
{

?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['nama_produk']; ?></td>

<td><?= $row['nama_kategori']; ?></td>

<td><?= $row['harga_beli']; ?></td>

<td><?= $row['harga_jual']; ?></td>

<td><?= $row['stok']; ?></td>

</tr>

<?php } ?>

</table>
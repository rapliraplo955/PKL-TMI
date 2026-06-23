<?php

require_once __DIR__ . '/../../models/Produk.php';

$model = new Produk();

$data = $model->getAll();

?>

<h2>Data Produk</h2>

<a href="?page=produk_tambah"
class="btn btn-primary mb-3">
Tambah Produk
</a>

<a href="import_produk.php"
class="btn btn-success mb-3">

Import CSV

</a>

<a href="export_produk.php"
class="btn btn-success mb-3">

Export Excel

</a>

<table id="tblProduk"
class="table table-bordered table-striped">

<thead>
<tr>
    <th>Kode</th>
    <th>Nama Produk</th>
    <th>Kategori</th>
    <th>Harga Jual</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['kode_produk']; ?></td>
<td><?= $row['nama_produk']; ?></td>
<td><?= $row['nama_kategori']; ?></td>
<td><?= number_format($row['harga_jual']); ?></td>
<td><?= $row['stok']; ?></td>

<td>

<a href="?page=produk_edit&id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="controllers/ProdukController.php?aksi=hapus&id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<script>

$(document).ready(function(){

    $('#tblProduk').DataTable();

});

</script>
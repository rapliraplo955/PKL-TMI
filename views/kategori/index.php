
<?php

require_once "models/Kategori.php";

$model = new Kategori();

$data = $model->getAll();
?>

<h2>Data Kategori</h2>

<a href="?page=kategori_tambah"
class="btn btn-primary mb-3">
Tambah Kategori
</a>

<table class="table table-bordered">

<tr>
    <th>ID</th>
    <th>Nama Kategori</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['nama_kategori']; ?></td>

<td>

<a
href="?page=kategori_edit&id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a
href="controllers/KategoriController.php?aksi=hapus&id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>
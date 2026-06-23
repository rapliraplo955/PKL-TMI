<?php

require_once "models/Kategori.php";

$model = new Kategori();

$data = $model->getById($_GET['id']);
?>

<h2>Edit Kategori</h2>

<form
action="controllers/KategoriController.php?aksi=update"
method="POST">

<input
type="hidden"
name="id"
value="<?= $data['id']; ?>">

<div class="form-group">

<label>Nama Kategori</label>

<input
type="text"
name="nama_kategori"
value="<?= $data['nama_kategori']; ?>"
class="form-control"
required>

</div>

<br>

<button
type="submit"
class="btn btn-primary">

Update

</button>

</form>
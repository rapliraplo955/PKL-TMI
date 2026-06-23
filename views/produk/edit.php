<?php

require_once __DIR__ . '/../../models/Produk.php';
require_once __DIR__ . '/../../models/Kategori.php';

$produk = new Produk();
$kategori = new Kategori();

$data = $produk->getById($_GET['id']);
$dataKategori = $kategori->getAll();

?>

<h2>Edit Produk</h2>

<form method="POST"
action="controllers/ProdukController.php?aksi=update">

<input type="hidden"
name="id"
value="<?= $data['id']; ?>">

<div class="form-group mb-3">
<label>Kode Produk</label>

<input type="text"
name="kode_produk"
class="form-control"
value="<?= $data['kode_produk']; ?>"
required>
</div>

<div class="form-group mb-3">
<label>Nama Produk</label>

<input type="text"
name="nama_produk"
class="form-control"
value="<?= $data['nama_produk']; ?>"
required>
</div>

<div class="form-group mb-3">
<label>Kategori</label>

<select name="kategori_id"
class="form-control">

<?php while($k = mysqli_fetch_assoc($dataKategori)){ ?>

<option
value="<?= $k['id']; ?>"
<?= ($k['id']==$data['kategori_id']) ? 'selected' : '' ?>>

<?= $k['nama_kategori']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="form-group mb-3">

<label>Harga Beli</label>

<input type="number"
name="harga_beli"
class="form-control"
value="<?= $data['harga_beli']; ?>"
required>

</div>

<div class="form-group mb-3">

<label>Harga Jual</label>

<input type="number"
name="harga_jual"
class="form-control"
value="<?= $data['harga_jual']; ?>"
required>

</div>

<div class="form-group mb-3">

<label>Stok</label>

<input type="number"
name="stok"
class="form-control"
value="<?= $data['stok']; ?>"
required>

</div>

<button
type="submit"
class="btn btn-primary">

Update

</button>

</form>
<h2>Tambah Kategori</h2>

<form
action="controllers/KategoriController.php?aksi=simpan"
method="POST">

<div class="form-group">

<label>Nama Kategori</label>

<input
type="text"
name="nama_kategori"
class="form-control"
required>

</div>

<br>

<button
type="submit"
class="btn btn-success">

Simpan

</button>

</form>
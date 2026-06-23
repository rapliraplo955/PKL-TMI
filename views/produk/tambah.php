<?php

require_once __DIR__ . '/../../models/Kategori.php';

$kategori = new Kategori();
$dataKategori = $kategori->getAll();

?>

<h2>Tambah Produk</h2>

<form method="POST"
action="controllers/ProdukController.php?aksi=simpan">

    <div class="form-group mb-3">
        <label>Kode Produk</label>
        <input type="text"
               name="kode_produk"
               class="form-control"
               required>
    </div>

    <div class="form-group mb-3">
        <label>Nama Produk</label>
        <input type="text"
               name="nama_produk"
               class="form-control"
               required>
    </div>

    <div class="form-group mb-3">
        <label>Kategori</label>

        <select name="kategori_id"
                class="form-control"
                required>

            <option value="">
                -- Pilih Kategori --
            </option>

            <?php while($k = mysqli_fetch_assoc($dataKategori)){ ?>

                <option value="<?= $k['id']; ?>">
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
               required>
    </div>

    <div class="form-group mb-3">
        <label>Harga Jual</label>
        <input type="number"
               name="harga_jual"
               class="form-control"
               required>
    </div>

    <div class="form-group mb-3">
        <label>Stok</label>
        <input type="number"
               name="stok"
               class="form-control"
               required>
    </div>

    <button type="submit"
            class="btn btn-success">
        Simpan
    </button>

</form>
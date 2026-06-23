<?php

require_once __DIR__ . '/../../config/database.php';

$produk = mysqli_query($conn,"
SELECT *
FROM produk
ORDER BY nama_produk
");

?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Kasir RafiMart</h3>
    </div>

    <div class="card-body">

        <form method="POST"
        action="controllers/TransaksiController.php">

            <div class="form-group mb-3">

                <label>Produk</label>

                <select
                name="produk_id"
                id="produk"
                class="form-control"
                required>

                    <?php while($p = mysqli_fetch_assoc($produk)){ ?>

                        <option
                        value="<?= $p['id']; ?>"
                        data-harga="<?= $p['harga_jual']; ?>">

                            <?= $p['nama_produk']; ?>
                            - Rp <?= number_format($p['harga_jual']); ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <div class="form-group mb-3">

                <label>Harga Satuan</label>

                <input
                type="number"
                id="harga"
                class="form-control"
                readonly>

            </div>

            <div class="form-group mb-3">

                <label>Qty</label>

                <input
                type="number"
                name="qty"
                id="qty"
                value="1"
                min="1"
                class="form-control"
                required>

            </div>

            <div class="form-group mb-3">

                <label>Total</label>

                <input
                type="number"
                name="total"
                id="total"
                class="form-control"
                readonly>

            </div>

            <div class="form-group mb-3">

                <label>Bayar</label>

                <input
                type="number"
                name="bayar"
                id="bayar"
                class="form-control"
                required>

            </div>

            <div class="form-group mb-3">

                <label>Kembalian</label>

                <input
                type="number"
                name="kembali"
                id="kembali"
                class="form-control"
                readonly>

            </div>

            <button
            type="submit"
            class="btn btn-success">

                Simpan Transaksi

            </button>

        </form>

    </div>

</div>

<script>

function hitungTotal(){

    let harga =
    parseInt(
        document.getElementById("produk")
        .selectedOptions[0]
        .dataset.harga
    );

    let qty =
    parseInt(
        document.getElementById("qty").value
    ) || 0;

    let total = harga * qty;

    document.getElementById("harga").value = harga;
    document.getElementById("total").value = total;

    hitungKembalian();
}

function hitungKembalian(){

    let total =
    parseInt(
        document.getElementById("total").value
    ) || 0;

    let bayar =
    parseInt(
        document.getElementById("bayar").value
    ) || 0;

    let kembali = bayar - total;

    document.getElementById("kembali").value = kembali;
}

document.getElementById("produk")
.addEventListener("change", hitungTotal);

document.getElementById("qty")
.addEventListener("keyup", hitungTotal);

document.getElementById("qty")
.addEventListener("change", hitungTotal);

document.getElementById("bayar")
.addEventListener("keyup", hitungKembalian);

document.getElementById("bayar")
.addEventListener("change", hitungKembalian);

window.onload = function(){
    hitungTotal();
};

</script>
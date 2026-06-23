<?php

require_once __DIR__.'/../../config/database.php';

$data = mysqli_query($conn,"
SELECT *
FROM transaksi
ORDER BY id DESC
");

?>

<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            Riwayat Transaksi
        </h3>

    </div>

    <div class="card-body">

    <a href="export_penjualan.php"
class="btn btn-success mb-3">

    Export Excel

</a>

<a href="laporan_pdf.php"
class="btn btn-danger mb-3">

    Export PDF

</a>
        
        <table
id="tabel-transaksi"
class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th>No</th>
                    <th>No Faktur</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Kembali</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php

            $no=1;

            while($row=mysqli_fetch_assoc($data))
            {

            ?>

            <tr>

                <td><?= $no++; ?></td>

                <td><?= $row['no_faktur']; ?></td>

                <td><?= $row['tanggal']; ?></td>

                <td>
                    Rp <?= number_format($row['total']); ?>
                </td>

                <td>
                    Rp <?= number_format($row['bayar']); ?>
                </td>

                <td>
                    Rp <?= number_format($row['kembali']); ?>
                </td>

                <td>

                    <a
                    href="cetak_struk.php?id=<?= $row['id']; ?>"
                    target="_blank"
                    class="btn btn-sm btn-primary">

                        Cetak

                    </a>

                </td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<script>

$(document).ready(function(){

    $('#tabel-transaksi').DataTable();

});

</script>
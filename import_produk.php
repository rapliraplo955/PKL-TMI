<?php

require_once 'config/database.php';

if(isset($_POST['import']))
{
    $file = $_FILES['file_csv']['tmp_name'];

    $handle = fopen($file, "r");

    $row = 0;

    while(($data = fgetcsv($handle, 1000, ",")) !== FALSE)
    {
        if($row == 0){
            $row++;
            continue;
        }

        $nama_produk = $data[0];
        $kategori_id = $data[1];
        $harga_beli  = $data[2];
        $harga_jual  = $data[3];
        $stok        = $data[4];

        mysqli_query($conn,"
        INSERT INTO produk
        (
            nama_produk,
            kategori_id,
            harga_beli,
            harga_jual,
            stok
        )
        VALUES
        (
            '$nama_produk',
            '$kategori_id',
            '$harga_beli',
            '$harga_jual',
            '$stok'
        )
        ");
    }

    fclose($handle);

    echo "
    <script>
        alert('Import berhasil');
        window.location='index.php?page=produk';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Import Produk</title>
</head>
<body>

<h3>Import Produk CSV</h3>

<form method="POST" enctype="multipart/form-data">

    <input
    type="file"
    name="file_csv"
    required>

    <button
    type="submit"
    name="import">

        Import

    </button>

</form>

</body>
</html>
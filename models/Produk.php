<?php

require_once __DIR__ . '/../config/database.php';

class Produk
{
    public function getAll()
    {
        global $conn;

        return mysqli_query($conn,"
            SELECT
                p.*,
                k.nama_kategori
            FROM produk p
            LEFT JOIN kategori k
            ON p.kategori_id = k.id
        ");
    }

    public function insert($data)
{
    global $conn;

    $sql = "
    INSERT INTO produk
    (
        kode_produk,
        nama_produk,
        kategori_id,
        harga_beli,
        harga_jual,
        stok
    )
    VALUES
    (
        '{$data['kode_produk']}',
        '{$data['nama_produk']}',
        '{$data['kategori_id']}',
        '{$data['harga_beli']}',
        '{$data['harga_jual']}',
        '{$data['stok']}'
    )";

    if(!mysqli_query($conn,$sql)){
        die(mysqli_error($conn));
    }
}
    

    public function delete($id)
    {
        global $conn;

        mysqli_query($conn,
        "DELETE FROM produk WHERE id='$id'");
    }

    public function getById($id)
    {
        global $conn;

        $query = mysqli_query($conn,
        "SELECT * FROM produk WHERE id='$id'");

        return mysqli_fetch_assoc($query);
    }

    public function update($data)
    {
        global $conn;

        mysqli_query($conn,"
            UPDATE produk
            SET
                kode_produk='{$data['kode_produk']}',
                nama_produk='{$data['nama_produk']}',
                kategori_id='{$data['kategori_id']}',
                harga_beli='{$data['harga_beli']}',
                harga_jual='{$data['harga_jual']}',
                stok='{$data['stok']}'
            WHERE id='{$data['id']}'
        ");
    }
}
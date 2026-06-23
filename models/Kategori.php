<?php

require_once __DIR__ . '/../config/database.php';

class Kategori
{

    public function getAll()
    {
        global $conn;

        $query = mysqli_query($conn, "SELECT * FROM kategori");

        return $query;
    }

    public function insert($nama)
    {
        global $conn;

        mysqli_query($conn,
        "INSERT INTO kategori(nama_kategori)
        VALUES('$nama')");
    }

    public function getById($id)
    {
        global $conn;

        $query = mysqli_query($conn,
        "SELECT * FROM kategori
        WHERE id='$id'");

        return mysqli_fetch_assoc($query);
    }

    public function update($id,$nama)
    {
        global $conn;

        mysqli_query($conn,
        "UPDATE kategori
        SET nama_kategori='$nama'
        WHERE id='$id'");
    }

    public function delete($id)
    {
        global $conn;

        mysqli_query($conn,
        "DELETE FROM kategori
        WHERE id='$id'");
    }
}
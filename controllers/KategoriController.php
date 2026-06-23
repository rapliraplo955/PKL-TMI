<?php

require_once __DIR__ . '/../models/Kategori.php';

$model = new Kategori();

$aksi = $_GET['aksi'] ?? '';

switch($aksi){

    case 'simpan':

        $model->insert($_POST['nama_kategori']);

        header("Location: index.php?page=kategori");
        break;

    case 'update':

        $model->update(
            $_POST['id'],
            $_POST['nama_kategori']
        );

        header("Location: index.php?page=kategori");
        break;

    case 'hapus':

        $model->delete($_GET['id']);

        header("Location: index.php?page=kategori");
        break;
}
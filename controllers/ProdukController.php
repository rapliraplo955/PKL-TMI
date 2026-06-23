<?php

require_once __DIR__ . '/../models/Produk.php';

$model = new Produk();

$aksi = $_GET['aksi'] ?? '';

switch($aksi){

    case 'simpan':

        $model->insert($_POST);

        header("Location: ../index.php?page=produk");
        exit;

    case 'update':

        $model->update($_POST);

        header("Location: ../index.php?page=produk");
        exit;

    case 'hapus':

        $model->delete($_GET['id']);

        header("Location: ../index.php?page=produk");
        exit;
}
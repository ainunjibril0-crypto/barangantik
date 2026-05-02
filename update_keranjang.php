<?php
session_start();

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$aksi = $_GET['aksi'] ?? '';

if($id > 0 && isset($_SESSION['cart'][$id])){

    if($aksi == "tambah"){
        $_SESSION['cart'][$id] += 1;
    }

    if($aksi == "kurang"){
        $_SESSION['cart'][$id] -= 1;

        // kalau jumlah 0 atau kurang, hapus item
        if($_SESSION['cart'][$id] <= 0){
            unset($_SESSION['cart'][$id]);
        }
    }
}

// kalau cart kosong, hapus session biar bersih
if(empty($_SESSION['cart'])){
    unset($_SESSION['cart']);
}

header("Location: keranjang.php");
exit;
?>
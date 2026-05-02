<?php
session_start();
include 'config/koneksi.php';

$nama = $_POST['nama'];
$total = 0;

// hitung total
foreach($_SESSION['cart'] as $id => $qty){
    $data = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
    $row = mysqli_fetch_assoc($data);
    $total += $row['harga'] * $qty;
}

// simpan ke orders
mysqli_query($conn, "INSERT INTO orders (nama_pembeli, total) VALUES ('$nama','$total')");
$order_id = mysqli_insert_id($conn);

// simpan detail
foreach($_SESSION['cart'] as $id => $qty){
    $data = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
    $row = mysqli_fetch_assoc($data);

    mysqli_query($conn, "INSERT INTO order_detail (order_id, produk_id, jumlah, harga)
    VALUES ('$order_id','$id','$qty','".$row['harga']."')");
}

// kosongkan keranjang
unset($_SESSION['cart']);

header("Location: sukses.php?id=".$order_id);
?>
<?php
include 'config/koneksi.php';

$id = $_GET['id'];

$order = mysqli_query($conn, "SELECT * FROM orders WHERE id=$id");
$data = mysqli_fetch_assoc($order);
?>

<!DOCTYPE html>
<html>
<head>
<title>Pesanan Berhasil</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#FAF3E0] p-10">

<div class="bg-white p-8 rounded shadow max-w-2xl mx-auto">

<h1 class="text-3xl font-bold mb-4 text-green-600">
    ✅ Pesanan Berhasil!
</h1>

<p>Terima kasih, <b><?= $data['nama_pembeli'] ?></b></p>
<p>ID Order: <b>#<?= $data['id'] ?></b></p>

<hr class="my-4">

<h2 class="text-xl font-bold mb-2">Detail Pesanan:</h2>

<?php
$detail = mysqli_query($conn, "SELECT * FROM order_detail WHERE order_id=$id");

while($d = mysqli_fetch_assoc($detail)){
    $produk = mysqli_query($conn, "SELECT * FROM produk WHERE id=".$d['produk_id']);
    $p = mysqli_fetch_assoc($produk);
?>

<p><?= $p['nama_barang'] ?> (<?= $d['jumlah'] ?>x)</p>

<?php } ?>

<hr class="my-4">

<h2 class="text-xl font-bold">
Total: Rp <?= number_format($data['total']) ?>
</h2>

<a href="index.php"
   class="mt-6 inline-block bg-[#3E2723] text-white px-6 py-2 rounded">
   Kembali ke Home
</a>

</div>

</body>
</html>
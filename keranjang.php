<?php
session_start();
include 'config/koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Keranjang</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#FAF3E0] font-sans p-10">

<h1 class="text-4xl font-bold mb-8 text-[#3E2723]">🛒 Keranjang Belanja</h1>

<?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) { ?>

<div class="bg-white shadow-xl rounded-xl overflow-hidden">

<table class="w-full text-center">

<tr class="bg-[#3E2723] text-white">
    <th class="p-4">Produk</th>
    <th>Harga</th>
    <th>Jumlah</th>
    <th>Total</th>
    <th>Aksi</th>
</tr>

<?php
$total = 0;

foreach($_SESSION['cart'] as $id => $qty){

    $id = (int)$id;
    $data = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
    $row = mysqli_fetch_assoc($data);

    if(!$row) continue;

    $gambar = !empty($row['gambar']) 
        ? "assets/img/".$row['gambar'] 
        : "https://via.placeholder.com/100";

    $subtotal = $row['harga'] * $qty;
    $total += $subtotal;
?>

<tr class="border-b hover:bg-gray-50">

    <!-- PRODUK -->
    <td class="p-4 flex items-center gap-4 text-left">
        <img src="<?= $gambar ?>" class="w-16 h-16 object-cover rounded shadow">
        <span class="font-semibold"><?= $row['nama_barang'] ?></span>
    </td>

    <!-- HARGA -->
    <td>Rp <?= number_format($row['harga']) ?></td>

    <!-- JUMLAH -->
    <td>
        <div class="flex justify-center items-center gap-2">

            <a href="update_keranjang.php?id=<?= $id ?>&aksi=kurang"
               class="bg-gray-300 px-3 py-1 rounded">-</a>

            <span class="font-bold"><?= $qty ?></span>

            <a href="update_keranjang.php?id=<?= $id ?>&aksi=tambah"
               class="bg-gray-300 px-3 py-1 rounded">+</a>

        </div>
    </td>

    <!-- SUBTOTAL -->
    <td class="font-semibold text-[#D4AF37]">
        Rp <?= number_format($subtotal) ?>
    </td>

    <!-- HAPUS -->
    <td>
        <a href="hapus_keranjang.php?id=<?= $id ?>"
           class="bg-red-500 text-white px-3 py-1 rounded">
           Hapus
        </a>
    </td>

</tr>

<?php } ?>

</table>
</div>

<!-- TOTAL + CHECKOUT -->
<div class="mt-6 bg-white p-6 rounded-xl shadow text-right">

    <h2 class="text-2xl font-bold mb-4">
        Total: 
        <span class="text-[#D4AF37]">
            Rp <?= number_format($total) ?>
        </span>
    </h2>

    <a href="checkout.php"
       class="bg-green-600 text-white px-6 py-3 rounded">
       Checkout
    </a>

</div>

<?php } else { ?>

<!-- KERANJANG KOSONG -->
<div class="bg-white p-10 rounded-xl shadow text-center">
    <h2 class="text-2xl mb-4">Keranjang Kosong 😢</h2>
    <a href="produk.php"
       class="bg-[#3E2723] text-white px-6 py-3 rounded">
       Belanja Sekarang
    </a>
</div>

<?php } ?>

<br>
<a href="produk.php" class="text-[#3E2723] font-bold">← Kembali Belanja</a>

</body>
</html>
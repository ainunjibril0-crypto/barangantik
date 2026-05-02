<?php
session_start();
include 'config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if(!$row){
    echo "Produk tidak ditemukan";
    exit;
}

// fallback gambar
$gambar = !empty($row['gambar']) 
    ? "assets/img/".$row['gambar'] 
    : "https://via.placeholder.com/400x300";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= $row['nama_barang']; ?></title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#FAF3E0] font-sans">

<!-- NAVBAR -->
<nav class="bg-[#3E2723] text-white p-4 flex justify-between">
    <h1 class="text-2xl font-bold">🏺 Galeri Antik</h1>
    <div>
        <a href="index.php" class="mx-2 hover:text-yellow-400">Home</a>
        <a href="produk.php" class="mx-2 hover:text-yellow-400">Produk</a>
        <a href="keranjang.php" class="mx-2 hover:text-yellow-400">🛒 Keranjang</a>
    </div>
</nav>

<!-- CONTENT -->
<section class="max-w-6xl mx-auto p-8">

<div class="bg-white shadow-xl rounded-2xl p-6 grid md:grid-cols-2 gap-8">

    <!-- GAMBAR -->
    <div class="relative group">
        <img src="<?= $gambar ?>"
             class="w-full h-[400px] object-cover rounded-xl shadow-md group-hover:scale-105 transition">

        <span class="absolute top-4 left-4 bg-red-600 text-white px-3 py-1 rounded-full text-sm">
            🔥 Barang Langka
        </span>
    </div>

    <!-- DETAIL -->
    <div class="flex flex-col justify-between">

        <div>
            <h1 class="text-4xl font-bold text-[#3E2723] mb-2">
                <?= $row['nama_barang']; ?>
            </h1>

            <p class="text-gray-600 mb-4">
                <?= $row['deskripsi']; ?>
            </p>

            <div class="bg-[#f5e6c8] p-4 rounded-lg mb-4">
                <p>📦 Stok: <b>Tersedia</b></p>
                <p>🏺 Kondisi: <b>Original</b></p>
            </div>

            <p class="text-3xl text-[#D4AF37] font-bold">
                Rp <?= number_format($row['harga']); ?>
            </p>
        </div>

        <!-- ACTION -->
        <div class="mt-6 flex flex-wrap gap-3">

            <a href="produk.php"
               class="bg-gray-300 hover:bg-gray-400 px-5 py-2 rounded">
               ← Kembali
            </a>

            <!-- TAMBAH KE KERANJANG (FIX) -->
            <a href="tambah_keranjang.php?id=<?= $row['id'] ?>"
               class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded">
               🛒 Tambah ke Keranjang
            </a>

            <!-- WHATSAPP -->
            <a href="https://wa.me/6289516450970?text=Halo%20saya%20tertarik%20dengan%20<?= urlencode($row['nama_barang']); ?>"
               target="_blank"
               class="bg-[#3E2723] hover:bg-black text-white px-6 py-2 rounded">
               💬 Chat WA
            </a>

        </div>

    </div>

</div>

<!-- DESKRIPSI TAMBAHAN -->
<div class="mt-10 bg-white p-6 rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-3 text-[#3E2723]">Deskripsi Detail</h2>
    <p class="text-gray-600">
        Produk ini merupakan koleksi antik pilihan dengan nilai sejarah tinggi.
        Cocok untuk kolektor maupun dekorasi rumah klasik yang elegan.
    </p>
</div>

</section>

</body>
</html>
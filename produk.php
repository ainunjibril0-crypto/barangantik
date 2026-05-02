<?php
include 'config/koneksi.php';
session_start();

// hitung total item di cart
$total_item = 0;
if(isset($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $qty){
        $total_item += $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Produk</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<style>
.card img {
    transition: transform 0.5s ease;
}
.card:hover img {
    transform: scale(1.1);
}
</style>

</head>

<body class="bg-[#FAF3E0] font-sans">

<!-- 🔥 TOAST NOTIFIKASI -->
<?php if(isset($_SESSION['success'])) { ?>
    <div id="toast" class="fixed top-5 right-5 bg-green-600 text-white px-5 py-3 rounded shadow-lg z-50">
        <?= $_SESSION['success']; ?>
    </div>

    <script>
        setTimeout(() => {
            document.getElementById("toast").style.display = "none";
        }, 2500);
    </script>

    <?php unset($_SESSION['success']); ?>
<?php } ?>

<!-- NAVBAR + BADGE -->
<nav class="bg-gradient-to-r from-[#3E2723] to-[#5D4037] text-white p-4 flex justify-between items-center">

    <h1 class="text-2xl font-bold">🏺 Galeri Antik</h1>

    <div class="flex items-center gap-6">
        <a href="index.php" class="hover:text-yellow-400">Home</a>
        <a href="produk.php" class="hover:text-yellow-400">Produk</a>

        <!-- 🛒 CART BADGE -->
        <a href="keranjang.php" class="relative text-2xl hover:text-yellow-400">
            🛒

            <?php if($total_item > 0){ ?>
                <span class="absolute -top-2 -right-3 bg-red-600 text-white text-xs px-2 py-0.5 rounded-full">
                    <?= $total_item ?>
                </span>
            <?php } ?>
        </a>

    </div>
</nav>

<!-- TITLE -->
<section class="text-center py-10" data-aos="fade-up">
    <h2 class="text-4xl font-bold text-[#3E2723]">Semua Produk</h2>
    <p class="text-gray-600 mt-2">Koleksi barang antik pilihan terbaik</p>
</section>

<!-- PRODUK GRID -->
<section class="px-10 pb-10">
<div class="grid md:grid-cols-4 gap-8">

<?php
$query = mysqli_query($conn, "SELECT * FROM produk");

$delay = 0;

while($row = mysqli_fetch_assoc($query)){

    $gambar = !empty($row['gambar']) 
        ? "assets/img/".$row['gambar'] 
        : "https://via.placeholder.com/300x200";
?>

<div class="card bg-white rounded-xl shadow-md hover:shadow-2xl transition overflow-hidden"
     data-aos="zoom-in"
     data-aos-delay="<?= $delay; ?>">

    <div class="overflow-hidden relative">
        <img src="<?= $gambar ?>" class="w-full h-52 object-cover">

        <span class="absolute top-3 left-3 bg-[#D4AF37] text-black text-xs px-2 py-1 rounded">
            Premium
        </span>
    </div>

    <div class="p-5">

        <h3 class="font-bold text-lg text-[#3E2723]">
            <?= $row['nama_barang'] ?>
        </h3>

        <p class="text-gray-600 text-sm mt-2">
            <?= substr($row['deskripsi'],0,70) ?>...
        </p>

        <p class="text-[#D4AF37] font-bold mt-3">
            Rp <?= number_format($row['harga']) ?>
        </p>

        <div class="flex gap-2 mt-4">

            <a href="detail.php?id=<?= $row['id'] ?>"
               class="bg-[#3E2723] text-white px-3 py-2 rounded text-sm hover:bg-black transition">
               Detail
            </a>

            <a href="tambah_keranjang.php?id=<?= $row['id'] ?>"
               class="bg-green-600 text-white px-3 py-2 rounded text-sm hover:bg-green-700 transition">
               🛒
            </a>

        </div>

    </div>

</div>

<?php 
$delay += 100;
} 
?>

</div>
</section>

<!-- FOOTER -->
<footer class="bg-[#3E2723] text-white text-center p-6">
    © <?= date('Y') ?> Galeri Barang Antik
</footer>

<script>
AOS.init({
    duration: 1000,
    once: true
});
</script>

</body>
</html>
<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Galeri Barang Antik</title>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
body {
    background: linear-gradient(to bottom, #FAF3E0, #f5e6c8);
}

/* efek hover gambar */
.card:hover img {
    transform: scale(1.1);
}
.card img {
    transition: 0.4s;
}

/* pattern klasik */
.bg-pattern {
    background-image: url('https://png.pngtree.com/thumb_back/fw800/background/20210504/pngtree-empty-vintage-paper-yellow-background-image_701551.jpg');
}
</style>

</head>

<body class="font-sans">

<!-- NAVBAR -->
<nav class="bg-gradient-to-r from-[#3E2723] to-[#5D4037] text-white p-4 flex justify-between items-center shadow-xl">
    <h1 class="text-2xl font-bold">🏺 Galeri Antik</h1>
    <div>
        <a href="index.php" class="mx-3 hover:text-yellow-400">Home</a>
        <a href="produk.php" class="mx-3 hover:text-yellow-400">Produk</a>
        <a href="tentang.php" class="mx-3 hover:text-yellow-400">Tentang</a>
        <a href="kontak.php" class="mx-3 hover:text-yellow-400">Kontak</a>
        <a href="keranjang.php" class="mx-3">🛒 Keranjang</a>
    </div>
</nav>

<!-- HERO -->
<section class="relative h-[500px] flex items-center justify-center text-center text-white">

    <img src="https://tse1.mm.bing.net/th/id/OIP.VzGV8-aZNckoPhvL18Ed0wHaEO?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
         class="absolute w-full h-full object-cover">

    <div class="absolute w-full h-full bg-gradient-to-b from-black/70 to-black/40"></div>

    <div class="relative z-10">
        <h2 class="text-5xl font-bold mb-4">
            Koleksi Barang Antik Eksklusif
        </h2>
        <p class="text-lg mb-6">
            Keindahan sejarah dalam setiap koleksi
        </p>

        <a href="produk.php"
           class="bg-[#D4AF37] hover:bg-yellow-500 text-black font-semibold px-6 py-3 rounded-lg shadow-lg transition">
           Jelajahi Sekarang →
        </a>
    </div>
</section>

<!-- PRODUK -->
<section class="p-10 bg-pattern">

    <h2 class="text-4xl font-bold text-center mb-10 text-[#3E2723]">
        Produk Pilihan
    </h2>

    <div class="grid md:grid-cols-4 gap-8">

    <?php
    $query = "SELECT * FROM produk LIMIT 4";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){

            $gambar = !empty($row['gambar']) 
                ? "assets/img/".$row['gambar'] 
                : "https://via.placeholder.com/300x200";
    ?>

        <div class="card bg-white rounded-xl shadow-md hover:shadow-2xl transition border">

            <!-- IMAGE -->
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

                <div class="flex justify-between items-center mt-4">
                    <span class="text-[#D4AF37] font-bold text-lg">
                        Rp <?= number_format($row['harga']) ?>
                    </span>

                    <a href="detail.php?id=<?= $row['id'] ?>"
                       class="bg-[#3E2723] hover:bg-black text-white px-3 py-1 rounded text-sm">
                       Detail
                    </a>
                </div>
            </div>

        </div>

    <?php
        }
    } else {
        echo "<p class='text-center'>Belum ada produk</p>";
    }
    ?>

    </div>
</section>

<!-- KEUNGGULAN -->
<section class="py-12 bg-gradient-to-r from-[#f5e6c8] to-[#FAF3E0]">
    <div class="grid md:grid-cols-3 gap-6 text-center px-10">

        <div class="bg-white p-6 rounded-xl shadow">
            <i class="fas fa-certificate text-4xl text-[#3E2723] mb-2"></i>
            <h3 class="font-bold text-xl">Asli & Terjamin</h3>
            <p class="text-gray-600">Barang original berkualitas tinggi</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <i class="fas fa-box text-4xl text-[#3E2723] mb-2"></i>
            <h3 class="font-bold text-xl">Pengiriman Aman</h3>
            <p class="text-gray-600">Packing aman & terpercaya</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <i class="fas fa-star text-4xl text-[#3E2723] mb-2"></i>
            <h3 class="font-bold text-xl">Koleksi Langka</h3>
            <p class="text-gray-600">Barang sulit ditemukan</p>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="bg-[#3E2723] text-white text-center p-6 mt-10">
    © <?= date('Y') ?> Galeri Barang Antik
</footer>

</body>
</html>
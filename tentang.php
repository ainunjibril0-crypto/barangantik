<?php session_start(); ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Galeri Antik Premium</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
body {
    background: #FAF3E0;
    font-family: Georgia, serif;
    color: #2b1d16;
}

/* NAVBAR */
nav {
    background: #3E2723;
    color: #fff;
}

/* HERO */
.hero {
    height: 85vh;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    position:relative;
    overflow:hidden;
}

/* IMAGE */
.hero::before {
    content:"";
    position:absolute;
    width:100%;
    height:120%;
    background:url('https://images.unsplash.com/photo-1520697222860-5b2c66fdb9b0') center/cover;
    filter: brightness(0.55);
    transform:scale(1.1);
}

/* OVERLAY GOLD DARK */
.hero::after {
    content:"";
    position:absolute;
    width:100%;
    height:100%;
    background:rgba(62,39,35,0.65);
}

/* HERO TEXT */
.hero-content {
    position:relative;
    z-index:2;
    max-width:800px;
    padding:20px;
}

h1, h2 {
    color: #F5E6C8;
}

/* BUTTON GOLD */
.btn-gold {
    background: #D4AF37;
    color: #3E2723;
    padding: 12px 28px;
    border-radius: 999px;
    font-weight: bold;
    transition: 0.3s;
}

.btn-gold:hover {
    background: #e0c04d;
}

/* SECTION TITLE */
.section-title {
    text-align:center;
    font-size: 28px;
    font-weight:bold;
    margin-bottom: 40px;
    color:#3E2723;
}

/* CARD */
.card {
    background:#fff;
    border-radius:12px;
    padding:20px;
    box-shadow:0 10px 20px rgba(0,0,0,0.08);
    transition:0.3s;
}

.card:hover {
    transform:translateY(-6px);
}

/* TIMELINE */
.timeline {
    border-left: 3px solid #3E2723;
}

.timeline-item {
    padding-left:20px;
    margin-bottom:30px;
    position:relative;
}

.timeline-item::before {
    content:"";
    position:absolute;
    left:-8px;
    top:5px;
    width:14px;
    height:14px;
    background:#D4AF37;
    border-radius:50%;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="flex justify-between items-center px-10 py-5">
    <h1 class="text-xl font-bold">🏺 GALERI ANTIK</h1>

    <div class="flex gap-8 text-sm">
        <a href="index.php" class="hover:text-[#D4AF37]">Home</a>
        <a href="produk.php" class="hover:text-[#D4AF37]">Koleksi</a>
        <a href="keranjang.php" class="hover:text-[#D4AF37]">Keranjang</a>
    </div>
</nav>

<!-- HERO -->
<section class="hero">

    <div class="hero-content">

        <h1 class="text-5xl font-bold">
            Warisan Sejarah & Koleksi Eksklusif
        </h1>

        <p class="mt-4 text-[#F5E6C8] text-lg">
            Koleksi barang antik pilihan dengan nilai seni dan sejarah tinggi
        </p>

        <a href="produk.php" class="inline-block mt-8 btn-gold">
            ✨ Jelajahi Koleksi
        </a>

    </div>

</section>

<!-- FEATURES -->
<section class="py-20">

    <h2 class="section-title">Keunggulan Kami</h2>

    <div class="grid md:grid-cols-3 gap-8 px-16">

        <div class="card text-center">
            <h3 class="font-bold text-[#3E2723]">Autentik</h3>
            <p class="text-gray-600">100% terverifikasi asli</p>
        </div>

        <div class="card text-center">
            <h3 class="font-bold text-[#3E2723]">Aman</h3>
            <p class="text-gray-600">Pengiriman khusus koleksi</p>
        </div>

        <div class="card text-center">
            <h3 class="font-bold text-[#3E2723]">Premium</h3>
            <p class="text-gray-600">Dipilih oleh ahli</p>
        </div>

    </div>

</section>

<!-- TIMELINE -->
<section class="py-20 max-w-4xl mx-auto">

    <h2 class="section-title">Perjalanan Kami</h2>

    <div class="timeline">

        <div class="timeline-item">
            <h3 class="font-bold">2005</h3>
            <p class="text-gray-600">Awal toko kecil barang antik.</p>
        </div>

        <div class="timeline-item">
            <h3 class="font-bold">2010</h3>
            <p class="text-gray-600">Mulai koleksi nasional.</p>
        </div>

        <div class="timeline-item">
            <h3 class="font-bold">2015</h3>
            <p class="text-gray-600">Masuk digital platform.</p>
        </div>

        <div class="timeline-item">
            <h3 class="font-bold">2020</h3>
            <p class="text-gray-600">Menjadi brand terpercaya.</p>
        </div>

        <div class="timeline-item">
            <h3 class="font-bold">Sekarang</h3>
            <p class="text-gray-600">Platform koleksi premium modern.</p>
        </div>

    </div>

</section>

<!-- CTA FINAL -->
<section class="bg-[#3E2723] text-center py-16 text-[#F5E6C8]">

    <h2 class="text-3xl font-bold">Koleksi Bernilai Sejarah</h2>
    <p class="mt-2 text-[#D4AF37]">Temukan keindahan masa lalu</p>

    <div class="mt-6 text-sm text-gray-300">
        Eksplorasi koleksi eksklusif kami sekarang
    </div>

</section>

<!-- FOOTER -->
<footer class="text-center py-6 bg-[#3E2723] text-[#F5E6C8]">
    © <?= date('Y') ?> Galeri Antik Premium
</footer>

</body>
</html>
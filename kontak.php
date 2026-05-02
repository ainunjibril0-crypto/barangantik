<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontak - Galeri Antik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-amber-50">

<!-- Navbar -->
<nav class="bg-amber-900 text-white p-4 flex justify-between">
    <h1 class="text-2xl font-bold">Galeri Antik</h1>
    <div>
        <a href="index.php" class="mx-2 hover:underline">Home</a>
        <a href="produk.php" class="mx-2 hover:underline">Produk</a>
        <a href="tentang.php" class="mx-2 hover:underline">Tentang</a>
        <a href="kontak.php" class="mx-2 font-bold underline">Kontak</a>
    </div>
</nav>

<!-- Content -->
<section class="flex items-center justify-center min-h-screen px-4">
    
    <div class="bg-white shadow-xl rounded-2xl p-10 max-w-lg w-full text-center">
        
        <h1 class="text-4xl font-bold text-amber-900 mb-6">
            Hubungi Kami
        </h1>

        <p class="text-gray-600 mb-8">
            Jika Anda tertarik dengan koleksi kami, silakan hubungi kami melalui:
        </p>

        <!-- Kontak List -->
        <div class="space-y-4 text-left">
            
            <div class="bg-amber-100 p-4 rounded-lg">
                <p class="font-semibold">📧 Email</p>
                <p class="text-gray-700">mochainunjibril@gmail.com</p>
            </div>

            <div class="bg-amber-100 p-4 rounded-lg">
                <p class="font-semibold">📱 WhatsApp</p>
                <p class="text-gray-700">089516450970</p>
            </div>

            <div class="bg-amber-100 p-4 rounded-lg">
                <p class="font-semibold">📍 Alamat</p>
                <p class="text-gray-700">bogor, Indonesia</p>
            </div>

        </div>

        <!-- Button -->
        <a href="https://wa.me/089516450970" target="_blank"
           class="mt-8 inline-block bg-amber-700 hover:bg-amber-800 text-white px-6 py-3 rounded-lg">
           Hubungi via WhatsApp
        </a>

    </div>

</section>

</body>
</html>
<?php
session_start();

// kosongkan keranjang
unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#FAF3E0] flex items-center justify-center h-screen">

<div class="text-center bg-white p-10 rounded-xl shadow">
    <h1 class="text-3xl font-bold text-green-600">
        🎉 Terima kasih sudah belanja!
    </h1>

    <p class="mt-3 text-gray-600">
        Pesanan kamu sedang diproses.
    </p>

    <a href="produk.php"
       class="mt-5 inline-block bg-[#3E2723] text-white px-5 py-2 rounded">
       Kembali Belanja
    </a>
</div>

</body>
</html>
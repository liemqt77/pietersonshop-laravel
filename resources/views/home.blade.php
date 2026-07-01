<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PietersonShop</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 font-sans">

<!-- NAV -->
<header class="bg-white/80 backdrop-blur border-b sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <h1 class="text-2xl font-extrabold tracking-tight">
            Pieterson<span class="text-blue-600">Shop</span>
        </h1>

        <nav class="hidden md:flex gap-8 text-sm text-gray-600">
            <a class="hover:text-blue-600" href="#">Home</a>
            <a class="hover:text-blue-600" href="#">Produk</a>
            <a class="hover:text-blue-600" href="#">Kategori</a>
            <a class="hover:text-blue-600" href="#">Support</a>
        </nav>

        <button class="px-5 py-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition">
            Masuk
        </button>

    </div>
</header>

<!-- HERO -->
<section class="max-w-7xl mx-auto px-6 py-14">

    <div class="bg-gradient-to-br from-blue-600 to-indigo-600 text-white rounded-3xl p-10 shadow-lg">

        <h2 class="text-4xl font-bold leading-tight">
            Temukan Gadget Terbaik<br>di PietersonShop
        </h2>

        <p class="text-blue-100 mt-3 max-w-xl">
            Toko elektronik modern dengan harga terbaik, cepat, dan terpercaya untuk semua kebutuhan teknologi Anda.
        </p>

        <div class="mt-6 flex gap-3 flex-col md:flex-row">
            <input 
                type="text"
                placeholder="Cari laptop, HP, aksesoris..."
                class="flex-1 px-4 py-3 rounded-xl text-black outline-none"
            >
            <button class="bg-white text-blue-600 px-6 py-3 rounded-xl font-semibold">
                Cari
            </button>
        </div>

    </div>
</section>

<!-- CATEGORY -->
<section class="max-w-7xl mx-auto px-6 mb-10">

    <h3 class="text-lg font-bold mb-4">Kategori Populer</h3>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-md transition text-center">
            💻 <p class="mt-2 font-medium">Laptop</p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-md transition text-center">
            📱 <p class="mt-2 font-medium">Smartphone</p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-md transition text-center">
            🎧 <p class="mt-2 font-medium">Audio</p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-md transition text-center">
            ⌚ <p class="mt-2 font-medium">Smartwatch</p>
        </div>

    </div>
</section>

<!-- PRODUCT -->
<section class="max-w-7xl mx-auto px-6 mb-14">

    <div class="flex justify-between items-center mb-5">
        <h3 class="text-lg font-bold">Produk Terbaru</h3>
        <a href="#" class="text-blue-600 text-sm">Lihat semua →</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

        <!-- CARD -->
        <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">

            <div class="h-44 bg-gradient-to-tr from-gray-100 to-gray-200"></div>

            <div class="p-4">
                <h4 class="font-semibold">Laptop Gaming</h4>
                <p class="text-blue-600 font-bold mt-1">Rp 12.000.000</p>
            </div>

        </div>

        <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
            <div class="h-44 bg-gradient-to-tr from-gray-100 to-gray-200"></div>
            <div class="p-4">
                <h4 class="font-semibold">Smartphone Pro</h4>
                <p class="text-blue-600 font-bold mt-1">Rp 8.500.000</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
            <div class="h-44 bg-gradient-to-tr from-gray-100 to-gray-200"></div>
            <div class="p-4">
                <h4 class="font-semibold">Headphone ANC</h4>
                <p class="text-blue-600 font-bold mt-1">Rp 900.000</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
            <div class="h-44 bg-gradient-to-tr from-gray-100 to-gray-200"></div>
            <div class="p-4">
                <h4 class="font-semibold">Smartwatch</h4>
                <p class="text-blue-600 font-bold mt-1">Rp 1.200.000</p>
            </div>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="bg-white border-t py-6 text-center text-gray-500 text-sm">
    © 2026 PietersonShop — Built with Laravel & Tailwind
</footer>

</body>
</html>
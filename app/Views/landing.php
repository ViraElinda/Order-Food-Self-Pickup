<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Makanan - Platform Pesan Antar Makanan Terpercaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
        }
        .hero-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        h1, h2, h3, p { color: inherit; }
    </style>
</head>
<body class="bg-gray-50">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="ml-2 text-xl font-bold text-gray-900">Order Makanan</span>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-gray-700 hover:text-emerald-600 transition">Fitur</a>
                    <a href="#how-it-works" class="text-gray-700 hover:text-emerald-600 transition">Cara Kerja</a>
                    <a href="#testimonials" class="text-gray-700 hover:text-emerald-600 transition">Testimoni</a>
                    <a href="/login" class="text-gray-700 hover:text-emerald-600 transition">Masuk</a>
                    <a href="/register" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">Daftar Sekarang</a>
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobile-menu-btn" class="text-gray-700 hover:text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="#features" class="block px-3 py-2 text-gray-700 hover:bg-emerald-50 rounded">Fitur</a>
                <a href="#how-it-works" class="block px-3 py-2 text-gray-700 hover:bg-emerald-50 rounded">Cara Kerja</a>
                <a href="#testimonials" class="block px-3 py-2 text-gray-700 hover:bg-emerald-50 rounded">Testimoni</a>
                <a href="/login" class="block px-3 py-2 text-gray-700 hover:bg-emerald-50 rounded">Masuk</a>
                <a href="/register" class="block px-3 py-2 bg-emerald-600 text-white rounded-lg text-center">Daftar Sekarang</a>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="gradient-bg hero-pattern pt-24 pb-32 px-4 sm:px-6 lg:px-8" style="background: linear-gradient(135deg, #059669 0%, #047857 100%); min-height: 100vh; display: flex; align-items: center;">
        <div class="max-w-7xl mx-auto w-full">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold mb-6 leading-tight text-white" style="color: #ffffff !important;">
                        Pesan Makanan Favorit Anda dengan Mudah
                    </h1>
                    <p class="text-lg sm:text-xl mb-8 leading-relaxed text-white" style="color: #ffffff !important;">
                        Platform order makanan terpercaya yang menghubungkan Anda dengan berbagai penjual makanan terbaik. 
                        Cepat, mudah, dan aman!
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="/register" class="px-8 py-4 bg-white rounded-lg font-semibold transition text-center shadow-lg hover:shadow-xl transform hover:scale-105" style="background-color: #ffffff !important; color: #059669 !important;">
                            Mulai Memesan
                        </a>
                        <a href="#how-it-works" class="px-8 py-4 rounded-lg font-semibold transition text-center shadow-md" style="background-color: #047857 !important; color: #ffffff !important;">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                    <div class="mt-12 flex items-center gap-8">
                        <div>
                            <p class="text-3xl font-bold" style="color: #ffffff !important;">1000+</p>
                            <p class="text-sm" style="color: #ffffff !important;">Pengguna Aktif</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold" style="color: #ffffff !important;">500+</p>
                            <p class="text-sm" style="color: #ffffff !important;">Menu Tersedia</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold" style="color: #ffffff !important;">4.8★</p>
                            <p class="text-sm" style="color: #ffffff !important;">Rating</p>
                        </div>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="relative animate-float">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 500" class="w-full h-auto drop-shadow-2xl">
                            <defs>
                                <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#10b981;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#059669;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <!-- Plate -->
                            <circle cx="250" cy="280" r="150" fill="#ffffff" opacity="0.95"/>
                            <circle cx="250" cy="280" r="140" fill="none" stroke="#e5e7eb" stroke-width="3"/>
                            <!-- Food items -->
                            <circle cx="200" cy="250" r="40" fill="#fbbf24"/>
                            <circle cx="300" cy="250" r="40" fill="#ef4444"/>
                            <circle cx="250" cy="310" r="40" fill="#10b981"/>
                            <circle cx="220" cy="300" r="35" fill="#3b82f6"/>
                            <circle cx="280" cy="300" r="35" fill="#8b5cf6"/>
                            <!-- Sparkles -->
                            <circle cx="150" cy="150" r="5" fill="#fbbf24" opacity="0.7"/>
                            <circle cx="350" cy="150" r="5" fill="#ef4444" opacity="0.7"/>
                            <circle cx="400" cy="300" r="5" fill="#10b981" opacity="0.7"/>
                            <circle cx="100" cy="300" r="5" fill="#3b82f6" opacity="0.7"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section id="features" class="py-20 px-4 sm:px-6 lg:px-8" style="background-color: #ffffff; margin-top: 0;">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">Mengapa Memilih Kami?</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Platform yang dirancang untuk memberikan pengalaman terbaik bagi pembeli dan penjual
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-gradient-to-br from-emerald-50 to-white p-8 rounded-2xl card-hover">
                    <div class="w-14 h-14 bg-emerald-600 rounded-xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Proses Cepat</h3>
                    <p class="text-gray-600">
                        Pesan makanan favorit Anda dalam hitungan menit dengan antarmuka yang mudah digunakan
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-gradient-to-br from-blue-50 to-white p-8 rounded-2xl card-hover">
                    <div class="w-14 h-14 bg-blue-600 rounded-xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Aman & Terpercaya</h3>
                    <p class="text-gray-600">
                        Sistem pembayaran yang aman dan data Anda terlindungi dengan enkripsi tingkat tinggi
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-gradient-to-br from-purple-50 to-white p-8 rounded-2xl card-hover">
                    <div class="w-14 h-14 bg-purple-600 rounded-xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Review & Rating</h3>
                    <p class="text-gray-600">
                        Lihat review dan rating dari pembeli lain untuk membantu Anda memilih menu terbaik
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-gradient-to-br from-yellow-50 to-white p-8 rounded-2xl card-hover">
                    <div class="w-14 h-14 bg-yellow-600 rounded-xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Tracking Real-time</h3>
                    <p class="text-gray-600">
                        Pantau status pesanan Anda secara real-time dari persiapan hingga siap diambil
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-gradient-to-br from-red-50 to-white p-8 rounded-2xl card-hover">
                    <div class="w-14 h-14 bg-red-600 rounded-xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Beragam Pilihan</h3>
                    <p class="text-gray-600">
                        Ratusan menu dari berbagai penjual untuk memenuhi selera dan kebutuhan Anda
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-gradient-to-br from-green-50 to-white p-8 rounded-2xl card-hover">
                    <div class="w-14 h-14 bg-green-600 rounded-xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Notifikasi Instan</h3>
                    <p class="text-gray-600">
                        Dapatkan notifikasi langsung untuk setiap perubahan status pesanan Anda
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section id="how-it-works" class="py-20 px-4 sm:px-6 lg:px-8 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">Cara Kerja</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Tiga langkah mudah untuk mendapatkan makanan favorit Anda
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-emerald-600 text-white rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-6">
                        1
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Pilih Menu</h3>
                    <p class="text-gray-600">
                        Jelajahi berbagai menu makanan dari penjual terpercaya dan pilih yang Anda inginkan
                    </p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-emerald-600 text-white rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-6">
                        2
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Lakukan Pembayaran</h3>
                    <p class="text-gray-600">
                        Checkout pesanan Anda dan lakukan pembayaran dengan metode yang tersedia
                    </p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-emerald-600 text-white rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-6">
                        3
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Ambil Pesanan</h3>
                    <p class="text-gray-600">
                        Tunggu notifikasi dan ambil pesanan Anda ketika sudah siap
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section id="testimonials" class="py-20 px-4 sm:px-6 lg:px-8 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">Apa Kata Mereka?</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Testimoni dari pengguna yang puas dengan layanan kami
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-gray-50 p-6 rounded-xl">
                    <div class="flex items-center mb-4">
                        <div class="flex text-yellow-400">
                            ★★★★★
                        </div>
                    </div>
                    <p class="text-gray-700 mb-4">
                        "Aplikasi yang sangat membantu! Proses pemesanan cepat dan mudah. Menu yang tersedia juga beragam."
                    </p>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-emerald-600 rounded-full flex items-center justify-center text-white font-bold">
                            A
                        </div>
                        <div class="ml-3">
                            <p class="font-semibold text-gray-900">Andi Wijaya</p>
                            <p class="text-sm text-gray-500">Pembeli</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-6 rounded-xl">
                    <div class="flex items-center mb-4">
                        <div class="flex text-yellow-400">
                            ★★★★★
                        </div>
                    </div>
                    <p class="text-gray-700 mb-4">
                        "Sebagai penjual, aplikasi ini sangat membantu untuk mengelola pesanan. Interface-nya user-friendly!"
                    </p>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                            B
                        </div>
                        <div class="ml-3">
                            <p class="font-semibold text-gray-900">Budi Santoso</p>
                            <p class="text-sm text-gray-500">Penjual</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-6 rounded-xl">
                    <div class="flex items-center mb-4">
                        <div class="flex text-yellow-400">
                            ★★★★★
                        </div>
                    </div>
                    <p class="text-gray-700 mb-4">
                        "Sistem notifikasinya real-time, jadi saya selalu tahu status pesanan saya. Sangat recommended!"
                    </p>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                            C
                        </div>
                        <div class="ml-3">
                            <p class="font-semibold text-gray-900">Citra Dewi</p>
                            <p class="text-sm text-gray-500">Pembeli</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="gradient-bg py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h2 class="text-3xl sm:text-4xl font-bold mb-6">
                Siap Untuk Memulai?
            </h2>
            <p class="text-lg sm:text-xl mb-8 text-emerald-50">
                Bergabunglah dengan ribuan pengguna yang sudah menikmati kemudahan order makanan dengan platform kami
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/register" class="px-8 py-4 bg-white text-emerald-600 rounded-lg font-semibold hover:bg-emerald-50 transition shadow-lg">
                    Daftar Sebagai Pembeli
                </a>
                <a href="/register" class="px-8 py-4 bg-emerald-700 text-white rounded-lg font-semibold hover:bg-emerald-800 transition">
                    Daftar Sebagai Penjual
                </a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-white py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="ml-2 text-xl font-bold">Order Makanan</span>
                    </div>
                    <p class="text-gray-400 text-sm">
                        Platform order makanan terpercaya untuk kemudahan Anda
                    </p>
                </div>

                <div>
                    <h3 class="font-semibold mb-4">Menu</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#features" class="hover:text-emerald-500 transition">Fitur</a></li>
                        <li><a href="#how-it-works" class="hover:text-emerald-500 transition">Cara Kerja</a></li>
                        <li><a href="#testimonials" class="hover:text-emerald-500 transition">Testimoni</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-semibold mb-4">Akun</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="/login" class="hover:text-emerald-500 transition">Masuk</a></li>
                        <li><a href="/register" class="hover:text-emerald-500 transition">Daftar</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-semibold mb-4">Kontak</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li>Email: info@ordermakanan.com</li>
                        <li>Telepon: (021) 123-4567</li>
                        <li>Alamat: Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; 2026 Order Makanan. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    mobileMenu.classList.add('hidden');
                }
            });
        });
    </script>

</body>
</html>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Fleet Logistic Food</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; 
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: .7; }
        }
        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out;
        }
        .animate-slideInRight {
            animation: slideInRight 0.5s ease-out;
        }
        .menu-card {
            transition: all 0.3s ease;
        }
        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.2);
        }
        .category-chip {
            transition: all 0.3s ease;
        }
        .category-chip:hover {
            transform: scale(1.05);
        }
        .hero-gradient {
            background: linear-gradient(135deg, #059669 0%, #047857 50%, #065f46 100%);
        }
        .food-illustration {
            animation: pulse 3s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-slate-50">

<div class="min-h-screen flex">

    <?= view('_sidebar') ?>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col lg:ml-64 overflow-hidden">

        <!-- HERO SECTION -->
        <div class="hero-gradient text-white px-8 py-12 relative overflow-hidden">
            <div class="max-w-7xl mx-auto relative z-10">
                <div class="flex items-center justify-between">
                    <div class="flex-1 animate-fadeInUp">
                        <h1 class="text-4xl font-bold mb-2" style="color: #ffffff !important;">Halo, <?= session('nama') ?>!</h1>
                        <p class="text-emerald-50 text-lg mb-6">Mau pesan makanan apa hari ini?</p>
                        <div class="flex gap-4">
                            <a href="/pembeli/menu" class="bg-white text-emerald-700 px-6 py-3 rounded-xl font-bold hover:bg-emerald-50 transition-all shadow-lg hover:shadow-xl flex items-center gap-2">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                Cari Menu
                            </a>
                            <a href="/pembeli/pesanan" class="bg-emerald-800 text-white px-6 py-3 rounded-xl font-bold hover:bg-emerald-900 transition-all shadow-lg hover:shadow-xl flex items-center gap-2">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                Pesanan Saya
                            </a>
                        </div>
                    </div>
                    <div class="hidden lg:block animate-slideInRight">
                        <svg class="food-illustration w-48 h-48 text-white opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
            <!-- Decorative waves -->
            <div class="absolute bottom-0 left-0 right-0">
                <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 65C840 70 960 80 1080 80C1200 80 1320 70 1380 65L1440 60V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="rgb(248 250 252)"/>
                </svg>
            </div>
        </div>

        <main class="flex-1 px-8 py-8 max-w-7xl mx-auto w-full -mt-8 relative z-20">

            <!-- QUICK STATUS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-emerald-500 animate-fadeInUp" style="animation-delay: 0.1s;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-600 mb-1">Total Pesanan</p>
                            <p class="text-3xl font-bold text-slate-800"><?= $total_pesanan ?? 0 ?></p>
                        </div>
                        <div class="bg-gradient-to-br from-emerald-100 to-emerald-200 p-4 rounded-2xl">
                            <svg class="h-8 w-8 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-blue-500 animate-fadeInUp" style="animation-delay: 0.2s;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-600 mb-1">Sedang Diproses</p>
                            <p class="text-3xl font-bold text-slate-800"><?= $pesanan_aktif ?? 0 ?></p>
                        </div>
                        <div class="bg-gradient-to-br from-blue-100 to-blue-200 p-4 rounded-2xl">
                            <svg class="h-8 w-8 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-yellow-500 animate-fadeInUp" style="animation-delay: 0.3s;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-600 mb-1">Selesai</p>
                            <p class="text-3xl font-bold text-slate-800"><?= $pesanan_selesai ?? 0 ?></p>
                        </div>
                        <div class="bg-gradient-to-br from-yellow-100 to-yellow-200 p-4 rounded-2xl">
                            <svg class="h-8 w-8 text-yellow-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>


          

        </main>

    </div>
</div>

</body>
</html>

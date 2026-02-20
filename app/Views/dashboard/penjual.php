<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Penjual</title>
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
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .animate-fadeInUp {
            animation: fadeInUp 0.5s ease-out;
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px -8px rgba(0, 0, 0, 0.2);
        }
        .action-card {
            transition: all 0.3s ease;
        }
        .action-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px -6px rgba(0, 0, 0, 0.15);
        }
        .order-card {
            transition: all 0.3s ease;
        }
        .order-card:hover {
            transform: translateX(4px);
            box-shadow: 0 6px 16px -4px rgba(0, 0, 0, 0.12);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100">

<div class="min-h-screen flex">

      <?= view('_sidebar') ?>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col lg:ml-64">

        <!-- TOP BAR -->
        <header class="bg-white/90 backdrop-blur-sm border-b border-slate-200 sticky top-0 z-10 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-2.5 rounded-xl shadow-lg">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-slate-800">Dashboard Penjual</h1>
                        <p class="text-sm text-slate-500">Kelola toko Anda dengan mudah</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="hidden sm:block text-right">
                        <p class="text-xs text-slate-500">Selamat datang</p>
                        <p class="text-sm font-semibold text-slate-800"><?= session('nama') ?></p>
                    </div>
                    <div class="bg-gradient-to-br from-emerald-100 to-emerald-200 p-2 rounded-full">
                        <svg class="h-6 w-6 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-6 py-8 w-full">

            <!-- QUICK ACTIONS -->
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8 animate-fadeInUp">
                <!-- Pesanan -->
                <a href="/penjual/pesanan" class="action-card bg-gradient-to-br from-white to-emerald-50 rounded-2xl p-6 shadow-lg border border-emerald-100 group">
                    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-4 rounded-xl flex justify-center items-center mb-4 group-hover:scale-110 transition-transform shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                    </div>
                    <div class="text-center">
                        <h3 class="text-base font-bold text-slate-800 mb-1">Pesanan</h3>
                        <p class="text-xs text-slate-600">Kelola pesanan masuk</p>
                    </div>
                </a>

                <!-- Menu -->
                <a href="/penjual/menu" class="action-card bg-gradient-to-br from-white to-blue-50 rounded-2xl p-6 shadow-lg border border-blue-100 group">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-4 rounded-xl flex justify-center items-center mb-4 group-hover:scale-110 transition-transform shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </div>
                    <div class="text-center">
                        <h3 class="text-base font-bold text-slate-800 mb-1">Menu</h3>
                        <p class="text-xs text-slate-600">Kelola daftar menu</p>
                    </div>
                </a>

                <!-- Review -->
                <a href="/penjual/review" class="action-card bg-gradient-to-br from-white to-yellow-50 rounded-2xl p-6 shadow-lg border border-yellow-100 group">
                    <div class="bg-gradient-to-br from-yellow-400 to-yellow-500 p-4 rounded-xl flex justify-center items-center mb-4 group-hover:scale-110 transition-transform shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                    </div>
                    <div class="text-center">
                        <h3 class="text-base font-bold text-slate-800 mb-1">Review</h3>
                        <p class="text-xs text-slate-600">Lihat review menu</p>
                    </div>
                </a>

                <!-- Laporan -->
                <div class="action-card bg-gradient-to-br from-white to-purple-50 rounded-2xl p-6 shadow-lg border border-purple-100 group cursor-pointer">
                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-4 rounded-xl flex justify-center items-center mb-4 group-hover:scale-110 transition-transform shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div class="text-center">
                        <h3 class="text-base font-bold text-slate-800 mb-1">Laporan</h3>
                        <p class="text-xs text-slate-600">Lihat laporan toko</p>
                    </div>
                </div>
                
                <!-- Gudang (Stok Masuk Pending) -->
                <a href="/penjual/gudang" class="action-card bg-gradient-to-br from-white to-amber-50 rounded-2xl p-6 shadow-lg border border-amber-100 group relative">
                    <div class="bg-gradient-to-br from-amber-500 to-amber-600 p-4 rounded-xl flex justify-center items-center mb-4 group-hover:scale-110 transition-transform shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/>
                        </svg>
                    </div>
                    <div class="text-center">
                        <h3 class="text-base font-bold text-slate-800 mb-1">Gudang</h3>
                        <p class="text-xs text-slate-600">Setujui pengiriman bahan</p>
                    </div>
                    <?php if(isset($pending_stok) && $pending_stok > 0): ?>
                        <div class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full"><?= $pending_stok ?></div>
                    <?php endif; ?>
                </a>
            </div>
</html>

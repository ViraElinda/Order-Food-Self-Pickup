<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Stok - Penjual</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .slide-down { animation: slideDown 0.3s ease-out; }
        
        .progress-bar {
            transition: width 0.3s ease;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: .5; }
        }
        
        .animate-pulse-slow {
            animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-50 to-slate-100">

<div class="min-h-screen flex">

    <?= view('_sidebar') ?>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col lg:ml-64">

        <!-- HEADER -->
        <header class="bg-gradient-to-r from-emerald-600 to-teal-600 border-b border-emerald-700 sticky top-0 z-10 shadow-lg">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white flex items-center gap-3">
                            <i class="fas fa-boxes"></i>
                            Manajemen Stok Bahan
                        </h1>
                        <p class="text-emerald-50 mt-2">
                            Kelola dan pantau stok bahan baku menu Anda secara real-time
                        </p>
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="max-w-7xl mx-auto px-6 py-8 w-full">

            <!-- ALERT -->
            <?php if(session('success')): ?>
                <div class="mb-6 rounded-xl bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 px-6 py-4 shadow-md slide-down">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-check-circle text-2xl text-emerald-500"></i>
                        <div>
                            <p class="font-semibold">Berhasil!</p>
                            <p class="text-sm"><?= session('success') ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php
            // Calculate statistics
            $total_bahan = 0;
            $bahan_aman = 0;
            $bahan_menipis = 0;
            $bahan_kurang = 0;
            
            foreach ($grouped_bahan as $group) {
                foreach ($group['bahan_list'] as $b) {
                    $total_bahan++;
                    if ($b['stok'] >= $b['jumlah_dibutuhkan'] * 10) {
                        $bahan_aman++;
                    } elseif ($b['stok'] >= $b['jumlah_dibutuhkan']) {
                        $bahan_menipis++;
                    } else {
                        $bahan_kurang++;
                    }
                }
            }
            
            foreach ($ungrouped_bahan as $b) {
                $total_bahan++;
                if ($b['stok'] > 10) {
                    $bahan_aman++;
                } elseif ($b['stok'] > 0) {
                    $bahan_menipis++;
                } else {
                    $bahan_kurang++;
                }
            }
            ?>

            <!-- STATISTICS CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Bahan -->
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all p-6 border border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 mb-1">Total Bahan</p>
                            <h3 class="text-3xl font-bold text-slate-800"><?= $total_bahan ?></h3>
                        </div>
                        <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-layer-group text-2xl text-blue-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Stok Aman -->
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all p-6 border border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 mb-1">Stok Aman</p>
                            <h3 class="text-3xl font-bold text-green-600"><?= $bahan_aman ?></h3>
                            <p class="text-xs text-slate-400 mt-1"><?= $total_bahan > 0 ? round($bahan_aman/$total_bahan*100) : 0 ?>% dari total</p>
                        </div>
                        <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check-circle text-2xl text-green-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Stok Menipis -->
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all p-6 border border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 mb-1">Stok Menipis</p>
                            <h3 class="text-3xl font-bold text-yellow-600"><?= $bahan_menipis ?></h3>
                            <p class="text-xs text-slate-400 mt-1">Perlu restok segera</p>
                        </div>
                        <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center animate-pulse-slow">
                            <i class="fas fa-exclamation-triangle text-2xl text-yellow-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Stok Kurang -->
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all p-6 border border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 mb-1">Stok Kurang</p>
                            <h3 class="text-3xl font-bold text-red-600"><?= $bahan_kurang ?></h3>
                            <p class="text-xs text-slate-400 mt-1">Butuh perhatian!</p>
                        </div>
                        <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center animate-pulse-slow">
                            <i class="fas fa-times-circle text-2xl text-red-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEARCH AND FILTER -->
            <div class="bg-white rounded-2xl shadow-md p-6 mb-8 border border-slate-200">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            <i class="fas fa-search text-slate-400 mr-2"></i>Cari Bahan
                        </label>
                        <input type="text" id="searchInput" placeholder="Ketik nama bahan..." 
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                    </div>
                    <div class="md:w-48">
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            <i class="fas fa-filter text-slate-400 mr-2"></i>Filter Status
                        </label>
                        <select id="filterStatus" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                            <option value="all">Semua Status</option>
                            <option value="aman">Stok Aman</option>
                            <option value="menipis">Stok Menipis</option>
                            <option value="kurang">Stok Kurang</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <a href="<?= site_url('penjual/stok/create') ?>"
                           class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-6 py-3
                                  rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-semibold
                                  hover:from-emerald-700 hover:to-teal-700 transition shadow-md hover:shadow-xl">
                            <i class="fas fa-plus-circle"></i> Tambah Bahan
                        </a>
                    </div>
                </div>
            </div>

            <div id="noResults" class="hidden text-center py-12 bg-white rounded-2xl shadow-md border border-slate-200">
                <i class="fas fa-search text-6xl text-slate-300 mb-4"></i>
                <p class="text-slate-500 text-lg">Tidak ada bahan yang ditemukan</p>
            </div>

            <!-- GROUPED BY MENU -->
            <?php foreach ($grouped_bahan as $group): ?>
            <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden mb-6 bahan-group">
                <!-- MENU HEADER -->
                <div class="bg-gradient-to-r from-emerald-500 via-emerald-600 to-teal-600 px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                <i class="fas fa-utensils text-2xl text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-white font-bold text-xl">
                                    <?= esc($group['menu']['nama_menu']) ?>
                                </h3>
                                <p class="text-emerald-100 text-sm mt-1">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    <?= count($group['bahan_list']) ?> bahan dibutuhkan untuk menu ini
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="px-4 py-2 rounded-xl text-sm font-semibold shadow-md
                                         <?= $group['menu']['status_tersedia'] == 'tersedia' 
                                             ? 'bg-white text-emerald-600' 
                                             : 'bg-red-500 text-white' ?>">
                                <i class="fas <?= $group['menu']['status_tersedia'] == 'tersedia' ? 'fa-check-circle' : 'fa-times-circle' ?> mr-2"></i>
                                <?= $group['menu']['status_tersedia'] == 'tersedia' ? 'Tersedia' : 'Habis' ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- BAHAN TABLE -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4 text-left font-semibold text-slate-600">
                                    <i class="fas fa-box mr-2 text-slate-400"></i>Bahan
                                </th>
                                <th class="px-6 py-4 text-center font-semibold text-slate-600">
                                    <i class="fas fa-warehouse mr-2 text-slate-400"></i>Stok Saat Ini
                                </th>
                                <th class="px-6 py-4 text-center font-semibold text-slate-600">
                                    <i class="fas fa-balance-scale mr-2 text-slate-400"></i>Satuan
                                </th>
                                <th class="px-6 py-4 text-center font-semibold text-slate-600">
                                    <i class="fas fa-shopping-basket mr-2 text-slate-400"></i>Per Porsi
                                </th>
                                <th class="px-6 py-4 text-center font-semibold text-slate-600">
                                    <i class="fas fa-chart-bar mr-2 text-slate-400"></i>Status Stok
                                </th>
                                <th class="px-6 py-4 text-center font-semibold text-slate-600">
                                    <i class="fas fa-cogs mr-2 text-slate-400"></i>Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200">
                        <?php foreach ($group['bahan_list'] as $b): ?>
                            <?php 
                                $porsi_tersedia = floor($b['stok'] / $b['jumlah_dibutuhkan']);
                                $stok_percentage = min(100, ($b['stok'] / ($b['jumlah_dibutuhkan'] * 10)) * 100);
                                
                                // Determine status
                                if ($b['stok'] >= $b['jumlah_dibutuhkan'] * 10) {
                                    $status_class = 'aman';
                                } elseif ($b['stok'] >= $b['jumlah_dibutuhkan']) {
                                    $status_class = 'menipis';
                                } else {
                                    $status_class = 'kurang';
                                }
                            ?>
                            <tr class="hover:bg-slate-50 transition bahan-row" 
                                data-nama="<?= strtolower(esc($b['nama_bahan'])) ?>"
                                data-status="<?= $status_class ?>">

                                <!-- NAMA -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-emerald-100 to-teal-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-leaf text-emerald-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-800"><?= esc($b['nama_bahan']) ?></p>
                                            <p class="text-xs text-slate-500">ID: <?= $b['id_bahan'] ?></p>
                                        </div>
                                    </div>
                                </td>

                                <!-- STOK (INLINE UPDATE) -->
                                <td class="px-6 py-4 text-center">
                                    <form action="<?= site_url('penjual/stok/update/' . $b['id_bahan']) ?>" method="post"
                                          class="flex items-center justify-center gap-2">
                                        <?= csrf_field() ?>

                                        <input type="number" name="stok" value="<?= $b['stok'] ?>" min="0" step="0.1"
                                               class="w-24 text-center px-3 py-2 rounded-lg border border-slate-300
                                                      focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-semibold text-slate-800">

                                        <button type="submit" class="px-4 py-2 rounded-lg
                                                   bg-emerald-600 text-white font-medium hover:bg-emerald-700 
                                                   transition shadow-sm hover:shadow-md">
                                            <i class="fas fa-save"></i>
                                        </button>
                                    </form>
                                </td>

                                <!-- SATUAN -->
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 font-medium text-xs">
                                        <?= esc($b['satuan']) ?>
                                    </span>
                                </td>

                                <!-- JUMLAH DIBUTUHKAN -->
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1.5 text-xs rounded-lg bg-blue-100 text-blue-700 font-semibold">
                                        <?= esc($b['jumlah_dibutuhkan']) ?> <?= esc($b['satuan']) ?>
                                    </span>
                                </td>

                                <!-- STATUS -->
                                <td class="px-6 py-4">
                                    <div class="space-y-2">
                                        <?php if ($b['stok'] >= $b['jumlah_dibutuhkan'] * 10): ?>
                                            <div class="flex items-center justify-center gap-2">
                                                <span class="px-3 py-1.5 text-xs rounded-lg bg-green-100 text-green-700 font-semibold">
                                                    <i class="fas fa-check-circle mr-1"></i>Aman
                                                </span>
                                                <span class="text-xs text-slate-500 font-medium">
                                                    (~<?= $porsi_tersedia ?> porsi)
                                                </span>
                                            </div>
                                            <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                                <div class="bg-gradient-to-r from-green-500 to-emerald-500 h-2 rounded-full progress-bar" 
                                                     style="width: <?= min(100, $stok_percentage) ?>%"></div>
                                            </div>
                                        <?php elseif ($b['stok'] >= $b['jumlah_dibutuhkan']): ?>
                                            <div class="flex items-center justify-center gap-2">
                                                <span class="px-3 py-1.5 text-xs rounded-lg bg-yellow-100 text-yellow-700 font-semibold">
                                                    <i class="fas fa-exclamation-triangle mr-1"></i>Menipis
                                                </span>
                                                <span class="text-xs text-slate-500 font-medium">
                                                    (~<?= $porsi_tersedia ?> porsi)
                                                </span>
                                            </div>
                                            <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                                <div class="bg-gradient-to-r from-yellow-500 to-orange-500 h-2 rounded-full progress-bar" 
                                                     style="width: <?= $stok_percentage ?>%"></div>
                                            </div>
                                        <?php else: ?>
                                            <div class="flex items-center justify-center gap-2">
                                                <span class="px-3 py-1.5 text-xs rounded-lg bg-red-100 text-red-700 font-semibold">
                                                    <i class="fas fa-times-circle mr-1"></i>Kurang
                                                </span>
                                                <span class="text-xs text-slate-500 font-medium">
                                                    (~<?= $porsi_tersedia ?> porsi)
                                                </span>
                                            </div>
                                            <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                                <div class="bg-gradient-to-r from-red-500 to-rose-500 h-2 rounded-full progress-bar" 
                                                     style="width: <?= $stok_percentage ?>%"></div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <!-- AKSI -->
                                <td class="px-6 py-4 text-center">
                                    <a href="<?= site_url('penjual/stok/edit/' . $b['id_bahan']) ?>"
                                       class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-blue-600 
                                              hover:text-blue-700 hover:bg-blue-50 rounded-lg transition">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- UNGROUPED BAHAN (Bahan yang belum dihubungkan ke menu) -->
            <?php if (!empty($ungrouped_bahan)): ?>
            <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden bahan-group">
                <!-- HEADER -->
                <div class="bg-gradient-to-r from-slate-600 via-slate-700 to-slate-800 px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                <i class="fas fa-box-open text-2xl text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-white font-bold text-xl">
                                    Bahan Belum Terkelompok
                                </h3>
                                <p class="text-slate-300 text-sm mt-1">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    <?= count($ungrouped_bahan) ?> bahan belum dihubungkan ke menu manapun
                                </p>
                            </div>
                        </div>
                        <div>
                            <span class="px-4 py-2 rounded-xl text-sm font-semibold bg-white/10 text-white">
                                <i class="fas fa-link mr-2"></i>Perlu Dihubungkan
                            </span>
                        </div>
                    </div>
                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4 text-left font-semibold text-slate-600">
                                    <i class="fas fa-box mr-2 text-slate-400"></i>Bahan
                                </th>
                                <th class="px-6 py-4 text-center font-semibold text-slate-600">
                                    <i class="fas fa-warehouse mr-2 text-slate-400"></i>Stok Saat Ini
                                </th>
                                <th class="px-6 py-4 text-center font-semibold text-slate-600">
                                    <i class="fas fa-balance-scale mr-2 text-slate-400"></i>Satuan
                                </th>
                                <th class="px-6 py-4 text-center font-semibold text-slate-600">
                                    <i class="fas fa-chart-bar mr-2 text-slate-400"></i>Status Stok
                                </th>
                                <th class="px-6 py-4 text-center font-semibold text-slate-600">
                                    <i class="fas fa-cogs mr-2 text-slate-400"></i>Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200">
                        <?php foreach ($ungrouped_bahan as $b): ?>
                            <?php 
                                // Determine status
                                if ($b['stok'] > 10) {
                                    $status_class = 'aman';
                                } elseif ($b['stok'] > 0) {
                                    $status_class = 'menipis';
                                } else {
                                    $status_class = 'kurang';
                                }
                            ?>
                            <tr class="hover:bg-slate-50 transition bahan-row" 
                                data-nama="<?= strtolower(esc($b['nama_bahan'])) ?>"
                                data-status="<?= $status_class ?>">

                                <!-- NAMA -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-slate-100 to-slate-200 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-cube text-slate-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-800"><?= esc($b['nama_bahan']) ?></p>
                                            <p class="text-xs text-slate-500">ID: <?= $b['id_bahan'] ?></p>
                                        </div>
                                    </div>
                                </td>

                                <!-- STOK (INLINE UPDATE) -->
                                <td class="px-6 py-4 text-center">
                                    <form action="<?= site_url('penjual/stok/update/' . $b['id_bahan']) ?>" method="post"
                                          class="flex items-center justify-center gap-2">
                                        <?= csrf_field() ?>

                                        <input type="number" name="stok" value="<?= $b['stok'] ?>" min="0" step="0.1"
                                               class="w-24 text-center px-3 py-2 rounded-lg border border-slate-300
                                                      focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-semibold text-slate-800">

                                        <button type="submit" class="px-4 py-2 rounded-lg
                                                   bg-emerald-600 text-white font-medium hover:bg-emerald-700 
                                                   transition shadow-sm hover:shadow-md">
                                            <i class="fas fa-save"></i>
                                        </button>
                                    </form>
                                </td>

                                <!-- SATUAN -->
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 font-medium text-xs">
                                        <?= esc($b['satuan']) ?>
                                    </span>
                                </td>

                                <!-- STATUS -->
                                <td class="px-6 py-4">
                                    <div class="flex flex-col items-center gap-2">
                                        <?php if ($b['stok'] > 10): ?>
                                            <span class="px-3 py-1.5 text-xs rounded-lg bg-green-100 text-green-700 font-semibold w-28">
                                                <i class="fas fa-check-circle mr-1"></i>Aman
                                            </span>
                                            <div class="w-full max-w-[120px] bg-slate-200 rounded-full h-2 overflow-hidden">
                                                <div class="bg-gradient-to-r from-green-500 to-emerald-500 h-2 rounded-full progress-bar" 
                                                     style="width: <?= min(100, ($b['stok'] / 20) * 100) ?>%"></div>
                                            </div>
                                        <?php elseif ($b['stok'] > 0): ?>
                                            <span class="px-3 py-1.5 text-xs rounded-lg bg-yellow-100 text-yellow-700 font-semibold w-28">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>Menipis
                                            </span>
                                            <div class="w-full max-w-[120px] bg-slate-200 rounded-full h-2 overflow-hidden">
                                                <div class="bg-gradient-to-r from-yellow-500 to-orange-500 h-2 rounded-full progress-bar" 
                                                     style="width: <?= ($b['stok'] / 10) * 100 ?>%"></div>
                                            </div>
                                        <?php else: ?>
                                            <span class="px-3 py-1.5 text-xs rounded-lg bg-red-100 text-red-700 font-semibold w-28">
                                                <i class="fas fa-times-circle mr-1"></i>Habis
                                            </span>
                                            <div class="w-full max-w-[120px] bg-slate-200 rounded-full h-2 overflow-hidden">
                                                <div class="bg-gradient-to-r from-red-500 to-rose-500 h-2 rounded-full progress-bar" 
                                                     style="width: 0%"></div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <!-- AKSI -->
                                <td class="px-6 py-4 text-center">
                                    <a href="<?= site_url('penjual/stok/edit/' . $b['id_bahan']) ?>"
                                       class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-blue-600 
                                              hover:text-blue-700 hover:bg-blue-50 rounded-lg transition">
                                        <i class="fas fa-edit"></i> Edit & Hubungkan
                                    </a>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

        </main>
    </div>
</div>

<script>
    // Search and Filter Functionality
    const searchInput = document.getElementById('searchInput');
    const filterStatus = document.getElementById('filterStatus');
    const noResults = document.getElementById('noResults');

    function filterBahan() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusFilter = filterStatus.value;
        
        const allRows = document.querySelectorAll('.bahan-row');
        const allGroups = document.querySelectorAll('.bahan-group');
        
        let visibleCount = 0;
        
        allRows.forEach(row => {
            const nama = row.getAttribute('data-nama');
            const status = row.getAttribute('data-status');
            
            // Check search term
            const matchesSearch = nama.includes(searchTerm);
            
            // Check status filter
            let matchesStatus = true;
            if (statusFilter !== 'all') {
                matchesStatus = status === statusFilter;
            }
            
            // Show or hide row
            if (matchesSearch && matchesStatus) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        // Hide empty groups
        allGroups.forEach(group => {
            const visibleRowsInGroup = group.querySelectorAll('.bahan-row:not([style*="display: none"])');
            if (visibleRowsInGroup.length === 0) {
                group.style.display = 'none';
            } else {
                group.style.display = '';
            }
        });
        
        // Show no results message
        if (visibleCount === 0) {
            noResults.style.display = 'block';
            allGroups.forEach(group => group.style.display = 'none');
        } else {
            noResults.style.display = 'none';
        }
    }

    searchInput.addEventListener('input', filterBahan);
    filterStatus.addEventListener('change', filterBahan);

    // Auto-hide success alert after 5 seconds
    const successAlert = document.querySelector('.slide-down');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.opacity = '0';
            successAlert.style.transform = 'translateY(-10px)';
            successAlert.style.transition = 'all 0.3s ease-out';
            setTimeout(() => successAlert.remove(), 300);
        }, 5000);
    }

    // Confirm before updating stock
    document.querySelectorAll('form[action*="penjual/stok/update"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            const input = this.querySelector('input[name="stok"]');
            const oldValue = input.defaultValue;
            const newValue = input.value;
            
            if (oldValue !== newValue) {
                const confirmed = confirm(`Ubah stok dari ${oldValue} menjadi ${newValue}?`);
                if (!confirmed) {
                    e.preventDefault();
                    input.value = oldValue;
                }
            }
        });
    });
</script>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Terpadu - Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        
        .tab-button.active {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: white;
            box-shadow: 0 4px 6px -1px rgba(5, 150, 105, 0.3);
        }
        
        .tab-content { display: none; }
        .tab-content.active { display: block; animation: fadeIn 0.3s ease-in; }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .shadow-lg, .shadow-md { box-shadow: none !important; }
        }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-50 to-slate-100">

<div class="min-h-screen flex">

    <?= view('_sidebar') ?>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col lg:ml-64">

        <!-- HEADER -->
        <header class="bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 border-b border-emerald-700 sticky top-0 z-10 shadow-lg no-print">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white flex items-center gap-3">
                            <i class="fas fa-chart-line"></i>
                            Laporan Terpadu Admin
                        </h1>
                        <p class="text-emerald-50 mt-2">
                            Pusat laporan dan analitik untuk semua data sistem
                        </p>
                    </div>
                    <div class="hidden md:flex items-center gap-3">
                        <span class="px-4 py-2 bg-white/20 rounded-lg text-white text-sm">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <?= date('d F Y') ?>
                        </span>
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="max-w-7xl mx-auto px-6 py-8 w-full">

            <!-- DATE FILTER -->
            <div class="bg-white rounded-2xl shadow-md p-6 mb-8 border border-slate-200 no-print">
                <form method="get" action="<?= site_url('admin/laporan-terpadu') ?>" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                <i class="fas fa-calendar-day text-emerald-600 mr-2"></i>Tanggal Mulai
                            </label>
                            <input type="date" name="start_date" value="<?= $start_date ?>" 
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                <i class="fas fa-calendar-check text-emerald-600 mr-2"></i>Tanggal Selesai
                            </label>
                            <input type="date" name="end_date" value="<?= $end_date ?>" 
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-semibold rounded-xl hover:from-emerald-700 hover:to-teal-700 transition shadow-md">
                                <i class="fas fa-filter mr-2"></i>Terapkan Filter
                            </button>
                        </div>
                    </div>
                    
                    <!-- Row kedua untuk Limit -->
                    <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                        <div class="flex items-center gap-3">
                            <label class="text-sm font-semibold text-slate-700">
                                <i class="fas fa-list-ol text-emerald-600 mr-2"></i>Tampilkan:
                            </label>
                            <select name="limit" class="px-4 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 text-sm font-medium" onchange="this.form.submit()">
                                <option value="10" <?= ($limit ?? 20) == 10 ? 'selected' : '' ?>>10 Data</option>
                                <option value="20" <?= ($limit ?? 20) == 20 ? 'selected' : '' ?>>20 Data</option>
                                <option value="50" <?= ($limit ?? 20) == 50 ? 'selected' : '' ?>>50 Data</option>
                                <option value="100" <?= ($limit ?? 20) == 100 ? 'selected' : '' ?>>100 Data</option>
                                <option value="all" <?= ($limit ?? 20) == 'all' ? 'selected' : '' ?>>Semua Data</option>
                            </select>
                        </div>
                        
                        <div class="text-sm text-slate-600">
                            <i class="fas fa-database text-emerald-600 mr-2"></i>
                            <span class="font-bold text-slate-800"><?= count($list_pesanan ?? []) ?></span> pesanan ditampilkan
                        </div>
                    </div>
                </form>
            </div>

            <!-- STATISTICS OVERVIEW -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Pesanan -->
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all p-6 border-l-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 mb-1">Total Pesanan</p>
                            <h3 class="text-3xl font-bold text-slate-800"><?= $total_pesanan ?></h3>
                            <p class="text-xs text-slate-400 mt-1">Periode ini</p>
                        </div>
                        <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-2xl text-blue-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Pendapatan -->
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all p-6 border-l-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 mb-1">Total Pendapatan</p>
                            <h3 class="text-2xl font-bold text-green-600">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h3>
                            <p class="text-xs text-slate-400 mt-1">Periode ini</p>
                        </div>
                        <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-money-bill-wave text-2xl text-green-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Pengguna -->
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all p-6 border-l-4 border-purple-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 mb-1">Total Pengguna</p>
                            <h3 class="text-3xl font-bold text-slate-800"><?= $total_pengguna ?></h3>
                            <p class="text-xs text-slate-400 mt-1">Semua pengguna</p>
                        </div>
                        <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-2xl text-purple-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Menu -->
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all p-6 border-l-4 border-orange-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 mb-1">Total Menu</p>
                            <h3 class="text-3xl font-bold text-slate-800"><?= $total_menu ?></h3>
                            <p class="text-xs text-slate-400 mt-1">Menu aktif: <?= $menu_tersedia ?></p>
                        </div>
                        <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-utensils text-2xl text-orange-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABS NAVIGATION -->
            <div class="bg-white rounded-2xl shadow-md p-2 mb-8 border border-slate-200 no-print">
                <div class="flex flex-wrap gap-2">
                    <button class="tab-button active px-6 py-3 rounded-xl font-semibold transition-all" onclick="switchTab('pesanan')">
                        <i class="fas fa-shopping-cart mr-2"></i>Pesanan
                    </button>
                    <button class="tab-button px-6 py-3 rounded-xl font-semibold transition-all" onclick="switchTab('keuangan')">
                        <i class="fas fa-dollar-sign mr-2"></i>Keuangan
                    </button>
                    <button class="tab-button px-6 py-3 rounded-xl font-semibold transition-all" onclick="switchTab('menu')">
                        <i class="fas fa-utensils mr-2"></i>Menu & Produk
                    </button>
                    <button class="tab-button px-6 py-3 rounded-xl font-semibold transition-all" onclick="switchTab('stok')">
                        <i class="fas fa-boxes mr-2"></i>Stok & Gudang
                    </button>
                    <button class="tab-button px-6 py-3 rounded-xl font-semibold transition-all" onclick="switchTab('pengguna')">
                        <i class="fas fa-users mr-2"></i>Pengguna
                    </button>
                    <button class="tab-button px-6 py-3 rounded-xl font-semibold transition-all" onclick="switchTab('penjual')">
                        <i class="fas fa-store mr-2"></i>Penjual
                    </button>
                </div>
            </div>

            <!-- TAB CONTENT: PESANAN -->
            <div id="tab-pesanan" class="tab-content active">
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden mb-8">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-5 flex justify-between items-center">
                        <div>
                            <h3 class="text-xl font-bold text-white">Laporan Pesanan</h3>
                            <p class="text-blue-100 text-sm mt-1">Detail status dan transaksi pesanan</p>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="window.print()" class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-lg transition">
                                <i class="fas fa-print mr-2"></i>Cetak
                            </button>
                            <a href="<?= site_url('admin/laporan-terpadu/export-excel?type=pesanan&start_date=' . $start_date . '&end_date=' . $end_date) ?>" 
                               class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-lg transition">
                                <i class="fas fa-file-excel mr-2"></i>Excel
                            </a>
                        </div>
                    </div>

                    <!-- Status Cards -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-6 bg-slate-50">
                        <div class="bg-white p-4 rounded-xl border border-slate-200">
                            <p class="text-xs text-slate-500 mb-1">Menunggu Pembayaran</p>
                            <p class="text-2xl font-bold text-yellow-600"><?= $pesanan_pending ?></p>
                        </div>
                        <div class="bg-white p-4 rounded-xl border border-slate-200">
                            <p class="text-xs text-slate-500 mb-1">Diproses</p>
                            <p class="text-2xl font-bold text-blue-600"><?= $pesanan_diproses ?></p>
                        </div>
                        <div class="bg-white p-4 rounded-xl border border-slate-200">
                            <p class="text-xs text-slate-500 mb-1">Siap Diambil</p>
                            <p class="text-2xl font-bold text-purple-600"><?= $pesanan_dikirim ?></p>
                        </div>
                        <div class="bg-white p-4 rounded-xl border border-slate-200">
                            <p class="text-xs text-slate-500 mb-1">Selesai</p>
                            <p class="text-2xl font-bold text-green-600"><?= $pesanan_selesai ?></p>
                        </div>
                    </div>

                    <!-- Chart -->
                    <div class="p-6">
                        <canvas id="chartPesanan" height="80"></canvas>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 border-y border-slate-200">
                                <tr>
                                    <th class="px-6 py-4 text-left font-semibold text-slate-700">No</th>
                                    <th class="px-6 py-4 text-left font-semibold text-slate-700">ID Pesanan</th>
                                    <th class="px-6 py-4 text-left font-semibold text-slate-700">Pembeli</th>
                                    <th class="px-6 py-4 text-left font-semibold text-slate-700">Tanggal</th>
                                    <th class="px-6 py-4 text-right font-semibold text-slate-700">Total</th>
                                    <th class="px-6 py-4 text-center font-semibold text-slate-700">Status Pesanan</th>
                                    <th class="px-6 py-4 text-center font-semibold text-slate-700">Status Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                <?php if (!empty($list_pesanan)): ?>
                                    <?php foreach ($list_pesanan as $i => $p): ?>
                                        <tr class="hover:bg-slate-50">
                                            <td class="px-6 py-4"><?= $i + 1 ?></td>
                                            <td class="px-6 py-4 font-medium">#<?= $p['id_pesanan'] ?></td>
                                            <td class="px-6 py-4"><?= esc($p['nama_pembeli']) ?></td>
                                            <td class="px-6 py-4 text-slate-600"><?= date('d/m/Y H:i', strtotime($p['tanggal_pesan'])) ?></td>
                                            <td class="px-6 py-4 text-right font-semibold">Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                    <?= $p['status_pesanan'] == 'selesai' ? 'bg-green-100 text-green-700' : 
                                                        ($p['status_pesanan'] == 'siap_diambil' ? 'bg-purple-100 text-purple-700' : 
                                                        ($p['status_pesanan'] == 'diproses' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700')) ?>">
                                                    <?= $p['status_pesanan'] == 'menunggu_pembayaran' ? 'Menunggu Pembayaran' : 
                                                        ($p['status_pesanan'] == 'siap_diambil' ? 'Siap Diambil' : ucfirst($p['status_pesanan'])) ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                    <?= $p['status_pembayaran'] == 'terbayar' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                                                    <?= $p['status_pembayaran'] == 'terbayar' ? 'Terbayar' : 'Menunggu' ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                            <i class="fas fa-inbox text-4xl mb-3 text-slate-300"></i>
                                            <p>Tidak ada data pesanan</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB CONTENT: KEUANGAN -->
            <div id="tab-keuangan" class="tab-content">
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden mb-8">
                    <div class="bg-gradient-to-r from-green-600 to-emerald-700 px-6 py-5 flex justify-between items-center">
                        <div>
                            <h3 class="text-xl font-bold text-white">Laporan Keuangan</h3>
                            <p class="text-green-100 text-sm mt-1">Ringkasan pendapatan dan pembayaran</p>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="window.print()" class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-lg transition">
                                <i class="fas fa-print mr-2"></i>Cetak
                            </button>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-6 rounded-2xl border border-green-200">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-sm font-medium text-slate-600">Total Pendapatan</p>
                                    <div class="w-10 h-10 bg-green-500 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-arrow-up text-white"></i>
                                    </div>
                                </div>
                                <h3 class="text-3xl font-bold text-green-700">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h3>
                                <p class="text-xs text-slate-500 mt-2">Periode <?= date('d/m/Y', strtotime($start_date)) ?> - <?= date('d/m/Y', strtotime($end_date)) ?></p>
                            </div>

                            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 p-6 rounded-2xl border border-blue-200">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-sm font-medium text-slate-600">Pembayaran Lunas</p>
                                    <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-check-circle text-white"></i>
                                    </div>
                                </div>
                                <h3 class="text-3xl font-bold text-blue-700">Rp <?= number_format($pendapatan_lunas, 0, ',', '.') ?></h3>
                                <p class="text-xs text-slate-500 mt-2"><?= $total_pendapatan > 0 ? round(($pendapatan_lunas / $total_pendapatan) * 100, 1) : 0 ?>% dari total</p>
                            </div>

                            <div class="bg-gradient-to-br from-red-50 to-rose-50 p-6 rounded-2xl border border-red-200">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-sm font-medium text-slate-600">Belum Lunas</p>
                                    <div class="w-10 h-10 bg-red-500 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-clock text-white"></i>
                                    </div>
                                </div>
                                <h3 class="text-3xl font-bold text-red-700">Rp <?= number_format($pendapatan_belum_lunas, 0, ',', '.') ?></h3>
                                <p class="text-xs text-slate-500 mt-2"><?= $total_pendapatan > 0 ? round(($pendapatan_belum_lunas / $total_pendapatan) * 100, 1) : 0 ?>% dari total</p>
                            </div>
                        </div>

                        <div class="bg-slate-50 p-6 rounded-xl">
                            <canvas id="chartKeuangan" height="80"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB CONTENT: MENU -->
            <div id="tab-menu" class="tab-content">
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden mb-8">
                    <div class="bg-gradient-to-r from-orange-600 to-amber-700 px-6 py-5 flex justify-between items-center">
                        <div>
                            <h3 class="text-xl font-bold text-white">Laporan Menu & Produk</h3>
                            <p class="text-orange-100 text-sm mt-1">Performa menu dan produk terlaris</p>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="window.print()" class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-lg transition">
                                <i class="fas fa-print mr-2"></i>Cetak
                            </button>
                            <a href="<?= site_url('admin/laporan-terpadu/export-excel?type=menu&start_date=' . $start_date . '&end_date=' . $end_date) ?>" 
                               class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-lg transition">
                                <i class="fas fa-file-excel mr-2"></i>Excel
                            </a>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div class="bg-orange-50 p-6 rounded-xl border border-orange-200">
                                <p class="text-sm text-slate-600 mb-1">Total Menu</p>
                                <p class="text-3xl font-bold text-slate-800"><?= $total_menu ?></p>
                            </div>
                            <div class="bg-green-50 p-6 rounded-xl border border-green-200">
                                <p class="text-sm text-slate-600 mb-1">Menu Tersedia</p>
                                <p class="text-3xl font-bold text-green-600"><?= $menu_tersedia ?></p>
                            </div>
                            <div class="bg-red-50 p-6 rounded-xl border border-red-200">
                                <p class="text-sm text-slate-600 mb-1">Menu Habis</p>
                                <p class="text-3xl font-bold text-red-600"><?= $menu_habis ?></p>
                            </div>
                        </div>

                        <h4 class="font-bold text-slate-800 mb-4 text-lg">Top 10 Menu Terlaris</h4>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-slate-50 border-y border-slate-200">
                                    <tr>
                                        <th class="px-6 py-4 text-left font-semibold text-slate-700">Ranking</th>
                                        <th class="px-6 py-4 text-left font-semibold text-slate-700">Nama Menu</th>
                                        <th class="px-6 py-4 text-center font-semibold text-slate-700">Total Terjual</th>
                                        <th class="px-6 py-4 text-right font-semibold text-slate-700">Total Pendapatan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    <?php if (!empty($menu_terlaris)): ?>
                                        <?php foreach ($menu_terlaris as $i => $menu): ?>
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-6 py-4">
                                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full font-bold
                                                        <?= $i == 0 ? 'bg-yellow-400 text-yellow-900' : 
                                                            ($i == 1 ? 'bg-slate-300 text-slate-700' : 
                                                            ($i == 2 ? 'bg-orange-400 text-orange-900' : 'bg-slate-100 text-slate-600')) ?>">
                                                        <?= $i + 1 ?>
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 font-medium"><?= esc($menu['nama_menu']) ?></td>
                                                <td class="px-6 py-4 text-center">
                                                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg font-semibold">
                                                        <?= number_format($menu['total_terjual'], 0, ',', '.') ?> porsi
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-right font-bold text-green-600">
                                                    Rp <?= number_format($menu['total_pendapatan'], 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                                                <i class="fas fa-chart-bar text-4xl mb-3 text-slate-300"></i>
                                                <p>Belum ada data penjualan menu</p>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB CONTENT: STOK -->
            <div id="tab-stok" class="tab-content">
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden mb-8">
                    <div class="bg-gradient-to-r from-purple-600 to-indigo-700 px-6 py-5 flex justify-between items-center">
                        <div>
                            <h3 class="text-xl font-bold text-white">Laporan Stok & Gudang</h3>
                            <p class="text-purple-100 text-sm mt-1">Monitor stok bahan dan inventory</p>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="window.print()" class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-lg transition">
                                <i class="fas fa-print mr-2"></i>Cetak
                            </button>
                            <a href="<?= site_url('admin/laporan-terpadu/export-excel?type=stok&start_date=' . $start_date . '&end_date=' . $end_date) ?>" 
                               class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-lg transition">
                                <i class="fas fa-file-excel mr-2"></i>Excel
                            </a>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                            <div class="bg-purple-50 p-6 rounded-xl border border-purple-200">
                                <p class="text-sm text-slate-600 mb-1">Total Bahan</p>
                                <p class="text-3xl font-bold text-slate-800"><?= $total_bahan ?></p>
                            </div>
                            <div class="bg-yellow-50 p-6 rounded-xl border border-yellow-200">
                                <p class="text-sm text-slate-600 mb-1">Pending</p>
                                <p class="text-3xl font-bold text-yellow-600"><?= $stok_masuk_pending ?></p>
                            </div>
                            <div class="bg-green-50 p-6 rounded-xl border border-green-200">
                                <p class="text-sm text-slate-600 mb-1">Approved</p>
                                <p class="text-3xl font-bold text-green-600"><?= $stok_masuk_approved ?></p>
                            </div>
                            <div class="bg-red-50 p-6 rounded-xl border border-red-200">
                                <p class="text-sm text-slate-600 mb-1">Rejected</p>
                                <p class="text-3xl font-bold text-red-600"><?= $stok_masuk_rejected ?></p>
                            </div>
                        </div>

                        <h4 class="font-bold text-slate-800 mb-4 text-lg flex items-center gap-2">
                            <i class="fas fa-exclamation-triangle text-red-500"></i>
                            Bahan dengan Stok Rendah (< 10)
                        </h4>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-slate-50 border-y border-slate-200">
                                    <tr>
                                        <th class="px-6 py-4 text-left font-semibold text-slate-700">Nama Bahan</th>
                                        <th class="px-6 py-4 text-center font-semibold text-slate-700">Stok Tersisa</th>
                                        <th class="px-6 py-4 text-center font-semibold text-slate-700">Satuan</th>
                                        <th class="px-6 py-4 text-center font-semibold text-slate-700">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    <?php if (!empty($bahan_stok_rendah)): ?>
                                        <?php foreach ($bahan_stok_rendah as $bahan): ?>
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-6 py-4 font-medium"><?= esc($bahan['nama_bahan']) ?></td>
                                                <td class="px-6 py-4 text-center">
                                                    <span class="px-4 py-2 rounded-lg font-bold text-lg
                                                        <?= $bahan['stok'] == 0 ? 'bg-red-100 text-red-700' : 
                                                            ($bahan['stok'] < 5 ? 'bg-orange-100 text-orange-700' : 'bg-yellow-100 text-yellow-700') ?>">
                                                        <?= $bahan['stok'] ?>
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-center text-slate-600"><?= esc($bahan['satuan']) ?></td>
                                                <td class="px-6 py-4 text-center">
                                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                        <?= $bahan['stok'] == 0 ? 'bg-red-100 text-red-700' : 
                                                            ($bahan['stok'] < 5 ? 'bg-orange-100 text-orange-700' : 'bg-yellow-100 text-yellow-700') ?>">
                                                        <?= $bahan['stok'] == 0 ? 'HABIS' : ($bahan['stok'] < 5 ? 'KRITIS' : 'RENDAH') ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                                                <i class="fas fa-check-circle text-4xl mb-3 text-green-400"></i>
                                                <p>Semua bahan memiliki stok yang cukup</p>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB CONTENT: PENGGUNA -->
            <div id="tab-pengguna" class="tab-content">
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden mb-8">
                    <div class="bg-gradient-to-r from-teal-600 to-cyan-700 px-6 py-5 flex justify-between items-center">
                        <div>
                            <h3 class="text-xl font-bold text-white">Laporan Pengguna</h3>
                            <p class="text-teal-100 text-sm mt-1">Statistik pengguna berdasarkan role</p>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="window.print()" class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-lg transition">
                                <i class="fas fa-print mr-2"></i>Cetak
                            </button>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 p-6 rounded-2xl border border-blue-200">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-sm font-medium text-slate-600">Total Pengguna</p>
                                    <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-users text-xl text-white"></i>
                                    </div>
                                </div>
                                <h3 class="text-4xl font-bold text-blue-700"><?= $total_pengguna ?></h3>
                                <p class="text-xs text-slate-500 mt-2">Semua pengguna</p>
                            </div>

                            <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-6 rounded-2xl border border-green-200">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-sm font-medium text-slate-600">Pembeli</p>
                                    <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-shopping-bag text-xl text-white"></i>
                                    </div>
                                </div>
                                <h3 class="text-4xl font-bold text-green-700"><?= $total_pembeli ?></h3>
                                <p class="text-xs text-slate-500 mt-2"><?= $total_pengguna > 0 ? round(($total_pembeli / $total_pengguna) * 100, 1) : 0 ?>% dari total</p>
                            </div>

                            <div class="bg-gradient-to-br from-orange-50 to-amber-50 p-6 rounded-2xl border border-orange-200">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-sm font-medium text-slate-600">Penjual</p>
                                    <div class="w-12 h-12 bg-orange-500 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-store text-xl text-white"></i>
                                    </div>
                                </div>
                                <h3 class="text-4xl font-bold text-orange-700"><?= $total_penjual ?></h3>
                                <p class="text-xs text-slate-500 mt-2"><?= $total_pengguna > 0 ? round(($total_penjual / $total_pengguna) * 100, 1) : 0 ?>% dari total</p>
                            </div>

                            <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-6 rounded-2xl border border-purple-200">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-sm font-medium text-slate-600">Admin</p>
                                    <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-user-shield text-xl text-white"></i>
                                    </div>
                                </div>
                                <h3 class="text-4xl font-bold text-purple-700"><?= $total_admin ?></h3>
                                <p class="text-xs text-slate-500 mt-2"><?= $total_pengguna > 0 ? round(($total_admin / $total_pengguna) * 100, 1) : 0 ?>% dari total</p>
                            </div>
                        </div>

                        <div class="mt-6 bg-slate-50 p-6 rounded-xl">
                            <canvas id="chartPengguna" height="80"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB CONTENT: PENJUAL -->
            <div id="tab-penjual" class="tab-content">
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden mb-8">
                    <div class="bg-gradient-to-r from-pink-600 to-rose-700 px-6 py-5 flex justify-between items-center">
                        <div>
                            <h3 class="text-xl font-bold text-white">Laporan Penjual</h3>
                            <p class="text-pink-100 text-sm mt-1">Daftar dan informasi semua penjual</p>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="window.print()" class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-lg transition">
                                <i class="fas fa-print mr-2"></i>Cetak
                            </button>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-slate-50 border-y border-slate-200">
                                    <tr>
                                        <th class="px-6 py-4 text-left font-semibold text-slate-700">No</th>
                                        <th class="px-6 py-4 text-left font-semibold text-slate-700">Nama Lengkap</th>
                                        <th class="px-6 py-4 text-left font-semibold text-slate-700">Email</th>
                                        <th class="px-6 py-4 text-left font-semibold text-slate-700">Nama Toko</th>
                                        <th class="px-6 py-4 text-left font-semibold text-slate-700">Telepon</th>
                                        <th class="px-6 py-4 text-left font-semibold text-slate-700">Alamat</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    <?php if (!empty($list_penjual)): ?>
                                        <?php foreach ($list_penjual as $i => $penjual): ?>
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-6 py-4"><?= $i + 1 ?></td>
                                                <td class="px-6 py-4 font-medium"><?= esc($penjual['nama']) ?></td>
                                                <td class="px-6 py-4 text-slate-600"><?= esc($penjual['email']) ?></td>
                                                <td class="px-6 py-4"><?= esc($penjual['nama_toko'] ?? '-') ?></td>
                                                <td class="px-6 py-4"><?= esc($penjual['no_telepon'] ?? '-') ?></td>
                                                <td class="px-6 py-4 text-slate-600"><?= esc($penjual['alamat'] ?? '-') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                                <i class="fas fa-store-slash text-4xl mb-3 text-slate-300"></i>
                                                <p>Belum ada penjual terdaftar</p>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<script>
    // Tab switching
    function switchTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.remove('active');
        });
        
        // Remove active from all buttons
        document.querySelectorAll('.tab-button').forEach(button => {
            button.classList.remove('active');
        });
        
        // Show selected tab
        document.getElementById('tab-' + tabName).classList.add('active');
        
        // Mark button as active
        event.target.classList.add('active');
    }

    // Charts
    const ctx1 = document.getElementById('chartPesanan');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'doughnut',
            data: {
                labels: ['Menunggu Pembayaran', 'Diproses', 'Siap Diambil', 'Selesai'],
                datasets: [{
                    data: [<?= $pesanan_pending ?>, <?= $pesanan_diproses ?>, <?= $pesanan_dikirim ?>, <?= $pesanan_selesai ?>],
                    backgroundColor: ['#eab308', '#3b82f6', '#a855f7', '#10b981']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' },
                    title: { display: true, text: 'Distribusi Status Pesanan' }
                }
            }
        });
    }

    const ctx2 = document.getElementById('chartKeuangan');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: ['Total Pendapatan', 'Lunas', 'Belum Lunas'],
                datasets: [{
                    label: 'Rupiah',
                    data: [<?= $total_pendapatan ?>, <?= $pendapatan_lunas ?>, <?= $pendapatan_belum_lunas ?>],
                    backgroundColor: ['#10b981', '#3b82f6', '#ef4444']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    title: { display: true, text: 'Grafik Keuangan' }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    const ctx3 = document.getElementById('chartPengguna');
    if (ctx3) {
        new Chart(ctx3, {
            type: 'pie',
            data: {
                labels: ['Pembeli', 'Penjual', 'Admin'],
                datasets: [{
                    data: [<?= $total_pembeli ?>, <?= $total_penjual ?>, <?= $total_admin ?>],
                    backgroundColor: ['#10b981', '#f97316', '#a855f7']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' },
                    title: { display: true, text: 'Distribusi Pengguna per Role' }
                }
            }
        });
    }
</script>

</body>
</html>

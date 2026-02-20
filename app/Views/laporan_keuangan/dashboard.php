<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Keuangan - Fleet Logistic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', system-ui, -apple-system, sans-serif; 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .stat-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }
    </style>
</head>
<body class="bg-gray-50">

<div class="flex min-h-screen">
    <?= view('_sidebar') ?>

    <div class="flex-1 flex flex-col lg:ml-64">
        
        <!-- Enhanced Header -->
        <header class="bg-white shadow-lg border-b border-gray-200 sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full">
                            <i class="fas fa-chart-line text-white text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold gradient-text">Dashboard Keuangan</h1>
                            <p class="text-gray-600">Analisis mendalam keuangan bisnis Anda</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-gray-500"><?= ucfirst($role) ?></span>
                        <div class="w-8 h-8 bg-gradient-to-r from-green-400 to-emerald-400 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white text-sm"></i>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-6 py-8 w-full space-y-8">
            
            <!-- Filter Section -->
            <div class="bg-white rounded-2xl shadow-xl p-6 card-hover">
                <div class="flex items-center gap-3 mb-6">
                    <i class="fas fa-filter text-green-500 text-lg"></i>
                    <h3 class="text-xl font-bold text-gray-900">Filter & Period</h3>
                </div>
                
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar-alt text-gray-400 mr-2"></i>Tanggal Mulai
                        </label>
                        <input type="date" name="start_date" value="<?= $start_date ?>" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar-check text-gray-400 mr-2"></i>Tanggal Akhir
                        </label>
                        <input type="date" name="end_date" value="<?= $end_date ?>" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-tasks text-gray-400 mr-2"></i>Status
                        </label>
                        <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                            <option value="">Semua Status</option>
                            <option value="pending" <?= $status == 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="diproses" <?= $status == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option value="selesai" <?= $status == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                    
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-3 rounded-xl hover:from-green-600 hover:to-emerald-700 transition-all duration-300 font-semibold flex items-center justify-center gap-2">
                            <i class="fas fa-search"></i>
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="stat-card rounded-2xl p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Pendapatan</p>
                            <p class="text-3xl font-bold text-green-600">
                                Rp <?= number_format($ringkasan['total_pendapatan'] ?? 0, 0, ',', '.') ?>
                            </p>
                            <?php if (isset($ringkasan['pertumbuhan_pendapatan'])): ?>
                            <div class="flex items-center mt-2">
                                <i class="fas fa-<?= $ringkasan['pertumbuhan_pendapatan'] >= 0 ? 'arrow-up text-green-500' : 'arrow-down text-red-500' ?> text-sm mr-1"></i>
                                <span class="text-sm text-<?= $ringkasan['pertumbuhan_pendapatan'] >= 0 ? 'green' : 'red' ?>-500">
                                    <?= abs($ringkasan['pertumbuhan_pendapatan']) ?>% vs periode sebelumnya
                                </span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-3 bg-green-100 rounded-full">
                            <i class="fas fa-money-bill-wave text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card rounded-2xl p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Transaksi</p>
                            <p class="text-3xl font-bold text-green-600"><?= $ringkasan['total_transaksi'] ?? 0 ?></p>
                            <?php if (isset($ringkasan['pertumbuhan_transaksi'])): ?>
                            <div class="flex items-center mt-2">
                                <i class="fas fa-<?= $ringkasan['pertumbuhan_transaksi'] >= 0 ? 'arrow-up text-green-500' : 'arrow-down text-red-500' ?> text-sm mr-1"></i>
                                <span class="text-sm text-<?= $ringkasan['pertumbuhan_transaksi'] >= 0 ? 'green' : 'red' ?>-500">
                                    <?= abs($ringkasan['pertumbuhan_transaksi']) ?>% vs periode sebelumnya
                                </span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-3 bg-green-100 rounded-full">
                            <i class="fas fa-shopping-cart text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card rounded-2xl p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Rata-rata Transaksi</p>
                            <p class="text-3xl font-bold text-purple-600">
                                Rp <?= number_format($ringkasan['rata_rata_transaksi'] ?? 0, 0, ',', '.') ?>
                            </p>
                            <p class="text-sm text-gray-500 mt-2">Per transaksi selesai</p>
                        </div>
                        <div class="p-3 bg-purple-100 rounded-full">
                            <i class="fas fa-calculator text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card rounded-2xl p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Proyeksi Bulan Depan</p>
                            <p class="text-3xl font-bold text-orange-600">
                                Rp <?= number_format($proyeksi['proyeksi_bulan_depan'] ?? 0, 0, ',', '.') ?>
                            </p>
                            <p class="text-sm text-gray-500 mt-2">Berdasarkan trend</p>
                        </div>
                        <div class="p-3 bg-orange-100 rounded-full">
                            <i class="fas fa-chart-trend-up text-orange-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Grafik Pendapatan Harian -->
                <div class="bg-white rounded-2xl shadow-xl p-6 card-hover">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900">Pendapatan Harian</h3>
                        <div class="flex items-center gap-2 text-sm text-gray-500">
                            <i class="fas fa-chart-area"></i>
                            <span>Trend Periode</span>
                        </div>
                    </div>
                    <div style="height: 200px;">
                        <canvas id="dailyChart" height="200"></canvas>
                    </div>
                </div>

                <!-- Status Transaksi -->
                <div class="bg-white rounded-2xl shadow-xl p-6 card-hover">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900">Status Transaksi</h3>
                        <div class="flex items-center gap-2 text-sm text-gray-500">
                            <i class="fas fa-chart-pie"></i>
                            <span>Distribusi</span>
                        </div>
                    </div>
                    <div style="height: 200px;">
                        <canvas id="statusChart" height="200"></canvas>
                    </div>
                </div>
            </div>

            <!-- Top Products -->
            <div class="bg-white rounded-2xl shadow-xl p-6 card-hover">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-900">Produk Terlaris</h3>
                    <a href="/laporan-keuangan/produk?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>" 
                       class="text-green-600 hover:text-green-800 font-medium flex items-center gap-2">
                        <span>Lihat Semua</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Produk</th>
                                <th class="text-right py-3 px-4 font-semibold text-gray-700">Terjual</th>
                                <th class="text-right py-3 px-4 font-semibold text-gray-700">Pendapatan</th>
                                <th class="text-right py-3 px-4 font-semibold text-gray-700">Orders</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($top_menu)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-8 text-gray-500">
                                        <i class="fas fa-inbox text-4xl mb-4"></i>
                                        <p>Belum ada data produk untuk periode ini</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($top_menu as $index => $menu): ?>
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                                <?php if (!empty($menu['foto']) && file_exists('uploads/menu/'.$menu['foto'])): ?>
                                                    <img src="/uploads/menu/<?= $menu['foto'] ?>" class="w-full h-full object-cover rounded-lg" alt="<?= $menu['nama_menu'] ?>">
                                                <?php else: ?>
                                                    <i class="fas fa-utensils text-gray-400"></i>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-900"><?= $menu['nama_menu'] ?></p>
                                                <p class="text-sm text-gray-500">Rp <?= number_format($menu['harga'], 0, ',', '.') ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-right py-4 px-4 font-semibold"><?= $menu['total_terjual'] ?></td>
                                    <td class="text-right py-4 px-4 font-semibold text-green-600">
                                        Rp <?= number_format($menu['total_pendapatan'], 0, ',', '.') ?>
                                    </td>
                                    <td class="text-right py-4 px-4"><?= $menu['jumlah_pesanan'] ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Customer Analysis -->
            <div class="bg-white rounded-2xl shadow-xl p-6 card-hover">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-900">Top Customers</h3>
                    <div class="flex items-center gap-2 text-sm text-gray-500">
                        <i class="fas fa-users"></i>
                        <span>Analisis Pelanggan</span>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Pelanggan</th>
                                <th class="text-right py-3 px-4 font-semibold text-gray-700">Orders</th>
                                <th class="text-right py-3 px-4 font-semibold text-gray-700">Total Belanja</th>
                                <th class="text-right py-3 px-4 font-semibold text-gray-700">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($analisis_pelanggan)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-8 text-gray-500">
                                        <i class="fas fa-user-slash text-4xl mb-4"></i>
                                        <p>Belum ada data pelanggan untuk periode ini</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($analisis_pelanggan as $pelanggan): ?>
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                    <td class="py-4 px-4">
                                        <div>
                                            <p class="font-semibold text-gray-900"><?= $pelanggan['nama'] ?></p>
                                            <p class="text-sm text-gray-500"><?= $pelanggan['email'] ?></p>
                                        </div>
                                    </td>
                                    <td class="text-right py-4 px-4 font-semibold"><?= $pelanggan['jumlah_pesanan'] ?></td>
                                    <td class="text-right py-4 px-4 font-semibold text-green-600">
                                        Rp <?= number_format($pelanggan['total_belanja'], 0, ',', '.') ?>
                                    </td>
                                    <td class="text-right py-4 px-4 text-gray-600">
                                        Rp <?= number_format($pelanggan['rata_rata_belanja'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="/laporan-keuangan/transaksi?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>" 
                   class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl p-6 card-hover group">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-xl font-bold mb-2">Detail Transaksi</h4>
                            <p class="text-blue-100">Lihat semua transaksi detail</p>
                        </div>
                        <i class="fas fa-list-alt text-3xl opacity-20 group-hover:opacity-30 transition-opacity"></i>
                    </div>
                </a>

                <a href="/laporan-keuangan/produk?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>" 
                   class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-2xl p-6 card-hover group">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-xl font-bold mb-2">Analisis Produk</h4>
                            <p class="text-green-100">Performa produk mendalam</p>
                        </div>
                        <i class="fas fa-chart-bar text-3xl opacity-20 group-hover:opacity-30 transition-opacity"></i>
                    </div>
                </a>

                <a href="/laporan-keuangan/export?type=ringkasan&start_date=<?= $start_date ?>&end_date=<?= $end_date ?>" 
                   class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-2xl p-6 card-hover group">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-xl font-bold mb-2">Export Data</h4>
                            <p class="text-purple-100">Download laporan Excel</p>
                        </div>
                        <i class="fas fa-download text-3xl opacity-20 group-hover:opacity-30 transition-opacity"></i>
                    </div>
                </a>
            </div>
            
        </main>
    </div>
</div>

<script>
// Daily Revenue Chart
const dailyCtx = document.getElementById('dailyChart').getContext('2d');
const dailyData = <?= json_encode($grafik_harian) ?>;

const labels = dailyData.map(item => {
    const date = new Date(item.tanggal);
    return date.toLocaleDateString('id-ID', { month: 'short', day: 'numeric' });
});

const revenues = dailyData.map(item => parseInt(item.pendapatan_harian));
const transactions = dailyData.map(item => parseInt(item.jumlah_transaksi));

new Chart(dailyCtx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Pendapatan',
            data: revenues,
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true
        }, {
            label: 'Jumlah Transaksi',
            data: transactions,
            borderColor: 'rgb(16, 185, 129)',
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
            tension: 0.4,
            yAxisID: 'y1'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        aspectRatio: 2.5,
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                grid: {
                    drawOnChartArea: false,
                }
            }
        }
    }
});

// Status Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
const ringkasan = <?= json_encode($ringkasan) ?>;

new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Selesai', 'Pending'],
        datasets: [{
            data: [
                ringkasan.transaksi_selesai || 0,
                ringkasan.transaksi_pending || 0
            ],
            backgroundColor: [
                '#10B981',
                '#F59E0B'
            ],
            hoverOffset: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        aspectRatio: 1.8,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>

</body>
</html>
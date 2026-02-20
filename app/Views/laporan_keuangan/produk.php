<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisis Produk - Fleet Logistic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', system-ui, -apple-system, sans-serif; 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }
    </style>
</head>
<body class="bg-gray-50">

<div class="flex min-h-screen">
    <?= view('_sidebar') ?>

    <div class="flex-1 flex flex-col lg:ml-64">
        
        <!-- Header -->
        <header class="bg-white shadow-lg border-b border-gray-200 sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <a href="/laporan-keuangan" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fas fa-arrow-left text-gray-600"></i>
                        </a>
                        <div class="flex items-center gap-3">
                            <div class="p-3 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full">
                                <i class="fas fa-chart-bar text-white text-xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold text-gray-900">Analisis Produk</h1>
                                <p class="text-gray-600">Performa dan analisis mendalam produk</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="/laporan-keuangan/export?type=produk&start_date=<?= $start_date ?>&end_date=<?= $end_date ?>" 
                           class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center gap-2">
                            <i class="fas fa-download"></i>
                            Export Excel
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-6 py-8 w-full space-y-8">
            
            <!-- Filter Section -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar-alt text-gray-400 mr-2"></i>Tanggal Mulai
                        </label>
                        <input type="date" name="start_date" value="<?= $start_date ?>" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar-check text-gray-400 mr-2"></i>Tanggal Akhir
                        </label>
                        <input type="date" name="end_date" value="<?= $end_date ?>" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-3 rounded-xl hover:from-green-600 hover:to-emerald-700 transition-all font-semibold flex items-center justify-center gap-2">
                            <i class="fas fa-search"></i>
                            Analisis
                        </button>
                    </div>
                </form>
            </div>

            <!-- Category Analysis Charts -->
            <?php if (!empty($analisis_kategori)): ?>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white rounded-2xl shadow-xl p-6 card-hover">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Pendapatan per Kategori</h3>
                    <div style="height: 200px;">
                        <canvas id="categoryRevenueChart" height="200"></canvas>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-xl p-6 card-hover">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Volume Penjualan per Kategori</h3>
                    <div style="height: 200px;">
                        <canvas id="categorySalesChart" height="200"></canvas>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Top Products -->
            <div class="bg-white rounded-2xl shadow-xl p-6 card-hover">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">Produk Terlaris</h3>
                        <p class="text-gray-600">Performa produk berdasarkan pendapatan dan volume</p>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-500">
                        <i class="fas fa-trophy"></i>
                        <span>Top Performers</span>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 rounded-lg">
                            <tr>
                                <th class="text-left py-4 px-6 font-semibold text-gray-700 rounded-l-lg">Ranking</th>
                                <th class="text-left py-4 px-6 font-semibold text-gray-700">Produk</th>
                                <th class="text-right py-4 px-6 font-semibold text-gray-700">Terjual</th>
                                <th class="text-right py-4 px-6 font-semibold text-gray-700">Pendapatan</th>
                                <th class="text-right py-4 px-6 font-semibold text-gray-700">Orders</th>
                                <th class="text-center py-4 px-6 font-semibold text-gray-700 rounded-r-lg">Performa</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php if (empty($produk_terlaris)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-12">
                                        <div class="flex flex-col items-center">
                                            <i class="fas fa-chart-bar text-4xl text-gray-300 mb-4"></i>
                                            <p class="text-gray-500">Belum ada data produk untuk periode ini</p>
                                            <p class="text-sm text-gray-400 mt-2">Silakan pilih periode yang berbeda</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($produk_terlaris as $index => $produk): ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="py-6 px-6">
                                        <div class="flex items-center">
                                            <?php if ($index < 3): ?>
                                                <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-white <?= $index == 0 ? 'bg-yellow-500' : ($index == 1 ? 'bg-gray-400' : 'bg-orange-500') ?>">
                                                    <?= $index + 1 ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-gray-600 bg-gray-200">
                                                    <?= $index + 1 ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    
                                    <td class="py-6 px-6">
                                        <div class="flex items-center gap-4">
                                            <div class="w-16 h-16 bg-gray-200 rounded-xl flex items-center justify-center">
                                                <?php if (!empty($produk['foto']) && file_exists('uploads/menu/'.$produk['foto'])): ?>
                                                    <img src="/uploads/menu/<?= $produk['foto'] ?>" class="w-full h-full object-cover rounded-xl" alt="<?= $produk['nama_menu'] ?>">
                                                <?php else: ?>
                                                    <i class="fas fa-utensils text-gray-400 text-xl"></i>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-900 text-lg"><?= $produk['nama_menu'] ?></h4>
                                                <p class="text-gray-600">Rp <?= number_format($produk['harga'], 0, ',', '.') ?> per porsi</p>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="py-6 px-6 text-right">
                                        <div class="font-bold text-xl text-green-600"><?= $produk['total_terjual'] ?></div>
                                        <div class="text-sm text-gray-500">unit</div>
                                    </td>
                                    
                                    <td class="py-6 px-6 text-right">
                                        <div class="font-bold text-xl text-green-600">
                                            Rp <?= number_format($produk['total_pendapatan'], 0, ',', '.') ?>
                                        </div>
                                        <div class="text-sm text-gray-500">total</div>
                                    </td>
                                    
                                    <td class="py-6 px-6 text-right">
                                        <div class="font-semibold text-lg text-green-600"><?= $produk['jumlah_pesanan'] ?></div>
                                        <div class="text-sm text-gray-500">orders</div>
                                    </td>
                                    
                                    <td class="py-6 px-6 text-center">
                                        <?php 
                                        $maxRevenue = !empty($produk_terlaris) ? max(array_column($produk_terlaris, 'total_pendapatan')) : 1;
                                        $performance = ($produk['total_pendapatan'] / $maxRevenue) * 100;
                                        ?>
                                        <div class="flex items-center justify-center">
                                            <div class="w-16 h-16 relative">
                                                <svg class="w-16 h-16 transform -rotate-90" viewBox="0 0 36 36">
                                                    <path
                                                        class="text-gray-200"
                                                        stroke="currentColor"
                                                        stroke-width="3"
                                                        fill="transparent"
                                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                                    />
                                                    <path
                                                        class="text-green-500"
                                                        stroke="currentColor"
                                                        stroke-width="3"
                                                        stroke-dasharray="<?= $performance ?>, 100"
                                                        stroke-linecap="round"
                                                        fill="transparent"
                                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                                    />
                                                </svg>
                                                <div class="absolute inset-0 flex items-center justify-center">
                                                    <span class="text-xs font-semibold text-gray-700"><?= round($performance) ?>%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Category Analysis Table -->
            <?php if (!empty($analisis_kategori)): ?>
            <div class="bg-white rounded-2xl shadow-xl p-6 card-hover">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">Analisis per Kategori</h3>
                        <p class="text-gray-600">Performa kategori produk secara detail</p>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left py-4 px-6 font-semibold text-gray-700">Kategori</th>
                                <th class="text-center py-4 px-6 font-semibold text-gray-700">Jumlah Menu</th>
                                <th class="text-right py-4 px-6 font-semibold text-gray-700">Total Terjual</th>
                                <th class="text-right py-4 px-6 font-semibold text-gray-700">Pendapatan</th>
                                <th class="text-right py-4 px-6 font-semibold text-gray-700">Rata-rata Harga</th>
                                <th class="text-center py-4 px-6 font-semibold text-gray-700">Market Share</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php 
                            $totalPendapatan = array_sum(array_column($analisis_kategori, 'total_pendapatan'));
                            foreach ($analisis_kategori as $kategori): 
                                $marketShare = $totalPendapatan > 0 ? ($kategori['total_pendapatan'] / $totalPendapatan) * 100 : 0;
                            ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-emerald-500 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-tag text-white"></i>
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-900"><?= $kategori['nama_kategori'] ?></div>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="py-4 px-6 text-center">
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full font-semibold">
                                        <?= $kategori['jumlah_menu'] ?> menu
                                    </span>
                                </td>
                                
                                <td class="py-4 px-6 text-right font-semibold">
                                    <?= number_format($kategori['total_terjual'], 0, ',', '.') ?>
                                </td>
                                
                                <td class="py-4 px-6 text-right font-bold text-green-600">
                                    Rp <?= number_format($kategori['total_pendapatan'], 0, ',', '.') ?>
                                </td>
                                
                                <td class="py-4 px-6 text-right">
                                    Rp <?= number_format($kategori['rata_rata_harga'], 0, ',', '.') ?>
                                </td>
                                
                                <td class="py-4 px-6 text-center">
                                    <div class="flex items-center justify-center">
                                        <div class="w-full max-w-24">
                                            <div class="bg-gray-200 rounded-full h-2">
                                                <div class="bg-gradient-to-r from-green-400 to-emerald-500 h-2 rounded-full" 
                                                     style="width: <?= min($marketShare, 100) ?>%"></div>
                                            </div>
                                            <div class="text-xs text-gray-600 mt-1 font-semibold">
                                                <?= number_format($marketShare, 1) ?>%
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <!-- Margin Analysis Info -->
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl p-6 border border-green-100">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-green-100 rounded-full">
                        <i class="fas fa-info-circle text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-green-900">Analisis Margin Profit</h4>
                        <p class="text-green-700">
                            <?= $margin_profit['note'] ?? 'Fitur analisis margin profit akan segera tersedia.' ?>
                        </p>
                    </div>
                </div>
            </div>
            
        </main>
    </div>
</div>

<?php if (!empty($analisis_kategori)): ?>
<script>
// Category Revenue Chart
const categoryRevenueCtx = document.getElementById('categoryRevenueChart').getContext('2d');
const categoryData = <?= json_encode($analisis_kategori) ?>;

const categoryLabels = categoryData.map(item => item.nama_kategori);
const categoryRevenues = categoryData.map(item => parseInt(item.total_pendapatan));

new Chart(categoryRevenueCtx, {
    type: 'doughnut',
    data: {
        labels: categoryLabels,
        datasets: [{
            data: categoryRevenues,
            backgroundColor: [
                '#10B981', '#3B82F6', '#8B5CF6', '#F59E0B', '#EF4444', '#06B6D4'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        aspectRatio: 1.5,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    usePointStyle: true
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const label = context.label || '';
                        const value = 'Rp ' + parseInt(context.raw).toLocaleString('id-ID');
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((context.raw / total) * 100).toFixed(1);
                        return `${label}: ${value} (${percentage}%)`;
                    }
                }
            }
        }
    }
});

// Category Sales Volume Chart
const categorySalesCtx = document.getElementById('categorySalesChart').getContext('2d');
const categorySales = categoryData.map(item => parseInt(item.total_terjual));

new Chart(categorySalesCtx, {
    type: 'bar',
    data: {
        labels: categoryLabels,
        datasets: [{
            label: 'Unit Terjual',
            data: categorySales,
            backgroundColor: 'rgba(59, 130, 246, 0.8)',
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 1,
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        aspectRatio: 2,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value + ' unit';
                    }
                }
            },
            x: {
                ticks: {
                    maxRotation: 45
                }
            }
        }
    }
});
</script>
<?php endif; ?>

</body>
</html>
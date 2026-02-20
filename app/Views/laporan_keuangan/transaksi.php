<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi - Fleet Logistic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', system-ui, -apple-system, sans-serif; 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Food Icons Background */
        .food-icon-bg {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border: 2px solid #fcd34d;
        }

        .order-icon-bg {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            border: 2px solid #34d399;
        }

        .payment-icon-bg {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            border: 2px solid #60a5fa;
        }

        .review-icon-bg {
            background: linear-gradient(135deg, #f3e8ff, #e9d5ff);
            border: 2px solid #a855f7;
        }

        .stock-icon-bg {
            background: linear-gradient(135deg, #ffe4e6, #fecdd3);
            border: 2px solid #fb7185;
        }

        /* Animations */
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.7;
                transform: scale(1.05);
            }
        }

        .animate-slideInRight {
            animation: slideInRight 0.5s ease;
        }

        .animate-pulse-food {
            animation: pulse 1.5s ease-in-out infinite;
        }

        .animate-bounce-gentle {
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-5px);
            }
        }

        /* Custom Scrollbar */
        .scrollbar-custom::-webkit-scrollbar {
            width: 6px;
        }

        .scrollbar-custom::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .scrollbar-custom::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            border-radius: 10px;
        }

        .scrollbar-custom::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #d97706, #f59e0b);
        }

        /* Badge Styles */
        .badge-primary {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            color: white;
            font-weight: 600;
        }

        .badge-success {
            background: linear-gradient(135deg, #10b981, #34d399);
            color: white;
            font-weight: 600;
        }

        .badge-danger {
            background: linear-gradient(135deg, #ef4444, #f87171);
            color: white;
            font-weight: 600;
        }

        .badge-info {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            color: white;
            font-weight: 600;
        }

        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            color: white;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #d97706, #f59e0b);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(245, 158, 11, 0.3);
        }

        .btn-secondary {
            background: white;
            border: 2px solid #e5e7eb;
            color: #374151;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            border-color: #f59e0b;
            color: #f59e0b;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            border: 2px solid #fca5a5;
            color: #dc2626;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #fecaca, #fca5a5);
            color: white;
            transform: translateY(-2px);
        }

        /* Status Indicators */
        .status-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 8px;
        }

        .status-active {
            background: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
        }

        .status-pending {
            background: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
        }

        .status-processing {
            background: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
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
                            <div class="p-3 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full">
                                <i class="fas fa-receipt text-white text-xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold text-gray-900">Detail Transaksi</h1>
                                <p class="text-gray-600">Riwayat transaksi lengkap dengan detail</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="/laporan-keuangan/export?type=transaksi&start_date=<?= $start_date ?>&end_date=<?= $end_date ?>" 
                           class="btn-primary px-6 py-3 flex items-center gap-2 shadow-lg hover:scale-105 transition-all">
                            <i class="fas fa-download"></i>
                            <span class="font-semibold">Export Excel</span>
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-6 py-8 w-full space-y-6">
            
            <!-- Filter Section -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="<?= $start_date ?>" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                        <input type="date" name="end_date" value="<?= $end_date ?>" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500">
                            <option value="">Semua Status</option>
                            <option value="pending" <?= $status == 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="diproses" <?= $status == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option value="selesai" <?= $status == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                    
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white px-6 py-3 rounded-xl hover:from-blue-600 hover:to-purple-700 transition-all font-semibold">
                            <i class="fas fa-search mr-2"></i>Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Stats Summary -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl p-6 shadow-xl card-hover animate-slideInRight">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Total Transaksi</p>
                            <p class="text-2xl font-bold text-blue-600 animate-pulse-food"><?= $pagination['total_records'] ?></p>
                        </div>
                        <div class="p-3 order-icon-bg rounded-full animate-bounce-gentle">
                            <i class="fas fa-list text-blue-600"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl p-6 shadow-xl card-hover animate-slideInRight" style="animation-delay: 0.2s;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Halaman</p>
                            <p class="text-2xl font-bold text-gray-900"><?= $pagination['current_page'] ?> dari <?= $pagination['total_pages'] ?></p>
                        </div>
                        <div class="p-3 review-icon-bg rounded-full">
                            <i class="fas fa-file-alt text-purple-600"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl p-6 shadow-xl card-hover animate-slideInRight" style="animation-delay: 0.4s;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Total Nilai</p>
                            <p class="text-2xl font-bold text-green-600 animate-pulse-food">
                                Rp <?= number_format(array_sum(array_column($transaksi, 'total_harga')), 0, ',', '.') ?>
                            </p>
                        </div>
                        <div class="p-3 payment-icon-bg rounded-full animate-bounce-gentle">
                            <i class="fas fa-money-bill-wave text-green-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transactions Table -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden card-hover animate-slideInRight" style="animation-delay: 0.6s;">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-xl font-bold text-gray-900">Daftar Transaksi</h3>
                    <p class="text-sm text-gray-600">Periode: <?= date('d M Y', strtotime($start_date)) ?> - <?= date('d M Y', strtotime($end_date)) ?></p>
                </div>
                
                <div class="overflow-x-auto scrollbar-custom">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left py-4 px-6 font-semibold text-gray-700">ID Pesanan</th>
                                <th class="text-left py-4 px-6 font-semibold text-gray-700">Tanggal</th>
                                <th class="text-left py-4 px-6 font-semibold text-gray-700">Pembeli</th>
                                <?php if ($role === 'admin'): ?>
                                <th class="text-left py-4 px-6 font-semibold text-gray-700">Penjual</th>
                                <?php endif; ?>
                                <th class="text-center py-4 px-6 font-semibold text-gray-700">Items</th>
                                <th class="text-right py-4 px-6 font-semibold text-gray-700">Total</th>
                                <th class="text-center py-4 px-6 font-semibold text-gray-700">Status</th>
                                <th class="text-center py-4 px-6 font-semibold text-gray-700">Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if (empty($transaksi)): ?>
                                <tr>
                                    <td colspan="<?= $role === 'admin' ? '8' : '7' ?>" class="text-center py-12">
                                        <div class="flex flex-col items-center">
                                            <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                                            <p class="text-gray-500">Tidak ada transaksi untuk periode ini</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($transaksi as $t): ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="py-4 px-6">
                                        <div class="font-mono text-sm font-semibold text-blue-600">
                                            #<?= str_pad($t['id_pesanan'], 6, '0', STR_PAD_LEFT) ?>
                                        </div>
                                    </td>
                                    
                                    <td class="py-4 px-6">
                                        <div class="text-sm">
                                            <div class="font-semibold"><?= date('d M Y', strtotime($t['tanggal_pesan'])) ?></div>
                                            <div class="text-gray-500"><?= date('H:i', strtotime($t['tanggal_pesan'])) ?></div>
                                        </div>
                                    </td>
                                    
                                    <td class="py-4 px-6">
                                        <div>
                                            <div class="font-semibold text-gray-900"><?= $t['nama_pembeli'] ?></div>
                                            <div class="text-sm text-gray-500"><?= $t['email_pembeli'] ?></div>
                                        </div>
                                    </td>
                                    
                                    <?php if ($role === 'admin'): ?>
                                    <td class="py-4 px-6">
                                        <div class="font-semibold text-gray-900"><?= $t['nama_penjual'] ?></div>
                                    </td>
                                    <?php endif; ?>
                                    
                                    <td class="py-4 px-6 text-center">
                                        <span class="badge-info px-3 py-2 rounded-full text-sm inline-flex items-center gap-1">
                                            <span class="status-indicator status-processing"></span>
                                            <?= $t['jumlah_item'] ?> item
                                        </span>
                                    </td>
                                    
                                    <td class="py-4 px-6 text-right font-bold text-gray-900">
                                        Rp <?= number_format($t['total_harga'], 0, ',', '.') ?>
                                    </td>
                                    
                                    <td class="py-4 px-6 text-center">
                                        <?php
                                        $statusClass = '';
                                        $statusIndicator = '';
                                        switch($t['status_pesanan']) {
                                            case 'pending':
                                                $statusClass = 'badge-primary';
                                                $statusIndicator = 'status-pending';
                                                break;
                                            case 'diproses':
                                                $statusClass = 'badge-info';
                                                $statusIndicator = 'status-processing';
                                                break;
                                            case 'selesai':
                                                $statusClass = 'badge-success';
                                                $statusIndicator = 'status-active';
                                                break;
                                            default:
                                                $statusClass = 'bg-gray-100 text-gray-800';
                                                $statusIndicator = '';
                                        }
                                        ?>
                                        <span class="<?= $statusClass ?> px-3 py-2 rounded-full text-sm inline-flex items-center gap-1 font-semibold">
                                            <?php if($statusIndicator): ?>
                                                <span class="status-indicator <?= $statusIndicator ?>"></span>
                                            <?php endif; ?>
                                            <?= ucfirst($t['status_pesanan']) ?>
                                        </span>
                                    </td>
                                    
                                    <td class="py-4 px-6 text-center">
                                        <?php
                                        $paymentClass = '';
                                        $paymentIndicator = '';
                                        switch($t['status_pembayaran']) {
                                            case 'pending':
                                                $paymentClass = 'badge-primary';
                                                $paymentIndicator = 'status-pending';
                                                break;
                                            case 'lunas':
                                                $paymentClass = 'badge-success';
                                                $paymentIndicator = 'status-active';
                                                break;
                                            default:
                                                $paymentClass = 'bg-gray-100 text-gray-800';
                                                $paymentIndicator = '';
                                        }
                                        ?>
                                        <span class="<?= $paymentClass ?> px-3 py-2 rounded-full text-sm inline-flex items-center gap-1 font-semibold">
                                            <?php if($paymentIndicator): ?>
                                                <span class="status-indicator <?= $paymentIndicator ?>"></span>
                                            <?php endif; ?>
                                            <?= ucfirst($t['status_pembayaran']) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($pagination['total_pages'] > 1): ?>
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-700">
                                Menampilkan halaman <?= $pagination['current_page'] ?> dari <?= $pagination['total_pages'] ?>
                            </span>
                        </div>
                        
                        <div class="flex items-center gap-2">
                            <?php if ($pagination['current_page'] > 1): ?>
                                <a href="?page=<?= $pagination['current_page'] - 1 ?>&start_date=<?= $start_date ?>&end_date=<?= $end_date ?>&status=<?= $status ?>" 
                                   class="btn-secondary px-4 py-2 flex items-center gap-2 hover:scale-105 transition-all">
                                    <i class="fas fa-chevron-left"></i>
                                    <span class="hidden sm:inline">Previous</span>
                                </a>
                            <?php endif; ?>
                            
                            <?php for ($i = max(1, $pagination['current_page'] - 2); $i <= min($pagination['total_pages'], $pagination['current_page'] + 2); $i++): ?>
                                <a href="?page=<?= $i ?>&start_date=<?= $start_date ?>&end_date=<?= $end_date ?>&status=<?= $status ?>" 
                                   class="px-4 py-2 <?= $i == $pagination['current_page'] ? 'btn-primary shadow-lg' : 'btn-secondary hover:scale-105' ?> transition-all font-semibold">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>
                            
                            <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                                <a href="?page=<?= $pagination['current_page'] + 1 ?>&start_date=<?= $start_date ?>&end_date=<?= $end_date ?>&status=<?= $status ?>" 
                                   class="btn-secondary px-4 py-2 flex items-center gap-2 hover:scale-105 transition-all">
                                    <span class="hidden sm:inline">Next</span>
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
        </main>
    </div>
</div>

</body>
</html>
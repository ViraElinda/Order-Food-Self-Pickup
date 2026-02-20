<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aktivitas Pesanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .order-card {
            transition: all 0.3s ease;
        }
        .order-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.1);
        }
        .status-badge {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        .tab-link {
            position: relative;
            padding-bottom: 12px;
            color: #9CA3AF;
            font-weight: 500;
            transition: color 0.3s;
        }
        .tab-link:hover {
            color: #374151;
        }
        .tab-link.active {
            color: #1F2937;
            border-bottom: 3px solid #10B981;
        }
    </style>
</head>
<body class="bg-gray-50">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <?= view('_sidebar') ?>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col lg:ml-64">

        <!-- HEADER -->
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="bg-emerald-100 p-2 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Aktivitas</h2>
                            <p class="text-sm text-gray-500 mt-0.5">Kelola semua pesanan Anda di satu tempat</p>
                        </div>
                    </div>
                </div>
                <div class="text-sm text-gray-600">
                    <span class="font-medium text-gray-800"><?= session('nama') ?></span>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-6 py-8 w-full">

            <!-- ALERTS -->
            <?php if(session()->getFlashdata('success')): ?>
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-lg flex items-start gap-3">
                <svg class="h-5 w-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <p class="text-sm text-emerald-800 font-medium"><?= session()->getFlashdata('success') ?></p>
            </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('error')): ?>
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg flex items-start gap-3">
                <svg class="h-5 w-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <p class="text-sm text-red-800 font-medium"><?= session()->getFlashdata('error') ?></p>
            </div>
            <?php endif; ?>

            <!-- TAB NAVIGATION -->
            <div class="mb-8 border-b border-gray-200 bg-white rounded-t-lg px-6">
                <div class="flex gap-8 overflow-x-auto no-scrollbar">
                    <a href="/pembeli/aktivitas?tab=riwayat" class="tab-link <?= ($tab === 'riwayat') ? 'active' : '' ?>">
                        Riwayat
                    </a>
                    <a href="/pembeli/aktivitas?tab=dalam_proses" class="tab-link <?= ($tab === 'dalam_proses') ? 'active' : '' ?>">
                        Dalam proses
                    </a>
                    <a href="/pembeli/aktivitas?tab=terjadwal" class="tab-link <?= ($tab === 'terjadwal') ? 'active' : '' ?>">
                        Terjadwal
                    </a>
                    <a href="/pembeli/aktivitas?tab=draft" class="tab-link <?= ($tab === 'draft') ? 'active' : '' ?>">
                        Draft
                    </a>
                </div>
            </div>

            <?php if (empty($pesanan)): ?>
                <!-- EMPTY STATE -->
                <div class="bg-white rounded-2xl shadow-sm p-12 text-center">
                    <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">
                        <?php
                            echo match($tab) {
                                'dalam_proses' => 'Belum Ada Pesanan Diproses',
                                'terjadwal' => 'Belum Ada Pesanan Terjadwal',
                                'draft' => 'Belum Ada Pesanan Draft',
                                default => 'Belum Ada Pesanan'
                            };
                        ?>
                    </h3>
                    <p class="text-gray-500 mb-6">
                        <?php
                            echo match($tab) {
                                'dalam_proses' => 'Pesanan Anda sedang diproses akan muncul di sini',
                                'terjadwal' => 'Pesanan yang dijadwalkan akan muncul di sini',
                                'draft' => 'Pesanan draft mencakup yang masih menunggu pembayaran',
                                default => 'Yuk, mulai pesan menu favorit Anda sekarang!'
                            };
                        ?>
                    </p>
                    <a href="/pembeli/menu" class="inline-flex items-center px-6 py-3 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 transition shadow-lg hover:shadow-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Mulai Pesan
                    </a>
                </div>
            <?php else: ?>

            <!-- ORDERS GRID -->
            <div class="grid gap-6">
                <?php foreach ($pesanan as $p): ?>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden order-card">
                    <!-- HEADER -->
                    <div class="bg-gradient-to-r from-gray-50 to-white px-6 py-4 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="bg-emerald-100 p-2 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Order ID</p>
                                    <p class="font-bold text-gray-800">#<?= str_pad($p['id_pesanan'], 6, '0', STR_PAD_LEFT) ?></p>
                                </div>
                            </div>
                            
                            <?php
                                $statusConfig = match($p['status_pesanan']) {
                                    'menunggu_pembayaran' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'border' => 'border-yellow-300', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                                    'diproses' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'border' => 'border-blue-300', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                                    'siap_diambil' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'border' => 'border-purple-300', 'icon' => 'M5 13l4 4L19 7'],
                                    'selesai'  => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'border' => 'border-green-300', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                                    'dibatalkan' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'border' => 'border-red-300', 'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
                                    default    => ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'border' => 'border-gray-300', 'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z']
                                };
                                
                                // Payment status config
                                $paymentStatusConfig = null;
                                if (isset($p['status_pembayaran'])) {
                                    $paymentStatusConfig = match($p['status_pembayaran']) {
                                        'menunggu' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'border' => 'border-amber-300', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Menunggu Konfirmasi'],
                                        'lunas' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'border' => 'border-emerald-300', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Pembayaran Lunas'],
                                        'ditolak' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'border' => 'border-red-300', 'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Pembayaran Ditolak'],
                                        default => null
                                    };
                                }
                            ?>
                            <div class="flex flex-col items-end gap-2 status-badge">
                                <span class="px-4 py-2 text-sm font-semibold rounded-full <?= $statusConfig['bg'] ?> <?= $statusConfig['text'] ?> border <?= $statusConfig['border'] ?> flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $statusConfig['icon'] ?>" />
                                    </svg>
                                    <?= ucfirst(str_replace('_', ' ', $p['status_pesanan'])) ?>
                                </span>
                                <?php if ($paymentStatusConfig): ?>
                                <span class="px-3 py-1.5 text-xs font-semibold rounded-full <?= $paymentStatusConfig['bg'] ?> <?= $paymentStatusConfig['text'] ?> border <?= $paymentStatusConfig['border'] ?> flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $paymentStatusConfig['icon'] ?>" />
                                    </svg>
                                    <?= $paymentStatusConfig['label'] ?>
                                </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- CONTENT -->
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex-1">
                                <p class="text-xs text-gray-500 mb-1">Tanggal Pesanan</p>
                                <p class="text-sm font-semibold text-gray-700"><?= date('d M Y, H:i', strtotime($p['tanggal_pesan'])) ?></p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500 mb-1">Total Pesanan</p>
                                <p class="text-lg font-bold text-emerald-600">Rp <?= number_format($p['total_harga']) ?></p>
                            </div>
                        </div>

                        <?php if (!empty($p['metode_pembayaran'])): ?>
                        <p class="text-xs text-gray-500">Metode: <?= ucfirst($p['metode_pembayaran']) ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- ACTIONS -->
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex gap-3 justify-end">
                        <a href="/pembeli/pesanan/detail/<?= $p['id_pesanan'] ?>" class="px-4 py-2 text-sm font-semibold text-emerald-600 hover:bg-emerald-50 rounded-lg transition">
                            Lihat Detail
                        </a>
                        <?php if ($p['status_pesanan'] === 'selesai' && !$p['sudah_review']): ?>
                        <a href="/pembeli/pesanan/review/<?= $p['id_pesanan'] ?>" class="px-4 py-2 text-sm font-semibold bg-emerald-600 text-white hover:bg-emerald-700 rounded-lg transition">
                            Berikan Review
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

        </main>

    </div>

</div>

<style>
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

</body>
</html>

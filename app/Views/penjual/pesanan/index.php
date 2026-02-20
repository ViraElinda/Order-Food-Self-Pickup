<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Masuk</title>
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
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body class="bg-gray-50">

<div class="flex min-h-screen">

    <?= view('_sidebar') ?>

    <div class="flex-1 flex flex-col lg:ml-64">

        <!-- HEADER -->
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="bg-blue-100 p-2 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">Pesanan Masuk</h2>
                                <p class="text-sm text-gray-500 mt-0.5">Kelola dan proses pesanan pelanggan</p>
                            </div>
                        </div>
                    </div>
                    <div class="text-sm text-gray-600">
                        <span class="font-medium text-gray-800"><?= session('nama') ?></span>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

            <?php if (empty($pesanan)): ?>
                <!-- EMPTY STATE -->
                <div class="bg-white rounded-2xl shadow-sm p-12 text-center">
                    <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Pesanan Masuk</h3>
                    <p class="text-gray-500">Pesanan dari pembeli akan muncul di sini</p>
                </div>
            <?php else: ?>

            <!-- FILTER STATUS -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                    <label class="text-sm font-semibold text-gray-700">Filter Status:</label>
                    <div class="flex flex-wrap gap-2">
                        <?php
                            $totalPesanan = count($pesanan);
                            $menunggu = count(array_filter($pesanan, fn($p) => $p['status_pesanan'] === 'menunggu_pembayaran'));
                            $diproses = count(array_filter($pesanan, fn($p) => $p['status_pesanan'] === 'diproses'));
                            $siapDiambil = count(array_filter($pesanan, fn($p) => $p['status_pesanan'] === 'siap_diambil'));
                            $selesai = count(array_filter($pesanan, fn($p) => $p['status_pesanan'] === 'selesai'));
                        ?>
                        <button onclick="filterOrders('all')" class="filter-btn active px-4 py-2 text-sm font-medium rounded-lg border-2 transition" data-status="all">
                            Semua (<?= $totalPesanan ?>)
                        </button>
                        <button onclick="filterOrders('menunggu_pembayaran')" class="filter-btn px-4 py-2 text-sm font-medium rounded-lg border-2 transition" data-status="menunggu_pembayaran">
                            Belum Bayar (<?= $menunggu ?>)
                        </button>
                        <button onclick="filterOrders('diproses')" class="filter-btn px-4 py-2 text-sm font-medium rounded-lg border-2 transition" data-status="diproses">
                            Diproses (<?= $diproses ?>)
                        </button>
                        <button onclick="filterOrders('siap_diambil')" class="filter-btn px-4 py-2 text-sm font-medium rounded-lg border-2 transition" data-status="siap_diambil">
                            Siap Diambil (<?= $siapDiambil ?>)
                        </button>
                        <button onclick="filterOrders('selesai')" class="filter-btn px-4 py-2 text-sm font-medium rounded-lg border-2 transition" data-status="selesai">
                            Selesai (<?= $selesai ?>)
                        </button>
                    </div>
                </div>
            </div>

            <!-- STATISTICS -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Total Pesanan</p>
                            <p class="text-2xl font-bold text-gray-800"><?= $totalPesanan ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-yellow-100 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Menunggu</p>
                            <p class="text-2xl font-bold text-yellow-600"><?= $menunggu ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-purple-100 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Siap Diambil</p>
                            <p class="text-2xl font-bold text-purple-600"><?= $siapDiambil ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Diproses</p>
                            <p class="text-2xl font-bold text-blue-600"><?= $diproses ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-green-100 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Selesai</p>
                            <p class="text-2xl font-bold text-green-600"><?= $selesai ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ORDERS GRID -->
            <div class="grid gap-6">
                <?php foreach ($pesanan as $p): ?>
                <?php 
                    $isBeingProcessed = ($p['status_pesanan'] === 'diproses');
                    $cardClass = $isBeingProcessed 
                        ? 'bg-blue-50 rounded-xl shadow-sm border-2 border-blue-400 overflow-hidden order-card order-being-processed' 
                        : 'bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden order-card';
                ?>
                <div class="<?= $cardClass ?>" data-order-id="<?= $p['id_pesanan'] ?>" data-status="<?= $p['status_pesanan'] ?>">
                    <!-- HEADER -->
                    <div class="<?= $isBeingProcessed ? 'bg-blue-50' : 'bg-gray-50' ?> px-6 py-4 border-b <?= $isBeingProcessed ? 'border-blue-200' : 'border-gray-100' ?>">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="text-xs text-gray-500">Order ID</p>
                                        <?php if ($isBeingProcessed): ?>
                                        <span class="px-2 py-1 text-xs font-semibold bg-blue-600 text-white rounded flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Sedang Dikerjakan
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="font-bold <?= $isBeingProcessed ? 'text-blue-900' : 'text-gray-800' ?>">#<?= str_pad($p['id_pesanan'], 6, '0', STR_PAD_LEFT) ?></p>
                                </div>
                            </div>
                            
                            <?php
                                $statusConfig = match($p['status_pesanan']) {
                                    'menunggu_pembayaran' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'border' => 'border-yellow-300', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                                    'diproses' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'border' => 'border-blue-300', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                                    'siap_diambil' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'border' => 'border-purple-300', 'icon' => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4'],
                                    'selesai' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'border' => 'border-green-300', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                                    default => ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'border' => 'border-gray-300', 'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z']
                                };
                            ?>
                            <div class="flex items-center gap-2 status-badge">
                                <span class="px-4 py-2 text-sm font-semibold rounded-full <?= $statusConfig['bg'] ?> <?= $statusConfig['text'] ?> border <?= $statusConfig['border'] ?> flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $statusConfig['icon'] ?>" />
                                    </svg>
                                    <?= str_replace('_', ' ', ucwords($p['status_pesanan'])) ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- BODY -->
                    <div class="px-6 py-5">
                        <div class="grid md:grid-cols-3 gap-6">
                            <!-- CUSTOMER INFO -->
                            <div class="flex items-start gap-3">
                                <div class="bg-gray-100 p-2 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">Pembeli</p>
                                    <p class="font-semibold text-gray-800"><?= $p['nama_pembeli'] ?></p>
                                    <?php if(!empty($p['tanggal_pesan'])): ?>
                                        <?php
                                            $dt = new DateTime($p['tanggal_pesan']);
                                            $dt->setTimezone(new DateTimeZone('Asia/Jakarta'));
                                        ?>
                                        <p class="text-sm text-gray-600 mt-1"><?= $dt->format('d M Y, H:i') ?> WIB</p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- TOTAL -->
                            <div class="flex items-start gap-3">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">Total Pembayaran</p>
                                    <p class="text-2xl font-bold text-blue-600">Rp <?= number_format($p['total_harga']) ?></p>
                                    <?php if (!empty($p['metode_pembayaran'])): ?>
                                        <p class="text-xs text-gray-500 mt-1">via <?= ucfirst($p['metode_pembayaran']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- ACTION -->
                            <div class="flex flex-col gap-2 justify-center">
                                <a href="/penjual/pesanan/detail/<?= $p['id_pesanan'] ?>" 
                                   class="w-full px-4 py-2.5 bg-blue-600 text-white text-center font-semibold rounded-lg hover:bg-blue-700 transition shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Lihat Detail & Proses
                                </a>
                            </div>
                        </div>

                        <!-- BUKTI PEMBAYARAN SECTION (if exists and waiting confirmation) -->
                        <?php if (!empty($p['bukti_pembayaran']) && isset($p['status_pembayaran']) && $p['status_pembayaran'] === 'menunggu'): ?>
                        <div class="mt-5 pt-5 border-t border-gray-100">
                            <div class="bg-amber-50 border-2 border-amber-200 rounded-xl p-4">
                                <div class="flex items-start gap-4">
                                    <div class="bg-amber-100 p-2 rounded-lg flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-semibold text-amber-900 mb-2">⚠️ Menunggu Konfirmasi Pembayaran</p>
                                        <p class="text-sm text-amber-800 mb-3">Pembeli telah mengupload bukti pembayaran. Silakan verifikasi dan konfirmasi.</p>
                                        
                                        <div class="flex flex-wrap gap-3 items-center">
                                            <!-- Preview Bukti -->
                                            <a href="/uploads/bukti/<?= $p['bukti_pembayaran'] ?>" target="_blank"
                                               class="inline-flex items-center gap-2 px-4 py-2 bg-white border-2 border-amber-300 text-amber-700 rounded-lg hover:bg-amber-50 transition font-medium">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                Lihat Bukti Transfer
                                            </a>

                                            <!-- Approve Button -->
                                            <button type="button"
                                                    data-action="approve"
                                                    data-id="<?= $p['id_pesanan'] ?>"
                                                    data-total="<?= number_format($p['total_harga'], 0, ',', '.') ?>"
                                                    class="btn-payment-confirm inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold shadow-md">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Konfirmasi Pembayaran
                                            </button>

                                            <!-- Reject Button -->
                                            <button type="button"
        data-action="reject"
        data-id="<?= $p['id_pesanan'] ?>"
        data-total="<?= number_format($p['total_harga'], 0, ',', '.') ?>"
        class="btn-payment-confirm inline-flex items-center gap-2 px-4 py-2 
               bg-red-600 text-white rounded-lg 
               hover:bg-red-700 transition 
               font-semibold shadow-md">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
         viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    Tolak Pembayaran
</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

        </main>
    </div>

</div>

<!-- Modal Konfirmasi Pembayaran -->
<div id="paymentModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full mx-4 transform transition-all">
        <div class="p-6">
            <div class="flex items-center gap-4 mb-4">
                <div id="paymentModalIcon" class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center">
                    <!-- Icon akan diisi oleh JavaScript -->
                </div>
                <div class="flex-1">
                    <h3 id="paymentModalTitle" class="text-lg font-semibold text-gray-900"></h3>
                    <p id="paymentModalMessage" class="text-sm text-gray-600 mt-1"></p>
                </div>
            </div>
            
            <div class="flex items-center gap-3 justify-end">
                <button type="button" id="paymentCancelBtn" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="button" id="paymentConfirmBtn" class="px-4 py-2 text-sm font-medium text-white rounded-lg transition-colors">
                    <!-- Text akan diisi oleh JavaScript -->
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Form tersembunyi untuk submit pembayaran -->
<form id="paymentForm" action="/penjual/pesanan/konfirmasi-pembayaran" method="post" style="display: none;">
    <?= csrf_field() ?>
    <input type="hidden" name="id_pesanan" id="paymentIdPesanan">
    <input type="hidden" name="action" id="paymentAction">
</form>

<script>
const paymentModal = document.getElementById('paymentModal');
const paymentModalIcon = document.getElementById('paymentModalIcon');
const paymentModalTitle = document.getElementById('paymentModalTitle');
const paymentModalMessage = document.getElementById('paymentModalMessage');
const paymentConfirmBtn = document.getElementById('paymentConfirmBtn');
const paymentCancelBtn = document.getElementById('paymentCancelBtn');
const paymentForm = document.getElementById('paymentForm');
const paymentIdPesanan = document.getElementById('paymentIdPesanan');
const paymentAction = document.getElementById('paymentAction');

let currentPaymentAction = null;
let currentPaymentId = null;

// Event listener untuk tombol konfirmasi pembayaran
document.querySelectorAll('.btn-payment-confirm').forEach(btn => {
    btn.addEventListener('click', function() {
        const action = this.dataset.action;
        const id = this.dataset.id;
        const total = this.dataset.total;
        
        currentPaymentAction = action;
        currentPaymentId = id;
        
        if (action === 'approve') {
            paymentModalIcon.innerHTML = '<svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
            paymentModalIcon.className = 'flex-shrink-0 w-12 h-12 bg-green-100 rounded-full flex items-center justify-center';
            paymentModalTitle.textContent = 'Konfirmasi Pembayaran';
            paymentModalMessage.textContent = `Yakin pembayaran sebesar Rp ${total} sudah diterima dan ingin mengkonfirmasi pesanan ini?`;
            paymentConfirmBtn.textContent = 'Konfirmasi';
            paymentConfirmBtn.className = 'px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition-colors';
        } else {
            paymentModalIcon.innerHTML = '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
            paymentModalIcon.className = 'flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center';
            paymentModalTitle.textContent = 'Tolak Pembayaran';
            paymentModalMessage.textContent = `Yakin ingin menolak pembayaran sebesar Rp ${total}? Pesanan akan dibatalkan.`;
            paymentConfirmBtn.textContent = 'Tolak';
            paymentConfirmBtn.className = 'px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors';
        }
        
        paymentModal.classList.remove('hidden');
        paymentModal.classList.add('flex');
    });
});

// Tutup modal pembayaran
paymentCancelBtn.addEventListener('click', closePaymentModal);
paymentModal.addEventListener('click', function(e) {
    if (e.target === paymentModal) {
        closePaymentModal();
    }
});

function closePaymentModal() {
    paymentModal.classList.add('hidden');
    paymentModal.classList.remove('flex');
    currentPaymentAction = null;
    currentPaymentId = null;
}

// Konfirmasi aksi pembayaran
paymentConfirmBtn.addEventListener('click', function() {
    if (currentPaymentAction && currentPaymentId) {
        paymentIdPesanan.value = currentPaymentId;
        paymentAction.value = currentPaymentAction;
        paymentForm.submit();
    }
});

// ESC key untuk tutup modal pembayaran
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !paymentModal.classList.contains('hidden')) {
        closePaymentModal();
    }
});

// ===== FILTER STATUS PESANAN =====
let currentFilter = 'all';

function filterOrders(status) {
    currentFilter = status;
    
    // Update active button
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.status === status) {
            btn.classList.add('active');
        }
    });
    
    // Filter cards
    const cards = document.querySelectorAll('.order-card');
    cards.forEach(card => {
        const cardStatus = card.dataset.status;
        if (status === 'all' || cardStatus === status) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
    
    // Update processing panel
    updateProcessingOrders();
}

// ===== TRACKING PESANAN DIPROSES =====
let processingOrders = [];
let panelOpen = false;

function updateProcessingOrders() {
    processingOrders = [];
    document.querySelectorAll('.order-being-processed').forEach(card => {
        if (card.style.display !== 'none') {
            const orderId = card.dataset.orderId;
            const orderNumber = card.querySelector('.font-bold').textContent;
            processingOrders.push({
                id: orderId,
                number: orderNumber,
                element: card
            });
        }
    });
    
    updateProcessingUI();
}

function updateProcessingUI() {
    const counter = document.getElementById('processingCounter');
    const panel = document.getElementById('processingPanel');
    const count = document.getElementById('processingCount');
    const list = document.getElementById('processingOrdersList');
    
    if (processingOrders.length > 0) {
        counter.classList.remove('hidden');
        count.textContent = processingOrders.length;
        
        // Populate list
        list.innerHTML = processingOrders.map(order => `
            <div class="mb-2 last:mb-0">
                <button onclick="scrollToOrder('${order.id}')" 
                        class="w-full text-left p-3 bg-gray-50 hover:bg-gray-100 rounded-lg transition border border-gray-200 hover:border-blue-400">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <span class="font-semibold text-gray-900 text-sm">${order.number}</span>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </button>
            </div>
        `).join('');
    } else {
        counter.classList.add('hidden');
        panel.classList.add('hidden');
    }
}

function scrollToOrder(orderId) {
    const card = document.querySelector(`[data-order-id="${orderId}"]`);
    if (card) {
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
        
        // Simple highlight
        card.classList.add('ring-2', 'ring-blue-400');
        setTimeout(() => {
            card.classList.remove('ring-2', 'ring-blue-400');
        }, 1500);
    }
}

function toggleProcessingPanel() {
    const counter = document.getElementById('processingCounter');
    const panel = document.getElementById('processingPanel');
    
    panelOpen = !panelOpen;
    
    if (panelOpen) {
        counter.classList.add('hidden');
        panel.classList.remove('hidden');
    } else {
        counter.classList.remove('hidden');
        panel.classList.add('hidden');
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateProcessingOrders();
});
</script>

<!-- Floating Status Panel untuk Pesanan Diproses -->
<div id="processingPanel" class="fixed bottom-6 right-6 z-40 hidden">
    <div class="bg-white rounded-lg shadow-lg border-2 border-gray-200 overflow-hidden max-w-xs">
        <!-- Header -->
        <div class="bg-blue-600 px-4 py-2.5 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-white font-semibold text-sm">Sedang Diproses</h3>
            </div>
            <button onclick="toggleProcessingPanel()" class="text-white hover:text-gray-200 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <!-- Body -->
        <div class="p-3 max-h-80 overflow-y-auto" id="processingOrdersList">
            <!-- Will be populated by JavaScript -->
        </div>
    </div>
</div>

<!-- Floating Badge Counter -->
<button id="processingCounter" onclick="toggleProcessingPanel()" 
        class="fixed bottom-6 right-6 z-50 bg-blue-600 text-white rounded-lg shadow-lg hover:bg-blue-700 transition hidden">
    <div class="px-4 py-2.5 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="font-semibold text-sm">Diproses (<span id="processingCount">0</span>)</span>
    </div>
</button>

<style>
.filter-btn {
    background: white;
    color: #4B5563;
    border-color: #D1D5DB;
}

.filter-btn:hover {
    background: #F3F4F6;
    border-color: #9CA3AF;
}

.filter-btn.active {
    background: #2563EB;
    color: white;
    border-color: #2563EB;
}

.order-card {
    transition: all 0.2s ease;
}
</style>

</body>
</html>

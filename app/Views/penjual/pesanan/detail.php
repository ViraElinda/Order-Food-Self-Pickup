<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pesanan #<?= $pesanan['id_pesanan'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-slideDown {
            animation: slideDown 0.4s ease-out;
        }
    </style>
</head>
<body class="bg-slate-50">

<div class="flex min-h-screen">

    <?= view('_sidebar') ?>

    <main class="flex-1 p-8 lg:ml-64">

        <!-- FLASH MESSAGES -->
        <?php if (session()->getFlashdata('success')): ?>
        <div id="successAlert" class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 rounded-lg p-4 shadow-sm animate-slideDown">
            <div class="flex items-center gap-3">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-emerald-800 font-semibold">✅ Berhasil!</p>
                    <p class="text-emerald-700 text-sm mt-1"><?= session()->getFlashdata('success') ?></p>
                </div>
                <button onclick="closeAlert('successAlert')" class="flex-shrink-0 text-emerald-600 hover:text-emerald-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
        <div id="errorAlert" class="mb-6 bg-red-50 border-l-4 border-red-500 rounded-lg p-4 shadow-sm animate-slideDown">
            <div class="flex items-center gap-3">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-red-800 font-semibold">❌ Gagal!</p>
                    <p class="text-red-700 text-sm mt-1"><?= session()->getFlashdata('error') ?></p>
                </div>
                <button onclick="closeAlert('errorAlert')" class="flex-shrink-0 text-red-600 hover:text-red-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        <?php endif; ?>

        <!-- HEADER -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-slate-800">Detail Pesanan</h2>
                <p class="text-sm text-slate-500 mt-1">ID: #<?= $pesanan['id_pesanan'] ?></p>
            </div>
            <a href="/penjual/pesanan" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 font-medium transition">
                ← Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- INFO PESANAN & ITEMS -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Gabungan Order Info & Items Card -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                    <!-- Header -->
                    <div class="px-6 py-4 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white">
                        <h3 class="font-bold text-lg text-slate-800">Informasi Pesanan & Item</h3>
                    </div>

                    <!-- Informasi Pesanan Section -->
                    <div class="p-6 border-b border-slate-200">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-slate-500 mb-1">Tanggal Pesanan</p>
                                <p class="font-semibold text-slate-800"><?= date('d M Y, H:i', strtotime($pesanan['tanggal_pesan'])) ?></p>
                            </div>
                            
                            <div>
                                <p class="text-xs text-slate-500 mb-1">Status</p>
                                <?php 
                                $statusColors = [
                                    'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-700',
                                    'diproses' => 'bg-purple-100 text-purple-700',
                                    'siap_diambil' => 'bg-teal-100 text-teal-700',
                                    'selesai' => 'bg-green-100 text-green-700',
                                    'dibatalkan' => 'bg-orange-100 text-orange-700',
                                ];
                                $statusClass = $statusColors[$pesanan['status_pesanan']] ?? 'bg-gray-100 text-gray-700';
                                ?>
                                <span class="px-3 py-1 text-xs font-bold rounded-full <?= $statusClass ?>">
                                    <?= str_replace('_', ' ', ucwords($pesanan['status_pesanan'])) ?>
                                </span>
                            </div>
                            
                            <div>
                                <p class="text-xs text-slate-500 mb-1">Status Pembayaran</p>
                                <?php 
                                $paymentColors = [
                                    'menunggu' => 'bg-amber-100 text-amber-700 border border-amber-300',
                                    'terbayar' => 'bg-green-100 text-green-700',
                                    'ditolak'  => 'bg-orange-100 text-orange-700',
                                    'gagal'    => 'bg-orange-100 text-orange-700',
                                ];
                                $statusPembayaran = $pesanan['status_pembayaran'] ?? '-';
                                $paymentClass = $paymentColors[$statusPembayaran] ?? 'bg-gray-100 text-gray-700';

                                if ($statusPembayaran === 'menunggu') {
                                    $displayStatus = !empty($pesanan['bukti_pembayaran']) ? 'Menunggu Konfirmasi' : 'Menunggu';
                                } elseif ($statusPembayaran === 'terbayar') {
                                    $displayStatus = 'Terbayar';
                                } elseif ($statusPembayaran === '-' || empty($statusPembayaran)) {
                                    $displayStatus = '-';
                                } else {
                                    $displayStatus = ucfirst($statusPembayaran);
                                }
                                ?>
                                <span class="px-3 py-1 text-xs font-bold rounded-full <?= $paymentClass ?>">
                                    <?= $displayStatus ?>
                                </span>
                            </div>
                            
                            <div>
                                <p class="text-xs text-slate-500 mb-1">Metode Pembayaran</p>
                                <p class="font-semibold text-slate-800"><?= $pesanan['metode_pembayaran'] ? ucfirst($pesanan['metode_pembayaran']) : '-' ?></p>
                            </div>

                            <?php if (!empty($pesanan['waktu_pembayaran'])): ?>
                            <div>
                                <p class="text-xs text-slate-500 mb-1">Waktu Pembayaran</p>
                                <p class="font-semibold text-slate-800"><?= date('d M Y, H:i', strtotime($pesanan['waktu_pembayaran'])) ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <div>
                                <p class="text-xs text-slate-500 mb-1">Kode QR</p>
                                <p class="font-mono text-sm text-slate-700"><?= $pesanan['kode_qr'] ?? '-' ?></p>
                            </div>

                            <?php if (!empty($pesanan['estimasi_menit']) && $pesanan['estimasi_menit'] > 0): ?>
                            <div>
                                <p class="text-xs text-slate-500 mb-1">Estimasi Waktu</p>
                                <p class="font-semibold text-slate-800"><?= $pesanan['estimasi_menit'] ?> menit</p>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($pesanan['estimasi_siap'])): ?>
                            <div>
                                <p class="text-xs text-slate-500 mb-1">Estimasi Siap</p>
                                <p class="font-semibold text-slate-800"><?= date('d M Y, H:i', strtotime($pesanan['estimasi_siap'])) ?></p>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($pesanan['diproses_pada'])): ?>
                            <div>
                                <p class="text-xs text-slate-500 mb-1">Diproses Pada</p>
                                <p class="font-semibold text-slate-800"><?= date('d M Y, H:i', strtotime($pesanan['diproses_pada'])) ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    </div>
                    
                    <!-- Item Pesanan Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-slate-50 border-b border-slate-200">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Menu</th>
                                    <th class="px-6 py-3 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">Jumlah</th>
                                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Harga</th>
                                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if (empty($detail)): ?>
                                    <tr>
                                        <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                                            <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                            </svg>
                                            Detail pesanan kosong
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($detail as $d): ?>
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-slate-800"><?= esc($d['nama_menu']) ?></div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-sm font-medium bg-slate-100 text-slate-700">
                                                <?= $d['jumlah'] ?>x
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right text-slate-600">
                                            Rp <?= number_format($d['harga_satuan']) ?>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span class="font-bold text-slate-800">Rp <?= number_format($d['subtotal']) ?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                            <?php if (!empty($detail)): ?>
                            <tfoot class="bg-gradient-to-r from-slate-50 to-slate-100 border-t-2 border-slate-300">
                                <tr>
                                    <td colspan="2" class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                            </svg>
                                            <span class="font-bold text-slate-800">Total Pesanan</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="text-sm text-slate-600 font-medium"><?php 
                                            $total_items = 0;
                                            foreach ($detail as $d) {
                                                $total_items += $d['jumlah'];
                                            }
                                            echo $total_items;
                                        ?> item</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="inline-flex items-center gap-2 bg-emerald-100 px-4 py-2 rounded-lg border-2 border-emerald-300">
                                            <span class="text-lg font-bold text-emerald-700">Rp <?php 
                                                $grand_total = 0;
                                                foreach ($detail as $d) {
                                                    $grand_total += $d['subtotal'];
                                                }
                                                echo number_format($grand_total);
                                            ?></span>
                                        </div>
                                    </td>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>

                <!-- Customer Info Card -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl shadow-sm border border-blue-200 p-6">
                    <h3 class="font-bold text-lg mb-4 text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Informasi Pembeli
                    </h3>
                    
                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-slate-600 mb-1">Nama</p>
                                <p class="font-semibold text-slate-800"><?= esc($pesanan['nama_pembeli'] ?? '-') ?></p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-8 h-8 bg-green-600 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-slate-600 mb-1">Email</p>
                                <p class="font-semibold text-slate-800"><?= esc($pesanan['email_pembeli'] ?? '-') ?></p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-8 h-8 bg-purple-600 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-slate-600 mb-1">Telepon</p>
                                <p class="font-semibold text-slate-800"><?= esc($pesanan['telepon_pembeli'] ?? '-') ?></p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-8 h-8 bg-orange-600 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-slate-600 mb-1">Alamat</p>
                                <p class="text-sm text-slate-700 leading-relaxed"><?= esc($pesanan['alamat_pembeli'] ?? '-') ?></p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- SUMMARY & STATUS UPDATE SIDEBAR -->
            <div class="lg:col-span-1 space-y-6">
                
                <!-- Voucher Info Card (jika ada voucher) -->
                <?php if (isset($pesanan['id_voucher']) && $pesanan['id_voucher'] > 0 && isset($pesanan['potongan_voucher']) && $pesanan['potongan_voucher'] > 0): ?>
                <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl shadow-sm border-2 border-green-300 p-5">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-green-900">Voucher Digunakan</h3>
                            <p class="text-xs text-green-700">Pelanggan menggunakan voucher</p>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg p-4 border border-green-200">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-slate-600">ID Voucher</span>
                            <span class="font-mono font-semibold text-slate-800">#<?= $pesanan['id_voucher'] ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-600">Potongan Harga</span>
                            <span class="text-lg font-bold text-green-600">- Rp <?= number_format($pesanan['potongan_voucher']) ?></span>
                        </div>
                    </div>
                    
                    <div class="mt-3 flex items-start gap-2 bg-green-100 rounded-lg p-3 border border-green-200">
                        <svg class="w-4 h-4 text-green-700 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-xs text-green-800">
                            Harga sudah dikurangi dengan potongan voucher
                        </p>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Konfirmasi Pembayaran Card -->
                <?php if (isset($pesanan['status_pembayaran']) && $pesanan['status_pembayaran'] === 'menunggu' && !empty($pesanan['bukti_pembayaran'])): ?>
                <div class="bg-white rounded-xl shadow-sm border-2 border-amber-400 p-4">
                    <h3 class="font-bold text-sm text-amber-900 mb-3">⚠️ Konfirmasi Pembayaran</h3>
                    
                    <div class="flex gap-3 items-start mb-3">
                        <!-- Thumbnail -->
                        <img src="/uploads/bukti/<?= esc($pesanan['bukti_pembayaran']) ?>" 
                             alt="Bukti" 
                             class="w-20 h-20 object-cover rounded-lg shadow cursor-pointer border border-slate-200"
                             onclick="window.open('/uploads/bukti/<?= esc($pesanan['bukti_pembayaran']) ?>', '_blank')">
                        
                        <!-- Info -->
                        <div class="flex-1 text-xs text-slate-600">
                            <p>Klik gambar untuk melihat bukti pembayaran</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button"
                                data-action="approve"
                                data-id="<?= $pesanan['id_pesanan'] ?>"
                                data-total="<?= number_format($pesanan['total_harga'], 0, ',', '.') ?>"
                                class="btn-payment-action w-full px-3 py-2 bg-emerald-600 text-white text-sm font-bold rounded-lg hover:bg-emerald-700 transition">
                            ✓ Setujui
                        </button>

                        <button type="button"
                                data-action="reject"
                                data-id="<?= $pesanan['id_pesanan'] ?>"
                                data-total="<?= number_format($pesanan['total_harga'], 0, ',', '.') ?>"
                                class="btn-payment-action w-full px-3 py-2 bg-red-600 text-white text-sm font-bold rounded-lg hover:bg-red-700 transition">
                            ✕ Tolak
                        </button>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Update Status Card -->
                <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl shadow-sm border border-emerald-200 p-6">
                    <h3 class="font-bold text-lg mb-4 text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Update Status
                    </h3>
             <form id="updateStatusForm" action="/penjual/pesanan/update-status" method="post" class="space-y-4">
    <?= csrf_field() ?>
    <input type="hidden" name="id_pesanan" value="<?= $pesanan['id_pesanan'] ?>">

    <!-- ETA -->
    <?php if (in_array($pesanan['status_pesanan'], ['menunggu_pembayaran', 'diproses'])): ?>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-2">
            Estimasi Waktu Siap
        </label>
        <select name="estimasi_menit"
            class="w-full px-4 py-3 border-2 border-slate-200 rounded-lg bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition">
            <option value="">-- Pilih estimasi --</option>
            <option value="10" <?= isset($pesanan['estimasi_menit']) && $pesanan['estimasi_menit'] == 10 ? 'selected' : '' ?>>⏱ 10 menit</option>
            <option value="20" <?= isset($pesanan['estimasi_menit']) && $pesanan['estimasi_menit'] == 20 ? 'selected' : '' ?>>⏱ 20 menit</option>
            <option value="30" <?= isset($pesanan['estimasi_menit']) && $pesanan['estimasi_menit'] == 30 ? 'selected' : '' ?>>⏱ 30 menit</option>
            <option value="45" <?= isset($pesanan['estimasi_menit']) && $pesanan['estimasi_menit'] == 45 ? 'selected' : '' ?>>⏱ 45 menit</option>
            <option value="60" <?= isset($pesanan['estimasi_menit']) && $pesanan['estimasi_menit'] == 60 ? 'selected' : '' ?>>⏱ 1 jam</option>
        </select>
    </div>
    <?php endif; ?>

    <!-- STATUS -->
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-2">
            Status Pesanan
        </label>

        <select name="status_pesanan"
            class="w-full px-4 py-3 border-2 border-slate-200 rounded-lg bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition">

            <option value="diproses"
                <?= $pesanan['status_pesanan'] === 'diproses' ? 'selected' : '' ?>>
                🔄 Diproses
            </option>

            <option value="siap_diambil"
                <?= $pesanan['status_pesanan'] === 'siap_diambil' ? 'selected' : '' ?>>
                ✅ Siap Diambil
            </option>

            <option value="selesai"
                <?= $pesanan['status_pesanan'] === 'selesai' ? 'selected' : '' ?>>
                🎉 Selesai
            </option>

        </select>
    </div>

    <button type="submit" id="updateBtn"
        class="w-full px-4 py-3 bg-emerald-600 text-white font-bold rounded-lg hover:bg-emerald-700 transition-all transform hover:scale-[1.02] active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed">
        <span id="btnText">💾 Update</span>
        <span id="btnLoading" class="hidden">
            <svg class="animate-spin inline-block w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Memperbarui...
        </span>
    </button>
</form>


                </div>

            </div>

        </div>

    </main>
</div>

<!-- Modal Konfirmasi Pembayaran -->
<div id="confirmModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full mx-4 transform transition-all">
        <div class="p-6">
            <div class="flex items-center gap-4 mb-4">
                <div id="modalIcon" class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center">
                    <!-- Icon akan diisi oleh JavaScript -->
                </div>
                <div class="flex-1">
                    <h3 id="modalTitle" class="text-lg font-semibold text-gray-900"></h3>
                    <p id="modalMessage" class="text-sm text-gray-600 mt-1"></p>
                </div>
            </div>
            
            <div class="flex items-center gap-3 justify-end">
                <button type="button" id="cancelBtn" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="button" id="confirmBtn" class="px-4 py-2 text-sm font-medium text-white rounded-lg transition-colors">
                    <!-- Text akan diisi oleh JavaScript -->
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Form tersembunyi untuk submit -->
<form id="hiddenForm" action="/penjual/pesanan/konfirmasi-pembayaran" method="post" style="display: none;">
    <?= csrf_field() ?>
    <input type="hidden" name="id_pesanan" id="hiddenIdPesanan">
    <input type="hidden" name="action" id="hiddenAction">
</form>

<script>
const modal = document.getElementById('confirmModal');
const modalIcon = document.getElementById('modalIcon');
const modalTitle = document.getElementById('modalTitle');
const modalMessage = document.getElementById('modalMessage');
const confirmBtn = document.getElementById('confirmBtn');
const cancelBtn = document.getElementById('cancelBtn');
const hiddenForm = document.getElementById('hiddenForm');
const hiddenIdPesanan = document.getElementById('hiddenIdPesanan');
const hiddenAction = document.getElementById('hiddenAction');

let currentAction = null;
let currentId = null;

// Event listener untuk tombol konfirmasi pembayaran
document.querySelectorAll('.btn-payment-action').forEach(btn => {
    btn.addEventListener('click', function() {
        const action = this.dataset.action;
        const id = this.dataset.id;
        const total = this.dataset.total;
        
        currentAction = action;
        currentId = id;
        
        if (action === 'approve') {
            modalIcon.innerHTML = '<svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
            modalIcon.className = 'flex-shrink-0 w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center';
            modalTitle.textContent = 'Setujui Pembayaran';
            modalMessage.textContent = `Setujui pembayaran sebesar Rp ${total}?`;
            confirmBtn.textContent = 'Setujui';
            confirmBtn.className = 'px-4 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-colors';
        } else {
            modalIcon.innerHTML = '<svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
            modalIcon.className = 'flex-shrink-0 w-12 h-12 bg-red-100 rounded-full flex items-center justify-center';
            modalTitle.textContent = 'Tolak Pembayaran';
            modalMessage.textContent = `Tolak pembayaran sebesar Rp ${total}?`;
            confirmBtn.textContent = 'Tolak';
            confirmBtn.className = 'px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors';
        }
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    });
});

// Tutup modal
cancelBtn.addEventListener('click', closeModal);
modal.addEventListener('click', function(e) {
    if (e.target === modal) {
        closeModal();
    }
});

function closeModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    currentAction = null;
    currentId = null;
}

// Konfirmasi aksi
confirmBtn.addEventListener('click', function() {
    if (currentAction && currentId) {
        hiddenIdPesanan.value = currentId;
        hiddenAction.value = currentAction;
        hiddenForm.submit();
    }
});

// ESC key untuk tutup modal
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
        closeModal();
    }
});

// ============================================
// HANDLER FORM UPDATE STATUS
// ============================================
const updateForm = document.getElementById('updateStatusForm');
const updateBtn = document.getElementById('updateBtn');
const btnText = document.getElementById('btnText');
const btnLoading = document.getElementById('btnLoading');

if (updateForm) {
    updateForm.addEventListener('submit', function(e) {
        // Tampilkan loading state
        updateBtn.disabled = true;
        btnText.classList.add('hidden');
        btnLoading.classList.remove('hidden');
    });
}

// ============================================
// AUTO CLOSE ALERT DAN SCROLL KE ATAS
// ============================================
function closeAlert(alertId) {
    const alert = document.getElementById(alertId);
    if (alert) {
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-20px)';
        alert.style.transition = 'all 0.3s ease-out';
        setTimeout(() => alert.remove(), 300);
    }
}

// Auto close after 5 seconds
const successAlert = document.getElementById('successAlert');
const errorAlert = document.getElementById('errorAlert');

if (successAlert) {
    window.scrollTo({ top: 0, behavior: 'smooth' });
    setTimeout(() => closeAlert('successAlert'), 5000);
}

if (errorAlert) {
    window.scrollTo({ top: 0, behavior: 'smooth' });
    setTimeout(() => closeAlert('errorAlert'), 5000);
}
</script>

</body>
</html>

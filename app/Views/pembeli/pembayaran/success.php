<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Pembayaran Berhasil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; }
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
        .animate-fadeInUp {
            animation: fadeInUp 0.5s ease-out;
        }
        @keyframes checkmark {
            0% {
                transform: scale(0) rotate(-45deg);
            }
            50% {
                transform: scale(1.2) rotate(-45deg);
            }
            100% {
                transform: scale(1) rotate(-45deg);
            }
        }
        .checkmark-animate {
            animation: checkmark 0.6s ease-out;
        }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100 text-slate-800">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <div class="no-print">
        <?= view('_sidebar') ?>
    </div>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col lg:ml-64">
        <main class="max-w-5xl mx-auto px-6 py-8 w-full">

            <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">

                <!-- SUCCESS HEADER -->
                <?php 
                $needsConfirmation = (isset($pesanan['status_pembayaran']) && $pesanan['status_pembayaran'] === 'menunggu');
                $headerClass = $needsConfirmation ? 'from-amber-600 to-amber-500' : 'from-emerald-600 to-emerald-500';
                $iconBgClass = $needsConfirmation ? 'text-amber-600' : 'text-emerald-600';
                $textClass = $needsConfirmation ? 'text-amber-100' : 'text-emerald-100';
                ?>
                <div class="bg-gradient-to-r <?= $headerClass ?> px-8 py-8 text-center animate-fadeInUp">
                    <div class="mx-auto w-20 h-20 bg-white rounded-full flex items-center justify-center mb-4 checkmark-animate">
                        <?php if ($needsConfirmation): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 <?= $iconBgClass ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <?php else: ?>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 <?= $iconBgClass ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                        <?php endif; ?>
                    </div>
                        <script>
                        document.addEventListener('DOMContentLoaded', function(){
                            function setup(el){
                                const est = el.dataset.estimate;
                                if(!est) return;
                                const target = new Date(est.replace(' ', 'T'));
                                function tick(){
                                    const now = new Date();
                                    const diff = target - now;
                                    if(diff <= 0){ el.textContent = 'Siap'; clearInterval(interval); return; }
                                    const mins = Math.floor(diff / 60000);
                                    const secs = Math.floor((diff % 60000) / 1000);
                                    el.textContent = mins + 'm ' + (secs < 10 ? '0' : '') + secs + 's';
                                }
                                tick();
                                const interval = setInterval(tick, 1000);
                            }
                            document.querySelectorAll('.eta-countdown').forEach(setup);
                        });
                        </script>
                        </body>
                        </html>
                    </h1>
                    <p class="<?= $textClass ?>">
                        <?= $needsConfirmation ? 'Menunggu konfirmasi pembayaran dari penjual' : 'Pesanan Anda telah dikonfirmasi dan sedang diproses' ?>
                    </p>
                </div>

                <div class="p-8">

                    <!-- Pesan Sukses -->
                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="mb-6 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-3 animate-fadeInUp">
                            <svg class="h-5 w-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-sm text-emerald-800 font-medium"><?= session()->getFlashdata('success') ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- Info Pesanan -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8 animate-fadeInUp" style="animation-delay: 0.1s;">
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-5 rounded-xl border border-blue-200">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="bg-blue-500 p-2 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                                    </svg>
                                </div>
                                <p class="text-xs text-blue-700 font-semibold uppercase">Nomor Pesanan</p>
                            </div>
                            <p class="text-xl font-bold text-blue-900">#<?= str_pad($pesanan['id_pesanan'], 6, '0', STR_PAD_LEFT) ?></p>
                        </div>
                        <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 p-5 rounded-xl border border-emerald-200">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="bg-emerald-500 p-2 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <p class="text-xs text-emerald-700 font-semibold uppercase">Total Pembayaran</p>
                            </div>
                            <p class="text-xl font-bold text-emerald-900">Rp <?= number_format($pesanan['total_harga']) ?></p>
                        </div>
                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-5 rounded-xl border border-purple-200">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="bg-purple-500 p-2 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                </div>
                                <p class="text-xs text-purple-700 font-semibold uppercase">Metode</p>
                            </div>
                            <p class="text-xl font-bold text-purple-900"><?= ucfirst(esc($pesanan['metode_pembayaran'] ?: 'COD')) ?></p>
                        </div>
                    </div>

                    <!-- Voucher Breakdown -->
                    <?php if (!empty($voucher) || !empty($pesanan['potongan_voucher'])): ?>
                    <div class="mb-6 p-4 bg-slate-50 border border-slate-200 rounded-xl animate-fadeInUp" style="animation-delay: 0.15s;">
                        <h3 class="text-sm font-semibold text-slate-700 mb-2">Rincian Voucher</h3>
                        <div class="text-sm text-slate-600 space-y-1">
                            <div class="flex justify-between">
                                <span>Subtotal</span>
                                <span>Rp <?= number_format($calculatedSubtotal ?? array_sum(array_column($items ?? [], 'subtotal'))) ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span>Potongan Voucher</span>
                                <span class="text-red-600">- Rp <?= number_format($pesanan['potongan_voucher'] ?? 0) ?></span>
                            </div>
                            <?php if (!empty($voucher)): ?>
                                <div class="flex justify-between text-xs text-slate-500">
                                    <span>Voucher</span>
                                    <span><?= esc($voucher['name'] ?? ('ID: ' . $pesanan['id_voucher'])) ?></span>
                                </div>
                                <?php if (!empty($voucher['min_purchase'])): ?>
                                <div class="flex justify-between text-xs text-slate-400">
                                    <span>Ketentuan</span>
                                    <span>Min. Rp <?= number_format($voucher['min_purchase']) ?></span>
                                </div>
                                <?php endif; ?>
                            <?php elseif (!empty($pesanan['id_voucher'])): ?>
                                <div class="flex justify-between text-xs text-slate-500">
                                    <span>Voucher</span>
                                    <span>ID: <?= esc($pesanan['id_voucher']) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="border-t pt-2 flex justify-between font-semibold text-slate-800">
                                <span>Total Akhir</span>
                                <span>Rp <?= number_format($pesanan['total_harga']) ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Status Badge -->
                    <?php if (isset($pesanan['status_pembayaran']) && $pesanan['status_pembayaran'] === 'menunggu'): ?>
                    <!-- Alert Menunggu Konfirmasi -->
                    <div class="mb-6 p-5 bg-gradient-to-r from-emerald-50 to-green-50 border-2 border-emerald-300 rounded-xl animate-fadeInUp" style="animation-delay: 0.2s;">
                        <div class="flex items-start gap-4">
                            <div class="bg-emerald-500 p-3 rounded-lg flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-lg font-bold text-amber-900 mb-2 flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Menunggu Konfirmasi Pembayaran
                                </h3>
                                <p class="text-sm text-amber-800 mb-3">
                                    Bukti pembayaran Anda telah berhasil diupload. Penjual akan segera mengkonfirmasi pembayaran Anda.
                                </p>
                                <div class="flex items-center gap-2 text-xs text-amber-700 bg-amber-100 px-3 py-2 rounded-lg border border-amber-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="font-semibold">Status: Menunggu Persetujuan Penjual</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="mb-6 flex items-center gap-3 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl animate-fadeInUp" style="animation-delay: 0.2s;">
                        <div class="bg-blue-500 p-2 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-blue-700 font-semibold uppercase mb-1">Status Pesanan</p>
                            <p class="text-lg font-bold text-blue-900"><?= ucfirst(esc($pesanan['status_pesanan'])) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Rincian Pesanan -->
                    <div class="mb-8 animate-fadeInUp" style="animation-delay: 0.3s;">
                        <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Rincian Pesanan
                        </h2>

                        <?php if (! empty($items) && is_array($items)) : ?>
                            <div class="bg-slate-50 rounded-xl border border-slate-200 overflow-hidden">
                                <div class="divide-y divide-slate-200">
                                    <?php foreach ($items as $it): ?>
                                    <div class="p-4 hover:bg-white transition">
                                        <div class="flex items-center gap-4">
                                            <div class="flex-shrink-0 w-16 h-16 bg-gradient-to-br from-emerald-100 to-emerald-50 rounded-lg overflow-hidden">
                                                <img src="<?= esc($it['foto']) ?>" alt="<?= esc($it['nama']) ?>"
                                                     class="w-full h-full object-cover">
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <h4 class="font-bold text-slate-800 mb-1"><?= esc($it['nama']) ?></h4>
                                                <div class="flex items-center gap-4 text-sm text-slate-600">
                                                    <span>Rp <?= number_format($it['harga_satuan']) ?></span>
                                                    <span>×</span>
                                                    <span><?= esc($it['jumlah']) ?> porsi</span>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-xs text-slate-500 mb-1">Subtotal</p>
                                                <p class="text-lg font-bold text-emerald-600">Rp <?= number_format($it['subtotal']) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="bg-slate-50 rounded-xl border border-slate-200 p-6 text-center">
                                <p class="text-slate-500">Rincian item tidak tersedia.</p>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($pesanan['estimasi_siap']) || !empty($estimasi)): ?>
                        <div class="mt-4 flex items-center gap-3 p-4 bg-gradient-to-r from-emerald-50 to-green-50 border border-emerald-200 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="text-xs text-emerald-700 font-semibold uppercase">Estimasi Pengantaran</p>
                                <?php if (!empty($pesanan['estimasi_siap'])): ?>
                                    <p class="text-sm font-bold text-emerald-900"><span class="eta-countdown" data-estimate="<?= esc($pesanan['estimasi_siap']) ?>">--:--</span></p>
                                <?php else: ?>
                                    <p class="text-sm font-bold text-emerald-900"><?= esc($estimasi) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 animate-fadeInUp" style="animation-delay: 0.4s;">
                        <a href="/pembeli/pesanan" class="flex items-center justify-center gap-2 px-5 py-3 border-2 border-emerald-500 text-emerald-700 rounded-xl font-bold hover:bg-emerald-50 transition-all transform hover:scale-[1.02]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Pesanan Saya
                        </a>
                        <a href="/pembeli/menu" class="flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-emerald-600 to-emerald-500 text-white rounded-xl font-bold hover:from-emerald-700 hover:to-emerald-600 transition-all shadow-lg hover:shadow-xl transform hover:scale-[1.02]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            Lihat Menu
                        </a>
                        <a href="javascript:window.print()" class="no-print flex items-center justify-center gap-2 px-5 py-3 border-2 border-slate-300 text-slate-700 rounded-xl font-bold hover:bg-slate-50 transition-all transform hover:scale-[1.02]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            Cetak Bukti
                        </a>
                    </div>

                </div>

            </div>

        </main>
    </div>
</div>
</body>
</html>

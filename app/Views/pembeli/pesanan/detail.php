<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pesanan #<?= $pesanan['id_pesanan'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50">

<div class="flex min-h-screen">

    <?= view('_sidebar') ?>

    <main class="flex-1 p-8 lg:ml-64">

        <!-- HEADER -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-slate-800">Detail Pesanan</h2>
                <p class="text-sm text-slate-500 mt-1">ID: #<?= $pesanan['id_pesanan'] ?></p>
            </div>
            <a href="/pembeli/pesanan" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 font-medium">
                ← Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- INFO PESANAN -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Status Card -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="font-bold text-lg mb-4 text-slate-800">Informasi Pesanan</h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Tanggal Pesan</p>
                            <p class="font-semibold text-slate-800"><?= date('d M Y, H:i', strtotime($pesanan['tanggal_pesan'])) ?></p>
                        </div>
                        
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Status Pesanan</p>
                            <?php 
                            $statusColors = [
                                'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-700',
                                // legacy key removed; order status uses 'menunggu_pembayaran' and payment status uses 'menunggu'
                                'diproses' => 'bg-purple-100 text-purple-700',
                                'siap_diambil' => 'bg-teal-100 text-teal-700',
                                'selesai' => 'bg-green-100 text-green-700',
                                'dibatalkan' => 'bg-red-100 text-red-700',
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
                                'menunggu' => 'bg-yellow-100 text-yellow-700',
                                'lunas' => 'bg-green-100 text-green-700',
                                'gagal' => 'bg-red-100 text-red-700',
                            ];
                            $paymentClass = $paymentColors[$pesanan['status_pembayaran']] ?? 'bg-gray-100 text-gray-700';
                            ?>
                            <span class="px-3 py-1 text-xs font-bold rounded-full <?= $paymentClass ?>">
                                <?= ucfirst($pesanan['status_pembayaran']) ?>
                            </span>
                        </div>
                        
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Kode QR</p>
                            <p class="font-mono text-sm text-slate-700"><?= $pesanan['kode_qr'] ?? '-' ?></p>
                        </div>
                        <?php if (!empty($pesanan['estimasi_siap'])): ?>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Estimasi Siap</p>
                            <p class="font-semibold text-sm text-orange-900">
                                <span class="eta-countdown" data-estimate="<?= esc($pesanan['estimasi_siap']) ?>">--:--</span>
                            </p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Items Card -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-200">
                        <h3 class="font-bold text-lg text-slate-800">Item Pesanan</h3>
                    </div>
                    
                    <div class="divide-y divide-slate-100">
                        <?php if (empty($detail)): ?>
                            <div class="px-6 py-12 text-center text-slate-500">
                                <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                Detail pesanan kosong
                            </div>
                        <?php else: ?>
                            <?php foreach ($detail as $d): ?>
                            <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50 transition">
                                <!-- Image -->
                                <div class="w-16 h-16 rounded-lg bg-gradient-to-br from-slate-50 to-slate-100 flex-shrink-0 overflow-hidden shadow-sm flex items-center justify-center">
                                    <?php if (!empty($d['foto'])): ?>
                                        <img src="/uploads/menu/<?= $d['foto'] ?>" alt="<?= esc($d['nama_menu']) ?>" class="max-w-full max-h-full object-contain">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="h-8 w-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Info -->
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-slate-800 truncate"><?= esc($d['nama_menu']) ?></p>
                                    <p class="text-sm text-slate-500">Rp <?= number_format($d['harga_satuan']) ?> × <?= $d['jumlah'] ?></p>
                                </div>
                                
                                <!-- Subtotal -->
                                <div class="text-right">
                                    <p class="font-bold text-slate-800">Rp <?= number_format($d['subtotal']) ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <!-- SUMMARY SIDEBAR -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sticky top-8">
                    <h3 class="font-bold text-lg mb-4 text-slate-800">Ringkasan</h3>
                    
                    <div class="space-y-3 mb-4 pb-4 border-b border-slate-200">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600">Subtotal</span>
                            <span class="font-semibold">Rp <?= number_format($pesanan['total_harga']) ?></span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center mb-6">
                        <span class="text-lg font-bold text-slate-800">Total</span>
                        <span class="text-2xl font-bold text-emerald-600">Rp <?= number_format($pesanan['total_harga']) ?></span>
                    </div>

                    <?php if ($pesanan['status_pesanan'] === 'menunggu_pembayaran'): ?>
                        <a href="/pembeli/pembayaran/<?= $pesanan['id_pesanan'] ?>" 
                           class="block w-full px-4 py-3 bg-emerald-600 text-white text-center font-bold rounded-lg hover:bg-emerald-700 transition shadow-lg">
                            💳 Bayar Sekarang
                        </a>
                    <?php elseif ($pesanan['status_pesanan'] === 'selesai' && !$sudah_review): ?>
                        <a href="/pembeli/pesanan/review/<?= $pesanan['id_pesanan'] ?>" 
                           class="block w-full px-4 py-3 bg-gradient-to-r from-yellow-400 to-yellow-500 text-white text-center font-bold rounded-lg hover:from-yellow-500 hover:to-yellow-600 transition shadow-lg flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            Beri Review
                        </a>
                    <?php elseif ($pesanan['status_pesanan'] === 'selesai' && $sudah_review): ?>
                        <button disabled 
                                class="block w-full px-4 py-3 bg-slate-200 text-slate-500 text-center font-bold rounded-lg cursor-not-allowed flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Sudah Direview
                        </button>
                    <?php endif; ?>
                </div>
            </div>

        </div>

    </main>
</div>

</body>
</html>

<script>
document.addEventListener('DOMContentLoaded', function(){
    function setup(el){
        const est = el.dataset.estimate;
        if(!est) return;
        // Parse 'YYYY-MM-DD HH:MM:SS' to a Date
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

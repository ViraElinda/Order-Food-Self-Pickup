<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran Pesanan</title>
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
        .payment-method {
            transition: all 0.3s ease;
        }
        .payment-method:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <?= view('_sidebar') ?>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col lg:ml-64">
        
        <!-- HEADER -->
        <header class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-3 rounded-xl shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-slate-800">Pembayaran Pesanan</h2>
                            <p class="text-sm text-slate-600 mt-0.5">Order #<?= str_pad($pesanan['id_pesanan'], 6, '0', STR_PAD_LEFT) ?></p>
                        </div>
                    </div>
                    <a href="/pembeli/pesanan" class="inline-flex items-center gap-2 px-4 py-2 text-slate-600 hover:text-slate-800 font-semibold transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali
                    </a>
                </div>
            </div>
        </header>

        <main class="max-w-5xl mx-auto px-6 py-8 w-full">

            <!-- TOTAL INFO CARD -->
            <div class="mb-6 bg-gradient-to-r from-emerald-600 to-emerald-500 rounded-2xl p-6 text-white shadow-xl animate-fadeInUp">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-emerald-100 text-sm mb-1">Total Pembayaran</p>
                        <p class="text-4xl font-bold">Rp <?= number_format($pesanan['total_harga']) ?></p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden animate-fadeInUp" style="animation-delay: 0.1s;">
                
                <!-- FORM HEADER -->
                <div class="bg-gradient-to-r from-purple-600 to-purple-500 px-8 py-5">
                    <h3 class="text-xl font-bold text-white flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Pilih Metode Pembayaran
                    </h3>
                </div>

                <form action="/pembeli/pembayaran/proses" method="post" enctype="multipart/form-data" class="p-8 space-y-6">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_pesanan" value="<?= $pesanan['id_pesanan'] ?>">
                    <input type="hidden" name="qr_terverifikasi" id="qr_terverifikasi" value="0">

                    <!-- Metode Pembayaran -->
                    <div>
                        <label for="metode_pembayaran" class="block text-sm font-bold text-slate-700 mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                            Pilih Metode Pembayaran
                            <span class="text-red-500">*</span>
                        </label>
                        <select name="metode_pembayaran" id="metode_pembayaran"
                                class="w-full border-2 border-slate-200 rounded-xl px-4 py-3.5 focus:border-purple-500 focus:outline-none transition-all text-slate-800 font-medium" required>
                            <option value="">-- Pilih Metode Pembayaran --</option>
                            <option value="shopeepay">🛍️ ShopeePay</option>
                            <option value="dana">💳 DANA</option>
                            <option value="cod">💵 Cash</option>
                        </select>
                    </div>

                    <!-- QR Code Area -->
                    <div id="qr-area" class="hidden">
                        <div class="bg-gradient-to-br from-indigo-50 to-purple-50 border-2 border-indigo-200 rounded-xl p-6">
                            <div class="flex flex-col items-center gap-4">
                                <div class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-full text-sm font-bold">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                    </svg>
                                    Scan QR Code
                                </div>
                                <div class="bg-white p-3 rounded-xl shadow-lg">
                                    <img id="qr-img" src="" class="w-48 h-48 object-contain rounded-lg">
                                </div>
                                <div class="flex items-start gap-3 text-indigo-800 max-w-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-sm font-medium">
                                        Scan QR code menggunakan aplikasi e-wallet Anda, lalu upload bukti pembayaran di bawah.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Bukti -->
                    <div id="bukti-area" class="hidden">
                        <label for="bukti_pembayaran" class="block text-sm font-bold text-slate-700 mb-3 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Upload Bukti Pembayaran
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran"
                                   accept="image/*"
                                   class="hidden">
                            <label for="bukti_pembayaran" class="flex items-center justify-center gap-3 w-full px-6 py-6 border-2 border-dashed border-slate-300 rounded-xl hover:border-emerald-500 hover:bg-emerald-50 transition-all cursor-pointer group">
                                <svg class="h-10 w-10 text-slate-400 group-hover:text-emerald-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <div class="text-center">
                                    <span class="text-slate-600 font-semibold group-hover:text-emerald-600 transition-colors block mb-1">Klik untuk upload bukti</span>
                                    <p class="text-xs text-slate-500">PNG, JPG, JPEG (max 5MB)</p>
                                </div>
                            </label>
                            <div id="file-preview" class="mt-3 hidden">
                                <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 rounded-xl p-3">
                                    <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-sm font-medium text-slate-800" id="file-name"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- COD Info -->
                    <div id="cod-info" class="hidden">
                        <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border-2 border-amber-200 rounded-xl p-5 flex gap-4">
                            <div class="bg-amber-500 p-2.5 rounded-lg h-fit">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-amber-900 mb-1">Pembayaran Cash on Delivery (COD)</p>
                                <p class="text-sm text-amber-800">Pesanan akan dibayar tunai saat diterima. Pastikan Anda menyiapkan uang pas sejumlah <span class="font-bold">Rp <?= number_format($pesanan['total_harga']) ?></span></p>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Konfirmasi -->
                    <div class="pt-6 border-t-2 border-slate-200">
                        <button type="submit" id="checkout-btn" disabled
                                class="w-full bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-700 hover:to-emerald-600 disabled:from-slate-300 disabled:to-slate-300 disabled:cursor-not-allowed text-white py-4 rounded-xl font-bold transition-all shadow-lg hover:shadow-xl transform hover:scale-[1.02] disabled:transform-none flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Konfirmasi Pembayaran
                        </button>
                        <p class="text-xs text-slate-500 text-center mt-3">Pastikan semua informasi sudah benar sebelum konfirmasi</p>
                    </div>

                </form>

            </div>

        </main>
    </div>
</div>

<script>
const metodeSelect = document.getElementById('metode_pembayaran');
const qrArea = document.getElementById('qr-area');
const buktiArea = document.getElementById('bukti-area');
const codInfo = document.getElementById('cod-info');
const checkoutBtn = document.getElementById('checkout-btn');
const qrImg = document.getElementById('qr-img');
const buktiInput = document.getElementById('bukti_pembayaran');
const filePreview = document.getElementById('file-preview');
const fileName = document.getElementById('file-name');

metodeSelect.addEventListener('change', () => {
    const metode = metodeSelect.value;
    checkoutBtn.disabled = true;

    if (metode === 'shopeepay') {
        qrImg.src = '/uploads/qris/qr_qris.jpeg';
        qrArea.classList.remove('hidden');
        buktiArea.classList.remove('hidden');
        codInfo.classList.add('hidden');
    } else if (metode === 'dana') {
        qrImg.src = '/uploads/qr_code/dana.png';
        qrArea.classList.remove('hidden');
        buktiArea.classList.remove('hidden');
        codInfo.classList.add('hidden');
    } else if (metode === 'cod') {
        qrArea.classList.add('hidden');
        buktiArea.classList.add('hidden');
        codInfo.classList.remove('hidden');
        checkoutBtn.disabled = false;
    } else {
        qrArea.classList.add('hidden');
        buktiArea.classList.add('hidden');
        codInfo.classList.add('hidden');
    }
});

if (buktiInput) {
    buktiInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            fileName.textContent = file.name;
            filePreview.classList.remove('hidden');
            checkoutBtn.disabled = false;
        } else {
            filePreview.classList.add('hidden');
            checkoutBtn.disabled = true;
        }
    });
}
</script>

</body>
</html>

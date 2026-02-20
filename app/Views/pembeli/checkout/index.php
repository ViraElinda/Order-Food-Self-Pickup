<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - Order Makanan</title>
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
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        .animate-slideInRight {
            animation: slideInRight 0.5s ease-out;
        }
        .card-item {
            transition: all 0.3s ease;
        }
        .card-item:hover {
            transform: translateX(5px);
            background: linear-gradient(to right, #f0fdf4, #ffffff);
        }
        
        /* Delete Modal Animations */
        #deleteModal {
            transition: opacity 0.3s ease;
        }
        #deleteModalContent {
            transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        #deleteModal.show {
            opacity: 1 !important;
        }
        #deleteModal.show #deleteModalContent {
            transform: scale(1) !important;
        }
        
        /* Modal backdrop blur effect */
        @supports (backdrop-filter: blur(10px)) {
            #deleteModal {
                backdrop-filter: blur(10px);
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100 min-h-screen">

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
                        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-3 rounded-xl shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-slate-800">Checkout Pesanan</h2>
                            <p class="text-sm text-slate-600 mt-0.5">Tinjau dan selesaikan pesanan Anda</p>
                        </div>
                    </div>
                    <div class="text-sm text-slate-600">
                        <span class="font-semibold text-slate-800"><?= session('nama') ?></span>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-6 py-8 w-full">

            <!-- ALERTS -->
            <?php if(session()->getFlashdata('success')): ?>
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-start gap-3 animate-fadeInUp">
                    <svg class="h-5 w-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm text-emerald-800 font-medium"><?= session()->getFlashdata('success') ?></p>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl flex items-start gap-3 animate-fadeInUp">
                    <svg class="h-5 w-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm text-red-800 font-medium"><?= session()->getFlashdata('error') ?></p>
                </div>
            <?php endif; ?>

            <?php if(!empty($keranjang)): ?>
            <div class="grid lg:grid-cols-3 gap-6">
                
                <!-- LEFT COLUMN - ITEMS -->
                <div class="lg:col-span-2 space-y-4">
<!-- ===================== -->
<!-- VOUCHER SECTION -->
<!-- ===================== -->
<div class="pt-4 border-t border-slate-200">
    <h4 class="font-bold text-slate-800 mb-3 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
        </svg>
        Gunakan Voucher
    </h4>

    <?php if (!empty($voucher) && count($voucher) > 0): ?>
        <div class="space-y-2 max-h-64 overflow-y-auto">
            <?php foreach ($voucher as $v): ?>
                <?php
                    // Tentukan badge color berdasarkan tipe diskon
                    $badgeColor = $v['discount_type'] === 'percent' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800';
                    
                    // Format diskon
                    $discountText = $v['discount_type'] === 'percent' 
                        ? $v['discount_value'] . '%' 
                        : 'Rp ' . number_format($v['discount_value'], 0, ',', '.');
                    
                    // Cek apakah memenuhi minimal belanja
                    $isEligible = $total >= $v['min_purchase'];
                ?>
                <label class="flex items-start gap-3 p-3 border <?= $isEligible ? 'border-slate-200 hover:border-emerald-400 cursor-pointer' : 'border-red-200 bg-red-50 cursor-not-allowed opacity-60' ?> rounded-xl transition <?= !$isEligible ? 'pointer-events-none' : '' ?>">
                    <input
                        type="radio"
                        name="voucher"
                        class="mt-1 voucher-radio"
                        data-id="<?= $v['id'] ?>"
                        data-type="<?= $v['discount_type'] ?>"
                        data-value="<?= $v['discount_value'] ?>"
                        data-max="<?= $v['max_discount'] ?? 0 ?>"
                        data-min="<?= $v['min_purchase'] ?>"
                        <?= !$isEligible ? 'disabled' : '' ?>
                    >

                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <p class="font-bold text-slate-800">
                                <?= esc($v['name']) ?>
                            </p>
                            <span class="<?= $badgeColor ?> text-xs font-semibold px-2 py-0.5 rounded">
                                <?= $discountText ?>
                            </span>
                        </div>
                        <p class="text-sm text-slate-600 mb-1">
                            <?= esc($v['description']) ?>
                        </p>
                        <div class="flex items-center gap-3 text-xs">
                            <span class="<?= $isEligible ? 'text-emerald-600' : 'text-red-600' ?> font-semibold">
                                Min. belanja: Rp <?= number_format($v['min_purchase'], 0, ',', '.') ?>
                            </span>
                            <?php if ($v['max_discount']): ?>
                                <span class="text-slate-500">
                                    Max. potongan: Rp <?= number_format($v['max_discount'], 0, ',', '.') ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <?php if (!$isEligible): ?>
                            <p class="text-xs text-red-600 mt-1 font-medium">
                                ⚠️ Belanja minimal Rp <?= number_format($v['min_purchase'] - $total, 0, ',', '.') ?> lagi untuk menggunakan voucher ini
                            </p>
                        <?php endif; ?>
                    </div>
                </label>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-slate-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            <p class="text-sm text-slate-500">Tidak ada voucher tersedia saat ini</p>
        </div>
    <?php endif; ?>
</div>

<!-- POTONGAN -->
<div class="flex justify-between text-sm mt-4">
    <span class="text-red-500 font-semibold">Potongan Voucher</span>
    <span class="font-semibold text-red-500" id="voucherDiscount">
        Rp 0
    </span>
</div>


                    <!-- CART ITEMS -->
                    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden animate-fadeInUp" style="animation-delay: 0.1s;">
                        <div class="divide-y divide-slate-200">
                            <?php $total = 0; ?>
                            <?php foreach($keranjang as $index => $k): ?>
                            <?php $subtotal = $k['harga'] * $k['jumlah']; $total += $subtotal; ?>
                            <div class="p-5 card-item" style="animation-delay: <?= 0.2 + ($index * 0.05) ?>s;">
                                <div class="flex items-center gap-4">
                                    <!-- IMAGE -->
                                    <div class="flex-shrink-0 w-20 h-20 bg-gradient-to-br from-slate-50 to-slate-100 rounded-xl overflow-hidden shadow-sm flex items-center justify-center">
                                        <?php if (!empty($k['foto'])): ?>
                                            <img src="/uploads/menu/<?= $k['foto'] ?>" alt="<?= $k['nama_menu'] ?>" class="max-w-full max-h-full object-contain">
                                        <?php else: ?>
                                            <div class="w-full h-full flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                                </svg>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- DETAILS -->
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-bold text-slate-800 text-lg mb-1 truncate"><?= $k['nama_menu'] ?></h4>
                                        <div class="flex items-center gap-4 text-sm mb-3">
                                            <div class="flex items-center gap-2 text-slate-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                                </svg>
                                                <span class="font-semibold">Rp <?= number_format($k['harga']) ?></span>
                                            </div>
                                        </div>
                                        <!-- Quantity Controls -->
                                        <div class="flex items-center gap-3">
                                            <span class="text-xs text-slate-600 font-medium">Jumlah:</span>
                                            <div class="flex items-center gap-2 bg-slate-100 rounded-lg p-1">
                                                <button 
                                                    type="button"
                                                    onclick="updateQuantity(<?= $k['id_keranjang'] ?>, <?= $k['jumlah'] ?>, -1, <?= $k['harga'] ?>)"
                                                    class="w-8 h-8 flex items-center justify-center bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-600 rounded-md transition-all shadow-sm hover:shadow font-bold text-lg"
                                                    title="Kurangi"
                                                >
                                                    −
                                                </button>
                                                <span 
                                                    id="qty-<?= $k['id_keranjang'] ?>" 
                                                    class="w-12 text-center font-bold text-slate-800"
                                                ><?= $k['jumlah'] ?></span>
                                                <button 
                                                    type="button"
                                                    onclick="updateQuantity(<?= $k['id_keranjang'] ?>, <?= $k['jumlah'] ?>, 1, <?= $k['harga'] ?>)"
                                                    class="w-8 h-8 flex items-center justify-center bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-600 rounded-md transition-all shadow-sm hover:shadow font-bold text-lg"
                                                    title="Tambah"
                                                >
                                                    +
                                                </button>
                                            </div>
                                            <span class="text-xs text-slate-500">porsi</span>
                                        </div>
                                    </div>

                                    <!-- SUBTOTAL -->
                                    <div class="text-right flex-shrink-0">
                                        <p class="text-xs text-slate-500 mb-1">Subtotal</p>
                                        <p 
                                            id="subtotal-<?= $k['id_keranjang'] ?>"
                                            class="text-xl font-bold text-emerald-600"
                                        >Rp <?= number_format($subtotal) ?></p>
                                    </div>
                                    
                                    <!-- DELETE BUTTON -->
                                    <div class="flex flex-col items-center flex-shrink-0">
                                        <button type="button"
                                                onclick="showDeleteModal('<?= $k['id_keranjang'] ?>', '<?= htmlspecialchars($k['nama_menu'], ENT_QUOTES) ?>')"
                                                class="w-10 h-10 bg-red-50 hover:bg-red-100 text-red-500 hover:text-red-600 rounded-xl flex items-center justify-center transition-all duration-200 group"
                                                title="Hapus item">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                        <span class="text-xs text-gray-400 mt-1">Hapus</span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN - SUMMARY -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24">
                        
                        <!-- ORDER SUMMARY -->
                        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden animate-slideInRight">
                            
                            <!-- SUMMARY HEADER -->
                            <div class="bg-gradient-to-r from-slate-700 to-slate-600 px-6 py-5">
                                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    Ringkasan Pesanan
                                </h3>
                            </div>

                            <div class="p-6 space-y-4">
                                <!-- ITEMS COUNT -->
                                <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                                    <span class="text-slate-600 flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                        Total Item
                                    </span>
                                    <span class="font-semibold text-slate-800"><?= count($keranjang) ?> item</span>
                                </div>

                                <!-- SUBTOTAL -->
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-600">Subtotal</span>
                                    <span class="font-semibold text-slate-800">Rp <?= number_format($total) ?></span>
                                </div>

      <?php $grandTotal = $total; ?>

<div class="pt-4 border-t-2 border-slate-200">
    <div class="flex items-center justify-between mb-1">
        <span class="text-lg font-bold text-slate-800">Total Pembayaran</span>
        <span
            class="text-2xl font-bold text-emerald-600"
            id="grandTotal"
            data-original="<?= $grandTotal ?>"
        >
            Rp <?= number_format($grandTotal) ?>
        </span>
    </div>
    <p class="text-xs text-slate-500">Sudah termasuk pajak</p>
</div>

                                <!-- CHECKOUT BUTTON -->
                                <form action="/pembeli/checkout/proses" method="post" class="pt-4" onsubmit="return validateCheckoutForm()">
                                    <?= csrf_field() ?>
                                    <!-- Hidden input untuk menyimpan ID keranjang yang dipilih -->
                                    <?php foreach($keranjang as $k): ?>
                                        <input type="hidden" name="selected_items[]" value="<?= $k['id_keranjang'] ?>" class="checkout-item-input">
                                    <?php endforeach; ?>
                                    <input type="hidden" name="voucher_id" id="voucherId">
<input type="hidden" name="potongan_voucher" id="potonganVoucher">
                                    <button type="submit" class="w-full bg-gradient-to-r from-emerald-600 to-emerald-500 text-white py-4 rounded-xl font-bold hover:from-emerald-700 hover:to-emerald-600 transition-all shadow-lg hover:shadow-xl transform hover:scale-[1.02] flex items-center justify-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Proses Checkout
                                    </button>
                                </form>
                                
                                <!-- ADD MORE ITEMS BUTTON -->
                                <a href="/pembeli/menu" class="w-full bg-white border-2 border-emerald-500 text-emerald-600 py-3.5 rounded-xl font-bold hover:bg-emerald-50 transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 group transform hover:scale-[1.02]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:rotate-90 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Tambah Menu Lagi
                                </a>

                                <!-- INFO -->
                                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex gap-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-xs text-blue-700">Pesanan akan diproses setelah pembayaran dikonfirmasi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <?php else: ?>
                <!-- EMPTY STATE -->
                <div class="bg-white rounded-2xl shadow-sm p-12 text-center animate-fadeInUp">
                    <div class="mx-auto w-32 h-32 bg-gradient-to-br from-emerald-100 to-emerald-50 rounded-full flex items-center justify-center mb-6 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-2">Keranjang Kosong</h3>
                    <p class="text-slate-600 mb-8 text-lg">Yuk, mulai belanja dan tambahkan menu favorit Anda!</p>
                    <a href="/pembeli/menu" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-emerald-600 to-emerald-500 text-white font-bold text-lg rounded-xl hover:from-emerald-700 hover:to-emerald-600 transition-all shadow-xl hover:shadow-2xl transform hover:scale-105 group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 group-hover:rotate-12 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        <span>Mulai Belanja Sekarang</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            <?php endif; ?>

        </main>
    </div>

</div>

<!-- Custom Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 hidden opacity-0 transition-opacity duration-300">
    <div id="deleteModalContent" class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 transform scale-90 transition-all duration-300">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-red-500 to-red-600 p-6 rounded-t-2xl">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">Konfirmasi Hapus Item</h3>
                    <p class="text-red-100 text-sm">Tindakan ini tidak dapat dibatalkan</p>
                </div>
            </div>
        </div>
        
        <!-- Modal Body -->
        <div class="p-6">
            <div class="mb-6">
                <div class="flex items-start gap-3 p-4 bg-red-50 border border-red-100 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div>
                        <p class="text-gray-800 font-semibold mb-1">Hapus item ini dari keranjang?</p>
                        <p class="text-gray-600 text-sm" id="deleteItemName">Menu yang dipilih akan dihapus dari keranjang belanja Anda.</p>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex gap-3">
                <button type="button" 
                        onclick="closeDeleteModal()"
                        class="flex-1 px-6 py-3.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all duration-200 flex items-center justify-center gap-2 group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Batal</span>
                </button>
                <button type="button"
                        id="confirmDeleteBtn"
                        onclick="confirmDelete()"
                        class="flex-1 px-6 py-3.5 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-bold rounded-xl transition-all duration-200 flex items-center justify-center gap-2 shadow-lg hover:shadow-xl group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>Ya, Hapus</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Delete Modal Functions
let deleteItemId = null;

function showDeleteModal(itemId, itemName) {
    deleteItemId = itemId;
    const modal = document.getElementById('deleteModal');
    const modalContent = document.getElementById('deleteModalContent');
    const itemNameEl = document.getElementById('deleteItemName');
    
    // Update item name
    itemNameEl.innerHTML = `<span class="font-bold text-red-600">"${itemName}"</span> akan dihapus dari keranjang belanja Anda.`;
    
    // Show modal with animation
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    // Trigger animation
    setTimeout(() => {
        modal.classList.remove('opacity-0');
        modalContent.classList.remove('scale-90');
        modalContent.classList.add('scale-100');
    }, 10);
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    const modalContent = document.getElementById('deleteModalContent');
    
    // Hide with animation
    modal.classList.add('opacity-0');
    modalContent.classList.remove('scale-100');
    modalContent.classList.add('scale-90');
    
    setTimeout(() => {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
        deleteItemId = null;
    }, 300);
}

function confirmDelete() {
    if (deleteItemId) {
        // Show loading or redirect
        window.location.href = '/pembeli/keranjang/hapus/' + deleteItemId;
    }
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    const modal = document.getElementById('deleteModal');
    if (e.target === modal) {
        closeDeleteModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('deleteModal');
        if (!modal.classList.contains('hidden')) {
            closeDeleteModal();
        }
    }
});

// Update quantity function
function updateQuantity(idKeranjang, currentQty, change, harga) {
    const newQty = currentQty + change;
    
    // Jangan izinkan kuantitas kurang dari 1
    if (newQty < 1) {
        // Get item name from DOM
        const itemCard = document.querySelector(`#qty-${idKeranjang}`).closest('.card-item');
        const itemName = itemCard.querySelector('h4').textContent;
        showDeleteModal(idKeranjang, itemName);
        return;
    }
    
    // Show loading state
    const qtyElement = document.getElementById('qty-' + idKeranjang);
    const originalQty = qtyElement.textContent;
    qtyElement.textContent = '...';
    
    // Send AJAX request
    fetch('/pembeli/keranjang/update/' + idKeranjang, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'jumlah=' + newQty + '&<?= csrf_token() ?>=<?= csrf_hash() ?>'
    })
    .then(response => response.text())
    .then(data => {
        // Update quantity display
        qtyElement.textContent = newQty;
        
        // Update subtotal
        const newSubtotal = harga * newQty;
        const subtotalElement = document.getElementById('subtotal-' + idKeranjang);
        subtotalElement.textContent = 'Rp ' + newSubtotal.toLocaleString('id-ID');
        
        // Recalculate total
        recalculateTotal();
        
        // Update onclick handlers with new quantity
        const buttons = document.querySelectorAll(`button[onclick*="${idKeranjang}"]`);
        buttons.forEach(button => {
            const onclick = button.getAttribute('onclick');
            const updatedOnclick = onclick.replace(/,\s*\d+\s*,/, ', ' + newQty + ', ');
            button.setAttribute('onclick', updatedOnclick);
        });
    })
    .catch(error => {
        console.error('Error:', error);
        qtyElement.textContent = originalQty;
        alert('Gagal mengupdate jumlah. Silakan coba lagi.');
    });
}

// Recalculate total
function recalculateTotal() {
    let total = 0;
    
    // Sum all subtotals
    document.querySelectorAll('[id^="subtotal-"]').forEach(element => {
        const subtotalText = element.textContent.replace(/[^\d]/g, '');
        total += parseInt(subtotalText) || 0;
    });
    
    // Update subtotal display
    const subtotalDisplays = document.querySelectorAll('.flex.items-center.justify-between .font-semibold.text-slate-800');
    subtotalDisplays.forEach(el => {
        if (el.textContent.includes('Rp') && el.previousElementSibling?.textContent === 'Subtotal') {
            el.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
    });
    
    // Update grand total
    const grandTotalElement = document.getElementById('grandTotal');
    if (grandTotalElement) {
        grandTotalElement.dataset.original = total;
        
        // Check if voucher is applied
        const voucherDiscountElement = document.getElementById('voucherDiscount');
        let discount = 0;
        
        if (voucherDiscountElement) {
            const discountText = voucherDiscountElement.textContent.replace(/[^\d]/g, '');
            discount = parseInt(discountText) || 0;
        }
        
        const finalTotal = Math.max(0, total - discount);
        grandTotalElement.textContent = 'Rp ' + finalTotal.toLocaleString('id-ID');
    }
}

// Validate checkout form before submission
function validateCheckoutForm() {
    const items = document.querySelectorAll('.checkout-item-input');
    
    console.log('Validating checkout form...');
    console.log('Number of items:', items.length);
    
    if (items.length === 0) {
        alert('Tidak ada item dalam keranjang. Silakan tambah menu terlebih dahulu.');
        return false;
    }
    
    // Log items for debugging
    items.forEach((item, index) => {
        console.log(`Item ${index + 1}:`, item.value);
    });
    
    console.log('Form validation passed. Submitting...');
    return true;
}

document.addEventListener('DOMContentLoaded', function() {
    const voucherRadios = document.querySelectorAll('.voucher-radio');
    const totalEl = document.getElementById('grandTotal');
    
    // Debug: Log initial state
    console.log('Page loaded, total element:', totalEl);
    console.log('Original total:', totalEl ? totalEl.dataset.original : 'not found');
    
    voucherRadios.forEach(radio => {
        radio.addEventListener('change', function () {
            // Cek jika radio disabled, jangan proses
            if (this.disabled) {
                this.checked = false;
                return;
            }
            
            if (!totalEl) {
                console.error('Total element not found!');
                return;
            }
            
            const originalTotal = parseInt(totalEl.dataset.original);
            console.log('Original total (parsed):', originalTotal);

            const type = this.dataset.type;
            const value = parseFloat(this.dataset.value);
            const max = parseInt(this.dataset.max) || 0;
            const min = parseFloat(this.dataset.min);
            const voucherId = this.dataset.id;
            
            console.log('Voucher data:', { type, value, max, min, voucherId });

            let discount = 0;

            // Validasi minimum belanja
            if (originalTotal >= min) {
                if (type === 'percent') {
                    // Hitung diskon persen
                    discount = Math.floor(originalTotal * value / 100);
                    
                    // Batasi dengan maksimal diskon jika ada
                    if (max > 0 && discount > max) {
                        discount = max;
                    }
                } else if (type === 'nominal') {
                    // Diskon nominal langsung
                    discount = value;
                }
                
                console.log('Discount calculated:', discount);
            } else {
                alert('Belanja minimal Rp ' + min.toLocaleString('id-ID') + ' untuk menggunakan voucher ini');
                this.checked = false;
                return;
            }

            const finalTotal = Math.max(0, originalTotal - discount);

            // Update UI
            const discountEl = document.getElementById('voucherDiscount');
            if (discountEl) {
                discountEl.innerText = '- Rp ' + discount.toLocaleString('id-ID');
            }

            totalEl.innerText = 'Rp ' + finalTotal.toLocaleString('id-ID');

            // Update hidden inputs
            const voucherIdInput = document.getElementById('voucherId');
            const potonganInput = document.getElementById('potonganVoucher');
            
            if (voucherIdInput) voucherIdInput.value = voucherId;
            if (potonganInput) potonganInput.value = discount;
            
            // Log untuk debugging
            console.log('Voucher Applied:', {
                id: voucherId,
                type: type,
                value: value,
                discount: discount,
                originalTotal: originalTotal,
                finalTotal: finalTotal
            });
        });
    });
    
    // Reset voucher option
    const resetVoucher = () => {
        const totalEl = document.getElementById('grandTotal');
        const originalTotal = parseInt(totalEl.dataset.original);
        
        totalEl.innerText = 'Rp ' + originalTotal.toLocaleString('id-ID');
        document.getElementById('voucherDiscount').innerText = 'Rp 0';
        
        const voucherIdInput = document.getElementById('voucherId');
        const potonganInput = document.getElementById('potonganVoucher');
        
        if (voucherIdInput) voucherIdInput.value = '';
        if (potonganInput) potonganInput.value = '0';
        
        voucherRadios.forEach(r => r.checked = false);
    };
    
    // Buat button untuk reset voucher jika diperlukan
    window.resetVoucher = resetVoucher;
});
</script>

</body>
</html>

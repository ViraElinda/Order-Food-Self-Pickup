<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Menu Makanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .card-menu {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-menu:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }
        .menu-image {
            transition: transform 0.4s ease;
        }
        .card-menu:hover .menu-image {
            transform: scale(1.05);
        }
        .badge-new {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }
        .btn-qty {
            transition: all 0.2s ease;
        }
        .btn-qty:active {
            transform: scale(0.95);
        }
        
        /* Toast Animation */
        .toast {
            transform: translateX(100%);
            transition: transform 0.3s ease-in-out;
        }
        .toast.show {
            transform: translateX(0);
        }
        
        /* Cart badge animation */
        .cart-badge {
            animation: bounceIn 0.5s ease-out;
        }
        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }
        
        /* Loading button animation */
        .btn-loading {
            position: relative;
            pointer-events: none;
        }
        .btn-loading::after {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            margin: auto;
            border: 2px solid transparent;
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Menu card success animation */
        .menu-card-success {
            transform: scale(1.02) !important;
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3) !important;
            transition: all 0.3s ease-in-out !important;
        }
        
        /* Cart pulse animation */
        @keyframes cartPulse {
            0% { transform: scale(1); background-color: rgba(16, 185, 129, 0.1); }
            50% { transform: scale(1.1); background-color: rgba(16, 185, 129, 0.2); }
            100% { transform: scale(1); background-color: rgba(16, 185, 129, 0.1); }
        }
        
        /* Sticky cart animations */
        .sticky-cart-show {
            transform: translateY(0) !important;
        }
        .sticky-cart-pulse {
            animation: stickyPulse 0.6s ease-in-out;
        }
        @keyframes stickyPulse {
            0% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-4px) scale(1.02); }
            100% { transform: translateY(0) scale(1); }
        }
        
        /* Add bottom padding to content when sticky cart is visible */
        .content-with-cart {
            padding-bottom: 120px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 640px) {
            #sticky-cart .px-6 {
                padding-left: 1rem;
                padding-right: 1rem;
            }
            #sticky-cart-items {
                max-width: 120px;
            }
        }
    </style>
</head>
<body class="bg-gray-50">

<!-- Toast Notification Container -->
<div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2">
    <!-- Toasts will be inserted here -->
</div>

<!-- Sticky Bottom Cart Summary -->
<div id="sticky-cart" class="fixed bottom-0 left-0 right-0 z-40 transform translate-y-full transition-transform duration-300 lg:left-64">
    <div class="bg-emerald-600 text-white mx-4 mb-4 rounded-2xl shadow-2xl overflow-hidden">
        <div class="px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Left: Items Info -->
                <div class="flex items-center gap-3">
                    <div class="bg-white/20 p-2 rounded-xl">
                        <i class="fas fa-shopping-cart text-lg"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span id="sticky-cart-count" class="font-bold text-lg">0 item</span>
                        </div>
                        <div id="sticky-cart-items" class="text-sm text-white/90 truncate max-w-48">
                            <!-- Item names will be shown here -->
                        </div>
                    </div>
                </div>
                
                <!-- Right: Total & Action -->
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <div class="text-sm text-white/90">Total</div>
                        <div id="sticky-cart-total" class="font-bold text-xl">Rp 0</div>
                    </div>
                    <a href="/pembeli/checkout" class="bg-white text-emerald-600 px-6 py-3 rounded-xl font-bold hover:bg-gray-50 transition shadow-lg flex items-center gap-2">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="hidden sm:inline">Checkout Sekarang</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="flex min-h-screen">

    <?= view('_sidebar') ?>

    <div class="flex-1 flex flex-col ml-0 lg:ml-64">
        
        <!-- HEADER -->
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="bg-emerald-100 p-2 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-800">Menu Makanan</h1>
                                <p class="text-sm text-gray-500 mt-0.5">Jelajahi berbagai pilihan menu lezat</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <!-- Cart Counter -->
                        <a href="/pembeli/checkout" class="relative p-3 bg-emerald-50 hover:bg-emerald-100 rounded-xl transition-colors group">
                            <i class="fas fa-shopping-cart text-emerald-600 text-lg group-hover:text-emerald-700"></i>
                            <span id="cart-counter" 
                                  class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-6 h-6 flex items-center justify-center font-bold cart-badge hidden">
                                0
                            </span>
                        </a>
                        
                        <!-- User Info -->
                        <div class="text-sm text-gray-600">
                            <span class="font-medium text-gray-800"><?= session('nama') ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 py-8 w-full">

          

            <!-- SEARCH AND FILTER SECTION -->
            <div class="mb-8 bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Search Input -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Cari Menu</label>
                        <div class="relative">
                            <input type="text" 
                                   id="searchInput" 
                                   placeholder="Cari menu makanan..."
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" 
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select id="categoryFilter" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                            <option value="all" <?= ($selected_kategori ?? 'all') == 'all' ? 'selected' : '' ?>>Semua Kategori</option>
                            <option value="makanan" <?= ($selected_kategori ?? '') == 'makanan' ? 'selected' : '' ?>>Makanan</option>
                            <option value="minuman" <?= ($selected_kategori ?? '') == 'minuman' ? 'selected' : '' ?>>Minuman</option>
                            <option value="snack" <?= ($selected_kategori ?? '') == 'snack' ? 'selected' : '' ?>>Snack/Cemilan</option>
                            <option value="dessert" <?= ($selected_kategori ?? '') == 'dessert' ? 'selected' : '' ?>>Dessert</option>
                        </select>
                    </div>

                    <!-- Price Range Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rentang Harga</label>
                        <select id="priceFilter" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                            <option value="all">Semua Harga</option>
                            <option value="low">Rp 0 - 25,000</option>
                            <option value="medium">Rp 25,000 - 50,000</option>
                            <option value="high">Rp 50,000+</option>
                        </select>
                    </div>
                </div>

                <!-- Active Filters and Reset Button -->
                <div class="mt-4 flex items-center justify-between">
                    <div class="flex items-center gap-2" id="activeFilters">
                        <!-- Active filters will appear here -->
                    </div>
                    <button id="resetFilters" 
                            class="px-4 py-2 text-sm text-emerald-600 hover:text-emerald-800 hover:bg-emerald-50 rounded-lg transition">
                        Reset Filter
                    </button>
                </div>
            </div>

            <!-- QUICK CATEGORY FILTERS -->
            <div class="mb-6 flex flex-wrap gap-2">
                <a href="?kategori=all" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all <?= ($selected_kategori ?? 'all') == 'all' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
                    Semua
                </a>
                <a href="?kategori=makanan" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all <?= ($selected_kategori ?? '') == 'makanan' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
                    Makanan
                </a>
                <a href="?kategori=minuman" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all <?= ($selected_kategori ?? '') == 'minuman' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
                    Minuman
                </a>
                <a href="?kategori=snack" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all <?= ($selected_kategori ?? '') == 'snack' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
                    Snack
                </a>
                <a href="?kategori=dessert" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all <?= ($selected_kategori ?? '') == 'dessert' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
                    Dessert
                </a>
            </div>

            <!-- MENU GRID -->
            <?php if (empty($menu)): ?>
                <div class="bg-white rounded-2xl shadow-sm p-12 text-center">
                    <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Menu Tersedia</h3>
                    <p class="text-gray-500">Menu sedang dalam proses penyiapan</p>
                </div>
            <?php else: ?>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="menuGrid">

                <?php foreach ($menu as $index => $m): ?>
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden card-menu border border-gray-100 menu-item"
                     data-name="<?= strtolower($m['nama_menu']) ?>"
                     data-category="<?= strtolower($m['kategori'] ?? 'makanan') ?>"
                     data-price="<?= $m['harga'] ?>"
                     data-status="<?= $m['status_tersedia'] ?>">
                     
                    <!-- IMAGE WRAPPER -->
                    <div class="relative overflow-hidden bg-gradient-to-br from-slate-50 to-slate-100 h-64">
                        <?php if (!empty($m['foto'])): ?>
                            <img src="/uploads/menu/<?= $m['foto'] ?>" 
                                 alt="<?= $m['nama_menu'] ?>"
                                 class="w-full h-full object-contain transition-transform duration-300 hover:scale-105">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-emerald-100 to-emerald-50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                        <?php endif; ?>
                        
                        <!-- NEW BADGE -->
                        <?php if ($index < 3): ?>
                        <div class="absolute top-3 left-3">
                            <span class="badge-new bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                                BARU
                            </span>
                        </div>
                        <?php endif; ?>
                        
                        <!-- STATUS BADGE -->
                        <?php if ($m['status_tersedia'] === 'habis'): ?>
                        <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                            <div class="text-center">
                                <span class="bg-red-500 text-white text-lg font-bold px-6 py-3 rounded-full shadow-2xl inline-block">
                                    STOK HABIS
                                </span>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- CONTENT -->
                    <div class="p-5">
                        <div class="mb-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="px-2 py-1 bg-emerald-100 text-emerald-800 text-xs font-medium rounded">
                                    <?= ucfirst($m['kategori'] ?? 'Makanan') ?>
                                </span>
                                <?php if ($m['status_tersedia'] === 'tersedia'): ?>
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded">
                                    Tersedia
                                </span>
                                <?php else: ?>
                                <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-medium rounded">
                                    Habis
                                </span>
                                <?php endif; ?>
                            </div>
                            <h3 class="font-bold text-lg text-gray-800 mb-2 line-clamp-1 menu-name"><?= $m['nama_menu'] ?></h3>
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <p class="text-2xl font-bold text-emerald-600 menu-price">Rp <?= number_format($m['harga']) ?></p>
                                    <p class="text-xs text-gray-500">per porsi</p>
                                </div>
                                <div class="flex items-center gap-1 text-yellow-400">
                                    <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    <span class="text-sm font-semibold text-gray-700">4.8</span>
                                </div>
                            </div>
                        </div>

                        <!-- ADD TO CART FORM -->
                        <?php if ($m['status_tersedia'] === 'tersedia'): ?>
                        <form class="add-to-cart-form space-y-3" data-menu-id="<?= $m['id_menu'] ?>" data-menu-name="<?= htmlspecialchars($m['nama_menu']) ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id_menu" value="<?= $m['id_menu'] ?>">

                            <!-- QUANTITY SELECTOR -->
                            <div class="flex items-center justify-center gap-3 bg-gray-50 rounded-lg p-2">
                                <button type="button" onclick="ubahJumlah(-1,'jumlah-<?= $m['id_menu'] ?>')"
                                        class="btn-qty w-10 h-10 bg-white hover:bg-emerald-50 text-gray-700 hover:text-emerald-600 border border-gray-200 rounded-lg font-bold shadow-sm">
                                    <i class="fas fa-minus"></i>
                                </button>

                                <input type="number" name="jumlah" id="jumlah-<?= $m['id_menu'] ?>" value="1" min="1"
                                       class="w-16 text-center border-0 bg-transparent text-lg font-bold text-gray-800 focus:outline-none">

                                <button type="button" onclick="ubahJumlah(1,'jumlah-<?= $m['id_menu'] ?>')"
                                        class="btn-qty w-10 h-10 bg-white hover:bg-emerald-50 text-gray-700 hover:text-emerald-600 border border-gray-200 rounded-lg font-bold shadow-sm">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>

                            <!-- ADD BUTTON -->
                            <button type="submit"
                                    class="add-to-cart-btn w-full bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-700 hover:to-emerald-600 text-white rounded-xl py-3 font-bold transition shadow-lg hover:shadow-xl transform hover:scale-[1.02] flex items-center justify-center gap-2">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="btn-text">Tambah ke Keranjang</span>
                            </button>
                        </form>
                        <?php else: ?>
                        <!-- DISABLED BUTTON FOR OUT OF STOCK -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-center gap-3 bg-gray-100 rounded-lg p-2 opacity-50">
                                <button type="button" disabled
                                        class="w-10 h-10 bg-gray-200 text-gray-400 border border-gray-300 rounded-lg font-bold cursor-not-allowed">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                    </svg>
                                </button>
                                <input type="number" value="0" disabled
                                       class="w-16 text-center border-0 bg-transparent text-lg font-bold text-gray-400 cursor-not-allowed">
                                <button type="button" disabled
                                        class="w-10 h-10 bg-gray-200 text-gray-400 border border-gray-300 rounded-lg font-bold cursor-not-allowed">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </div>
                            <button disabled
                                    class="w-full bg-gray-300 text-gray-500 rounded-xl py-3 font-bold cursor-not-allowed flex items-center justify-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Stok Habis
                            </button>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>

            <!-- NO RESULTS MESSAGE -->
            <div id="noResults" class="hidden bg-white rounded-2xl shadow-sm p-12 text-center">
                <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Menu Tidak Ditemukan</h3>
                <p class="text-gray-500">Coba ubah kata kunci atau filter pencarian</p>
            </div>
            <?php endif; ?>

        </main>
    </div>

</div>

<script>
function ubahJumlah(nilai, id) {
    const input = document.getElementById(id);
    let val = parseInt(input.value) || 1;
    val += nilai;
    if (val < 1) val = 1;
    input.value = val;
}

// Filter functionality (client-side)
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const priceFilter = document.getElementById('priceFilter');
    const resetButton = document.getElementById('resetFilters');
    const activeFiltersDiv = document.getElementById('activeFilters');
    const menuItems = document.querySelectorAll('.menu-item');
    const menuGrid = document.getElementById('menuGrid');
    const noResults = document.getElementById('noResults');

    // Preselect category from URL
    const urlParams = new URLSearchParams(window.location.search);
    const urlCategory = urlParams.get('kategori');
    if (urlCategory && categoryFilter) {
        categoryFilter.value = urlCategory;
    }

    function updateActiveFilters() {
        activeFiltersDiv.innerHTML = '';
        const filters = [];

        if (searchInput.value) {
            filters.push(`<span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full flex items-center gap-1">
                            <span>Cari: "${searchInput.value}"</span>
                            <button onclick="clearSearch()" class="text-blue-600 hover:text-blue-800">&times;</button>
                         </span>`);
        }

        if (categoryFilter.value !== 'all') {
            const categoryText = categoryFilter.options[categoryFilter.selectedIndex].text;
            filters.push(`<span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs rounded-full flex items-center gap-1">
                            <span>Kategori: ${categoryText}</span>
                            <button onclick="clearCategory()" class="text-emerald-600 hover:text-emerald-800">&times;</button>
                         </span>`);
        }

        if (priceFilter.value !== 'all') {
            const priceText = priceFilter.options[priceFilter.selectedIndex].text;
            filters.push(`<span class="px-3 py-1 bg-purple-100 text-purple-800 text-xs rounded-full flex items-center gap-1">
                            <span>Harga: ${priceText}</span>
                            <button onclick="clearPrice()" class="text-purple-600 hover:text-purple-800">&times;</button>
                         </span>`);
        }

        activeFiltersDiv.innerHTML = filters.join('');
    }

    function filterMenu() {
        let visibleCount = 0;
        const searchTerm = searchInput.value.toLowerCase();
        const category = categoryFilter.value;
        const priceRange = priceFilter.value;

        menuItems.forEach(item => {
            const name = item.dataset.name;
            const itemCategory = item.dataset.category;
            const price = parseInt(item.dataset.price);

            let matchesSearch = !searchTerm || name.includes(searchTerm);
            let matchesCategory = category === 'all' || itemCategory === category;
            let matchesPrice = true;

            if (priceRange !== 'all') {
                if (priceRange === 'low') matchesPrice = price <= 25000;
                else if (priceRange === 'medium') matchesPrice = price > 25000 && price <= 50000;
                else if (priceRange === 'high') matchesPrice = price > 50000;
            }

            if (matchesSearch && matchesCategory && matchesPrice) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        // Show/hide no results message
        if (visibleCount === 0) {
            noResults.classList.remove('hidden');
            menuGrid.classList.add('hidden');
        } else {
            noResults.classList.add('hidden');
            menuGrid.classList.remove('hidden');
        }

        updateActiveFilters();
    }

    // Clear functions
    window.clearSearch = function() {
        searchInput.value = '';
        filterMenu();
    };

    window.clearCategory = function() {
        categoryFilter.value = 'all';
        filterMenu();
    };

    window.clearPrice = function() {
        priceFilter.value = 'all';
        filterMenu();
    };

    // Event listeners
    if (searchInput) searchInput.addEventListener('input', filterMenu);
    if (categoryFilter) categoryFilter.addEventListener('change', filterMenu);
    if (priceFilter) priceFilter.addEventListener('change', filterMenu);
    if (resetButton) resetButton.addEventListener('click', function() {
        searchInput.value = '';
        categoryFilter.value = 'all';
        priceFilter.value = 'all';
        filterMenu();
    });

    // Initialize
    updateActiveFilters();

    // ========================
    // AJAX ADD TO CART SYSTEM
    // ========================
    
    // Toast notification function
    function showToast(message, type = 'success') {
        const toastContainer = document.getElementById('toast-container');
        const toast = document.createElement('div');
        
        const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
        const icon = type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle';
        
        toast.innerHTML = `
            <div class="toast ${bgColor} text-white px-6 py-4 rounded-xl shadow-lg flex items-center gap-3 min-w-80">
                <i class="fas fa-${icon} text-xl"></i>
                <div class="flex-1">
                    <p class="font-semibold">${message}</p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-white/80 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        toastContainer.appendChild(toast);
        
        // Trigger animation
        setTimeout(() => toast.querySelector('.toast').classList.add('show'), 100);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (toast.parentElement) {
                toast.querySelector('.toast').classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }
        }, 5000);
    }
    
    // Update cart counter with enhanced animation
    function updateCartCounter(count) {
        const counter = document.getElementById('cart-counter');
        const cartButton = counter.closest('a');
        
        if (count > 0) {
            // Update header counter
            counter.textContent = count;
            counter.classList.remove('hidden');
            
            // Enhanced bounce animation for cart button
            cartButton.classList.add('animate-pulse');
            counter.classList.remove('cart-badge');
            counter.classList.add('animate-bounce');
            
            setTimeout(() => {
                counter.classList.add('cart-badge');
                counter.classList.remove('animate-bounce');
                cartButton.classList.remove('animate-pulse');
            }, 800);
            
            // Show temporary success glow on cart icon
            cartButton.style.background = 'linear-gradient(45deg, #10b981, #059669)';
            cartButton.style.transform = 'scale(1.1)';
            
            setTimeout(() => {
                cartButton.style.background = '';
                cartButton.style.transform = '';
            }, 1000);
            
        } else {
            counter.classList.add('hidden');
        }
        
        // Update sticky cart
        updateStickyCart();
    }
    
    // Update sticky cart
    function updateStickyCart() {
        fetch('/pembeli/keranjang/items-ajax', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            const stickyCart = document.getElementById('sticky-cart');
            const cartCount = document.getElementById('sticky-cart-count');
            const cartItems = document.getElementById('sticky-cart-items');
            const cartTotal = document.getElementById('sticky-cart-total');
            const mainContent = document.querySelector('main');
            
            if (data.items && data.items.length > 0) {
                // Show sticky cart
                stickyCart.classList.add('sticky-cart-show');
                stickyCart.classList.add('sticky-cart-pulse');
                setTimeout(() => stickyCart.classList.remove('sticky-cart-pulse'), 600);
                
                // Add padding to main content
                if (mainContent) {
                    mainContent.classList.add('content-with-cart');
                }
                
                // Update content
                const itemCount = data.items.reduce((total, item) => total + parseInt(item.jumlah), 0);
                cartCount.textContent = `${itemCount} item${itemCount > 1 ? '' : ''}`;
                
                const itemNames = data.items.slice(0, 2).map(item => item.nama_menu).join(', ');
                const moreItems = data.items.length > 2 ? ` +${data.items.length - 2} lainnya` : '';
                cartItems.textContent = itemNames + moreItems;
                
                cartTotal.textContent = `Rp ${new Intl.NumberFormat('id-ID').format(data.total)}`;
                
            } else {
                // Hide sticky cart
                stickyCart.classList.remove('sticky-cart-show');
                
                // Remove padding from main content
                if (mainContent) {
                    mainContent.classList.remove('content-with-cart');
                }
            }
        })
        .catch(error => {
            console.error('Error loading cart:', error);
        });
    }
    
    // Load initial cart count with better error handling
    function loadCartCount() {
        fetch('/pembeli/keranjang/count', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            updateCartCounter(data.count || 0);
        })
        .catch(error => {
            console.error('Error loading cart count:', error);
            // Silent fail - don't show error toast for initial load
            updateCartCounter(0);
        });
    }
    
    // Handle add to cart form submission (with better event handling)
    document.addEventListener('submit', function(e) {
        if (e.target.classList.contains('add-to-cart-form')) {
            e.preventDefault();
            e.stopPropagation(); // Prevent multiple submissions
            
            const form = e.target;
            const button = form.querySelector('.add-to-cart-btn');
            const buttonText = button.querySelector('.btn-text');
            
            // Prevent double submission
            if (button.disabled) {
                return false;
            }
            
            const menuId = form.dataset.menuId;
            const menuName = form.dataset.menuName;
            const quantity = form.querySelector(`input[name="jumlah"]`).value;
            
            // Show loading state
            button.classList.add('btn-loading');
            buttonText.textContent = 'Menambahkan...';
            button.disabled = true;
            
            const formData = new FormData(form);
            
            fetch('/pembeli/keranjang/tambah-ajax', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                // Check if response is ok
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data); // Debug log
                
                if (data.success) {
                    // Show success toast with more details
                    showToast(`${data.menu_name} berhasil ditambahkan! (${data.quantity} porsi)`, 'success');
                    
                    // Update cart counter
                    updateCartCounter(data.cart_total);
                    
                    // Reset quantity to 1
                    form.querySelector(`input[name="jumlah"]`).value = 1;
                    
                    // Success animation on button
                    button.classList.remove('btn-loading');
                    button.classList.add('bg-green-500');
                    buttonText.innerHTML = '<i class="fas fa-check mr-2"></i>Tersimpan di Keranjang!';
                    
                    // Show additional visual feedback
                    const card = form.closest('.menu-card');
                    if (card) {
                        card.style.transform = 'scale(1.02)';
                        card.style.boxShadow = '0 10px 25px rgba(16, 185, 129, 0.3)';
                    }
                    
                    // Reset button and card animation after 2.5 seconds
                    setTimeout(() => {
                        button.classList.remove('bg-green-500');
                        buttonText.innerHTML = '<i class="fas fa-shopping-cart mr-2"></i>Tambah ke Keranjang';
                        button.disabled = false;
                        
                        // Reset card animation
                        if (card) {
                            card.style.transform = '';
                            card.style.boxShadow = '';
                        }
                    }, 2500);
                    
                } else {
                    // Show error toast
                    showToast(data.message || 'Gagal menambahkan ke keranjang', 'error');
                    
                    // Reset button
                    button.classList.remove('btn-loading');
                    buttonText.textContent = 'Tambah ke Keranjang';
                    button.disabled = false;
                }
            })
            .catch(error => {
                console.error('AJAX Error:', error);
                showToast('Terjadi kesalahan. Silakan coba lagi.', 'error');
                
                // Reset button
                button.classList.remove('btn-loading');
                buttonText.textContent = 'Tambah ke Keranjang';
                button.disabled = false;
            });
            
            return false; // Prevent default form submission
        }
    });
    
    // Load cart count on page load
    loadCartCount();
    filterMenu();
    
    // Show info message on first load (optional - can be removed if not needed)
    setTimeout(() => {
        // Only show if no previous session or first time user
        if (!sessionStorage.getItem('cart_info_shown')) {
            showToast('💡 Tip: Tambahkan menu dan lihat ringkasan pesanan di bawah!', 'info');
            sessionStorage.setItem('cart_info_shown', 'true');
        }
    }, 1500);
});
</script>

</body>
</html>
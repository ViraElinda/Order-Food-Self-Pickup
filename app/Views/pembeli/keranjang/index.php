<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang Saya - Fleet Logistic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', system-ui, -apple-system, sans-serif; 
        }
        .cart-card {
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .cart-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            border-color: #10b981;
        }
        .quantity-btn {
            transition: all 0.2s ease;
        }
        .quantity-btn:hover {
            background-color: #10b981;
            color: white;
        }
        .summary-card {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 1px solid #e2e8f0;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
        @keyframes pulse-success {
            0%, 100% { background-color: #10b981; }
            50% { background-color: #059669; }
        }
        .animate-pulse-success {
            animation: pulse-success 2s ease-in-out infinite;
        }
        #fab-menu {
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        #fab-menu:hover {
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.4);
        }
        #fab-menu:active {
            transform: scale(0.95) !important;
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
<body class="bg-gray-50">

<!-- Loading Overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-gradient-to-br from-emerald-900/80 to-emerald-700/80 backdrop-blur-sm flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 flex flex-col items-center gap-6 shadow-2xl border border-emerald-100 max-w-sm mx-4">
        <div class="relative">
            <div class="w-16 h-16 border-4 border-emerald-200 border-t-emerald-600 rounded-full animate-spin"></div>
            <i class="fas fa-shopping-cart absolute inset-0 m-auto text-emerald-600 text-lg"></i>
        </div>
        <div class="text-center">
            <p class="text-gray-800 font-semibold text-lg mb-1">Memproses Keranjang...</p>
            <p class="text-gray-500 text-sm">Mohon tunggu sebentar</p>
        </div>
    </div>
</div>

<!-- Include Sidebar -->
<?= view('_sidebar') ?>

<div class="min-h-screen bg-gray-50 lg:ml-64">
    <div class="max-w-7xl mx-auto px-4 py-6">
        <!-- Enhanced Breadcrumb -->
        <nav class="mb-6 bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center space-x-2 text-sm">
                <a href="/pembeli" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-emerald-50 hover:text-emerald-600 transition-all text-gray-600">
                    <i class="fas fa-home"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <a href="/pembeli/menu" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-emerald-50 hover:text-emerald-600 transition-all text-gray-600">
                    <i class="fas fa-utensils"></i>
                    <span class="font-medium">Daftar Menu</span>
                </a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <span class="flex items-center gap-2 px-3 py-2 bg-emerald-50 text-emerald-600 font-semibold rounded-lg">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Keranjang Belanja</span>
                </span>
            </div>
        </nav>

        <!-- Header Section -->
        <div class="bg-gradient-to-r from-emerald-600 to-emerald-500 rounded-2xl shadow-xl p-8 mb-8 text-white relative overflow-hidden">
            <!-- Decorative Background -->
            <div class="absolute top-0 right-0 opacity-10">
                <i class="fas fa-shopping-cart" style="font-size: 200px;"></i>
            </div>
            
            <div class="relative z-10">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div class="flex items-center gap-6">
                        <div class="bg-white/20 p-4 rounded-2xl backdrop-blur-sm">
                            <i class="fas fa-shopping-cart text-3xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold mb-2">Keranjang Belanja</h1>
                            <p class="text-emerald-100 text-lg">Kelola dan review pesanan Anda</p>
                            <div class="flex items-center gap-3 mt-3">
                                <a href="/pembeli/menu" class="inline-flex items-center gap-2 px-4 py-2 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-lg text-sm font-medium transition-all">
                                    <i class="fas fa-arrow-left"></i>
                                    <span>Kembali Belanja</span>
                                </a>
                                <a href="/pembeli" class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 hover:bg-white/20 backdrop-blur-sm rounded-lg text-sm font-medium transition-all">
                                    <i class="fas fa-home"></i>
                                    <span>Dashboard</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="bg-white/20 backdrop-blur-sm rounded-xl p-4 shadow-lg">
                            <p class="text-emerald-100 text-sm">Selamat berbelanja,</p>
                            <p class="font-bold text-xl"><?= session('nama') ?? 'Pembeli' ?></p>
                            <div class="flex items-center justify-end mt-2 gap-2">
                                <div class="w-8 h-8 bg-white/30 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-sm"></i>
                                </div>
                                <span class="text-sm text-emerald-100">Member Premium</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php if (empty($keranjang)): ?>
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-br from-gray-50 to-white p-12 text-center">
                <div class="inline-flex items-center justify-center w-32 h-32 bg-gradient-to-br from-emerald-100 to-emerald-50 rounded-full mb-6 shadow-lg">
                    <i class="fas fa-shopping-cart text-5xl text-emerald-500"></i>
                </div>
                <h3 class="text-3xl font-bold text-gray-800 mb-3">Keranjang Belanja Kosong</h3>
                <p class="text-gray-500 mb-8 max-w-md mx-auto leading-relaxed text-lg">
                    Waktunya berbelanja! Jelajahi berbagai menu lezat dan tambahkan favorit Anda ke keranjang.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center max-w-xl mx-auto">
                    <a href="/pembeli/menu" class="gradient-bg text-white px-10 py-4 rounded-xl font-bold text-lg hover:shadow-2xl transition-all duration-300 flex items-center justify-center gap-3 group transform hover:scale-105">
                        <i class="fas fa-utensils text-xl group-hover:rotate-12 transition-transform"></i>
                        <span>Jelajahi Menu</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="/pembeli" class="bg-gray-100 text-gray-700 px-10 py-4 rounded-xl font-semibold text-lg hover:bg-gray-200 transition-all duration-300 flex items-center justify-center gap-3 group">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                
                <!-- Additional Info -->
                <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 max-w-3xl mx-auto">
                    <div class="flex flex-col items-center p-4 bg-emerald-50 rounded-xl">
                        <i class="fas fa-search text-2xl text-emerald-600 mb-2"></i>
                        <h4 class="font-semibold text-gray-800 mb-1">Cari Menu</h4>
                        <p class="text-sm text-gray-600 text-center">Temukan menu favorit Anda</p>
                    </div>
                    <div class="flex flex-col items-center p-4 bg-emerald-50 rounded-xl">
                        <i class="fas fa-cart-plus text-2xl text-emerald-600 mb-2"></i>
                        <h4 class="font-semibold text-gray-800 mb-1">Tambah ke Keranjang</h4>
                        <p class="text-sm text-gray-600 text-center">Pilih dan simpan pesanan</p>
                    </div>
                    <div class="flex flex-col items-center p-4 bg-emerald-50 rounded-xl">
                        <i class="fas fa-check-circle text-2xl text-emerald-600 mb-2"></i>
                        <h4 class="font-semibold text-gray-800 mb-1">Checkout</h4>
                        <p class="text-sm text-gray-600 text-center">Selesaikan pembelian Anda</p>
                    </div>
                </div>
            </div>
        </div>
                        <i class="fas fa-utensils text-lg group-hover:animate-bounce"></i>
                        Mulai Belanja
                    </a>
                    <a href="/pembeli" class="bg-gray-100 text-gray-700 px-8 py-4 rounded-xl font-semibold hover:bg-gray-200 transition-all duration-300 flex items-center justify-center gap-3">
                        <i class="fas fa-home"></i>
                        Kembali ke Dashboard
                    </a>
                </div>  
            </div>
        </div>
        <?php else: ?>
        
        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Cart Items -->
            <div class="lg:col-span-2 space-y-4">
                <?php $total = 0; ?>
                <?php foreach ($keranjang as $index => $k): ?>
                <?php
                    $subtotal = $k['harga'] * $k['jumlah'];
                    $total += $subtotal;
                ?>
                <div class="cart-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                    <!-- Selection Header -->
                    <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-100">
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox"
                                class="checkout-item w-5 h-5 text-emerald-600 rounded-lg border-2 border-gray-300 focus:ring-emerald-500 focus:ring-2 transition-all"
                                data-id="<?= $k['id_keranjang'] ?>"
                                data-subtotal="<?= $subtotal ?>"
                                checked>
                            <span class="ml-3 text-gray-700 font-medium group-hover:text-emerald-600 transition-colors">Pilih untuk checkout</span>
                        </label>
                        <span class="text-sm px-3 py-1 bg-emerald-50 text-emerald-700 rounded-full font-medium">
                            <?= $k['nama_penjual'] ?>
                        </span>
                    </div>
                    
                    <div class="flex items-center gap-6">
                        <!-- Product Image -->
                        <div class="w-24 h-24 bg-gradient-to-br from-gray-100 to-gray-50 rounded-2xl flex items-center justify-center overflow-hidden shadow-inner">
                            <?php if(!empty($k['gambar']) && file_exists('uploads/menu/'.$k['gambar'])): ?>
                                <img src="/uploads/menu/<?= $k['gambar'] ?>" 
                                     class="w-full h-full object-cover rounded-2xl"
                                     alt="<?= $k['nama_menu'] ?>">
                            <?php else: ?>
                                <i class="fas fa-utensils text-gray-400 text-2xl"></i>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Product Info -->
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-lg text-gray-900 mb-2 line-clamp-1"><?= $k['nama_menu'] ?></h3>
                            <div class="flex items-center gap-2 mb-3">
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star text-sm"></i>
                                    <span class="text-sm font-medium text-gray-600 ml-1">4.8</span>
                                </div>
                                <span class="text-gray-300">•</span>
                                <span class="text-sm text-gray-500">Populer</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">Harga per item</p>
                                    <p class="font-bold text-lg text-emerald-600">Rp <?= number_format($k['harga'], 0, ',', '.') ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Quantity Controls -->
                        <div class="flex flex-col items-center gap-4">
                            <div class="text-center">
                                <p class="text-sm text-gray-500 mb-1">Jumlah</p>
                                <div class="flex items-center bg-gray-50 rounded-xl border-2 border-gray-200">
                                    <form method="post" action="/pembeli/keranjang/update/<?= $k['id_keranjang'] ?>" class="inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="jumlah" value="<?= max(1, $k['jumlah'] - 1) ?>">
                                        <button type="submit" 
                                                class="quantity-btn w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-emerald-500 hover:text-white rounded-l-xl transition-all duration-200"
                                                <?= $k['jumlah'] <= 1 ? 'disabled' : '' ?>>
                                            <i class="fas fa-minus text-sm"></i>
                                        </button>
                                    </form>
                                    
                                    <div class="px-4 py-2 bg-white border-x border-gray-200 min-w-[3rem] text-center font-bold text-lg"><?= $k['jumlah'] ?></div>
                                    
                                    <form method="post" action="/pembeli/keranjang/update/<?= $k['id_keranjang'] ?>" class="inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="jumlah" value="<?= $k['jumlah'] + 1 ?>">
                                        <button type="submit" 
                                                class="quantity-btn w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-emerald-500 hover:text-white rounded-r-xl transition-all duration-200">
                                            <i class="fas fa-plus text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            <!-- Subtotal -->
                            <div class="text-center">
                                <p class="text-sm text-gray-500 mb-1">Subtotal</p>
                                <p class="font-bold text-xl text-gray-900">Rp <?= number_format($subtotal, 0, ',', '.') ?></p>
                            </div>
                        </div>
                        
                        <!-- Delete Button -->
                        <div class="flex flex-col items-center">
                            <button type="button"
                                    onclick="showDeleteModal('<?= $k['id_keranjang'] ?>', '<?= htmlspecialchars($k['nama_menu'], ENT_QUOTES) ?>')"
                                    class="w-10 h-10 bg-red-50 hover:bg-red-100 text-red-500 hover:text-red-600 rounded-xl flex items-center justify-center transition-all duration-200 group">
                                <i class="fas fa-trash text-sm group-hover:scale-110 transition-transform"></i>
                            </button>
                            <span class="text-xs text-gray-400 mt-1">Hapus</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Ringkasan Belanja -->
            <div class="summary-card rounded-2xl shadow-xl border border-gray-200 overflow-hidden h-fit sticky top-6">
                <!-- Summary Header -->
                <div class="gradient-bg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold flex items-center gap-3">
                            <i class="fas fa-receipt text-2xl"></i>
                            Ringkasan Pesanan
                        </h3>
                        <div class="bg-white/20 px-3 py-1 rounded-full">
                            <span class="text-sm font-medium" id="selected-count">0 dipilih</span>
                        </div>
                    </div>
                </div>
                
                <!-- Summary Body -->
                <div class="p-6">
                    <!-- Select All -->
                    <div class="flex items-center justify-between mb-6 p-4 bg-emerald-50 rounded-xl border border-emerald-100">
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox" id="select-all" 
                                   class="w-5 h-5 text-emerald-600 rounded-lg border-2 border-emerald-300 focus:ring-emerald-500 focus:ring-2 transition-all">
                            <span class="text-sm font-semibold text-emerald-700 ml-3 group-hover:text-emerald-800 transition-colors">Pilih Semua Item</span>
                        </label>
                        <i class="fas fa-check-circle text-emerald-500 text-lg"></i>
                    </div>
                    
                    <!-- Calculation Details -->
                    <div class="space-y-4 border-b border-gray-200 pb-6 mb-6">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600 flex items-center gap-2">
                                <i class="fas fa-calculator text-sm"></i>
                                Subtotal
                            </span>
                            <span id="checkout-subtotal" class="font-semibold text-lg text-gray-900">Rp 0</span>
                        </div>
                      
                         
                        
                      
                    </div>
                    
                    <!-- Total -->
                    <div class="flex justify-between items-center mb-8 p-4 bg-gradient-to-r from-emerald-50 to-emerald-100 rounded-xl">
                        <span class="font-bold text-lg text-gray-900 flex items-center gap-2">
                            <i class="fas fa-money-bill-wave text-emerald-600"></i>
                            Total Pembayaran
                        </span>
                        <span id="checkout-total" class="font-bold text-2xl text-emerald-600">Rp 0</span>
                    </div>
                    
                    <!-- Checkout Button -->
                    <form action="/pembeli/checkout" method="post" onsubmit="return submitCheckout()">
                        <?= csrf_field() ?>
                        <input type="hidden" name="items" id="checkout-items">
                        <button type="submit" id="checkout-btn" disabled
                                class="w-full gradient-bg text-white py-4 rounded-xl font-bold text-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center gap-3 group disabled:opacity-50 disabled:cursor-not-allowed mb-3">
                            <i class="fas fa-shopping-cart text-xl group-hover:animate-bounce"></i>
                            <span>Lanjut ke Checkout</span>
                        </button>
                    </form>
                    
                    <!-- Continue Shopping Button -->
                    <a href="/pembeli/menu" class="w-full bg-white border-2 border-emerald-500 text-emerald-600 py-4 rounded-xl font-bold text-lg hover:bg-emerald-50 transition-all duration-300 flex items-center justify-center gap-3 group">
                        <i class="fas fa-plus-circle text-xl group-hover:rotate-90 transition-transform"></i>
                        <span>Tambah Menu Lagi</span>
                    </a>
                    
                    <!-- Trust Indicators -->
                    <div class="mt-6 p-4 bg-gray-50 rounded-xl">
                        <div class="flex items-center justify-center gap-6 text-sm text-gray-500">
                            <div class="flex items-center gap-1">
                                <i class="fas fa-shield-alt text-emerald-500"></i>
                                <span>Pembayaran Aman</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <i class="fas fa-clock text-emerald-500"></i>
                                <span>Siap 15 Menit</span>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mt-3 text-center">
                            Dengan melanjutkan, saya setuju dengan syarat dan ketentuan
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Floating Action Button - Back to Menu -->
<a href="/pembeli/menu" id="fab-menu" class="fixed bottom-6 right-6 bg-gradient-to-br from-emerald-600 to-emerald-500 text-white w-16 h-16 rounded-full shadow-2xl flex items-center justify-center hover:scale-110 transition-all duration-300 z-40 group">
    <i class="fas fa-utensils text-xl group-hover:rotate-12 transition-transform"></i>
    <span class="absolute right-20 bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-semibold whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none shadow-xl">
        Lihat Menu Lagi
    </span>
</a>

<!-- Custom Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 hidden opacity-0 transition-opacity duration-300">
    <div id="deleteModalContent" class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 transform scale-90 transition-all duration-300">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-red-500 to-red-600 p-6 rounded-t-2xl">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-trash-alt text-2xl text-white"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">Konfirmasi Hapus</h3>
                    <p class="text-red-100 text-sm">Tindakan ini tidak dapat dibatalkan</p>
                </div>
            </div>
        </div>
        
        <!-- Modal Body -->
        <div class="p-6">
            <div class="mb-6">
                <div class="flex items-start gap-3 p-4 bg-red-50 border border-red-100 rounded-xl">
                    <i class="fas fa-exclamation-triangle text-red-500 text-xl mt-0.5"></i>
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
                        class="flex-1 px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all duration-200 flex items-center justify-center gap-2 group">
                    <i class="fas fa-times"></i>
                    <span>Batal</span>
                </button>
                <button type="button"
                        id="confirmDeleteBtn"
                        onclick="confirmDelete()"
                        class="flex-1 px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-semibold rounded-xl transition-all duration-200 flex items-center justify-center gap-2 shadow-lg hover:shadow-xl group">
                    <i class="fas fa-trash-alt group-hover:scale-110 transition-transform"></i>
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
        showLoading();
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

// Show loading overlay with better UX
function showLoading() {
    document.getElementById('loading-overlay').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

// Hide loading overlay
function hideLoading() {
    document.getElementById('loading-overlay').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Update checkout total calculation with enhanced features
function updateCheckoutTotal(){
    let total = 0;
    let checkedCount = 0;
    const checkboxes = document.querySelectorAll('.checkout-item');
    const checkoutBtn = document.getElementById('checkout-btn');
    const selectedCountEl = document.getElementById('selected-count');
    
    checkboxes.forEach(checkbox => {
        if (checkbox.checked) {
            total += parseInt(checkbox.dataset.subtotal);
            checkedCount++;
        }
    });
    
    // Format currency properly
    const formattedTotal = 'Rp ' + total.toLocaleString('id-ID');
    
    // Update displays
    document.getElementById('checkout-total').innerText = formattedTotal;
    document.getElementById('checkout-subtotal').innerText = formattedTotal;
    selectedCountEl.innerText = `${checkedCount} dipilih`;
    
    // Update checkout button state
    if (checkedCount > 0) {
        checkoutBtn.disabled = false;
        checkoutBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        checkoutBtn.classList.add('animate-pulse-success');
    } else {
        checkoutBtn.disabled = true;
        checkoutBtn.classList.add('opacity-50', 'cursor-not-allowed');
        checkoutBtn.classList.remove('animate-pulse-success');
    }
    
    // Update select all checkbox state with enhanced UX
    const selectAll = document.getElementById('select-all');
    selectAll.checked = checkedCount === checkboxes.length && checkboxes.length > 0;
    selectAll.indeterminate = checkedCount > 0 && checkedCount < checkboxes.length;
    
    // Add visual feedback to selected items
    checkboxes.forEach(checkbox => {
        const card = checkbox.closest('.cart-card');
        if (checkbox.checked) {
            card.classList.add('ring-2', 'ring-emerald-200', 'bg-emerald-50/30');
        } else {
            card.classList.remove('ring-2', 'ring-emerald-200', 'bg-emerald-50/30');
        }
    });
}

// Enhanced Select All functionality
document.getElementById('select-all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.checkout-item');
    const selectAllLabel = this.nextElementSibling;
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
        // Add animation feedback
        const card = checkbox.closest('.cart-card');
        if (this.checked) {
            card.style.transform = 'scale(1.02)';
            setTimeout(() => card.style.transform = '', 200);
        }
    });
    
    // Update label text
    if (this.checked) {
        selectAllLabel.innerHTML = '<i class="fas fa-check-double mr-1"></i>Semua Dipilih';
    } else {
        selectAllLabel.innerHTML = 'Pilih Semua Item';
    }
    
    updateCheckoutTotal();
});

// Add change listeners to checkboxes with animation
document.querySelectorAll('.checkout-item').forEach(cb => {
    cb.addEventListener('change', function() {
        // Add selection animation
        const card = this.closest('.cart-card');
        card.style.transform = 'scale(1.02)';
        setTimeout(() => card.style.transform = '', 200);
        
        updateCheckoutTotal();
    });
});

// Enhanced checkout submission
function submitCheckout(){
    let ids = [];
    document.querySelectorAll('.checkout-item:checked').forEach(i => {
        ids.push(i.dataset.id);
    });
    
    if(ids.length === 0){
        // Better error notification
        const errorDiv = document.createElement('div');
        errorDiv.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-4 rounded-xl shadow-xl z-50 flex items-center gap-3';
        errorDiv.innerHTML = `
            <i class="fas fa-exclamation-triangle text-xl"></i>
            <div>
                <p class="font-semibold">Pilih Item Terlebih Dahulu</p>
                <p class="text-sm opacity-90">Centang minimal satu menu untuk melanjutkan</p>
            </div>
        `;
        document.body.appendChild(errorDiv);
        
        // Auto remove notification
        setTimeout(() => {
            errorDiv.style.transform = 'translateX(100%)';
            setTimeout(() => errorDiv.remove(), 300);
        }, 3000);
        
        return false;
    }
    
    document.getElementById('checkout-items').value = ids.join(',');
    showLoading();
    return true;
}

// Enhanced form submissions with loading states
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn && !submitBtn.classList.contains('quantity-btn')) {
            showLoading();
        } else if (submitBtn && submitBtn.classList.contains('quantity-btn')) {
            // Quantity button feedback
            submitBtn.style.transform = 'scale(0.95)';
            setTimeout(() => submitBtn.style.transform = '', 150);
        }
    });
});

// Initialize everything
document.addEventListener('DOMContentLoaded', function() {
    updateCheckoutTotal();
    
    // Add smooth scroll behavior
    document.documentElement.style.scrollBehavior = 'smooth';
    
    // Add entrance animations to cart items
    const cartCards = document.querySelectorAll('.cart-card');
    cartCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    // Floating action button animation
    const fabMenu = document.getElementById('fab-menu');
    if (fabMenu) {
        // Hide initially
        fabMenu.style.transform = 'scale(0) translateY(100px)';
        fabMenu.style.opacity = '0';
        
        // Show after scroll
        let scrollTimer;
        window.addEventListener('scroll', function() {
            clearTimeout(scrollTimer);
            
            if (window.scrollY > 200) {
                fabMenu.style.transform = 'scale(1) translateY(0)';
                fabMenu.style.opacity = '1';
            } else {
                fabMenu.style.transform = 'scale(0) translateY(100px)';
                fabMenu.style.opacity = '0';
            }
        });
        
        // Also show on page load if content is long
        setTimeout(() => {
            if (document.body.scrollHeight > window.innerHeight * 1.5) {
                fabMenu.style.transform = 'scale(1) translateY(0)';
                fabMenu.style.opacity = '1';
            }
        }, 1000);
    }
});
</script>

</body>
</html>

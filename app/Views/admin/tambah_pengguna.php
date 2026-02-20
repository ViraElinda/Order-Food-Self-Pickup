<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Pengguna - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }
        .gradient-bg {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        }
        .input-group {
            transition: all 0.3s ease;
        }
        .input-group:focus-within {
            transform: translateY(-2px);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }
    </style>
</head>
<body>

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <?= view('_sidebar') ?>

    <div class="flex-1 flex flex-col lg:ml-64">

        <!-- Enhanced Header -->
        <header class="gradient-bg shadow-xl">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-6">
                        <div class="bg-white/20 p-4 rounded-2xl">
                            <i class="fas fa-user-plus text-3xl text-white"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-white mb-2">Tambah Pengguna Baru</h1>
                            <p class="text-blue-100 text-lg">Masukkan informasi pengguna baru ke sistem</p>
                        </div>
                    </div>
                    <a href="/admin/pengguna" 
                       class="bg-white/20 hover:bg-white/30 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Daftar
                    </a>
                </div>
            </div>
        </header>

        <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

            <?php if(session('error')): ?>
                <div class="mb-8 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 rounded-xl p-6 shadow-lg fade-in">
                    <div class="flex items-center">
                        <div class="bg-red-500 p-2 rounded-full mr-4">
                            <i class="fas fa-exclamation-triangle text-white text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-red-800 font-semibold text-lg">Error!</h3>
                            <p class="text-red-700 mt-1"><?= session('error') ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden fade-in">
                <!-- Form Header -->
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-8 py-6 border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                        <i class="fas fa-user-circle text-blue-600"></i>
                        Informasi Pengguna
                    </h2>
                    <p class="text-gray-600 mt-2">Lengkapi form di bawah untuk menambah pengguna baru</p>
                </div>

                <form action="/admin/pengguna/simpan" method="POST" class="p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        
                        <!-- Nama Lengkap -->
                        <div class="input-group">
                            <label class="block text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                                <i class="fas fa-user text-blue-600"></i>
                                Nama Lengkap
                            </label>
                            <input type="text" name="nama" required 
                                   placeholder="Masukkan nama lengkap"
                                   class="w-full px-4 py-4 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 bg-gray-50 focus:bg-white">
                        </div>

                        <!-- Email -->
                        <div class="input-group">
                            <label class="block text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                                <i class="fas fa-envelope text-blue-600"></i>
                                Email Address
                            </label>
                            <input type="email" name="email" required 
                                   placeholder="contoh@email.com"
                                   class="w-full px-4 py-4 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 bg-gray-50 focus:bg-white">
                        </div>

                        <!-- Password -->
                        <div class="input-group">
                            <label class="block text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                                <i class="fas fa-lock text-blue-600"></i>
                                Password
                            </label>
                            <div class="relative">
                                <input type="password" name="password" id="password" required 
                                       placeholder="Masukkan password"
                                       class="w-full px-4 py-4 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 bg-gray-50 focus:bg-white pr-12">
                                <button type="button" onclick="togglePassword()" 
                                        class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i id="passwordToggle" class="fas fa-eye"></i>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                                <i class="fas fa-info-circle"></i>
                                Minimal 6 karakter, kombinasi huruf dan angka
                            </p>
                        </div>

                        <!-- Role -->
                        <div class="input-group">
                            <label class="block text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                                <i class="fas fa-shield-alt text-blue-600"></i>
                                Role Pengguna
                            </label>
                            <select name="role" required 
                                    class="w-full px-4 py-4 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 bg-gray-50 focus:bg-white">
                                <option value="">-- Pilih Role Pengguna --</option>
                                <option value="admin">
                                    👑 Administrator - Akses penuh sistem
                                </option>
                                <option value="penjual">
                                    🏪 Penjual - Kelola toko dan produk
                                </option>
                                <option value="pembeli">
                                    🛒 Pembeli - Beli dan pesan produk
                                </option>
                            </select>
                        </div>

                    </div>

                    <!-- Role Information -->
                    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-purple-50 border border-purple-200 rounded-xl p-4">
                            <div class="flex items-center gap-3 mb-2">
                                <i class="fas fa-user-shield text-purple-600 text-lg"></i>
                                <h4 class="font-semibold text-purple-800">Administrator</h4>
                            </div>
                            <p class="text-sm text-purple-600">Akses penuh ke semua fitur sistem, kelola pengguna, dan pengaturan</p>
                        </div>
                        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4">
                            <div class="flex items-center gap-3 mb-2">
                                <i class="fas fa-store text-emerald-600 text-lg"></i>
                                <h4 class="font-semibold text-emerald-800">Penjual</h4>
                            </div>
                            <p class="text-sm text-emerald-600">Kelola produk, inventori, dan pesanan dari pembeli</p>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                            <div class="flex items-center gap-3 mb-2">
                                <i class="fas fa-shopping-cart text-blue-600 text-lg"></i>
                                <h4 class="font-semibold text-blue-800">Pembeli</h4>
                            </div>
                            <p class="text-sm text-blue-600">Browse produk, buat pesanan, dan kelola keranjang belanja</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-end">
                        <a href="/admin/pengguna" 
                           class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-8 py-4 rounded-xl font-semibold transition-all duration-300 flex items-center justify-center gap-2">
                            <i class="fas fa-times"></i>
                            Batal
                        </a>
                        <button type="submit" 
                                class="gradient-bg text-white px-8 py-4 rounded-xl font-semibold hover:shadow-xl transition-all duration-300 flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i>
                            Simpan Pengguna
                        </button>
                    </div>

                </form>
            </div>

        </main>

    </div>

</div>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('passwordToggle');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.className = 'fas fa-eye-slash';
    } else {
        passwordInput.type = 'password';
        toggleIcon.className = 'fas fa-eye';
    }
}

// Add form validation and animations
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const inputs = form.querySelectorAll('input, select');
    
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('transform', 'scale-105');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('transform', 'scale-105');
        });
    });
    
    // Form submission with loading state
    form.addEventListener('submit', function() {
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
        submitBtn.disabled = true;
    });
});
</script>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Pengguna - Admin</title>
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

    <?= view('_sidebar') ?>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col lg:ml-64">

        <!-- Enhanced Header -->
        <header class="gradient-bg shadow-xl">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-6">
                        <div class="bg-white/20 p-4 rounded-2xl">
                            <i class="fas fa-user-edit text-3xl text-white"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-white mb-2">Edit Pengguna</h1>
                            <p class="text-blue-100 text-lg">Ubah informasi pengguna: <?= esc($pengguna['nama']) ?></p>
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
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                                <i class="fas fa-user-circle text-blue-600"></i>
                                Edit Informasi Pengguna
                            </h2>
                            <p class="text-gray-600 mt-2">Ubah data pengguna dan pengaturan akun</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <!-- Current Role Badge -->
                            <?php if($pengguna['role'] == 'admin'): ?>
                                <div class="bg-purple-100 text-purple-800 px-3 py-2 rounded-xl font-semibold flex items-center gap-2">
                                    <i class="fas fa-user-shield"></i>
                                    <span>Administrator</span>
                                </div>
                            <?php elseif($pengguna['role'] == 'penjual'): ?>
                                <div class="bg-emerald-100 text-emerald-800 px-3 py-2 rounded-xl font-semibold flex items-center gap-2">
                                    <i class="fas fa-store"></i>
                                    <span>Penjual</span>
                                </div>
                            <?php else: ?>
                                <div class="bg-blue-100 text-blue-800 px-3 py-2 rounded-xl font-semibold flex items-center gap-2">
                                    <i class="fas fa-shopping-cart"></i>
                                    <span>Pembeli</span>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Current Status Badge -->
                            <?php if($pengguna['status_aktif'] == 1): ?>
                                <div class="bg-green-100 text-green-800 px-3 py-2 rounded-xl font-semibold flex items-center gap-2">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Aktif</span>
                                </div>
                            <?php else: ?>
                                <div class="bg-red-100 text-red-800 px-3 py-2 rounded-xl font-semibold flex items-center gap-2">
                                    <i class="fas fa-times-circle"></i>
                                    <span>Nonaktif</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <form action="/admin/pengguna/update/<?= $pengguna['id_pengguna'] ?>" method="POST" class="p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        
                        <!-- Nama Lengkap -->
                        <div class="input-group">
                            <label class="block text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                                <i class="fas fa-user text-blue-600"></i>
                                Nama Lengkap
                            </label>
                            <input type="text" name="nama" value="<?= esc($pengguna['nama']) ?>" required 
                                   placeholder="Masukkan nama lengkap"
                                   class="w-full px-4 py-4 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 bg-gray-50 focus:bg-white">
                        </div>

                        <!-- Email -->
                        <div class="input-group">
                            <label class="block text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                                <i class="fas fa-envelope text-blue-600"></i>
                                Email Address
                            </label>
                            <input type="email" name="email" value="<?= esc($pengguna['email']) ?>" required 
                                   placeholder="contoh@email.com"
                                   class="w-full px-4 py-4 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 bg-gray-50 focus:bg-white">
                        </div>

                        <!-- Password -->
                        <div class="input-group">
                            <label class="block text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                                <i class="fas fa-lock text-blue-600"></i>
                                Password Baru
                            </label>
                            <div class="relative">
                                <input type="password" name="password" id="password"
                                       placeholder="Kosongkan jika tidak ingin mengubah"
                                       class="w-full px-4 py-4 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 bg-gray-50 focus:bg-white pr-12">
                                <button type="button" onclick="togglePassword()" 
                                        class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i id="passwordToggle" class="fas fa-eye"></i>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                                <i class="fas fa-info-circle"></i>
                                Kosongkan jika tidak ingin mengubah password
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
                                <option value="admin" <?= $pengguna['role'] == 'admin' ? 'selected' : '' ?>>
                                    👑 Administrator - Akses penuh sistem
                                </option>
                                <option value="penjual" <?= $pengguna['role'] == 'penjual' ? 'selected' : '' ?>>
                                    🏪 Penjual - Kelola toko dan produk
                                </option>
                                <option value="pembeli" <?= $pengguna['role'] == 'pembeli' ? 'selected' : '' ?>>
                                    🛒 Pembeli - Beli dan pesan produk
                                </option>
                            </select>
                        </div>

                        <!-- Status -->
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                                <i class="fas fa-toggle-on text-blue-600"></i>
                                Status Akun
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="relative">
                                    <input type="radio" name="status_aktif" value="1" id="status_aktif" 
                                           <?= $pengguna['status_aktif'] == 1 ? 'checked' : '' ?>
                                           class="peer sr-only">
                                    <label for="status_aktif" 
                                           class="flex items-center gap-4 p-4 border-2 border-gray-300 rounded-xl cursor-pointer peer-checked:border-green-500 peer-checked:bg-green-50 transition-all duration-300 hover:border-green-300">
                                        <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center text-white">
                                            <i class="fas fa-check text-sm"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-green-800">Aktif</h4>
                                            <p class="text-sm text-green-600">Pengguna dapat login dan mengakses sistem</p>
                                        </div>
                                    </label>
                                </div>
                                
                                <div class="relative">
                                    <input type="radio" name="status_aktif" value="0" id="status_nonaktif" 
                                           <?= $pengguna['status_aktif'] == 0 ? 'checked' : '' ?>
                                           class="peer sr-only">
                                    <label for="status_nonaktif" 
                                           class="flex items-center gap-4 p-4 border-2 border-gray-300 rounded-xl cursor-pointer peer-checked:border-red-500 peer-checked:bg-red-50 transition-all duration-300 hover:border-red-300">
                                        <div class="w-6 h-6 bg-red-500 rounded-full flex items-center justify-center text-white">
                                            <i class="fas fa-times text-sm"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-red-800">Nonaktif</h4>
                                            <p class="text-sm text-red-600">Pengguna tidak dapat login ke sistem</p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- User Info Summary -->
                    <div class="mt-8 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6">
                        <h3 class="font-bold text-blue-900 mb-3 flex items-center gap-2">
                            <i class="fas fa-info-circle"></i>
                            Informasi Pengguna
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-calendar text-blue-600"></i>
                                <span class="text-blue-700">Bergabung: <?= date('d M Y', strtotime($pengguna['created_at'] ?? 'now')) ?></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-clock text-blue-600"></i>
                                <span class="text-blue-700">Terakhir Update: <?= date('d M Y H:i', strtotime($pengguna['updated_at'] ?? 'now')) ?></span>
                            </div>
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
                            Update Pengguna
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

// Enhanced form interactions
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
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengupdate...';
        submitBtn.disabled = true;
    });
    
    // Password field change indicator
    const passwordField = document.getElementById('password');
    passwordField.addEventListener('input', function() {
        if (this.value.length > 0) {
            this.classList.add('border-yellow-400', 'bg-yellow-50');
        } else {
            this.classList.remove('border-yellow-400', 'bg-yellow-50');
        }
    });
});
</script>

</body>
</html>

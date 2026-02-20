<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Voucher - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
        }
    </style>
</head>
<body class="min-h-screen">

<div class="min-h-screen flex">

    <?= view('_sidebar') ?>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col lg:ml-64">

        <!-- HEADER -->
        <header class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-xl font-semibold text-gray-900">Edit Voucher</h1>
                        <p class="text-gray-500 text-sm mt-1">Ubah informasi voucher</p>
                    </div>
                    <a href="/admin/voucher" 
                       class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-md text-sm font-medium transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali
                    </a>
                </div>
            </div>
        </header>

        <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full">

            <!-- Messages -->
            <?php if(session('error')): ?>
                <div class="mb-4 bg-red-50 border border-red-200 rounded-md p-3">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-red-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-red-700 text-sm"><?= session('error') ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(session('errors')): ?>
                <div class="mb-4 bg-red-50 border border-red-200 rounded-md p-3">
                    <div class="text-sm text-red-700">
                        <p class="font-medium mb-2">Terdapat kesalahan:</p>
                        <ul class="list-disc list-inside space-y-1">
                            <?php foreach(session('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <form action="/admin/voucher/update/<?= $voucher['id'] ?>" method="POST" class="p-6 space-y-6">
                    <?= csrf_field() ?>

                    <!-- Informasi Dasar -->
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Dasar</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Voucher *</label>
                                <input type="text" name="name" value="<?= old('name', $voucher['name']) ?>" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Diskon Ramadan" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Voucher *</label>
                                <input type="text" name="code" value="<?= old('code', $voucher['code']) ?>" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 uppercase"
                                       placeholder="RAMADAN2024" required>
                                <p class="text-xs text-gray-500 mt-1">Hanya huruf dan angka, tanpa spasi</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <textarea name="description" rows="2" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Deskripsi voucher (opsional)"><?= old('description', $voucher['description']) ?></textarea>
                        </div>
                    </div>

                    <!-- Pengaturan Diskon -->
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Pengaturan Diskon</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Diskon *</label>
                                <select name="discount_type" id="discount_type" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                        required onchange="toggleDiscountFields()">
                                    <option value="percent" <?= old('discount_type', $voucher['discount_type']) === 'percent' ? 'selected' : '' ?>>Persentase (%)</option>
                                    <option value="fixed" <?= old('discount_type', $voucher['discount_type']) === 'fixed' ? 'selected' : '' ?>>Nominal Tetap (Rp)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Diskon *</label>
                                <input type="number" name="discount_value" value="<?= old('discount_value', $voucher['discount_value']) ?>" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="10" step="0.01" min="0" required>
                                <p class="text-xs text-gray-500 mt-1" id="discount_hint">Contoh: 10 untuk diskon 10%</p>
                            </div>
                        </div>
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div id="max_discount_wrapper">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Maksimal Diskon (Rp)</label>
                                <input type="number" name="max_discount" value="<?= old('max_discount', $voucher['max_discount']) ?>" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="50000" step="1000" min="0">
                                <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ada batasan</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Minimum Pembelian (Rp) *</label>
                                <input type="number" name="min_purchase" value="<?= old('min_purchase', $voucher['min_purchase']) ?>" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="100000" step="1000" min="0" required>
                                <p class="text-xs text-gray-500 mt-1">Minimum belanja untuk gunakan voucher</p>
                            </div>
                        </div>
                    </div>

                    <!-- Periode & Penggunaan -->
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Periode & Penggunaan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai *</label>
                                <input type="datetime-local" name="start_date" 
                                       value="<?= old('start_date', date('Y-m-d\TH:i', strtotime($voucher['start_date']))) ?>" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                       required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Berakhir *</label>
                                <input type="datetime-local" name="end_date" 
                                       value="<?= old('end_date', date('Y-m-d\TH:i', strtotime($voucher['end_date']))) ?>" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                       required>
                            </div>
                        </div>
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Batas Penggunaan</label>
                                <input type="number" name="usage_limit" value="<?= old('usage_limit', $voucher['usage_limit']) ?>" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="100" min="1">
                                <p class="text-xs text-gray-500 mt-1">Kosongkan untuk unlimited</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                                <select name="status" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                        required>
                                    <option value="active" <?= old('status', $voucher['status']) === 'active' ? 'selected' : '' ?>>Aktif</option>
                                    <option value="inactive" <?= old('status', $voucher['status']) === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <!-- Info Penggunaan -->
                        <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-md">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                <div class="text-sm text-blue-700">
                                    <p class="font-medium">Statistik Penggunaan</p>
                                    <p class="mt-1">Voucher ini sudah digunakan <strong><?= $voucher['used_count'] ?? 0 ?> kali</strong></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="flex items-center justify-end gap-3">
                        <a href="/admin/voucher" 
                           class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-md text-sm font-medium transition">
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-sm font-medium transition">
                            Update Voucher
                        </button>
                    </div>

                </form>
            </div>

        </main>

    </div>

</div>

<script>
function toggleDiscountFields() {
    const discountType = document.getElementById('discount_type').value;
    const maxDiscountWrapper = document.getElementById('max_discount_wrapper');
    const discountHint = document.getElementById('discount_hint');
    
    if (discountType === 'percent') {
        maxDiscountWrapper.style.display = 'block';
        discountHint.textContent = 'Contoh: 10 untuk diskon 10%';
    } else {
        maxDiscountWrapper.style.display = 'none';
        discountHint.textContent = 'Contoh: 10000 untuk diskon Rp 10.000';
    }
}

// Initialize on page load
toggleDiscountFields();
</script>

</body>
</html>

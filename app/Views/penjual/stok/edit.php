<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Stok Bahan - Penjual</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        .gradient-header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
    </style>
</head>

<body class="bg-slate-100">

<div class="min-h-screen flex">

    <?= view('_sidebar') ?>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col lg:ml-64">

        <!-- HEADER -->
        <header class="bg-white border-b border-slate-200 sticky top-0 z-10">
            <div class="max-w-4xl mx-auto px-6 py-4">
                <div class="flex items-center gap-3">
                    <a href="<?= site_url('penjual/stok') ?>" 
                       class="text-slate-400 hover:text-slate-600 transition">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800">
                            ✏️ Edit Stok Bahan
                        </h1>
                        <p class="text-sm text-slate-500 mt-1">
                            Perbarui informasi dan stok bahan
                        </p>
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="max-w-4xl mx-auto px-6 py-8 w-full">

            <!-- ALERT SUCCESS -->
            <?php if(session('success')): ?>
                <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 flex items-start gap-3">
                    <i class="fas fa-check-circle text-emerald-600 mt-0.5"></i>
                    <div class="flex-1">
                        <p class="text-emerald-800 font-medium">Berhasil!</p>
                        <p class="text-emerald-700 text-sm"><?= session('success') ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- ALERT ERROR -->
            <?php if(session('error')): ?>
                <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 flex items-start gap-3">
                    <i class="fas fa-exclamation-circle text-red-600 mt-0.5"></i>
                    <div class="flex-1">
                        <p class="text-red-800 font-medium">Terjadi Kesalahan</p>
                        <p class="text-red-700 text-sm"><?= session('error') ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- FORM CARD -->
            <form method="post"
                  action="<?= site_url('penjual/stok/update/' . $bahan['id_bahan']) ?>"
                  class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden mb-6">

                <?= csrf_field() ?>

                <!-- Section: Informasi Dasar -->
                <div class="gradient-header px-6 py-4">
                    <h2 class="text-white font-semibold text-lg flex items-center gap-2">
                        <i class="fas fa-info-circle"></i>
                        Informasi Dasar Bahan
                    </h2>
                </div>

                <div class="p-6 space-y-5">
                    <!-- Nama Bahan (Read Only) -->
                    <div>
                        <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-tag text-emerald-600"></i>
                            Nama Bahan
                        </label>
                        <input type="text"
                               value="<?= esc($bahan['nama_bahan']) ?>"
                               disabled
                               class="w-full px-4 py-3 rounded-lg border-2 border-slate-200
                                      bg-slate-50 text-slate-600 cursor-not-allowed">
                        <p class="text-xs text-slate-500 mt-1.5 flex items-center gap-1">
                            <i class="fas fa-lock text-slate-400"></i>
                            Nama bahan tidak dapat diubah
                        </p>
                    </div>

                    <!-- Grid: Stok & Satuan -->
                    <div class="grid md:grid-cols-2 gap-5">
                        <!-- Stok -->
                        <div>
                            <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-2">
                                <i class="fas fa-boxes text-emerald-600"></i>
                                Jumlah Stok <span class="text-red-500">*</span>
                            </label>
                            <input type="number"
                                   name="stok"
                                   min="0"
                                   value="<?= $bahan['stok'] ?>"
                                   required
                                   class="w-full px-4 py-3 rounded-lg border-2 border-slate-200
                                          focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                                          transition-all duration-200 text-slate-800 text-lg font-semibold">
                            <p class="text-xs text-slate-500 mt-1.5 flex items-center gap-1">
                                <i class="fas fa-chart-line text-blue-500"></i>
                                Stok menentukan status tersedia/habis
                            </p>
                        </div>

                        <!-- Satuan -->
                        <div>
                            <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-2">
                                <i class="fas fa-balance-scale text-emerald-600"></i>
                                Satuan <span class="text-red-500">*</span>
                            </label>
                            <select name="satuan"
                                    class="w-full px-4 py-3 rounded-lg border-2 border-slate-200
                                           focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                                           transition-all duration-200 text-slate-800 font-medium">
                                <?php $satuan = $bahan['satuan'] ?? 'pcs'; ?>
                                <option value="pcs" <?= $satuan == 'pcs' ? 'selected' : '' ?>>📦 Pcs (Potongan)</option>
                                <option value="gram" <?= $satuan == 'gram' ? 'selected' : '' ?>>⚖️ Gram</option>
                                <option value="ml" <?= $satuan == 'ml' ? 'selected' : '' ?>>🧪 ML (Mililiter)</option>
                                <option value="kg" <?= $satuan == 'kg' ? 'selected' : '' ?>>📊 Kg (Kilogram)</option>
                                <option value="liter" <?= $satuan == 'liter' ? 'selected' : '' ?>>🥤 Liter</option>
                                <option value="lembar" <?= $satuan == 'lembar' ? 'selected' : '' ?>>📄 Lembar</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="border-t border-slate-200 px-6 py-5 bg-slate-50">
                    <div class="flex justify-between items-center gap-3">
                        <a href="<?= site_url('penjual/stok') ?>"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border-2 border-slate-300 
                                  text-slate-700 font-medium hover:bg-slate-100 transition-all duration-200">
                            <i class="fas fa-times"></i>
                            Batal
                        </a>

                        <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg 
                                       bg-gradient-to-r from-emerald-600 to-emerald-700 
                                       text-white font-semibold shadow-lg shadow-emerald-500/30
                                       hover:from-emerald-700 hover:to-emerald-800 
                                       transform hover:scale-105 transition-all duration-200">
                            <i class="fas fa-save"></i>
                            Perbarui Bahan
                        </button>
                    </div>
                </div>

            </form>

            <!-- Section: Menu yang Sudah Dihubungkan -->
            <?php if (!empty($menus_using_bahan)): ?>
            <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden mb-6">
                <div class="bg-blue-50 px-6 py-4 border-b border-blue-100">
                    <h2 class="text-blue-900 font-semibold text-lg flex items-center gap-2">
                        <i class="fas fa-link"></i>
                        Menu yang Menggunakan Bahan Ini
                    </h2>
                    <p class="text-sm text-blue-700 mt-1">Bahan ini digunakan oleh menu berikut</p>
                </div>
                <div class="p-6">
                    <div class="grid md:grid-cols-2 gap-3">
                        <?php foreach ($menus_using_bahan as $m): ?>
                            <div class="flex items-center gap-3 p-4 rounded-lg border-2 border-blue-100 bg-blue-50/50 hover:border-blue-300 transition group">
                                <div class="bg-blue-600 text-white rounded-lg w-10 h-10 flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-utensils"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <a href="<?= site_url('penjual/menu/edit/'.$m['id_menu']) ?>" 
                                       class="text-blue-700 hover:text-blue-900 font-medium hover:underline block truncate">
                                        <?= esc($m['nama_menu']) ?>
                                    </a>
                                    <p class="text-xs text-blue-600 flex items-center gap-1 mt-0.5">
                                        <i class="fas fa-cube"></i>
                                        <?= esc($m['jumlah_dibutuhkan']) ?> <?= esc($bahan['satuan']) ?> per porsi
                                    </p>
                                </div>
                                <a href="<?= site_url('penjual/stok/unlink/'.$m['id_menu_bahan']) ?>" 
                                   onclick="return confirm('Yakin ingin menghapus relasi menu ini dengan bahan?')"
                                   class="opacity-0 group-hover:opacity-100 transition-opacity px-3 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 flex-shrink-0"
                                   title="Hapus relasi">
                                    <i class="fas fa-unlink"></i>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Section: Tautkan ke Menu Baru -->
            <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-6 py-4 border-b border-purple-100">
                    <h2 class="text-purple-900 font-semibold text-lg flex items-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Tautkan ke Menu Lain
                    </h2>
                    <p class="text-sm text-purple-700 mt-1">Tambahkan bahan ini ke menu yang lain</p>
                </div>
                <div class="p-6">
                    <form action="<?= site_url('penjual/stok/link-menu') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_bahan" value="<?= $bahan['id_bahan'] ?>">

                        <div class="grid md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fas fa-utensils text-purple-600"></i>
                                    Pilih Menu <span class="text-red-500">*</span>
                                </label>
                                <select name="id_menu" 
                                        required 
                                        class="w-full px-4 py-3 rounded-lg border-2 border-slate-200
                                               focus:ring-2 focus:ring-purple-500 focus:border-purple-500
                                               transition-all duration-200 text-slate-800 font-medium">
                                    <?php if (!empty($available_menus)): ?>
                                        <option value="">-- Pilih Menu --</option>
                                        <?php foreach ($available_menus as $am): ?>
                                            <option value="<?= $am['id_menu'] ?>"><?= esc($am['nama_menu']) ?></option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="" disabled>Tidak ada menu tersedia</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div>
                                <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fas fa-calculator text-purple-600"></i>
                                    Jumlah per Porsi <span class="text-red-500">*</span>
                                </label>
                                <input type="number" 
                                       name="jumlah_dibutuhkan" 
                                       min="1" 
                                       value="1" 
                                       required 
                                       class="w-full px-4 py-3 rounded-lg border-2 border-slate-200
                                              focus:ring-2 focus:ring-purple-500 focus:border-purple-500
                                              transition-all duration-200 text-slate-800 font-semibold">
                            </div>
                        </div>

                        <button type="submit"
                                <?= empty($available_menus) ? 'disabled' : '' ?>
                                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg 
                                       bg-gradient-to-r from-purple-600 to-purple-700 
                                       text-white font-semibold shadow-lg shadow-purple-500/30
                                       hover:from-purple-700 hover:to-purple-800 
                                       transform hover:scale-[1.02] transition-all duration-200
                                       disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
                            <i class="fas fa-link"></i>
                            Tautkan ke Menu
                        </button>
                    </form>
                </div>
            </div>

        </main>
    </div>
</div>

</body>
</html>
    
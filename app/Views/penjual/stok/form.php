<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($bahan) ? 'Edit Stok Bahan' : 'Tambah Stok Bahan' ?> - Penjual</title>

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
                            <?= isset($bahan) ? '✏️ Edit Stok Bahan' : '➕ Tambah Stok Bahan Baru' ?>
                        </h1>
                        <p class="text-sm text-slate-500 mt-1">
                            <?= isset($bahan) ? 'Perbarui informasi dan stok bahan' : 'Tambahkan bahan baru dan hubungkan ke menu' ?>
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
                  action="<?= isset($bahan)
                      ? site_url('penjual/stok/update/' . $bahan['id_bahan'])
                      : site_url('penjual/stok/store') ?>"
                  class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">

                <?= csrf_field() ?>

                <!-- Section: Informasi Dasar -->
                <div class="gradient-header px-6 py-4">
                    <h2 class="text-white font-semibold text-lg flex items-center gap-2">
                        <i class="fas fa-info-circle"></i>
                        Informasi Dasar Bahan
                    </h2>
                </div>

                <div class="p-6 space-y-5">
                    <!-- Nama Bahan -->
                    <div>
                        <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-tag text-emerald-600"></i>
                            Nama Bahan <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="nama_bahan"
                               value="<?= $bahan['nama_bahan'] ?? '' ?>"
                               placeholder="Contoh: Roti Burger, Selada, Tomat, Daging Patty"
                               required
                               class="w-full px-4 py-3 rounded-lg border-2 border-slate-200
                                      focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                                      transition-all duration-200 text-slate-800">
                        <p class="text-xs text-slate-500 mt-1.5 flex items-center gap-1">
                            <i class="fas fa-lightbulb text-amber-500"></i>
                            Gunakan nama yang jelas dan mudah dikenali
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
                                   value="<?= $bahan['stok'] ?? 0 ?>"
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
                            <div id="pack_size_wrapper_form" style="display:none;margin-top:8px;">
                                <label class="text-sm font-medium text-slate-700">Pilih Pack/Ukuran</label>
                                <select name="satuan_detail_select" id="satuan_detail_form" class="w-full px-3 py-2 rounded border mt-2">
                                    <!-- populated by JS -->
                                </select>
                                <input type="text" id="satuan_detail_custom_form" placeholder="Masukkan ukuran sendiri (contoh: 1.5)" style="display:none;margin-top:6px;" class="w-full px-3 py-2 rounded border" />
                                <input type="hidden" name="satuan_detail" id="satuan_detail_hidden_form" />
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Section: Menu yang Sudah Dihubungkan (Edit Mode) -->
                <?php if (!empty($menus_using_bahan)): ?>
                <div class="border-t border-slate-200">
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
                                <div class="flex items-center gap-3 p-3 rounded-lg border-2 border-blue-100 bg-blue-50/50 hover:border-blue-300 transition">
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
                                            <?= esc($m['jumlah_dibutuhkan']) ?> <?= esc($bahan['satuan'] ?? '') ?> per porsi
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Section: Pilih Menu (Create Mode) -->
                <?php if (!isset($bahan) && !empty($available_menus)): ?>
                <div class="border-t border-slate-200">
                    <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-6 py-4 border-b border-purple-100">
                        <h2 class="text-purple-900 font-semibold text-lg flex items-center gap-2">
                            <i class="fas fa-link"></i>
                            Hubungkan ke Menu (Opsional)
                        </h2>
                        <p class="text-sm text-purple-700 mt-1">Centang menu yang menggunakan bahan ini dan isi jumlah yang dibutuhkan per porsi</p>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <?php foreach ($available_menus as $m): ?>
                                <div class="group flex items-center gap-4 p-4 rounded-lg border-2 border-slate-200 hover:border-purple-300 hover:bg-purple-50/30 transition-all duration-200">
                                    <label class="flex items-center gap-3 flex-1 cursor-pointer">
                                        <input type="checkbox" 
                                               name="menus[]" 
                                               value="<?= $m['id_menu'] ?>" 
                                               class="h-5 w-5 rounded border-slate-300 text-purple-600 focus:ring-purple-500 cursor-pointer">
                                        <div class="flex items-center gap-3 flex-1">
                                            <div class="bg-purple-600 text-white rounded-lg w-10 h-10 flex items-center justify-center flex-shrink-0">
                                                <i class="fas fa-utensils"></i>
                                            </div>
                                            <span class="text-slate-800 font-medium"><?= esc($m['nama_menu']) ?></span>
                                        </div>
                                    </label>
                                    <div class="flex items-center gap-2 flex-shrink-0">
                                        <input type="number" 
                                               name="jumlah[<?= $m['id_menu'] ?>]" 
                                               min="1" 
                                               value="1"
                                               placeholder="1"
                                               class="w-20 text-center rounded-lg border-2 border-slate-200 text-sm px-2 py-2
                                                      focus:ring-2 focus:ring-purple-500 focus:border-purple-500 font-semibold">
                                        <span class="text-xs text-slate-500 whitespace-nowrap">per porsi</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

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
                            <?= isset($bahan) ? 'Perbarui Bahan' : 'Simpan Bahan Baru' ?>
                        </button>
                    </div>
                </div>

            </form>

        </main>
    </div>
</div>

</body>
</html>

<script>
    const PACK_OPTIONS = {
        'kg': ['0.25', '0.5', '1', '2'],
        'liter': ['0.25', '0.5', '1', '2'],
        'gram': ['50', '100', '250', '500', '1000'],
        'ml': ['50', '100', '250', '500', '1000'],
        'pcs': ['1','2','5','10'],
        'lembar': ['1','5','10']
    };

    function updatePackOptionsForm(unit) {
        const wrapper = document.getElementById('pack_size_wrapper_form');
        const sel = document.getElementById('satuan_detail_form');
        const custom = document.getElementById('satuan_detail_custom_form');
        const hidden = document.getElementById('satuan_detail_hidden_form');
        if (!sel || !hidden) return;
        sel.innerHTML = '';
        if (!PACK_OPTIONS[unit]) { wrapper.style.display = 'none'; hidden.value = ''; return; }
        PACK_OPTIONS[unit].forEach(v => {
            const opt = document.createElement('option');
            opt.value = v;
            opt.textContent = (unit === 'kg' || unit === 'liter') ? v + ' ' + unit : v + ' ' + unit;
            sel.appendChild(opt);
        });
        const other = document.createElement('option');
        other.value = '__custom__';
        other.textContent = 'Lainnya...';
        sel.appendChild(other);

        sel.addEventListener('change', function(){
            if (this.value === '__custom__') {
                if (custom) custom.style.display = '';
                hidden.value = custom ? custom.value || '' : '';
            } else {
                if (custom) custom.style.display = 'none';
                hidden.value = this.value;
            }
        });
        if (custom) custom.addEventListener('input', function(){ hidden.value = this.value; });

        wrapper.style.display = '';
    }

    // attempt to find the satuan select inside the form
    (function(){
        const satuanSel = document.querySelector('select[name="satuan"]');
        if (!satuanSel) return;
        satuanSel.addEventListener('change', function(){ updatePackOptionsForm(this.value); });
        // init with current value
        updatePackOptionsForm(satuanSel.value || 'pcs');
        // ensure hidden is set
        const hid = document.getElementById('satuan_detail_hidden_form');
        const sel = document.getElementById('satuan_detail_form');
        if (hid && sel) hid.value = sel.value || '';
    })();
</script>

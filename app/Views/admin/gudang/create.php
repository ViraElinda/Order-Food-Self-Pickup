<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Permintaan Stok - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; }
        .form-control {
            transition: all 0.2s;
        }
        .form-control:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }
        select.form-control {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23475569' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 36px;
            appearance: none;
        }
        .unit-badge {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
    </style>
</head>
<body class="bg-slate-100">

<div class="min-h-screen flex">

    <?= view('_sidebar') ?>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col lg:ml-64">

        <!-- HEADER -->
        <header class="bg-white/80 border-b border-slate-200 sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center gap-3">
                    <a href="<?= site_url('/admin/gudang') ?>" class="text-slate-400 hover:text-slate-600 transition">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h2 class="text-2xl font-semibold text-slate-800">Tambah Permintaan Stok</h2>
                        <p class="text-sm text-slate-500 mt-1">Pilih bahan, masukkan jumlah dan satuan</p>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-4xl mx-auto px-6 py-8 w-full">

            <?php if(session()->getFlashdata('error')): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 flex items-center gap-3">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- FORM CARD -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                
                <!-- Card Header -->
                <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 px-6 py-5">
                    <div class="flex items-center gap-3 text-white">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <div>
                            <h3 class="text-lg font-semibold">Form Permintaan Stok Bahan</h3>
                            <p class="text-emerald-100 text-sm">Sistem akan menyesuaikan satuan secara otomatis saat penerimaan</p>
                        </div>
                    </div>
                </div>

                <!-- Form Body -->
                <form action="<?= site_url('/admin/gudang/store') ?>" method="post" class="p-6 space-y-6">
                    
                    <!-- Pilih Bahan -->
                    <div>
                        <label for="id_bahan" class="block text-sm font-semibold text-slate-700 mb-2">
                            <span class="flex items-center gap-2">
                                <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                                Pilih Bahan
                            </span>
                        </label>
                        <select name="id_bahan" id="id_bahan" class="form-control w-full px-4 py-3 border-2 border-slate-200 rounded-lg text-sm" required>
                            <option value="" disabled selected>-- Pilih bahan yang akan ditambahkan --</option>
                            <?php foreach($bahan as $b): ?>
                                <option value="<?= $b['id_bahan'] ?>" 
                                        data-satuan="<?= esc($b['satuan']) ?>" 
                                        data-stok="<?= (int)$b['stok'] ?>">
                                    <?= esc($b['nama_bahan']) ?> — Stok: <?= $b['stok'] ?> <?= $b['satuan'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Jumlah -->
                    <div>
                        <label for="jumlah" class="block text-sm font-semibold text-slate-700 mb-2">
                            <span class="flex items-center gap-2">
                                <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                Jumlah
                                <span id="jumlah_unit" class="ml-2 text-xs font-normal px-2 py-1 bg-slate-100 text-slate-600 rounded"></span>
                            </span>
                        </label>
                        <div class="flex gap-3 items-center">
                            <input type="number" 
                                   name="jumlah" 
                                   id="jumlah" 
                                   class="form-control flex-1 px-4 py-3 border-2 border-slate-200 rounded-lg text-sm"
                                   step="any" 
                                   min="0.0001" 
                                   placeholder="Contoh: 1, 0.5, atau 500" 
                                   required />
                            <span id="current_unit" class="unit-badge text-white px-6 py-3 rounded-lg font-semibold text-sm min-w-[80px] text-center shadow-md">—</span>
                        </div>
                        <p class="mt-2 text-xs text-slate-500 flex items-start gap-2">
                            <svg class="h-4 w-4 text-emerald-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            Masukkan jumlah sesuai satuan yang dipilih. Contoh: 1 (kg) atau 500 (gram).
                        </p>
                    </div>

                    <!-- Satuan -->
                    <div>
                        <label for="satuan" class="block text-sm font-semibold text-slate-700 mb-2">
                            <span class="flex items-center gap-2">
                                <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
                                </svg>
                                Satuan
                                <span class="ml-2 text-xs font-normal text-slate-500">(direkomendasikan berdasarkan bahan)</span>
                            </span>
                        </label>
                        <select name="satuan" id="satuan" class="form-control w-full px-4 py-3 border-2 border-slate-200 rounded-lg text-sm">
                            <?php $defaultSatuan = isset($bahan[0]) ? $bahan[0]['satuan'] : 'pcs'; ?>
                            <option value="pcs">Pcs (Potongan)</option>
                            <option value="gram">Gram</option>
                            <option value="ml">ML (Mililiter)</option>
                            <option value="kg">Kg (Kilogram)</option>
                            <option value="liter">Liter</option>
                            <option value="lembar">Lembar</option>
                        </select>
                    </div>

                    <!-- Pack Size removed: Pilih Pack / Ukuran Kemasan (not needed) -->

                    <!-- Catatan -->
                    <div>
                        <label for="note" class="block text-sm font-semibold text-slate-700 mb-2">
                            <span class="flex items-center gap-2">
                                <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Catatan
                                <span class="ml-2 text-xs font-normal text-slate-500">(opsional)</span>
                            </span>
                        </label>
                        <textarea name="note" 
                                  id="note" 
                                  rows="4"
                                  class="form-control w-full px-4 py-3 border-2 border-slate-200 rounded-lg text-sm resize-y"
                                  placeholder="Contoh: Merk tertentu, kondisi pengiriman, atau informasi tambahan lainnya..."></textarea>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center gap-3 pt-4 border-t border-slate-200">
                        <button type="submit" class="btn-primary flex-1 text-white px-6 py-3 rounded-lg font-semibold text-sm transition shadow-md flex items-center justify-center gap-2">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Kirim Permintaan
                        </button>
                        <a href="<?= site_url('/admin/gudang') ?>" class="px-6 py-3 rounded-lg font-semibold text-sm text-slate-700 bg-slate-100 hover:bg-slate-200 transition flex items-center justify-center gap-2">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Batal
                        </a>
                    </div>

                </form>

            </div>

        </main>

    </div>

</div>

<script>
    // Pack size UI removed; keep satuan change handler for unit label update
    document.getElementById('satuan').addEventListener('change', function(){
        const unitLabel = document.getElementById('current_unit');
        if (unitLabel) unitLabel.textContent = this.value;
        const jumlahUnit = document.getElementById('jumlah_unit');
        if (jumlahUnit) jumlahUnit.textContent = '';
    });

    // when selecting bahan, auto-set satuan from data attribute
    document.getElementById('id_bahan').addEventListener('change', function(){
        const chosen = this.options[this.selectedIndex];
        const satuan = chosen.getAttribute('data-satuan') || 'pcs';
        document.getElementById('satuan').value = satuan;
        const unitLabel = document.getElementById('current_unit');
        if (unitLabel) unitLabel.textContent = satuan;
        const stok = chosen.getAttribute('data-stok');
        const jumlahUnit = document.getElementById('jumlah_unit');
        if (jumlahUnit) jumlahUnit.textContent = stok ? '(stok saat ini: ' + stok + ' ' + satuan + ')' : '';
    });

    // init on load
    (function(){
        const first = document.getElementById('id_bahan');
        if (first) {
            const chosen = first.options[first.selectedIndex];
            const satuan = chosen ? (chosen.getAttribute('data-satuan') || 'pcs') : 'pcs';
            document.getElementById('satuan').value = satuan;
            const unitLabel = document.getElementById('current_unit');
            if (unitLabel) unitLabel.textContent = satuan;
            const jumlahUnit = document.getElementById('jumlah_unit');
            const stok = chosen ? chosen.getAttribute('data-stok') : null;
            if (jumlahUnit) jumlahUnit.textContent = stok ? '(stok saat ini: ' + stok + ' ' + satuan + ')' : '';
        }
    })();
</script>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Gudang - Permintaan Stok</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .stock-card {
            transition: all 0.3s ease;
        }
        .stock-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.1);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .animate-fadeIn {
            animation: fadeIn 0.5s ease;
        }
        .animate-slideIn {
            animation: slideIn 0.5s ease;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-white to-slate-50">

<div class="flex min-h-screen">

    <?= view('_sidebar') ?>

    <div class="flex-1 flex flex-col lg:ml-64">

        <!-- HEADER -->
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="bg-gradient-to-br from-amber-500 to-orange-600 p-3 rounded-xl shadow-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold bg-gradient-to-r from-amber-600 to-orange-600 bg-clip-text text-transparent">Manajemen Gudang</h2>
                                <p class="text-sm text-gray-500 mt-0.5">Kelola permintaan stok bahan baku</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-xs text-gray-500">Logged in as</p>
                            <p class="text-sm font-semibold text-gray-800"><?= session('nama') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

            <!-- SUCCESS MESSAGE -->
            <?php if(session()->getFlashdata('success')): ?>
                <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4 flex items-start gap-3 animate-fadeIn">
                    <div class="bg-green-500 rounded-full p-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-green-800">Berhasil!</h4>
                        <p class="text-sm text-green-700 mt-1"><?= session()->getFlashdata('success') ?></p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            <?php endif; ?>

            <!-- ERROR MESSAGE -->
            <?php if(session()->getFlashdata('error')): ?>
                <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 flex items-start gap-3 animate-fadeIn">
                    <div class="bg-red-500 rounded-full p-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-red-800">Error!</h4>
                        <p class="text-sm text-red-700 mt-1"><?= session()->getFlashdata('error') ?></p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            <?php endif; ?>

            <?php if (empty($stok_masuk)): ?>
                <!-- EMPTY STATE -->
                <div class="bg-white rounded-2xl shadow-lg p-16 text-center border border-amber-100">
                    <div class="mx-auto w-32 h-32 bg-gradient-to-br from-amber-100 to-orange-100 rounded-full flex items-center justify-center mb-6 animate-fadeIn">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Tidak Ada Permintaan Stok</h3>
                    <p class="text-gray-500 max-w-md mx-auto">Saat ini tidak ada permintaan stok yang perlu diproses. Permintaan baru akan muncul di sini.</p>
                </div>
            <?php else: ?>

            <!-- STATISTICS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <?php
                    $totalPermintaan = count($stok_masuk);
                ?>
                
                <div class="bg-gradient-to-br from-white to-amber-50 rounded-xl shadow-lg border border-amber-100 p-6 stock-card">
                    <div class="flex items-center gap-4">
                        <div class="bg-gradient-to-br from-amber-500 to-orange-600 p-4 rounded-xl shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Total Permintaan</p>
                            <p class="text-3xl font-bold text-gray-800"><?= $totalPermintaan ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-white to-blue-50 rounded-xl shadow-lg border border-blue-100 p-6 stock-card">
                    <div class="flex items-center gap-4">
                        <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-4 rounded-xl shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Status</p>
                            <p class="text-xl font-bold text-blue-600">Pending</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-white to-emerald-50 rounded-xl shadow-lg border border-emerald-100 p-6 stock-card">
                    <div class="flex items-center gap-4">
                        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-4 rounded-xl shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Perlu Tindakan</p>
                            <p class="text-3xl font-bold text-gray-800"><?= $totalPermintaan ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STOCK REQUESTS LIST -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-amber-500 to-orange-600 px-6 py-5">
                    <h3 class="text-xl font-bold text-white flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Daftar Permintaan Stok
                    </h3>
                    <p class="text-amber-100 text-sm mt-1">Tinjau dan proses permintaan stok bahan baku</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b-2 border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Bahan</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Jumlah Permintaan</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Catatan</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Waktu</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach($stok_masuk as $index => $s): ?>
                            <tr class="hover:bg-amber-50 transition-colors duration-200 animate-slideIn" style="animation-delay: <?= $index * 0.05 ?>s">
                                <td class="px-6 py-5">
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-amber-100 to-orange-100 text-amber-700 font-bold text-sm">
                                        <?= $s['id_stok_masuk'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="bg-gradient-to-br from-blue-100 to-blue-200 p-3 rounded-lg">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800"><?= esc($s['nama_bahan'] ?? $s['id_bahan']) ?></p>
                                            <?php if(isset($s['bahan_satuan'])): ?>
                                                <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    Satuan stok: <span class="font-medium text-gray-700"><?= $s['bahan_satuan'] ?></span>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center px-4 py-2 rounded-lg bg-gradient-to-r from-amber-500 to-orange-600 text-white font-bold text-lg shadow-lg">
                                            <?= number_format($s['jumlah'], 2, ',', '.') ?>
                                        </span>
                                        <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg font-medium text-sm">
                                            <?= esc($s['satuan']) ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <?php if(!empty($s['note'])): ?>
                                        <div class="max-w-xs">
                                            <div class="bg-blue-50 border-l-4 border-blue-500 rounded-r-lg px-4 py-3">
                                                <p class="text-sm text-gray-700"><?= esc($s['note']) ?></p>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-gray-400 italic text-sm">Tidak ada catatan</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-2 text-sm text-gray-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span class="font-medium"><?= date('d M Y', strtotime($s['created_at'])) ?></span>
                                    </div>
                                    <div class="flex items-center gap-2 text-xs text-gray-500 mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span><?= date('H:i', strtotime($s['created_at'])) ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center justify-center gap-3">
                                        <button type="button" 
                                                data-action="accept"
                                                data-id="<?= $s['id_stok_masuk'] ?>"
                                                data-bahan="<?= $s['nama_bahan'] ?>"
                                                data-jumlah="<?= $s['jumlah'] ?>"
                                                class="btn-confirm inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-lg font-semibold hover:from-emerald-600 hover:to-emerald-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            Terima
                                        </button>
                                        <button type="button" 
                                                data-action="reject"
                                                data-id="<?= $s['id_stok_masuk'] ?>"
                                                data-bahan="<?= $s['nama_bahan'] ?>"
                                                data-jumlah="<?= $s['jumlah'] ?>"
                                                class="btn-confirm inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg font-semibold hover:from-red-600 hover:to-red-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                            Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php endif; ?>

        </main>

    </div>

</div>

<!-- Modal Konfirmasi -->
<div id="confirmModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full mx-4 transform transition-all">
        <div class="p-6">
            <div class="flex items-center gap-4 mb-4">
                <div id="modalIcon" class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center">
                    <!-- Icon akan diisi oleh JavaScript -->
                </div>
                <div class="flex-1">
                    <h3 id="modalTitle" class="text-lg font-semibold text-gray-900"></h3>
                    <p id="modalMessage" class="text-sm text-gray-600 mt-1"></p>
                </div>
            </div>
            
            <div class="flex items-center gap-3 justify-end">
                <button type="button" id="cancelBtn" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="button" id="confirmBtn" class="px-4 py-2 text-sm font-medium text-white rounded-lg transition-colors">
                    <!-- Text akan diisi oleh JavaScript -->
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Form tersembunyi untuk submit -->
<form id="hiddenForm" method="post" style="display: none;">
    <?= csrf_field() ?>
</form>

<script>
const modal = document.getElementById('confirmModal');
const modalIcon = document.getElementById('modalIcon');
const modalTitle = document.getElementById('modalTitle');
const modalMessage = document.getElementById('modalMessage');
const confirmBtn = document.getElementById('confirmBtn');
const cancelBtn = document.getElementById('cancelBtn');
const hiddenForm = document.getElementById('hiddenForm');

let currentAction = null;
let currentId = null;

// Event listener untuk tombol konfirmasi
document.querySelectorAll('.btn-confirm').forEach(btn => {
    btn.addEventListener('click', function() {
        const action = this.dataset.action;
        const id = this.dataset.id;
        const bahan = this.dataset.bahan;
        const jumlah = this.dataset.jumlah;
        
        currentAction = action;
        currentId = id;
        
        if (action === 'accept') {
            modalIcon.innerHTML = '<svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
            modalIcon.className = 'flex-shrink-0 w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center';
            modalTitle.textContent = 'Terima Permintaan Stok';
            modalMessage.textContent = `Terima permintaan stok ${bahan} sebanyak ${jumlah}?`;
            confirmBtn.textContent = 'Terima';
            confirmBtn.className = 'px-4 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-colors';
        } else {
            modalIcon.innerHTML = '<svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
            modalIcon.className = 'flex-shrink-0 w-12 h-12 bg-red-100 rounded-full flex items-center justify-center';
            modalTitle.textContent = 'Tolak Permintaan Stok';
            modalMessage.textContent = `Tolak permintaan stok ${bahan} sebanyak ${jumlah}?`;
            confirmBtn.textContent = 'Tolak';
            confirmBtn.className = 'px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors';
        }
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    });
});

// Tutup modal
cancelBtn.addEventListener('click', closeModal);
modal.addEventListener('click', function(e) {
    if (e.target === modal) {
        closeModal();
    }
});

function closeModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    currentAction = null;
    currentId = null;
}

// Konfirmasi aksi
confirmBtn.addEventListener('click', function() {
    if (currentAction && currentId) {
        const actionUrl = currentAction === 'accept' 
            ? '<?= site_url("/penjual/gudang/accept/") ?>' + currentId
            : '<?= site_url("/penjual/gudang/reject/") ?>' + currentId;
        
        hiddenForm.action = actionUrl;
        hiddenForm.submit();
    }
});

// ESC key untuk tutup modal
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
        closeModal();
    }
});
</script>

</body>
</html>

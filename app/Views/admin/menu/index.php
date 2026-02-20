<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Menu Global - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fadeInUp { animation: fadeInUp 0.5s ease-out; }
        
        .card-menu {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-menu:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gray-50">

<div class="flex min-h-screen">

    <?= view('_sidebar') ?>

    <div class="flex-1 flex flex-col lg:ml-64">
        
        <!-- HEADER -->
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="bg-emerald-100 p-2 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-800">Manajemen Menu Global</h1>
                                <p class="text-sm text-gray-500 mt-0.5">Kelola semua menu dari seluruh penjual</p>
                            </div>
                        </div>
                    </div>
                    <div class="text-sm text-gray-600">
                        <span class="font-medium text-gray-800"><?= session('nama') ?></span>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 py-8 w-full">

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

            <!-- STATISTIK -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Total Menu</p>
                            <p class="text-2xl font-bold text-gray-800"><?= $total_menu ?? 0 ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-green-100 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Menu Tersedia</p>
                            <p class="text-2xl font-bold text-green-600"><?= $menu_tersedia ?? 0 ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-red-100 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Menu Habis</p>
                            <p class="text-2xl font-bold text-red-600"><?= $menu_habis ?? 0 ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-yellow-100 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Menunggu Review</p>
                            <p class="text-2xl font-bold text-yellow-600"><?= $menu_pending ?? 0 ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-emerald-100 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Disetujui</p>
                            <p class="text-2xl font-bold text-emerald-600"><?= $menu_approved ?? 0 ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-rose-100 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Ditolak</p>
                            <p class="text-2xl font-bold text-rose-600"><?= $menu_rejected ?? 0 ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILTER DAN BULK ACTIONS -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                <form method="post" action="/admin/menu/bulk-action" id="bulkForm">
                    <?= csrf_field() ?>
                    
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <!-- Search & Filter -->
                        <div class="flex gap-3">
                            <input type="text" 
                                   id="searchInput" 
                                   placeholder="Cari menu..."
                                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            
                            <select id="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="all">Semua Status</option>
                                <option value="tersedia">Tersedia</option>
                                <option value="habis">Habis</option>
                            </select>
                            
                            <select id="approvalFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="all">Semua Approval</option>
                                <option value="pending">Menunggu Review</option>
                                <option value="approved">Disetujui</option>
                                <option value="rejected">Ditolak</option>
                            </select>
                        </div>

                        <!-- Bulk Actions -->
                        <div class="flex gap-3">
                            <select name="bulk_action" id="bulkAction" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="">Pilih Aksi</option>
                                <option value="approve">Setujui</option>
                                <option value="reject">Tolak</option>
                                <option value="activate">Aktifkan</option>
                                <option value="deactivate">Nonaktifkan</option>
                                <option value="delete">Hapus</option>
                            </select>
                            <button type="button" onclick="executeBulkAction()" 
                                    class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                                Terapkan
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- TABEL MENU -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <?php if (empty($menu)): ?>
                    <div class="p-12 text-center">
                        <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Menu</h3>
                        <p class="text-gray-500">Belum ada menu yang terdaftar di sistem</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3">
                                        <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Menu</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penjual</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Approval</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200" id="menuTableBody">
                                <?php foreach ($menu as $m): ?>
                                <tr class="menu-row hover:bg-gray-50 transition-colors"
                                    data-name="<?= strtolower($m['nama_menu']) ?>"
                                    data-penjual="<?= strtolower($m['nama_toko']) ?>"
                                    data-status="<?= $m['status_tersedia'] ?>"
                                    data-approval="<?= $m['status_admin'] ?? 'pending' ?>">
                                    
                                    <td class="px-6 py-4">
                                        <input type="checkbox" name="menu_ids[]" value="<?= $m['id_menu'] ?>" 
                                               class="menu-checkbox rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <?php if (!empty($m['foto'])): ?>
                                            <img src="/uploads/menu/<?= $m['foto'] ?>" 
                                                 alt="<?= $m['nama_menu'] ?>"
                                                 class="h-12 w-12 rounded-lg object-contain bg-gradient-to-br from-slate-50 to-slate-100 p-1">
                                        <?php else: ?>
                                            <div class="h-12 w-12 bg-gradient-to-br from-slate-50 to-slate-100 rounded-lg flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <div>
                                            <div class="font-semibold text-gray-900"><?= esc($m['nama_menu']) ?></div>
                                            <?php if (!empty($m['deskripsi'])): ?>
                                                <div class="text-sm text-gray-500 line-clamp-1"><?= esc($m['deskripsi']) ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <div>
                                            <div class="font-medium text-gray-900"><?= esc($m['nama_toko']) ?></div>
                                            <div class="text-sm text-gray-500"><?= esc($m['nama_penjual']) ?></div>
                                        </div>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <?= esc($m['nama_kategori']) ?>
                                        </span>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <span class="font-semibold text-gray-900">Rp <?= number_format($m['harga']) ?></span>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <?php if ($m['status_tersedia'] === 'tersedia'): ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-1.5"></span>
                                                Tersedia
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <span class="w-1.5 h-1.5 bg-red-400 rounded-full mr-1.5"></span>
                                                Habis
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <?php 
                                        $status_admin = $m['status_admin'] ?? 'pending';
                                        if ($status_admin === 'pending'): ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full mr-1.5"></span>
                                                Menunggu Review
                                            </span>
                                        <?php elseif ($status_admin === 'approved'): ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full mr-1.5"></span>
                                                Disetujui
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800">
                                                <span class="w-1.5 h-1.5 bg-rose-400 rounded-full mr-1.5"></span>
                                                Ditolak
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="/admin/menu/detail/<?= $m['id_menu'] ?>" 
                                               class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                                Detail
                                            </a>
                                            <span class="text-gray-300">|</span>
                                            
                                            <?php $status_admin = $m['status_admin'] ?? 'pending'; ?>
                                            <?php if ($status_admin === 'pending'): ?>
                                                <button onclick="approveMenu(<?= $m['id_menu'] ?>)" 
                                                        class="text-emerald-600 hover:text-emerald-900 text-sm font-medium">
                                                    Setujui
                                                </button>
                                                <span class="text-gray-300">|</span>
                                                <button onclick="rejectMenu(<?= $m['id_menu'] ?>)" 
                                                        class="text-rose-600 hover:text-rose-900 text-sm font-medium">
                                                    Tolak
                                                </button>
                                                <span class="text-gray-300">|</span>
                                            <?php endif; ?>
                                            
                                            <a href="/admin/menu/edit/<?= $m['id_menu'] ?>" 
                                               class="text-emerald-600 hover:text-emerald-900 text-sm font-medium">
                                                Edit
                                            </a>
                                            <span class="text-gray-300">|</span>
                                            <button onclick="toggleStatus(<?= $m['id_menu'] ?>)" 
                                                    class="text-orange-600 hover:text-orange-900 text-sm font-medium">
                                                <?= ($m['status_tersedia'] === 'tersedia') ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>
                                            <span class="text-gray-300">|</span>
                                            <button onclick="deleteMenu(<?= $m['id_menu'] ?>)" 
                                                    class="text-red-600 hover:text-red-900 text-sm font-medium">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        </main>
    </div>

</div>

<script>
// Filter functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const approvalFilter = document.getElementById('approvalFilter');
    const menuRows = document.querySelectorAll('.menu-row');
    const selectAll = document.getElementById('selectAll');
    const menuCheckboxes = document.querySelectorAll('.menu-checkbox');

    function filterMenu() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;
        const approvalValue = approvalFilter.value;
        
        menuRows.forEach(row => {
            const name = row.dataset.name;
            const penjual = row.dataset.penjual;
            const status = row.dataset.status;
            const approval = row.dataset.approval;
            
            const matchesSearch = searchTerm === '' || 
                                name.includes(searchTerm) || 
                                penjual.includes(searchTerm);
            const matchesStatus = statusValue === 'all' || status === statusValue;
            const matchesApproval = approvalValue === 'all' || approval === approvalValue;
            
            if (matchesSearch && matchesStatus && matchesApproval) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterMenu);
    statusFilter.addEventListener('change', filterMenu);
    approvalFilter.addEventListener('change', filterMenu);

    // Select all functionality
    selectAll.addEventListener('change', function() {
        menuCheckboxes.forEach(checkbox => {
            if (checkbox.closest('.menu-row').style.display !== 'none') {
                checkbox.checked = this.checked;
            }
        });
    });
});

// Toggle status
function toggleStatus(id) {
    if (confirm('Yakin ingin mengubah status menu ini?')) {
        window.location.href = `/admin/menu/toggle-status/${id}`;
    }
}

// Approve menu
function approveMenu(id) {
    const note = prompt('Catatan persetujuan (opsional):');
    
    // Create form and submit
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/menu/approve/${id}`;
    
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '<?= csrf_token() ?>';
    csrfInput.value = '<?= csrf_hash() ?>';
    form.appendChild(csrfInput);
    
    if (note) {
        const noteInput = document.createElement('input');
        noteInput.type = 'hidden';
        noteInput.name = 'note';
        noteInput.value = note;
        form.appendChild(noteInput);
    }
    
    document.body.appendChild(form);
    form.submit();
}

// Reject menu
function rejectMenu(id) {
    const note = prompt('Alasan penolakan (wajib diisi):');
    
    if (!note || note.trim() === '') {
        alert('Alasan penolakan harus diisi');
        return;
    }
    
    // Create form and submit
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/menu/reject/${id}`;
    
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '<?= csrf_token() ?>';
    csrfInput.value = '<?= csrf_hash() ?>';
    form.appendChild(csrfInput);
    
    const noteInput = document.createElement('input');
    noteInput.type = 'hidden';
    noteInput.name = 'note';
    noteInput.value = note;
    form.appendChild(noteInput);
    
    document.body.appendChild(form);
    form.submit();
}

// Delete menu
function deleteMenu(id) {
    if (confirm('Yakin ingin menghapus menu ini? Data yang dihapus tidak dapat dikembalikan.')) {
        window.location.href = `/admin/menu/hapus/${id}`;
    }
}

// Bulk actions
function executeBulkAction() {
    const action = document.getElementById('bulkAction').value;
    const checkedBoxes = document.querySelectorAll('.menu-checkbox:checked');
    
    if (!action) {
        alert('Pilih aksi terlebih dahulu');
        return;
    }
    
    if (checkedBoxes.length === 0) {
        alert('Pilih menu terlebih dahulu');
        return;
    }
    
    let confirmMessage = '';
    switch(action) {
        case 'activate':
            confirmMessage = `Yakin ingin mengaktifkan ${checkedBoxes.length} menu?`;
            break;
        case 'deactivate':
            confirmMessage = `Yakin ingin menonaktifkan ${checkedBoxes.length} menu?`;
            break;
        case 'delete':
            confirmMessage = `Yakin ingin menghapus ${checkedBoxes.length} menu? Data yang dihapus tidak dapat dikembalikan.`;
            break;
    }
    
    if (confirm(confirmMessage)) {
        document.getElementById('bulkForm').submit();
    }
}
</script>

</body>
</html>
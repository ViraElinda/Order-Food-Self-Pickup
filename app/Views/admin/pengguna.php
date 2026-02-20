<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Pengguna - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }
        .user-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .user-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .gradient-bg {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        }
        .stats-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #e2e8f0;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
    </style>
</head>
<body class="min-h-screen">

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
                            <i class="fas fa-users text-3xl text-white"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-white mb-2">Manajemen Pengguna</h1>
                            <p class="text-blue-100 text-lg">Kelola semua pengguna sistem dengan mudah</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="bg-white/20 rounded-xl p-4">
                            <p class="text-blue-100 text-sm">Halo Admin,</p>
                            <p class="font-bold text-white text-xl"><?= session('nama') ?></p>
                            <div class="flex items-center justify-end mt-2 gap-2">
                                <div class="w-8 h-8 bg-white/30 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user-shield text-sm text-white"></i>
                                </div>
                                <span class="text-sm text-blue-100">Administrator</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <?php
                $totalUsers = count($pengguna);
                $adminCount = count(array_filter($pengguna, fn($p) => $p['role'] == 'admin'));
                $penjualCount = count(array_filter($pengguna, fn($p) => $p['role'] == 'penjual'));
                $pembeliCount = count(array_filter($pengguna, fn($p) => $p['role'] == 'pembeli'));
                ?>
                <div class="stats-card rounded-2xl p-6 shadow-lg fade-in">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Total Pengguna</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2"><?= $totalUsers ?></p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-2xl">
                            <i class="fas fa-users text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="stats-card rounded-2xl p-6 shadow-lg fade-in">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Administrator</p>
                            <p class="text-3xl font-bold text-purple-600 mt-2"><?= $adminCount ?></p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-2xl">
                            <i class="fas fa-user-shield text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="stats-card rounded-2xl p-6 shadow-lg fade-in">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Penjual</p>
                            <p class="text-3xl font-bold text-emerald-600 mt-2"><?= $penjualCount ?></p>
                        </div>
                        <div class="bg-emerald-100 p-3 rounded-2xl">
                            <i class="fas fa-store text-emerald-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="stats-card rounded-2xl p-6 shadow-lg fade-in">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Pembeli</p>
                            <p class="text-3xl font-bold text-blue-600 mt-2"><?= $pembeliCount ?></p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-2xl">
                            <i class="fas fa-shopping-cart text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Controls Section -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
                <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
                    <!-- Search -->
                    <div class="flex-1 max-w-md">
                        <div class="relative">
                            <input type="text" id="searchInput" 
                                   placeholder="Cari nama, email, atau role..."
                                   class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                    </div>
                    
                    <!-- Filter -->
                    <div class="flex flex-wrap items-center gap-3">
                        <select id="roleFilter" 
                                class="px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <option value="all">Semua Role</option>
                            <option value="admin">Admin</option>
                            <option value="penjual">Penjual</option>
                            <option value="pembeli">Pembeli</option>
                        </select>
                        
                        <select id="statusFilter" 
                                class="px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <option value="all">Semua Status</option>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                        
                        <!-- Add User Button -->
                        <a href="/admin/pengguna/tambah" 
                           class="gradient-bg text-white px-6 py-3 rounded-xl font-semibold hover:shadow-xl transition-all duration-300 flex items-center gap-3 group">
                            <i class="fas fa-user-plus text-lg group-hover:animate-bounce"></i>
                            <span>Tambah Pengguna</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Enhanced Messages -->
            <?php if(session('success')): ?>
                <div class="mb-6 bg-gradient-to-r from-emerald-50 to-emerald-100 border-l-4 border-emerald-500 rounded-xl p-6 shadow-lg fade-in">
                    <div class="flex items-center">
                        <div class="bg-emerald-500 p-2 rounded-full mr-4">
                            <i class="fas fa-check text-white text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-emerald-800 font-semibold text-lg">Berhasil!</h3>
                            <p class="text-emerald-700 mt-1"><?= session('success') ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="mb-6 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 rounded-xl p-6 shadow-lg fade-in">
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

            <!-- Enhanced Table -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full" id="usersTable">
                        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-hashtag text-gray-400"></i>
                                        No
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-user text-gray-400"></i>
                                        Informasi Pengguna
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-shield-alt text-gray-400"></i>
                                        Role
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-toggle-on text-gray-400"></i>
                                        Status
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-cog text-gray-400"></i>
                                        Aksi
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if(empty($pengguna)): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="bg-gray-100 p-6 rounded-full mb-4">
                                                <i class="fas fa-users text-4xl text-gray-400"></i>
                                            </div>
                                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum Ada Pengguna</h3>
                                            <p class="text-gray-500 mb-6">Mulai dengan menambahkan pengguna pertama ke sistem</p>
                                            <a href="/admin/pengguna/tambah" 
                                               class="gradient-bg text-white px-6 py-3 rounded-xl font-semibold hover:shadow-xl transition-all duration-300 flex items-center gap-2">
                                                <i class="fas fa-plus"></i>
                                                Tambah Pengguna Pertama
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach($pengguna as $p): ?>
                                <tr class="user-card hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200" data-user='<?= json_encode($p) ?>'>
                                    <td class="px-6 py-6 whitespace-nowrap">
                                        <div class="flex items-center justify-center w-10 h-10 bg-blue-100 rounded-full">
                                            <span class="text-sm font-bold text-blue-600"><?= $no++ ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-6 whitespace-nowrap">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-xl flex items-center justify-center">
                                                <i class="fas fa-user text-white text-lg"></i>
                                            </div>
                                            <div>
                                                <div class="text-lg font-bold text-gray-900"><?= esc($p['nama']) ?></div>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <i class="fas fa-envelope text-gray-400 text-sm"></i>
                                                    <span class="text-sm text-gray-600"><?= esc($p['email']) ?></span>
                                                </div>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <i class="fas fa-clock text-gray-400 text-sm"></i>
                                                    <span class="text-xs text-gray-500">Bergabung <?= date('d M Y', strtotime($p['created_at'] ?? 'now')) ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-6 whitespace-nowrap">
                                        <?php if($p['role'] == 'admin'): ?>
                                            <div class="badge bg-purple-100 text-purple-800">
                                                <i class="fas fa-user-shield"></i>
                                                <span>Administrator</span>
                                            </div>
                                        <?php elseif($p['role'] == 'penjual'): ?>
                                            <div class="badge bg-emerald-100 text-emerald-800">
                                                <i class="fas fa-store"></i>
                                                <span>Penjual</span>
                                            </div>
                                        <?php else: ?>
                                            <div class="badge bg-blue-100 text-blue-800">
                                                <i class="fas fa-shopping-cart"></i>
                                                <span>Pembeli</span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-6 whitespace-nowrap">
                                        <?php if($p['status_aktif'] == 1): ?>
                                            <div class="badge bg-green-100 text-green-800">
                                                <i class="fas fa-check-circle"></i>
                                                <span>Aktif</span>
                                            </div>
                                        <?php else: ?>
                                            <div class="badge bg-red-100 text-red-800">
                                                <i class="fas fa-times-circle"></i>
                                                <span>Nonaktif</span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-6 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <a href="/admin/pengguna/edit/<?= $p['id_pengguna'] ?>" 
                                               class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-lg transition-all duration-200 hover:scale-110"
                                               title="Edit Pengguna">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="toggleUserStatus(<?= $p['id_pengguna'] ?>, <?= $p['status_aktif'] ?>)" 
                                                    class="<?= $p['status_aktif'] ? 'bg-orange-500 hover:bg-orange-600' : 'bg-green-500 hover:bg-green-600' ?> text-white p-2 rounded-lg transition-all duration-200 hover:scale-110"
                                                    title="<?= $p['status_aktif'] ? 'Nonaktifkan' : 'Aktifkan' ?> Pengguna">
                                                <i class="fas fa-<?= $p['status_aktif'] ? 'ban' : 'check' ?>"></i>
                                            </button>
                                                <!-- Hapus pengguna dinonaktifkan: tombol non-interaktif tanpa tulisan -->
                                                <button onclick="alert('Operasi hapus dinonaktifkan. Gunakan Nonaktifkan untuk menonaktifkan pengguna.')" 
                                                    class="bg-gray-100 text-gray-500 w-10 h-10 rounded-lg transition-all duration-200 cursor-not-allowed" 
                                                    title="Hapus Dinonaktifkan" disabled aria-hidden="true">
                                                </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>

    </div>

</div>

<script>
// Enhanced JavaScript with Search, Filter, and Actions
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const roleFilter = document.getElementById('roleFilter');
    const statusFilter = document.getElementById('statusFilter');
    const usersTable = document.getElementById('usersTable');
    const tableRows = usersTable.querySelectorAll('tbody tr[data-user]');

    // Search functionality
    searchInput.addEventListener('input', filterUsers);
    roleFilter.addEventListener('change', filterUsers);
    statusFilter.addEventListener('change', filterUsers);

    function filterUsers() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedRole = roleFilter.value;
        const selectedStatus = statusFilter.value;
        let visibleCount = 0;

        tableRows.forEach(row => {
            const userData = JSON.parse(row.dataset.user);
            const matchesSearch = 
                userData.nama.toLowerCase().includes(searchTerm) ||
                userData.email.toLowerCase().includes(searchTerm) ||
                userData.role.toLowerCase().includes(searchTerm);
            
            const matchesRole = selectedRole === 'all' || userData.role === selectedRole;
            const matchesStatus = selectedStatus === 'all' || userData.status_aktif == selectedStatus;

            if (matchesSearch && matchesRole && matchesStatus) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Show/hide no results message
        updateNoResultsMessage(visibleCount);
    }

    function updateNoResultsMessage(visibleCount) {
        let noResultsRow = document.getElementById('no-results-row');
        
        if (visibleCount === 0 && tableRows.length > 0) {
            if (!noResultsRow) {
                noResultsRow = document.createElement('tr');
                noResultsRow.id = 'no-results-row';
                noResultsRow.innerHTML = `
                    <td colspan="5" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center">
                            <div class="bg-gray-100 p-6 rounded-full mb-4">
                                <i class="fas fa-search text-4xl text-gray-400"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak Ada Hasil</h3>
                            <p class="text-gray-500">Tidak ditemukan pengguna yang sesuai dengan kriteria pencarian</p>
                        </div>
                    </td>
                `;
                usersTable.querySelector('tbody').appendChild(noResultsRow);
            }
            noResultsRow.style.display = '';
        } else if (noResultsRow) {
            noResultsRow.style.display = 'none';
        }
    }

    // Add entrance animations
    const cards = document.querySelectorAll('.fade-in');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});

// Toggle user status
function toggleUserStatus(userId, currentStatus) {
    const action = currentStatus ? 'menonaktifkan' : 'mengaktifkan';
    const confirmMsg = `Apakah Anda yakin ingin ${action} pengguna ini?`;
    
    if (confirm(confirmMsg)) {
        // Create loading state
        showLoading('Mengubah status pengguna...');
        window.location.href = `/admin/pengguna/toggle-status/${userId}`;
    }
}

// Delete user with enhanced confirmation
function deleteUser(userId, userName) {
    const modal = createDeleteModal(userId, userName);
    document.body.appendChild(modal);
}

function createDeleteModal(userId, userName) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    modal.innerHTML = `
        <div class="bg-white rounded-2xl p-8 max-w-md mx-4 shadow-2xl">
            <div class="text-center">
                <div class="bg-red-100 p-4 rounded-full w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                    <i class="fas fa-trash text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Hapus Pengguna</h3>
                <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menghapus pengguna <strong>${userName}</strong>? Tindakan ini tidak dapat dibatalkan.</p>
                <div class="flex gap-3 justify-center">
                    <button onclick="this.closest('.fixed').remove()" 
                            class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition">
                        Batal
                    </button>
                    <button onclick="confirmDelete(${userId})" 
                            class="px-6 py-3 bg-red-500 text-white rounded-xl font-semibold hover:bg-red-600 transition">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    `;
    return modal;
}

function confirmDelete(userId) {
    showLoading('Menghapus pengguna...');
    window.location.href = `/admin/pengguna/hapus/${userId}`;
}

// Loading overlay
function showLoading(message = 'Memproses...') {
    const overlay = document.createElement('div');
    overlay.id = 'loadingOverlay';
    overlay.className = 'fixed inset-0 bg-gradient-to-br from-blue-900/80 to-purple-700/80 backdrop-blur-sm flex items-center justify-center z-50';
    overlay.innerHTML = `
        <div class="bg-white rounded-2xl p-8 flex flex-col items-center gap-6 shadow-2xl border border-blue-100 max-w-sm mx-4">
            <div class="relative">
                <div class="w-16 h-16 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin"></div>
                <i class="fas fa-users absolute inset-0 m-auto text-blue-600 text-lg"></i>
            </div>
            <div class="text-center">
                <p class="text-gray-800 font-semibold text-lg mb-1">${message}</p>
                <p class="text-gray-500 text-sm">Mohon tunggu sebentar</p>
            </div>
        </div>
    `;
    document.body.appendChild(overlay);
}
</script>

</body>
</html>
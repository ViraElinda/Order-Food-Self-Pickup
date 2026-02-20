<?php
use App\Models\NotificationModel;

// Dapatkan role dari session
$role = session()->get('role');
$nama = session()->get('nama') ?? 'Pengguna';
$idPengguna = session()->get('id_pengguna');

// Konfigurasi sidebar berdasarkan role         
$sidebarConfig = [
    'admin' => [
        'title' => 'Order Makanan',
        'subtitle' => 'Panel Admin',
        'color' => 'emerald',
        'menus' => [
            [
                'label' => 'Dashboard',
                'url' => '/admin',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
            ],
            [
                'label' => 'Kelola Pengguna',
                'url' => '/admin/pengguna',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>',
            ],
            [
                'label' => 'Manajemen Voucher',
                'url' => '/admin/voucher',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>',
                'badge' => 'NEW',
            ],
            [
                'label' => 'Laporan',
                'url' => '/admin/laporan-terpadu',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
            ],
            [
                'label' => 'Keuangan',
                'url' => '/laporan-keuangan',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            ],
            [
                'label' => 'Gudang',
                'url' => '/admin/gudang',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/>',
            ],
            [
                'label' => 'Notifikasi',
                'url' => '/notification',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>',
                'hasNotification' => true,
            ],
        ]
    ],
    'pembeli' => [
        'title' => 'Order Makanan',
        'subtitle' => 'Panel Pembeli',
        'color' => 'emerald',
        'menus' => [
            [
                'label' => 'Dashboard',
                'url' => '/pembeli',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
            ],
            [
                'label' => 'Daftar Menu',
                'url' => '/pembeli/menu',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>',
            ],
            [
                'label' => 'Keranjang',
                'url' => '/pembeli/keranjang',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>',
            ],
            [
                'label' => 'Aktivitas',
                'url' => '/pembeli/aktivitas',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
            ],
            [
                'label' => 'Notifikasi',
                'url' => '/notification',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>',
                'hasNotification' => true,
            ],
        ]
    ],
    'penjual' => [
        'title' => 'Order Makanan',
        'subtitle' => 'Panel Penjual',
        'color' => 'emerald',
        'menus' => [
            [
                'label' => 'Dashboard',
                'url' => '/penjual',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
            ],
            [
                'label' => 'Menu Saya',
                'url' => '/penjual/menu',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>',
            ],
            [
                'label' => 'Stok',
                'url' => '/penjual/stok',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>',
            ],
            [
                'label' => 'Gudang',
                'url' => '/penjual/gudang',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/>',
            ],
            [
                'label' => 'Pesanan',
                'url' => '/penjual/pesanan',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>',
                'hasNotification' => true,
            ],
            [
                'label' => 'Riwayat Pesanan',
                'url' => '/penjual/pesanan/riwayat',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            ],
            [
                'label' => 'Review',
                'url' => '/penjual/review',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>',
            ],
            [
                'label' => 'Notifikasi',
                'url' => '/notification',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>',
                'hasNotification' => true,
            ],
        ]
    ]
];

// Ambil konfigurasi sesuai role
$config = $sidebarConfig[$role] ?? $sidebarConfig['pembeli'];
$color = $config['color'];

// Ambil notifikasi jika ada ID pengguna
$notifs = [];
$unreadCount = 0;
if ($idPengguna) {
    $notifModel = new NotificationModel();
    $notifs = $notifModel
        ->where('id_pengguna', $idPengguna)
        ->orderBy('created_at', 'DESC')
        ->findAll();
    
    foreach ($notifs as $n) {
        if ($n['status'] === 'unread') {
            $unreadCount++;
        }
    }
}

// Hitung jumlah stok_masuk pending untuk ditampilkan sebagai badge di sidebar
$pendingGudang = 0;
try {
    $stokMasukModel = new \App\Models\StokMasukModel();
    $pendingGudang = $stokMasukModel->where('status', 'pending')->countAllResults();
} catch (\Throwable $e) {
    // ignore if model missing or DB not available during some requests
    $pendingGudang = 0;
}

// Helper untuk menentukan link aktif
$current = uri_string();
$isActive = function ($url) use ($current, $color, $role) {
    $path = ltrim($url, '/');
    $activeClass = "flex items-center gap-2 px-4 py-2 rounded-lg bg-{$color}-600 text-white font-medium";
    $normalClass = "flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-{$color}-700 text-{$color}-100";
    
    // Normalisasi current path
    $currentPath = trim($current, '/');
    
    // Untuk dashboard (URL hanya role saja tanpa path tambahan)
    if ($path === strtolower($role) || $path === strtolower($role) . '/index') {
        return ($currentPath === strtolower($role) || $currentPath === '' || $currentPath === strtolower($role) . '/index') ? $activeClass : $normalClass;
    }
    
    // Untuk halaman lainnya, cek exact match atau starts_with
    if ($path !== '') {
        // Exact match lebih diprioritaskan
        if ($currentPath === $path) {
            return $activeClass;
        }
        // Atau starts_with untuk sub-halaman (tapi pastikan ada separator)
        if (str_starts_with($currentPath, $path . '/')) {
            return $activeClass;
        }
    }
    
    return $normalClass;
};
?>

<!-- Sidebar Custom Styles -->
<style>
    /* Custom Scrollbar for Sidebar */
    .scrollbar-thin {
        scrollbar-width: thin;
    }
    .scrollbar-thin::-webkit-scrollbar {
        width: 6px;
    }
    .scrollbar-thin::-webkit-scrollbar-track {
        background: rgba(0, 0, 0, 0.1);
        border-radius: 3px;
    }
    .scrollbar-thin::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.3);
        border-radius: 3px;
    }
    .scrollbar-thin::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.5);
    }
</style>

<!-- SIDEBAR -->
<aside class="hidden lg:flex lg:flex-col w-64 bg-<?= $color ?>-800 text-white shadow-lg fixed top-0 left-0 h-screen z-30">
    <!-- Header -->
    <div class="p-6 border-b border-<?= $color ?>-700 flex-shrink-0">
        <h1 class="text-xl font-semibold"><?= esc($config['title']) ?></h1>
        <p class="text-sm text-<?= $color ?>-200 mt-1"><?= esc($config['subtitle']) ?></p>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-4 space-y-2 overflow-y-auto scrollbar-thin scrollbar-thumb-<?= $color ?>-600 scrollbar-track-<?= $color ?>-800">
        <?php foreach ($config['menus'] as $menu): ?>
            <?php if (isset($menu['hasNotification']) && $menu['hasNotification']): ?>
                <!-- Menu dengan notifikasi -->
                <div class="relative group">
                    <a href="<?= esc($menu['url']) ?>" class="<?= $isActive($menu['url']) ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <?= $menu['icon'] ?>
                        </svg>
                        <span class="flex-1"><?= esc($menu['label']) ?></span>
                        <?php if ($unreadCount > 0): ?>
                            <span class="ml-2 inline-block bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                                <?= $unreadCount ?>
                            </span>
                        <?php endif; ?>
                    </a>

                    <!-- Dropdown notifikasi (muncul saat hover) -->
                    <?php if (!empty($notifs)): ?>
                        <div class="absolute left-full top-0 w-80 bg-white text-gray-800 rounded-lg shadow-2xl ml-2 z-[9999] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 border border-gray-200">
                            <div class="p-4 border-b border-gray-200 font-semibold text-gray-800 bg-gray-50 rounded-t-lg">
                                <div class="flex items-center justify-between">
                                    <span>Notifikasi Terbaru</span>
                                    <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full"><?= count($notifs) ?></span>
                                </div>
                            </div>
                            <div class="max-h-96 overflow-y-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100">
                                <?php foreach ($notifs as $n): ?>
                                    <a href="<?= esc($n['link']) ?>?notif=<?= $n['id'] ?>" 
                                       class="block px-4 py-2 hover:bg-gray-100 border-b border-gray-100 <?= $n['status'] === 'unread' ? 'bg-blue-50 font-semibold' : '' ?>">
                                        <div class="text-sm"><?= esc($n['pesan']) ?></div>
                                        <div class="text-xs text-gray-400 mt-1">
                                            <?= date('d M Y, H:i', strtotime($n['created_at'])) ?>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <!-- Menu biasa -->
                <a href="<?= esc($menu['url']) ?>" class="<?= $isActive($menu['url']) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <?= $menu['icon'] ?>
                    </svg>
                    <span><?= esc($menu['label']) ?></span>
                    <?php if (($menu['url'] === '/penjual/gudang' || $menu['url'] === '/admin/gudang') && $pendingGudang > 0): ?>
                        <span class="ml-2 inline-block bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                            <?= $pendingGudang ?>
                        </span>
                    <?php endif; ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>

    <!-- Footer / Logout Button -->
    <div class="p-4 border-t border-<?= $color ?>-700 flex-shrink-0">
        <a href="/logout" class="block w-full text-center px-3 py-2 rounded-md bg-<?= $color ?>-500 text-white font-medium hover:bg-<?= $color ?>-400 transition">
            Logout
        </a>
    </div>
</aside>

<!-- Mobile Menu Button (Optional - untuk responsive) -->
<button id="mobile-menu-btn" class="lg:hidden fixed top-4 left-4 z-50 bg-<?= $color ?>-800 text-white p-2 rounded-md shadow-lg">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
    </svg>
</button>

<!-- Mobile Sidebar Overlay -->
<div id="mobile-sidebar" class="lg:hidden fixed inset-0 z-40 hidden">
    <div class="absolute inset-0 bg-black opacity-50" id="mobile-overlay"></div>
    <aside class="absolute left-0 top-0 bottom-0 w-64 bg-<?= $color ?>-800 text-white shadow-lg transform -translate-x-full transition-transform duration-300" id="mobile-sidebar-content">
        <!-- Header -->
        <div class="p-6 border-b border-<?= $color ?>-700">
            <h1 class="text-xl font-semibold"><?= esc($config['title']) ?></h1>
            <p class="text-sm text-<?= $color ?>-200 mt-1"><?= esc($config['subtitle']) ?></p>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <?php foreach ($config['menus'] as $menu): ?>
                <a href="<?= esc($menu['url']) ?>" class="<?= $isActive($menu['url']) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <?= $menu['icon'] ?>
                    </svg>
                    <span class="flex-1"><?= esc($menu['label']) ?></span>
                    <?php if ((isset($menu['hasNotification']) && $menu['hasNotification'] && $unreadCount > 0) || (($menu['url'] === '/penjual/gudang' || $menu['url'] === '/admin/gudang') && $pendingGudang > 0)): ?>
                        <span class="ml-2 inline-block bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                            <?= (isset($menu['hasNotification']) && $menu['hasNotification']) ? $unreadCount : $pendingGudang ?>
                        </span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <!-- Footer / Logout Button -->
        <div class="p-4 border-t border-<?= $color ?>-700">
            <a href="/logout" class="block w-full text-center px-3 py-2 rounded-md bg-<?= $color ?>-500 text-white font-medium hover:bg-<?= $color ?>-400 transition">
                Logout
            </a>
        </div>
    </aside>
</div>

<!-- JavaScript untuk Mobile Menu -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileSidebar = document.getElementById('mobile-sidebar');
    const mobileSidebarContent = document.getElementById('mobile-sidebar-content');
    const mobileOverlay = document.getElementById('mobile-overlay');

    // Toggle mobile menu
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileSidebar.classList.toggle('hidden');
            setTimeout(() => {
                mobileSidebarContent.classList.toggle('-translate-x-full');
            }, 10);
        });
    }

    // Close mobile menu when overlay clicked
    if (mobileOverlay) {
        mobileOverlay.addEventListener('click', function() {
            mobileSidebarContent.classList.add('-translate-x-full');
            setTimeout(() => {
                mobileSidebar.classList.add('hidden');
            }, 300);
        });
    }
});
</script>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifikasi - Fleet Logistic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        /* Food Icons Background */
        .food-icon-bg {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border: 2px solid #fcd34d;
        }

        .order-icon-bg {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            border: 2px solid #34d399;
        }

        .payment-icon-bg {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            border: 2px solid #60a5fa;
        }

        .review-icon-bg {
            background: linear-gradient(135deg, #f3e8ff, #e9d5ff);
            border: 2px solid #a855f7;
        }

        .stock-icon-bg {
            background: linear-gradient(135deg, #ffe4e6, #fecdd3);
            border: 2px solid #fb7185;
        }

        /* Animations */
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.7;
                transform: scale(1.05);
            }
        }

        .animate-slideInRight {
            animation: slideInRight 0.5s ease;
        }

        .animate-pulse-food {
            animation: pulse 1.5s ease-in-out infinite;
        }

        .animate-bounce-gentle {
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-5px);
            }
        }

        /* Custom Scrollbar */
        .scrollbar-custom::-webkit-scrollbar {
            width: 6px;
        }

        .scrollbar-custom::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .scrollbar-custom::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            border-radius: 10px;
        }

        .scrollbar-custom::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #d97706, #f59e0b);
        }

        /* Badge Styles */
        .badge-primary {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            color: white;
            font-weight: 600;
        }

        .badge-success {
            background: linear-gradient(135deg, #10b981, #34d399);
            color: white;
            font-weight: 600;
        }

        .badge-danger {
            background: linear-gradient(135deg, #ef4444, #f87171);
            color: white;
            font-weight: 600;
        }

        .badge-info {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            color: white;
            font-weight: 600;
        }

        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            color: white;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #d97706, #f59e0b);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(245, 158, 11, 0.3);
        }

        .btn-secondary {
            background: white;
            border: 2px solid #e5e7eb;
            color: #374151;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            border-color: #f59e0b;
            color: #f59e0b;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            border: 2px solid #fca5a5;
            color: #dc2626;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #fecaca, #fca5a5);
            color: white;
            transform: translateY(-2px);
        }

        /* Status Indicators */
        .status-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 8px;
        }

        .status-active {
            background: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
        }

        .status-pending {
            background: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
        }

        .status-processing {
            background: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

<!-- Main Layout with Sidebar -->
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <?= view('_sidebar') ?>

    <!-- Main Content Area -->
    <div class="flex-1 lg:ml-64">
        <!-- Navigation Bar -->
        <nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Mobile menu button -->
                    <div class="lg:hidden">
                        <button id="mobile-menu-button" class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>
                    
                    <!-- Page Title -->
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-bell text-white text-sm"></i>
                        </div>
                        <h1 class="text-xl font-semibold text-gray-900">Notifikasi</h1>
                    </div>
                    
                    <!-- User Info -->
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-gray-600 text-sm"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700"><?= session('nama') ?? 'User' ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content Container -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

<?php
// FUNGSI timeAgo DITARUH DI SINI (di dalam view)
function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if($diff < 60) {
        return 'Baru saja';
    } elseif($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' menit yang lalu';
    } elseif($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' jam yang lalu';
    } elseif($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' hari yang lalu';
    } elseif($diff < 2592000) {
        $weeks = floor($diff / 604800);
        return $weeks . ' minggu yang lalu';
    } else {
        return date('d M Y', $timestamp);
    }
}

// Fungsi untuk menentukan icon berdasarkan pesan
function getNotificationIcon($pesan) {
    $iconData = [
        'type' => 'info',
        'icon_bg' => 'food-icon-bg',
        'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />',
        'badge_class' => 'badge-primary',
        'icon_color' => 'text-amber-600'
    ];
    
    if(stripos($pesan, 'pesanan') !== false || stripos($pesan, 'order') !== false || stripos($pesan, 'masuk') !== false) {
        $iconData = [
            'type' => 'order',
            'icon_bg' => 'order-icon-bg',
            'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />',
            'badge_class' => 'badge-success',
            'icon_color' => 'text-emerald-600'
        ];
    } elseif(stripos($pesan, 'pembayaran') !== false || stripos($pesan, 'bayar') !== false || stripos($pesan, 'payment') !== false) {
        $iconData = [
            'type' => 'payment',
            'icon_bg' => 'payment-icon-bg',
            'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />',
            'badge_class' => 'badge-info',
            'icon_color' => 'text-blue-600'
        ];
    } elseif(stripos($pesan, 'review') !== false || stripos($pesan, 'rating') !== false || stripos($pesan, 'ulasan') !== false) {
        $iconData = [
            'type' => 'review',
            'icon_bg' => 'review-icon-bg',
            'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />',
            'badge_class' => 'badge-primary',
            'icon_color' => 'text-purple-600'
        ];
    } elseif(stripos($pesan, 'stok') !== false || stripos($pesan, 'gudang') !== false || stripos($pesan, 'menu') !== false) {
        $iconData = [
            'type' => 'stock',
            'icon_bg' => 'stock-icon-bg',
            'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />',
            'badge_class' => 'badge-danger',
            'icon_color' => 'text-rose-600'
        ];
    }
    
    return $iconData;
}
?>

        <!-- Main Content Container -->
        <div class="px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-bell text-white text-xl"></i>
                            </div>
                            <?php if(isset($unreadCount) && $unreadCount > 0): ?>
                                <span class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center">
                                    <?= $unreadCount > 9 ? '9+' : $unreadCount ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold text-gray-900">Notifikasi</h2>
                            <p class="text-gray-600 mt-1">
                                <?php if(isset($unreadCount) && $unreadCount > 0): ?>
                                    Anda memiliki <?= $unreadCount ?> notifikasi baru
                                <?php else: ?>
                                    Semua notifikasi sudah dibaca
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex items-center space-x-3">
                        <?php if(isset($unreadCount) && $unreadCount > 0): ?>
                            <a href="<?= base_url('notification/mark-all-read') ?>" 
                               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center space-x-2">
                                <i class="fas fa-check-double"></i>
                                <span>Tandai Semua Dibaca</span>
                            </a>
                        <?php endif; ?>
                        
                        <button onclick="showDeleteAllModal()" 
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center space-x-2">
                            <i class="fas fa-trash"></i>
                            <span>Hapus Semua</span>
                        </button>
                    </div>
                </div>
            </div>

    <!-- Success Message -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-check-circle text-green-400 text-xl"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-green-800"><?= session()->getFlashdata('success') ?></p>
            </div>
            <div class="ml-auto">
                <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    <?php endif; ?>

    <?php if (empty($notifications)): ?>
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
            <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                <i class="fas fa-bell-slash text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak Ada Notifikasi</h3>
            <p class="text-gray-600 mb-6">Belum ada notifikasi untuk ditampilkan</p>
            <a href="<?= base_url() ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors inline-flex items-center space-x-2">
                <i class="fas fa-home"></i>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>
    <?php else: ?>
        <!-- Notifications List -->
        <div class="space-y-4">
            <?php foreach($notifications as $notif): ?>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow <?= $notif['status'] == 'unread' ? 'border-l-4 border-l-blue-500 bg-blue-50' : '' ?>">
                    <div class="flex items-start space-x-4">
                        <!-- Icon -->
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                                <?php 
                                    $icon = 'fa-info-circle';
                                    if(stripos($notif['pesan'], 'pesanan') !== false) $icon = 'fa-shopping-bag';
                                    elseif(stripos($notif['pesan'], 'pembayaran') !== false) $icon = 'fa-credit-card';
                                    elseif(stripos($notif['pesan'], 'stok') !== false) $icon = 'fa-box';
                                ?>
                                <i class="fas <?= $icon ?> text-white"></i>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <p class="text-gray-900 <?= $notif['status'] == 'unread' ? 'font-semibold' : '' ?>">
                                        <?= esc($notif['pesan']) ?>
                                    </p>
                                    <div class="mt-2 flex items-center space-x-4 text-sm text-gray-500">
                                        <span class="flex items-center space-x-1">
                                            <i class="fas fa-clock"></i>
                                            <span><?= timeAgo($notif['created_at']) ?></span>
                                        </span>
                                        <?php if($notif['status'] == 'unread'): ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                Baru
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Action Menu -->
                                <div class="flex items-center space-x-2 ml-4">
                                    <?php if($notif['status'] == 'unread'): ?>
                                        <a href="<?= base_url('notification/mark-read/' . $notif['id']) ?>" 
                                           class="text-blue-600 hover:text-blue-800 p-2 rounded-lg hover:bg-blue-50 transition-colors"
                                           title="Tandai sudah dibaca">
                                            <i class="fas fa-check"></i>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="<?= base_url('notification/delete/' . $notif['id']) ?>" 
                                       onclick="return confirm('Yakin ingin menghapus notifikasi ini?')"
                                       class="text-red-600 hover:text-red-800 p-2 rounded-lg hover:bg-red-50 transition-colors"
                                       title="Hapus notifikasi">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 transform transition-all animate-slideInRight">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-12 h-12 bg-gradient-to-br from-red-100 to-red-200 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-900">Hapus Notifikasi</h3>
                <p class="text-sm text-gray-600">Pilih opsi yang ingin dihapus</p>
            </div>
        </div>
        
        <div class="space-y-3 mb-6">
            <a href="<?= site_url('notification/delete-all-read') ?>" 
               class="block w-full p-4 bg-gray-50 hover:bg-gray-100 rounded-xl text-left transition-all border border-gray-200 hover:border-gray-300">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-amber-100 to-amber-200 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div>
                            <span class="text-sm font-semibold text-gray-900">Hapus yang sudah dibaca</span>
                            <p class="text-xs text-gray-500 mt-0.5">Hapus semua notifikasi yang telah dibaca</p>
                        </div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </div>
            </a>
            
            <a href="<?= site_url('notification/delete-all') ?>" 
               class="block w-full p-4 bg-gradient-to-br from-red-50 to-red-100 hover:from-red-100 hover:to-red-200 rounded-xl text-left transition-all border border-red-200 hover:border-red-300">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-red-100 to-red-200 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div>
                            <span class="text-sm font-semibold text-red-900">Hapus semua notifikasi</span>
                            <p class="text-xs text-red-600 mt-0.5">Hapus semua notifikasi yang ada</p>
                        </div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </div>
            </a>
        </div>
        
        <div class="flex gap-3">
            <button onclick="document.getElementById('deleteModal').classList.add('hidden')" 
                    class="flex-1 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-all">
                Batal
            </button>
        </div>
    </div>
</div>

<!-- JavaScript untuk interaktivitas -->
<script>
    // Mobile menu toggle
    document.getElementById('mobile-menu-button').addEventListener('click', function() {
        const sidebar = document.querySelector('.sidebar');
        if (sidebar) {
            sidebar.classList.toggle('-translate-x-full');
        }
    });

    // Modal functions
    function showDeleteModal() {
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function hideDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    function showDeleteAllModal() {
        if(confirm('Yakin ingin menghapus semua notifikasi?')) {
            window.location.href = '<?= base_url('notification/delete-all') ?>';
        }
    }

    // Auto hide success message
    setTimeout(function() {
        const successMsg = document.querySelector('.bg-green-50');
        if(successMsg) {
            successMsg.style.opacity = '0';
            successMsg.style.transform = 'translateX(100%)';
            setTimeout(() => successMsg.remove(), 300);
        }
    }, 5000);

    // Smooth transitions
    document.addEventListener('DOMContentLoaded', function() {
        // Add fade in animation to notification items
        const items = document.querySelectorAll('.space-y-4 > div');
        items.forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            setTimeout(() => {
                item.style.transition = 'all 0.3s ease';
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>

</body>
</html> 
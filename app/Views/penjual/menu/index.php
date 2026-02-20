<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menu Saya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .menu-card {
            transition: all 0.3s ease;
        }
        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.1);
        }
        .badge-status {
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">Menu Saya</h2>
                                <p class="text-sm text-gray-500 mt-0.5">Kelola dan atur menu Anda</p>
                            </div>
                        </div>
                    </div>
                    <a href="/penjual/menu/tambah" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-emerald-500 text-white font-semibold rounded-lg hover:from-emerald-700 hover:to-emerald-600 transition shadow-lg hover:shadow-xl transform hover:scale-[1.02]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Tambah Menu Baru
                    </a>
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

            <?php if (empty($menu)): ?>
                <!-- EMPTY STATE -->
                <div class="bg-white rounded-2xl shadow-sm p-12 text-center">
                    <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Menu</h3>
                    <p class="text-gray-500 mb-6">Mulai tambahkan menu untuk ditampilkan ke pembeli</p>
                    <a href="/penjual/menu/tambah" class="inline-flex items-center px-6 py-3 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 transition shadow-lg hover:shadow-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Tambah Menu Pertama
                    </a>
                </div>
            <?php else: ?>

            <!-- STATS SUMMARY -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Total Menu</p>
                            <p class="text-2xl font-bold text-gray-800"><?= count($menu) ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-green-100 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Tersedia</p>
                            <p class="text-2xl font-bold text-green-600"><?= count(array_filter($menu, fn($m) => $m['status_tersedia'] === 'tersedia')) ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-red-100 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Habis</p>
                            <p class="text-2xl font-bold text-red-600"><?= count(array_filter($menu, fn($m) => $m['status_tersedia'] === 'habis')) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MENU GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($menu as $m): ?>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden menu-card flex flex-col h-full">
                    
                    <!-- IMAGE -->
                    <div class="relative h-56 bg-gradient-to-br from-slate-50 to-slate-100">
                        <?php if (!empty($m['foto']) && file_exists('uploads/menu/'.$m['foto'])): ?>
                            <img src="/uploads/menu/<?= $m['foto'] ?>" alt="<?= $m['nama_menu'] ?>" class="w-full h-full object-contain">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-emerald-100 to-emerald-50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        <?php endif; ?>
                        
                        <!-- STATUS BADGE -->
                        <div class="absolute top-3 right-3">
                            <?php if ($m['status_tersedia'] === 'tersedia'): ?>
                                <span class="badge-status px-3 py-1.5 text-xs font-bold rounded-full bg-green-500 text-white shadow-lg flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Tersedia
                                </span>
                            <?php else: ?>
                                <span class="badge-status px-3 py-1.5 text-xs font-bold rounded-full bg-red-500 text-white shadow-lg flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Habis
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- CONTENT -->
                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="font-bold text-lg text-gray-800 mb-2 line-clamp-1"><?= $m['nama_menu'] ?></h3>
                        
                        <?php if (!empty($m['deskripsi'])): ?>
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2"><?= $m['deskripsi'] ?></p>
                        <?php endif; ?>
                        
                        <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-100">
                            <div>
                                <p class="text-xs text-gray-500">Harga</p>
                                <p class="text-2xl font-bold text-emerald-600">Rp <?= number_format($m['harga']) ?></p>
                            </div>
                        </div>

                        <!-- Bahan Info -->
                        <?php if (!empty($m['bahan_info'])): ?>
                            <div class="mb-4">
                                <p class="text-xs font-semibold text-gray-600 mb-2 flex items-center gap-1">
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                    Bahan:
                                </p>
                                <div class="flex flex-wrap gap-1">
                                    <?php foreach ($m['bahan_info'] as $b): ?>
                                        <span class="text-xs px-2 py-1 rounded <?= $b['sufficient'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                                            <?= esc($b['nama']) ?> (<?= $b['stok'] ?>/<?= $b['dibutuhkan'] ?> <?= $b['satuan'] ?>)
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="mb-4">
                                <p class="text-xs text-amber-600 bg-amber-50 px-2 py-1 rounded">⚠️ Belum ada bahan terdaftar</p>
                            </div>
                        <?php endif; ?>

                        <!-- ACTIONS -->
                        <div class="flex gap-2 mt-auto">
                            <!-- Toggle Status Button -->
                            <?php if ($m['status_tersedia'] === 'habis'): ?>
                                <a href="/penjual/menu/toggleStatus/<?= $m['id_menu'] ?>" 
                                   class="flex-1 px-4 py-2.5 bg-emerald-500 text-white text-center font-semibold rounded-lg hover:bg-emerald-600 transition flex items-center justify-center gap-2"
                                   title="Tandai Tersedia">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Tersedia
                                </a>
                            <?php else: ?>
                                <a href="/penjual/menu/toggleStatus/<?= $m['id_menu'] ?>" 
                                   class="flex-1 px-4 py-2.5 bg-slate-500 text-white text-center font-semibold rounded-lg hover:bg-slate-600 transition flex items-center justify-center gap-2"
                                   title="Tandai Habis">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Habis
                                </a>
                            <?php endif; ?>
                            
                            <a href="/penjual/menu/edit/<?= $m['id_menu'] ?>" 
                               class="px-4 py-2.5 bg-amber-500 text-white text-center font-semibold rounded-lg hover:bg-amber-600 transition flex items-center justify-center gap-2"
                               title="Edit Menu">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <a href="/penjual/menu/hapus/<?= $m['id_menu'] ?>" 
                               onclick="return confirm('Yakin ingin menghapus menu ini?')"
                               class="px-4 py-2.5 bg-red-500 text-white text-center font-semibold rounded-lg hover:bg-red-600 transition flex items-center justify-center"
                               title="Hapus Menu">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

        </main>
    </div>

</div>

</body>
</html>

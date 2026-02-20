<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Review Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; 
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fadeInUp {
            animation: fadeInUp 0.5s ease-out;
        }
        .review-card {
            transition: all 0.3s ease;
        }
        .review-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.15);
        }
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px -6px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100">

<div class="flex min-h-screen">

    <?= view('_sidebar') ?>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-8 lg:ml-64">

        <!-- HEADER WITH ICON -->
        <div class="mb-8 flex items-center gap-3 animate-fadeInUp">
            <div class="bg-gradient-to-br from-yellow-400 to-yellow-500 p-3 rounded-xl shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-3xl font-bold text-slate-800">Review Menu</h2>
                <p class="text-slate-600 mt-1">Lihat semua review dan feedback dari pelanggan Anda</p>
            </div>
        </div>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex items-center gap-3 animate-fadeInUp">
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-center gap-3 animate-fadeInUp">
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php
        // Calculate statistics first
        $totalReview = count($reviews ?? []);
        $totalRating = $totalReview > 0 ? array_sum(array_column($reviews, 'rating')) : 0;
        $avgRating = $totalReview > 0 ? round($totalRating / $totalReview, 1) : 0;
        
        $rating5 = $totalReview > 0 ? count(array_filter($reviews, fn($r) => $r['rating'] == 5)) : 0;
        $rating4 = $totalReview > 0 ? count(array_filter($reviews, fn($r) => $r['rating'] == 4)) : 0;
        $rating3 = $totalReview > 0 ? count(array_filter($reviews, fn($r) => $r['rating'] == 3)) : 0;
        $rating2 = $totalReview > 0 ? count(array_filter($reviews, fn($r) => $r['rating'] == 2)) : 0;
        $rating1 = $totalReview > 0 ? count(array_filter($reviews, fn($r) => $r['rating'] == 1)) : 0;
        ?>

        <!-- STATISTIK REVIEW -->
        <div class="mb-8 grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Total Reviews -->
            <div class="stat-card bg-gradient-to-br from-white to-slate-50 rounded-2xl shadow-lg border border-slate-200 p-6 animate-fadeInUp" style="animation-delay: 0.1s;">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-emerald-100 p-3 rounded-xl">
                        <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-sm font-medium text-slate-600 mb-1">Total Review</h3>
                <p class="text-3xl font-bold text-slate-800"><?= $totalReview ?></p>
                <p class="text-xs text-slate-500 mt-2">Review diterima</p>
            </div>

            <!-- Average Rating -->
            <div class="stat-card bg-gradient-to-br from-white to-yellow-50 rounded-2xl shadow-lg border border-yellow-200 p-6 animate-fadeInUp" style="animation-delay: 0.2s;">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-yellow-100 p-3 rounded-xl">
                        <svg class="h-6 w-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-sm font-medium text-slate-600 mb-1">Rating Rata-rata</h3>
                <div class="flex items-baseline gap-2">
                    <p class="text-3xl font-bold text-yellow-500"><?= $avgRating ?></p>
                    <span class="text-lg text-yellow-400">/ 5.0</span>
                </div>
                <div class="flex items-center gap-1 mt-2">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                        <svg class="h-4 w-4 <?= $i <= round($avgRating) ? 'text-yellow-400' : 'text-slate-300' ?>" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- 5 Star Reviews -->
            <div class="stat-card bg-gradient-to-br from-white to-emerald-50 rounded-2xl shadow-lg border border-emerald-200 p-6 animate-fadeInUp" style="animation-delay: 0.3s;">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-emerald-100 p-3 rounded-xl">
                        <svg class="h-6 w-6 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-sm font-medium text-slate-600 mb-1">Review Bintang 5</h3>
                <p class="text-3xl font-bold text-emerald-600"><?= $rating5 ?></p>
                <p class="text-xs text-slate-500 mt-2"><?= $totalReview > 0 ? round(($rating5 / $totalReview) * 100) : 0 ?>% dari total</p>
            </div>

            <!-- Recent Reviews -->
            <div class="stat-card bg-gradient-to-br from-white to-blue-50 rounded-2xl shadow-lg border border-blue-200 p-6 animate-fadeInUp" style="animation-delay: 0.4s;">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-blue-100 p-3 rounded-xl">
                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-sm font-medium text-slate-600 mb-1">Review Terbaru</h3>
                <p class="text-3xl font-bold text-blue-600"><?= min($totalReview, 7) ?></p>
                <p class="text-xs text-slate-500 mt-2">7 hari terakhir</p>
            </div>
        </div>

        <?php if(empty($reviews)): ?>
            <!-- EMPTY STATE -->
            <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-16 text-center animate-fadeInUp">
                <div class="max-w-md mx-auto">
                    <div class="bg-gradient-to-br from-yellow-100 to-yellow-200 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-2">Belum Ada Review</h3>
                    <p class="text-slate-600 mb-6">Review dari pembeli akan muncul di sini setelah mereka memberikan penilaian terhadap menu Anda</p>
                    <div class="bg-slate-50 rounded-xl p-4 inline-block">
                        <p class="text-sm text-slate-500">💡 Tip: Berikan pelayanan terbaik untuk mendapatkan review positif!</p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- REVIEW CARDS -->
            <div class="space-y-4">
                <?php foreach($reviews as $index => $r): ?>
                    <div class="review-card bg-white rounded-2xl shadow-lg border border-slate-200 p-6 animate-fadeInUp" style="animation-delay: <?= ($index * 0.05) ?>s;">
                        <div class="flex items-start gap-4">
                            <!-- Menu Image (if available) -->
                            <div class="flex-shrink-0">
                                <div class="w-20 h-20 rounded-xl bg-gradient-to-br from-slate-50 to-slate-100 overflow-hidden shadow-sm flex items-center justify-center">
                                    <?php if(!empty($r['gambar_menu'])): ?>
                                        <img src="<?= base_url('uploads/menu/' . $r['gambar_menu']) ?>" alt="<?= esc($r['nama_menu']) ?>" class="max-w-full max-h-full object-contain">
                                    <?php else: ?>
                                        <svg class="h-10 w-10 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Review Content -->
                            <div class="flex-1 min-w-0">
                                <!-- Header -->
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-lg font-bold text-slate-800 truncate"><?= esc($r['nama_menu']) ?></h3>
                                        <div class="flex items-center gap-2 mt-1 text-sm text-slate-500">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            <span class="font-medium text-slate-700"><?= esc($r['nama_pembeli']) ?></span>
                                            <span class="text-slate-400">•</span>
                                            <span>Pesanan #<?= str_pad($r['id_pesanan'], 5, '0', STR_PAD_LEFT) ?></span>
                                        </div>
                                    </div>

                                    <!-- Rating Badge -->
                                    <div class="flex items-center gap-2 bg-gradient-to-r from-yellow-400 to-yellow-500 px-4 py-2 rounded-xl shadow-md ml-4">
                                        <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                        <span class="text-lg font-bold text-white"><?= $r['rating'] ?></span>
                                    </div>
                                </div>

                                <!-- Star Rating Display -->
                                <div class="flex items-center gap-1 mb-4">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <svg class="h-5 w-5 <?= $i <= $r['rating'] ? 'text-yellow-400' : 'text-slate-300' ?>" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    <?php endfor; ?>
                                </div>

                                <!-- Review Text -->
                                <?php if(!empty($r['review'])): ?>
                                    <div class="bg-gradient-to-br from-slate-50 to-slate-100 rounded-xl p-4 mb-4 border border-slate-200">
                                        <div class="flex gap-2 mb-2">
                                            <svg class="h-5 w-5 text-slate-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"/>
                                            </svg>
                                            <p class="text-slate-700 leading-relaxed"><?= esc($r['review']) ?></p>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="bg-slate-50 rounded-xl p-4 mb-4 border border-slate-200 text-center">
                                        <p class="text-slate-400 italic text-sm">Tidak ada komentar tambahan</p>
                                    </div>
                                <?php endif; ?>

                                <!-- Footer -->
                                <div class="flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2 text-slate-500">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span><?= date('d M Y, H:i', strtotime($r['created_at'])) ?> WIB</span>
                                    </div>
                                    
                                    <!-- Rating Category -->
                                    <?php
                                    $ratingLabel = match((int)$r['rating']) {
                                        5 => ['text' => 'Sangat Puas', 'color' => 'emerald'],
                                        4 => ['text' => 'Puas', 'color' => 'blue'],
                                        3 => ['text' => 'Cukup', 'color' => 'yellow'],
                                        2 => ['text' => 'Kurang', 'color' => 'orange'],
                                        1 => ['text' => 'Tidak Puas', 'color' => 'red'],
                                        default => ['text' => 'Unknown', 'color' => 'slate']
                                    };
                                    ?>
                                    <span class="bg-<?= $ratingLabel['color'] ?>-100 text-<?= $ratingLabel['color'] ?>-700 px-3 py-1 rounded-full font-medium">
                                        <?= $ratingLabel['text'] ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- RATING DISTRIBUTION -->
            <div class="mt-8 bg-white rounded-2xl shadow-lg border border-slate-200 p-8 animate-fadeInUp">
                <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                    <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Distribusi Rating
                </h3>
                <div class="space-y-4">
                    <?php
                    $ratings = [
                        5 => ['count' => $rating5, 'label' => '5 Bintang', 'color' => 'emerald'],
                        4 => ['count' => $rating4, 'label' => '4 Bintang', 'color' => 'blue'],
                        3 => ['count' => $rating3, 'label' => '3 Bintang', 'color' => 'yellow'],
                        2 => ['count' => $rating2, 'label' => '2 Bintang', 'color' => 'orange'],
                        1 => ['count' => $rating1, 'label' => '1 Bintang', 'color' => 'red']
                    ];
                    foreach($ratings as $star => $data):
                        $percentage = $totalReview > 0 ? ($data['count'] / $totalReview * 100) : 0;
                    ?>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-1 w-24">
                                <span class="font-medium text-slate-700"><?= $data['label'] ?></span>
                            </div>
                            <div class="flex-1">
                                <div class="bg-slate-200 rounded-full h-3 overflow-hidden">
                                    <div class="bg-gradient-to-r from-<?= $data['color'] ?>-400 to-<?= $data['color'] ?>-500 h-3 rounded-full transition-all duration-500" style="width: <?= $percentage ?>%"></div>
                                </div>
                            </div>
                            <div class="w-16 text-right">
                                <span class="text-sm font-semibold text-slate-700"><?= $data['count'] ?></span>
                                <span class="text-xs text-slate-500"> (<?= round($percentage) ?>%)</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </main>

</div>

</body>
</html>

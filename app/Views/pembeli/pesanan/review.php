<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Pesanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; }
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
        .star-label {
            transition: all 0.2s ease;
        }
        .star-label:hover {
            transform: scale(1.15);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100">

<div class="min-h-screen flex">

    <?= view('_sidebar') ?>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col lg:ml-64">

        <!-- HEADER -->
        <header class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-10">
            <div class="max-w-5xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 p-3 rounded-xl shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-slate-800">Berikan Review</h2>
                            <p class="text-sm text-slate-600 mt-0.5">Order #<?= str_pad($pesanan['id_pesanan'], 6, '0', STR_PAD_LEFT) ?></p>
                        </div>
                    </div>
                    <a href="/pembeli/pesanan" class="inline-flex items-center gap-2 px-4 py-2 text-slate-600 hover:text-slate-800 font-semibold transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali
                    </a>
                </div>
            </div>
        </header>

        <main class="max-w-5xl mx-auto px-6 py-8 w-full">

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

            <!-- INFO BOX -->
            <div class="mb-6 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-5 flex gap-4 animate-fadeInUp">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-blue-800 mb-1">Review Anda Sangat Berharga!</p>
                    <p class="text-xs text-blue-700">Bantu pembeli lain dengan berbagi pengalaman Anda tentang menu yang sudah dipesan.</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden animate-fadeInUp" style="animation-delay: 0.1s;">
                
                <!-- FORM HEADER -->
                <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 px-8 py-5">
                    <h3 class="text-xl font-bold text-white flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        Berikan Penilaian
                    </h3>
                </div>

                <form action="/pembeli/pesanan/kirimReview/<?= $pesanan['id_pesanan'] ?>" method="post" class="p-8">
                    <?= csrf_field() ?>

                    <?php if(empty($detail)): ?>
                        <div class="text-center py-12">
                            <div class="mx-auto w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <p class="text-slate-500 font-medium">Tidak ada menu untuk direview.</p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-6">
                            <?php foreach($detail as $index => $d): ?>
                            <div class="bg-slate-50 border-2 border-slate-200 rounded-xl p-6 hover:border-yellow-300 transition-all" style="animation-delay: <?= 0.2 + ($index * 0.1) ?>s;">
                                
                                <!-- MENU NAME -->
                                <div class="flex items-center gap-3 mb-5 pb-5 border-b border-slate-200">
                                    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-2.5 rounded-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-slate-800"><?= esc($d['nama_menu']) ?></h3>
                                        <p class="text-xs text-slate-500 mt-0.5">Berikan penilaian untuk menu ini</p>
                                    </div>
                                </div>

                                <!-- RATING -->
                                <div class="mb-5">
                                    <label class="block text-sm font-bold text-slate-700 mb-3 flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                        Rating
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <div class="flex items-center gap-1 rating-container p-3 bg-white rounded-xl border-2 border-slate-200" data-menu="<?= $d['id_menu'] ?>">
                                            <?php for($i=1; $i<=5; $i++): ?>
                                                <label class="cursor-pointer text-slate-300 hover:text-yellow-400 text-4xl transition star-label"
                                                       data-value="<?= $i ?>">
                                                    ★
                                                </label>
                                            <?php endfor; ?>
                                        </div>
                                        <span class="text-sm font-semibold text-slate-600 ml-2" id="rating-text-<?= $d['id_menu'] ?>">Pilih rating</span>
                                    </div>
                                    <input type="hidden" name="rating_<?= $d['id_menu'] ?>" id="rating-<?= $d['id_menu'] ?>" value="0" required>
                                </div>

                                <!-- REVIEW TEXT -->
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                        </svg>
                                        Review Anda
                                    </label>
                                    <textarea name="review_<?= $d['id_menu'] ?>" rows="4"
                                              class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 focus:border-yellow-500 focus:outline-none transition-all resize-none"
                                              placeholder="Bagikan pengalaman Anda tentang menu ini...&#10;&#10;Contoh: Rasanya enak sekali, porsinya pas, dan penyajiannya cepat. Sangat recommended!"></textarea>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- ACTION BUTTONS -->
                        <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-slate-200">
                            <a href="/pembeli/pesanan" class="flex-1 sm:flex-initial px-6 py-3 bg-slate-100 text-slate-700 rounded-xl font-semibold hover:bg-slate-200 transition-all text-center flex items-center justify-center gap-2 border border-slate-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Batal
                            </a>
                            <button type="submit" class="flex-1 px-8 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-xl font-bold hover:from-yellow-600 hover:to-yellow-700 transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                Kirim Review
                            </button>
                        </div>
                    <?php endif; ?>
                </form>
            </div>

        </main>

    </div>

</div>

<script>
// Script untuk rating bintang
document.addEventListener('DOMContentLoaded', function() {
    const ratingTexts = ['Sangat Buruk', 'Buruk', 'Cukup', 'Baik', 'Sangat Baik'];
    
    document.querySelectorAll('.rating-container').forEach(container => {
        const menuId = container.dataset.menu;
        const hiddenInput = document.getElementById('rating-' + menuId);
        const ratingText = document.getElementById('rating-text-' + menuId);
        const stars = container.querySelectorAll('.star-label');

        stars.forEach((star, index) => {
            // Click event
            star.addEventListener('click', function(e) {
                e.preventDefault();
                // set value hidden input
                hiddenInput.value = index + 1;

                // Update text
                if (ratingText) {
                    ratingText.textContent = ratingTexts[index];
                    ratingText.className = 'text-sm font-bold ml-2 ' + 
                        (index >= 3 ? 'text-emerald-600' : index >= 2 ? 'text-yellow-600' : 'text-red-600');
                }

                // highlight stars
                stars.forEach((s, i) => {
                    if (i <= index) {
                        s.classList.add('text-yellow-400');
                        s.classList.remove('text-slate-300');
                    } else {
                        s.classList.remove('text-yellow-400');
                        s.classList.add('text-slate-300');
                    }
                });
            });

            // Hover effect
            star.addEventListener('mouseenter', function() {
                stars.forEach((s, i) => {
                    if (i <= index) {
                        s.classList.add('text-yellow-300');
                    }
                });
                if (ratingText) {
                    ratingText.textContent = ratingTexts[index];
                }
            });
        });

        // Reset hover effect on mouseleave
        container.addEventListener('mouseleave', function() {
            const currentRating = parseInt(hiddenInput.value) || 0;
            stars.forEach((s, i) => {
                s.classList.remove('text-yellow-300');
                if (i < currentRating) {
                    s.classList.add('text-yellow-400');
                    s.classList.remove('text-slate-300');
                } else {
                    s.classList.remove('text-yellow-400');
                    s.classList.add('text-slate-300');
                }
            });
            if (ratingText && currentRating > 0) {
                ratingText.textContent = ratingTexts[currentRating - 1];
                ratingText.className = 'text-sm font-bold ml-2 ' + 
                    (currentRating >= 4 ? 'text-emerald-600' : currentRating >= 3 ? 'text-yellow-600' : 'text-red-600');
            } else if (ratingText) {
                ratingText.textContent = 'Pilih rating';
                ratingText.className = 'text-sm font-semibold text-slate-600 ml-2';
            }
        });
    });
});
</script>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Tambah Menu</title>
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
		.form-input:focus {
			outline: none;
			border-color: #059669;
			box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
		}
	</style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100">

<div class="flex min-h-screen">

	<?= view('_sidebar') ?>

	<!-- MAIN CONTENT -->
	<main class="flex-1 p-8 lg:ml-64">

		<!-- HEADER -->
		<div class="mb-8 flex items-center gap-3 animate-fadeInUp">
			<div class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-3 rounded-xl shadow-lg">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
				</svg>
			</div>
			<div>
				<h2 class="text-3xl font-bold text-slate-800">Tambah Menu Baru</h2>
			</div>
		</div>

		<div class="max-w-4xl mx-auto">
			<div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden animate-fadeInUp" style="animation-delay: 0.1s;">
				
				<!-- Form Header -->
				<div class="bg-gradient-to-r from-emerald-600 to-emerald-500 px-8 py-5">
					<h3 class="text-xl font-bold text-white flex items-center gap-2">
						<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
						</svg>
						Informasi Menu
					</h3>
				</div>

				<form action="/penjual/menu/simpan" method="post" enctype="multipart/form-data" class="p-8">
					<?= csrf_field() ?>

					<div class="space-y-6">

						<!-- Upload Foto Section -->
						<div class="border-b border-slate-200 pb-6">
							<label class="block text-sm font-bold text-slate-700 mb-3 flex items-center gap-2">
								<svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
								</svg>
								Foto Menu
							</label>
							
							<div class="relative">
								<input type="file" 
									   name="foto" 
									   id="foto-input"
									   accept="image/*"
									   class="hidden">
								<label for="foto-input" class="flex items-center justify-center gap-3 w-full px-6 py-6 border-2 border-dashed border-slate-300 rounded-xl hover:border-emerald-500 hover:bg-emerald-50 transition-all cursor-pointer group">
									<svg class="h-10 w-10 text-slate-400 group-hover:text-emerald-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
									</svg>
									<div class="text-center">
										<span class="text-slate-600 font-semibold group-hover:text-emerald-600 transition-colors">Upload Foto</span>
										<p class="text-xs text-slate-500 mt-1">PNG, JPG (max 5MB)</p>
									</div>
								</label>
								<div id="file-preview" class="mt-3 hidden">
									<div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 rounded-xl p-3">
										<svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
										</svg>
										<p class="text-sm font-medium text-slate-800" id="file-name"></p>
									</div>
								</div>
							</div>
						</div>

						<!-- Nama Menu -->
						<div>
							<label class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
								<svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
								</svg>
								Nama Menu
								<span class="text-red-500">*</span>
							</label>
							<input type="text" 
								   name="nama_menu" 
								   required 
								   placeholder="Nasi Goreng Spesial"
								   class="form-input w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:border-emerald-500 transition-all">
						</div>

						<!-- Kategori -->
						<div>
							<label class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
								<svg class="h-5 w-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
								</svg>
								Kategori Menu
								<span class="text-red-500">*</span>
							</label>
							<select name="id_kategori" 
									required 
									class="form-input w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:border-emerald-500 transition-all cursor-pointer">
								<option value="">-- Pilih Kategori --</option>
								<?php foreach ($kategori as $k): ?>
									<option value="<?= $k['id_kategori'] ?>"><?= esc($k['nama_kategori']) ?></option>
								<?php endforeach; ?>
							</select>
						</div>

						<!-- Deskripsi -->
						<div>
							<label class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
								<svg class="h-5 w-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
								</svg>
								Deskripsi
							</label>
							<textarea name="deskripsi" 
									  rows="3" 
									  placeholder="Deskripsi menu..."
									  class="form-input w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:border-emerald-500 transition-all resize-none"></textarea>
						</div>

						<!-- Harga & Status -->
						<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
							<div>
								<label class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
									<svg class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
									</svg>
									Harga
									<span class="text-red-500">*</span>
								</label>
								<div class="relative">
									<span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 font-semibold">Rp</span>
									<input type="number" 
										   name="harga" 
										   required
										   min="0"
										   placeholder="25000"
										   class="form-input w-full pl-12 pr-4 py-3 border-2 border-slate-300 rounded-xl focus:border-emerald-500 transition-all">
								</div>
							</div>

							<div>
								<label class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
									<svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
									</svg>
									Status
									<span class="text-red-500">*</span>
								</label>
								<select name="status_tersedia" 
										class="form-input w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:border-emerald-500 transition-all cursor-pointer">
									<option value="tersedia">✓ Tersedia</option>
									<option value="habis">✗ Habis</option>
								</select>
							</div>
						</div>

					</div>

					<!-- Bahan Ingredients Section -->
					<div class="border-t border-slate-200 pt-6 mt-6">
						<div class="flex items-center justify-between mb-4">
							<label class="block text-sm font-bold text-slate-700 flex items-center gap-2">
								<svg class="h-5 w-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
								</svg>
								Bahan yang Dibutuhkan
							</label>
							<button type="button" onclick="addBahanRow()" class="text-sm px-3 py-1.5 bg-teal-100 text-teal-700 rounded-lg hover:bg-teal-200 font-semibold">
								+ Tambah Bahan
							</button>
						</div>
						<div id="bahan-container" class="space-y-3">
							<!-- Row akan ditambahkan di sini -->
						</div>
						<p class="text-xs text-slate-500 mt-2">Pilih bahan baku yang dibutuhkan untuk membuat 1 porsi menu ini</p>
					</div>

					<!-- Action Buttons -->
					<div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-slate-200">
						<a href="/penjual/menu" 
						   class="flex-1 sm:flex-initial px-6 py-3 bg-slate-100 text-slate-700 rounded-xl font-semibold hover:bg-slate-200 transition-all text-center flex items-center justify-center gap-2 border border-slate-300">
							<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
							</svg>
							Kembali
						</a>
						<button type="submit" 
								class="flex-1 px-8 py-3 bg-gradient-to-r from-emerald-600 to-emerald-500 text-white rounded-xl font-bold hover:from-emerald-700 hover:to-emerald-600 transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
							<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
							</svg>
							Simpan Menu
						</button>
					</div>
				</form>

			</div>
		</div>

	</main>

</div>

<script>
// Preview file name and show success state when file is selected
document.getElementById('foto-input').addEventListener('change', function(e) {
	const file = e.target.files[0];
	const filePreview = document.getElementById('file-preview');
	const fileName = document.getElementById('file-name');
	
	if (file) {
		fileName.textContent = file.name;
		filePreview.classList.remove('hidden');
	} else {
		filePreview.classList.add('hidden');
	}
});

// Bahan management
const bahanList = <?= json_encode($bahan ?? []) ?>;
let bahanRowIndex = 0;

function addBahanRow() {
	const container = document.getElementById('bahan-container');
	const row = document.createElement('div');
	row.className = 'flex gap-2 items-center';
	row.id = `bahan-row-${bahanRowIndex}`;
	
	row.innerHTML = `
		<select name="bahan_id[]" class="flex-1 px-3 py-2 border border-slate-300 rounded-lg text-sm">
			<option value="">-- Pilih Bahan --</option>
			${bahanList.map(b => `<option value="${b.id_bahan}">${b.nama_bahan} (${b.stok} ${b.satuan})</option>`).join('')}
		</select>
		<input type="number" name="bahan_jumlah[]" min="1" value="1" placeholder="Jumlah" class="w-24 px-3 py-2 border border-slate-300 rounded-lg text-sm">
		<button type="button" onclick="removeBahanRow(${bahanRowIndex})" class="px-3 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">
			<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
			</svg>
		</button>
	`;
	
	container.appendChild(row);
	bahanRowIndex++;
}

function removeBahanRow(index) {
	const row = document.getElementById(`bahan-row-${index}`);
	if (row) row.remove();
}

// Add one bahan row by default
addBahanRow();
</script>

</body>
</html>

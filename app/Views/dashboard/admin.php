<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; }
    </style>
</head>
<body class="bg-slate-100">

<div class="min-h-screen flex">

    <?= view('_sidebar') ?>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col lg:ml-64">

        <!-- HEADER -->
        <header class="bg-white/80 border-b border-slate-200 sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-800">Dashboard Admin</h2>
                    <p class="text-sm text-slate-500 mt-1">Kelola sistem order makanan</p>
                </div>
                <div class="text-sm text-slate-700">Halo, <span class="font-semibold"><?= session('nama') ?></span></div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-6 py-8 w-full space-y-6">

            <!-- INFO CARDS -->
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-6">
                <div class="bg-white border border-slate-200 p-6 rounded shadow-sm hover:shadow transition">
                    <h3 class="text-sm text-slate-500 uppercase tracking-wide">Total Pengguna</h3>
                    <p class="mt-2 text-3xl font-semibold text-emerald-600"><?= $total_pengguna ?? 0 ?></p>
                </div>

                <div class="bg-white border border-slate-200 p-6 rounded shadow-sm hover:shadow transition">
                    <h3 class="text-sm text-slate-500 uppercase tracking-wide">Total Penjual</h3>
                    <p class="mt-2 text-3xl font-semibold text-emerald-500"><?= $total_penjual ?? 0 ?></p>
                </div>

                <div class="bg-white border border-slate-200 p-6 rounded shadow-sm hover:shadow transition">
                    <h3 class="text-sm text-slate-500 uppercase tracking-wide">Total Pesanan</h3>
                    <p class="mt-2 text-3xl font-semibold text-emerald-600"><?= $total_pesanan ?? 0 ?></p>
                </div>

                <div class="bg-white border border-slate-200 p-6 rounded shadow-sm hover:shadow transition">
                    <h3 class="text-sm text-slate-500 uppercase tracking-wide">Pendapatan</h3>
                    <p class="mt-2 text-2xl font-semibold text-emerald-600">Rp <?= number_format($total_pendapatan ?? 0) ?></p>
                </div>
            </div>

            <!-- INFORMASI -->
            <div class="bg-white border border-slate-200 p-6 rounded shadow-sm hover:shadow transition">
                <h3 class="text-lg font-semibold mb-2 text-slate-800">Informasi</h3>
                <p class="text-slate-600">
                    Selamat datang di panel admin. Anda dapat mengelola pengguna, melihat pesanan, dan mengakses laporan sistem.
                </p>
            </div>

            <!-- QUICK LINKS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <a href="/admin/pengguna" class="bg-white border-l-4 border-emerald-500 rounded p-5 shadow-sm hover:shadow transition flex flex-col items-start gap-2">
                    <div class="text-slate-800 font-semibold">Kelola Pengguna</div>
                    <div class="text-slate-500 text-sm">Tambah, edit, hapus pengguna</div>
                </a>

                <a href="/admin/pesanan" class="bg-white border-l-4 border-emerald-400 rounded p-5 shadow-sm hover:shadow transition flex flex-col items-start gap-2">
                    <div class="text-slate-800 font-semibold">Kelola Pesanan</div>
                    <div class="text-slate-500 text-sm">Lihat semua pesanan</div>
                </a>

                <a href="/admin/laporan" class="bg-white border-l-4 border-emerald-500 rounded p-5 shadow-sm hover:shadow transition flex flex-col items-start gap-2">
                    <div class="text-slate-800 font-semibold">Laporan</div>
                    <div class="text-slate-500 text-sm">Statistik dan laporan</div>
                </a>
            </div>

        </main>

    </div>

</div>

</body>
</html>

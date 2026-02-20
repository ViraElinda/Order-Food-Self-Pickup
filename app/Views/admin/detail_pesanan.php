<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pesanan - Admin</title>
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
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <h2 class="text-2xl font-semibold text-slate-800">Detail Pesanan #<?= $pesanan['id_pesanan'] ?></h2>
                <p class="text-sm text-slate-500 mt-1">Informasi lengkap pesanan</p>
            </div>
        </header>

        <main class="max-w-5xl mx-auto px-6 py-8 w-full space-y-6">

            <!-- INFO PESANAN -->
            <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Informasi Pesanan</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-slate-500">ID Pesanan</p>
                        <p class="font-semibold text-slate-800">#<?= $pesanan['id_pesanan'] ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Pembeli</p>
                        <p class="font-semibold text-slate-800"><?= esc($pesanan['nama_pembeli']) ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Tanggal Pesanan</p>
                        <p class="font-semibold text-slate-800"><?= date('d F Y H:i', strtotime($pesanan['tanggal_pesanan'])) ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Status</p>
                        <?php if($pesanan['status_pesanan'] == 'pending'): ?>
                            <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                        <?php elseif($pesanan['status_pesanan'] == 'diproses'): ?>
                            <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-blue-100 text-blue-800">Diproses</span>
                        <?php elseif($pesanan['status_pesanan'] == 'dikirim'): ?>
                            <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-purple-100 text-purple-800">Dikirim</span>
                        <?php elseif($pesanan['status_pesanan'] == 'selesai'): ?>
                            <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-green-100 text-green-800">Selesai</span>
                        <?php endif; ?>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-slate-500">Alamat Pengiriman</p>
                        <p class="font-semibold text-slate-800"><?= esc($pesanan['alamat_pengiriman']) ?></p>
                    </div>
                </div>
            </div>

            <!-- DETAIL ITEM -->
            <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Detail Item</h3>
                <table class="w-full">
                    <thead class="border-b border-slate-200">
                        <tr>
                            <th class="text-left py-2 text-sm font-medium text-slate-500">Menu</th>
                            <th class="text-center py-2 text-sm font-medium text-slate-500">Qty</th>
                            <th class="text-right py-2 text-sm font-medium text-slate-500">Harga</th>
                            <th class="text-right py-2 text-sm font-medium text-slate-500">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach($detail_pesanan as $detail): ?>
                        <tr>
                            <td class="py-3 text-slate-800"><?= esc($detail['nama_menu']) ?></td>
                            <td class="py-3 text-center text-slate-800"><?= $detail['jumlah'] ?></td>
                            <td class="py-3 text-right text-slate-800">Rp <?= number_format($detail['harga'], 0, ',', '.') ?></td>
                            <td class="py-3 text-right font-semibold text-slate-800">Rp <?= number_format($detail['subtotal'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="border-t-2 border-slate-300">
                        <tr>
                            <td colspan="3" class="py-3 text-right font-semibold text-slate-800">Total:</td>
                            <td class="py-3 text-right text-lg font-bold text-emerald-600">Rp <?= number_format($pesanan['total_harga'], 0, ',', '.') ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div>
                <a href="/admin/pesanan" class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-6 py-2 rounded-lg transition inline-block">
                    Kembali
                </a>
            </div>

        </main>

    </div>

</div>

</body>
</html>

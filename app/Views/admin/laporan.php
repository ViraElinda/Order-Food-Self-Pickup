<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Sistem</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui; }
    </style>
</head>

<body class="bg-slate-100">

<div class="min-h-screen flex">
    <?= view('_sidebar') ?>

    <div class="flex-1 lg:ml-64 flex flex-col">

        <!-- HEADER -->
        <header class="bg-white border-b border-slate-200 sticky top-0 z-10">
            <div class="px-6 py-4">
                <h2 class="text-2xl font-bold text-slate-800">Laporan Multifungsi</h2>
                <p class="text-sm text-slate-500">Filter, grafik, dan rekap data sistem</p>
            </div>
        </header>

        <main class="p-6 space-y-6">

            <!-- FILTER -->
            <div class="bg-white p-6 rounded-lg shadow border border-slate-200">
                <form method="get" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-5 gap-4">
                        <div>
                            <label class="text-sm text-slate-600 font-semibold">Jenis Laporan</label>
                            <select name="jenis" class="w-full mt-1 border rounded-lg px-3 py-2" onchange="this.form.submit()">
                                <option value="pesanan" <?= ($jenis_laporan ?? 'pesanan') == 'pesanan' ? 'selected' : '' ?>>📦 Laporan Pesanan</option>
                                <option value="stok" <?= ($jenis_laporan ?? '') == 'stok' ? 'selected' : '' ?>>📊 Laporan Stok</option>
                                <option value="voucher" <?= ($jenis_laporan ?? '') == 'voucher' ? 'selected' : '' ?>>🎟️ Laporan Voucher</option>
                                <option value="gudang" <?= ($jenis_laporan ?? '') == 'gudang' ? 'selected' : '' ?>>🏭 Laporan Gudang</option>
                                <option value="review" <?= ($jenis_laporan ?? '') == 'review' ? 'selected' : '' ?>>⭐ Laporan Review</option>
                                <option value="pengguna" <?= ($jenis_laporan ?? '') == 'pengguna' ? 'selected' : '' ?>>👥 Laporan Pengguna</option>
                                <option value="keuangan" <?= ($jenis_laporan ?? '') == 'keuangan' ? 'selected' : '' ?>>💰 Laporan Keuangan</option>
                            </select>
                        </div>

                        <?php if (in_array($jenis_laporan ?? 'pesanan', ['pesanan', 'voucher', 'gudang', 'review', 'keuangan'])): ?>
                        <div>
                            <label class="text-sm text-slate-600">Dari Tanggal</label>
                            <input type="date" name="start" value="<?= $start_date ?? '' ?>"
                                class="w-full mt-1 border rounded-lg px-3 py-2">
                        </div>

                        <div>
                            <label class="text-sm text-slate-600">Sampai Tanggal</label>
                            <input type="date" name="end" value="<?= $end_date ?? '' ?>"
                                class="w-full mt-1 border rounded-lg px-3 py-2">
                        </div>
                        <?php endif; ?>

                        <?php if (($jenis_laporan ?? 'pesanan') == 'pesanan'): ?>
                        <div>
                            <label class="text-sm text-slate-600">Status Pesanan</label>
                            <select name="status" class="w-full mt-1 border rounded-lg px-3 py-2">
                                <option value="">Semua</option>
                                <option value="menunggu_pembayaran" <?= ($status_filter ?? '') == 'menunggu_pembayaran' ? 'selected' : '' ?>>Menunggu Pembayaran</option>
                                <option value="diproses" <?= ($status_filter ?? '') == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                                <option value="siap_diambil" <?= ($status_filter ?? '') == 'siap_diambil' ? 'selected' : '' ?>>Siap Diambil</option>
                                <option value="selesai" <?= ($status_filter ?? '') == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                <option value="dibatalkan" <?= ($status_filter ?? '') == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                            </select>
                        </div>
                        <?php endif; ?>

                        <div class="flex items-end gap-2">
                            <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                                🔍 Terapkan
                            </button>
                        </div>
                    </div>

                    <!-- Row kedua untuk Limit dan Info -->
                    <div class="flex items-center justify-between pt-2 border-t">
                        <div class="flex items-center gap-3">
                            <label class="text-sm text-slate-600 font-semibold">Tampilkan:</label>
                            <select name="limit" class="border rounded-lg px-3 py-2 text-sm" onchange="this.form.submit()">
                                <option value="10" <?= ($limit ?? 20) == 10 ? 'selected' : '' ?>>10 Data</option>
                                <option value="20" <?= ($limit ?? 20) == 20 ? 'selected' : '' ?>>20 Data</option>
                                <option value="50" <?= ($limit ?? 20) == 50 ? 'selected' : '' ?>>50 Data</option>
                                <option value="100" <?= ($limit ?? 20) == 100 ? 'selected' : '' ?>>100 Data</option>
                                <option value="all" <?= ($limit ?? 20) == 'all' ? 'selected' : '' ?>>Semua Data</option>
                            </select>
                        </div>
                        
                        <div class="text-sm text-slate-500">
                            <span class="font-semibold"><?= count($data ?? []) ?></span> data ditampilkan
                        </div>
                    </div>
                </form>
            </div>

            <!-- STATISTIK -->
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <?php if (($jenis_laporan ?? 'pesanan') == 'pesanan'): ?>
                    <div class="bg-emerald-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Total Pesanan</p>
                        <p class="text-2xl font-bold"><?= $total_pesanan ?? 0 ?></p>
                    </div>
                    <div class="bg-blue-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Pendapatan</p>
                        <p class="text-xl font-bold">
                            Rp <?= number_format($total_pendapatan ?? 0,0,',','.') ?>
                        </p>
                    </div>
                    <div class="bg-yellow-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Menunggu Bayar</p>
                        <p class="text-2xl font-bold"><?= $pesanan_pending ?? 0 ?></p>
                    </div>
                    <div class="bg-green-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Selesai</p>
                        <p class="text-2xl font-bold"><?= $pesanan_selesai ?? 0 ?></p>
                    </div>

                <?php elseif ($jenis_laporan == 'stok'): ?>
                    <div class="bg-emerald-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Total Item</p>
                        <p class="text-2xl font-bold"><?= $total_item ?? 0 ?></p>
                    </div>
                    <div class="bg-red-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Stok Habis</p>
                        <p class="text-2xl font-bold"><?= $stok_habis ?? 0 ?></p>
                    </div>
                    <div class="bg-yellow-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Stok Menipis</p>
                        <p class="text-2xl font-bold"><?= $stok_menipis ?? 0 ?></p>
                    </div>
                    <div class="bg-blue-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Stok Aman</p>
                        <p class="text-2xl font-bold"><?= ($total_item ?? 0) - ($stok_habis ?? 0) - ($stok_menipis ?? 0) ?></p>
                    </div>

                <?php elseif ($jenis_laporan == 'voucher'): ?>
                    <div class="bg-emerald-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Total Voucher</p>
                        <p class="text-2xl font-bold"><?= $total_voucher ?? 0 ?></p>
                    </div>
                    <div class="bg-blue-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Total Penggunaan</p>
                        <p class="text-2xl font-bold"><?= $total_penggunaan ?? 0 ?></p>
                    </div>
                    <div class="bg-purple-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Rata-rata Penggunaan</p>
                        <p class="text-2xl font-bold">
                            <?= $total_voucher > 0 ? round(($total_penggunaan ?? 0) / $total_voucher, 1) : 0 ?>
                        </p>
                    </div>
                    <div class="bg-orange-600 text-white p-5 rounded-lg">
                        <p class="text-sm">-</p>
                        <p class="text-xl font-bold">-</p>
                    </div>

                <?php elseif ($jenis_laporan == 'gudang'): ?>
                    <div class="bg-emerald-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Total Transaksi</p>
                        <p class="text-2xl font-bold"><?= $total_transaksi ?? 0 ?></p>
                    </div>
                    <div class="bg-blue-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Total Quantity</p>
                        <p class="text-2xl font-bold"><?= $total_qty ?? 0 ?></p>
                    </div>
                    <div class="bg-purple-600 text-white p-5 rounded-lg">
                        <p class="text-sm">-</p>
                        <p class="text-xl font-bold">-</p>
                    </div>
                    <div class="bg-orange-600 text-white p-5 rounded-lg">
                        <p class="text-sm">-</p>
                        <p class="text-xl font-bold">-</p>
                    </div>

                <?php elseif ($jenis_laporan == 'review'): ?>
                    <div class="bg-emerald-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Total Review</p>
                        <p class="text-2xl font-bold"><?= $total_review ?? 0 ?></p>
                    </div>
                    <div class="bg-yellow-500 text-white p-5 rounded-lg">
                        <p class="text-sm">Rating Rata-rata</p>
                        <p class="text-2xl font-bold">⭐ <?= $rata_rating ?? 0 ?></p>
                    </div>
                    <div class="bg-purple-600 text-white p-5 rounded-lg">
                        <p class="text-sm">-</p>
                        <p class="text-xl font-bold">-</p>
                    </div>
                    <div class="bg-orange-600 text-white p-5 rounded-lg">
                        <p class="text-sm">-</p>
                        <p class="text-xl font-bold">-</p>
                    </div>

                <?php elseif ($jenis_laporan == 'pengguna'): ?>
                    <div class="bg-emerald-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Total Pengguna</p>
                        <p class="text-2xl font-bold"><?= $total_pengguna ?? 0 ?></p>
                    </div>
                    <div class="bg-blue-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Pembeli</p>
                        <p class="text-2xl font-bold"><?= $total_pembeli ?? 0 ?></p>
                    </div>
                    <div class="bg-purple-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Penjual</p>
                        <p class="text-2xl font-bold"><?= $total_penjual ?? 0 ?></p>
                    </div>
                    <div class="bg-orange-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Admin</p>
                        <p class="text-2xl font-bold"><?= $total_admin ?? 0 ?></p>
                    </div>

                <?php elseif ($jenis_laporan == 'keuangan'): ?>
                    <div class="bg-emerald-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Total Transaksi</p>
                        <p class="text-2xl font-bold"><?= $total_transaksi ?? 0 ?></p>
                    </div>
                    <div class="bg-blue-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Total Pendapatan</p>
                        <p class="text-lg font-bold">
                            Rp <?= number_format($total_pendapatan ?? 0,0,',','.') ?>
                        </p>
                    </div>
                    <div class="bg-red-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Total Diskon</p>
                        <p class="text-lg font-bold">
                            Rp <?= number_format($total_diskon ?? 0,0,',','.') ?>
                        </p>
                    </div>
                    <div class="bg-green-600 text-white p-5 rounded-lg">
                        <p class="text-sm">Pendapatan Bersih</p>
                        <p class="text-lg font-bold">
                            Rp <?= number_format($pendapatan_bersih ?? 0,0,',','.') ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- GRAFIK -->
            <?php if (in_array($jenis_laporan ?? 'pesanan', ['pesanan', 'stok', 'voucher', 'review', 'pengguna'])): ?>
            <div class="bg-white p-6 rounded-lg shadow border border-slate-200">
                <h3 class="font-semibold text-slate-800 mb-4">
                    <?php
                    $chartTitles = [
                        'pesanan' => 'Grafik Status Pesanan',
                        'stok' => 'Grafik Status Stok',
                        'voucher' => 'Grafik Penggunaan Voucher',
                        'review' => 'Grafik Distribusi Rating',
                        'pengguna' => 'Grafik Pengguna per Role'
                    ];
                    echo $chartTitles[$jenis_laporan ?? 'pesanan'] ?? 'Grafik';
                    ?>
                </h3>
                <canvas id="reportChart" height="100"></canvas>
            </div>
            <?php endif; ?>

            <!-- TABEL LAPORAN -->
            <div class="bg-white p-6 rounded-lg shadow border border-slate-200">
                <div class="flex justify-between mb-4">
                    <h3 class="font-semibold text-slate-800">
                        <?php
                        $titles = [
                            'pesanan' => 'Detail Pesanan',
                            'stok' => 'Detail Stok Produk',
                            'voucher' => 'Detail Voucher',
                            'gudang' => 'Detail Transaksi Gudang',
                            'review' => 'Detail Review Menu',
                            'pengguna' => 'Detail Pengguna',
                            'keuangan' => 'Detail Transaksi Keuangan'
                        ];
                        echo $titles[$jenis_laporan ?? 'pesanan'] ?? 'Detail Laporan';
                        ?>
                    </h3>
                    <div class="space-x-2">
                        <button class="px-3 py-2 bg-green-600 text-white rounded-lg text-sm">
                            📊 Export Excel
                        </button>
                        <button class="px-3 py-2 bg-red-600 text-white rounded-lg text-sm">
                            📄 Export PDF
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <?php if (($jenis_laporan ?? 'pesanan') == 'pesanan'): ?>
                        <table class="w-full text-sm border">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="p-3 border">#</th>
                                    <th class="p-3 border">ID Pesanan</th>
                                    <th class="p-3 border">Tanggal</th>
                                    <th class="p-3 border">Pembeli</th>
                                    <th class="p-3 border">Total</th>
                                    <th class="p-3 border">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($data)): ?>
                                <?php foreach ($data as $i => $p): ?>
                                    <tr class="hover:bg-slate-50">
                                        <td class="p-3 border"><?= $i+1 ?></td>
                                        <td class="p-3 border font-mono">#<?= $p['id_pesanan'] ?? '-' ?></td>
                                        <td class="p-3 border"><?= date('d/m/Y H:i', strtotime($p['tanggal_pesan'] ?? 'now')) ?></td>
                                        <td class="p-3 border"><?= $p['nama_user'] ?? '-' ?></td>
                                        <td class="p-3 border">Rp <?= number_format($p['total_harga'] ?? 0,0,',','.') ?></td>
                                        <td class="p-3 border">
                                            <?php 
                                            $statusMap = [
                                                'menunggu_pembayaran' => ['label' => 'Menunggu Bayar', 'class' => 'bg-gray-100 text-gray-700'],
                                                'diproses' => ['label' => 'Diproses', 'class' => 'bg-yellow-100 text-yellow-700'],
                                                'siap_diambil' => ['label' => 'Siap Diambil', 'class' => 'bg-blue-100 text-blue-700'],
                                                'selesai' => ['label' => 'Selesai', 'class' => 'bg-green-100 text-green-700'],
                                                'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'bg-red-100 text-red-700']
                                            ];
                                            $status = $p['status_pesanan'] ?? '-';
                                            $statusInfo = $statusMap[$status] ?? ['label' => $status, 'class' => 'bg-gray-100 text-gray-700'];
                                            ?>
                                            <span class="px-2 py-1 rounded text-xs <?= $statusInfo['class'] ?>">
                                                <?= $statusInfo['label'] ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="p-4 text-center text-slate-500">Tidak ada data</td>
                                </tr>
                            <?php endif ?>
                            </tbody>
                        </table>

                    <?php elseif ($jenis_laporan == 'stok'): ?>
                        <table class="w-full text-sm border">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="p-3 border">#</th>
                                    <th class="p-3 border">Nama Produk</th>
                                    <th class="p-3 border">Kategori</th>
                                    <th class="p-3 border">Toko</th>
                                    <th class="p-3 border">Harga</th>
                                    <th class="p-3 border">Stok</th>
                                    <th class="p-3 border">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($data)): ?>
                                <?php foreach ($data as $i => $m): ?>
                                    <tr class="hover:bg-slate-50">
                                        <td class="p-3 border"><?= $i+1 ?></td>
                                        <td class="p-3 border"><?= $m['nama'] ?? '-' ?></td>
                                        <td class="p-3 border"><?= $m['kategori_nama'] ?? '-' ?></td>
                                        <td class="p-3 border"><?= $m['nama_toko'] ?? '-' ?></td>
                                        <td class="p-3 border">Rp <?= number_format($m['harga'] ?? 0,0,',','.') ?></td>
                                        <td class="p-3 border text-center"><?= $m['stok'] ?? 0 ?></td>
                                        <td class="p-3 border">
                                            <span class="px-2 py-1 rounded text-xs <?= 
                                                ($m['stok'] ?? 0) == 0 ? 'bg-red-100 text-red-700' : 
                                                (($m['stok'] ?? 0) <= 10 ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700')
                                            ?>">
                                                <?= ($m['stok'] ?? 0) == 0 ? 'Habis' : (($m['stok'] ?? 0) <= 10 ? 'Menipis' : 'Aman') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="p-4 text-center text-slate-500">Tidak ada data</td>
                                </tr>
                            <?php endif ?>
                            </tbody>
                        </table>

                    <?php elseif ($jenis_laporan == 'voucher'): ?>
                        <table class="w-full text-sm border">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="p-3 border">#</th>
                                    <th class="p-3 border">Kode Voucher</th>
                                    <th class="p-3 border">Diskon</th>
                                    <th class="p-3 border">Digunakan</th>
                                    <th class="p-3 border">Max Usage</th>
                                    <th class="p-3 border">Expired</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($data)): ?>
                                <?php foreach ($data as $i => $v): ?>
                                    <tr class="hover:bg-slate-50">
                                        <td class="p-3 border"><?= $i+1 ?></td>
                                        <td class="p-3 border font-mono font-bold"><?= $v['kode'] ?? '-' ?></td>
                                        <td class="p-3 border"><?= $v['diskon'] ?? 0 ?>%</td>
                                        <td class="p-3 border text-center"><?= $v['penggunaan'] ?? 0 ?></td>
                                        <td class="p-3 border text-center"><?= $v['max_usage'] ?? 0 ?></td>
                                        <td class="p-3 border"><?= $v['expired'] ?? '-' ?></td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="p-4 text-center text-slate-500">Tidak ada data</td>
                                </tr>
                            <?php endif ?>
                            </tbody>
                        </table>

                    <?php elseif ($jenis_laporan == 'gudang'): ?>
                        <table class="w-full text-sm border">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="p-3 border">#</th>
                                    <th class="p-3 border">Tanggal</th>
                                    <th class="p-3 border">Nama Bahan</th>
                                    <th class="p-3 border">Jumlah</th>
                                    <th class="p-3 border">Satuan</th>
                                    <th class="p-3 border">Supplier</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($data)): ?>
                                <?php foreach ($data as $i => $s): ?>
                                    <tr class="hover:bg-slate-50">
                                        <td class="p-3 border"><?= $i+1 ?></td>
                                        <td class="p-3 border"><?= $s['tanggal'] ?? '-' ?></td>
                                        <td class="p-3 border"><?= $s['bahan_nama'] ?? '-' ?></td>
                                        <td class="p-3 border text-center"><?= $s['jumlah'] ?? 0 ?></td>
                                        <td class="p-3 border"><?= $s['satuan'] ?? '-' ?></td>
                                        <td class="p-3 border"><?= $s['supplier'] ?? '-' ?></td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="p-4 text-center text-slate-500">Tidak ada data</td>
                                </tr>
                            <?php endif ?>
                            </tbody>
                        </table>

                    <?php elseif ($jenis_laporan == 'review'): ?>
                        <table class="w-full text-sm border">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="p-3 border">#</th>
                                    <th class="p-3 border">Tanggal</th>
                                    <th class="p-3 border">Menu</th>
                                    <th class="p-3 border">Pengguna</th>
                                    <th class="p-3 border">Rating</th>
                                    <th class="p-3 border">Komentar</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($data)): ?>
                                <?php foreach ($data as $i => $r): ?>
                                    <tr class="hover:bg-slate-50">
                                        <td class="p-3 border"><?= $i+1 ?></td>
                                        <td class="p-3 border"><?= date('d/m/Y', strtotime($r['created_at'] ?? 'now')) ?></td>
                                        <td class="p-3 border"><?= $r['menu_nama'] ?? '-' ?></td>
                                        <td class="p-3 border"><?= $r['nama_user'] ?? '-' ?></td>
                                        <td class="p-3 border text-center">
                                            <span class="text-yellow-500">⭐ <?= $r['rating'] ?? 0 ?></span>
                                        </td>
                                        <td class="p-3 border"><?= $r['komentar'] ?? '-' ?></td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="p-4 text-center text-slate-500">Tidak ada data</td>
                                </tr>
                            <?php endif ?>
                            </tbody>
                        </table>

                    <?php elseif ($jenis_laporan == 'pengguna'): ?>
                        <table class="w-full text-sm border">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="p-3 border">#</th>
                                    <th class="p-3 border">Nama</th>
                                    <th class="p-3 border">Email</th>
                                    <th class="p-3 border">Role</th>
                                    <th class="p-3 border">Telepon</th>
                                    <th class="p-3 border">Terdaftar</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($data)): ?>
                                <?php foreach ($data as $i => $u): ?>
                                    <tr class="hover:bg-slate-50">
                                        <td class="p-3 border"><?= $i+1 ?></td>
                                        <td class="p-3 border"><?= $u['nama'] ?? '-' ?></td>
                                        <td class="p-3 border"><?= $u['email'] ?? '-' ?></td>
                                        <td class="p-3 border">
                                            <span class="px-2 py-1 rounded text-xs <?= 
                                                $u['role'] == 'admin' ? 'bg-red-100 text-red-700' : 
                                                ($u['role'] == 'penjual' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700')
                                            ?>">
                                                <?= ucfirst($u['role'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <td class="p-3 border"><?= $u['telepon'] ?? '-' ?></td>
                                        <td class="p-3 border"><?= date('d/m/Y', strtotime($u['created_at'] ?? 'now')) ?></td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="p-4 text-center text-slate-500">Tidak ada data</td>
                                </tr>
                            <?php endif ?>
                            </tbody>
                        </table>

                    <?php elseif ($jenis_laporan == 'keuangan'): ?>
                        <table class="w-full text-sm border">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="p-3 border">#</th>
                                    <th class="p-3 border">Tanggal</th>
                                    <th class="p-3 border">ID Pesanan</th>
                                    <th class="p-3 border">Total</th>
                                    <th class="p-3 border">Diskon</th>
                                    <th class="p-3 border">Bersih</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($data)): ?>
                                <?php foreach ($data as $i => $p): ?>
                                    <tr class="hover:bg-slate-50">
                                        <td class="p-3 border"><?= $i+1 ?></td>
                                        <td class="p-3 border"><?= date('d/m/Y', strtotime($p['tanggal_pesan'] ?? 'now')) ?></td>
                                        <td class="p-3 border font-mono">#<?= $p['id_pesanan'] ?? '-' ?></td>
                                        <td class="p-3 border">Rp <?= number_format($p['total_harga'] ?? 0,0,',','.') ?></td>
                                        <td class="p-3 border text-red-600">Rp <?= number_format(0,0,',','.') ?></td>
                                        <td class="p-3 border font-bold text-green-600">
                                            Rp <?= number_format($p['total_harga'] ?? 0,0,',','.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="p-4 text-center text-slate-500">Tidak ada data</td>
                                </tr>
                            <?php endif ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>

        </main>
    </div>
</div>

<script>
<?php if (in_array($jenis_laporan ?? 'pesanan', ['pesanan', 'stok', 'voucher', 'review', 'pengguna'])): ?>
const ctx = document.getElementById('reportChart');
if (ctx) {
    <?php if (($jenis_laporan ?? 'pesanan') == 'pesanan'): ?>
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Menunggu Bayar', 'Diproses', 'Siap Diambil', 'Selesai'],
            datasets: [{
                label: 'Jumlah Pesanan',
                data: [
                    <?= $pesanan_pending ?? 0 ?>,
                    <?= $pesanan_proses ?? 0 ?>,
                    <?= $pesanan_dikirim ?? 0 ?>,
                    <?= $pesanan_selesai ?? 0 ?>
                ],
                backgroundColor: ['#facc15','#60a5fa','#c084fc','#4ade80']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });
    <?php elseif ($jenis_laporan == 'stok'): ?>
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Stok Aman', 'Stok Menipis', 'Stok Habis'],
            datasets: [{
                data: [
                    <?= ($total_item ?? 0) - ($stok_habis ?? 0) - ($stok_menipis ?? 0) ?>,
                    <?= $stok_menipis ?? 0 ?>,
                    <?= $stok_habis ?? 0 ?>
                ],
                backgroundColor: ['#4ade80','#facc15','#ef4444']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
    <?php elseif ($jenis_laporan == 'voucher'): ?>
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [<?php 
                if (!empty($data)) {
                    echo implode(',', array_map(fn($v) => "'" . ($v['kode'] ?? '') . "'", array_slice($data, 0, 10)));
                }
            ?>],
            datasets: [{
                label: 'Jumlah Penggunaan',
                data: [<?php 
                    if (!empty($data)) {
                        echo implode(',', array_map(fn($v) => $v['penggunaan'] ?? 0, array_slice($data, 0, 10)));
                    }
                ?>],
                backgroundColor: '#8b5cf6'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });
    <?php elseif ($jenis_laporan == 'review'): ?>
    <?php
    $rating1 = count(array_filter($data ?? [], fn($r) => ($r['rating'] ?? 0) == 1));
    $rating2 = count(array_filter($data ?? [], fn($r) => ($r['rating'] ?? 0) == 2));
    $rating3 = count(array_filter($data ?? [], fn($r) => ($r['rating'] ?? 0) == 3));
    $rating4 = count(array_filter($data ?? [], fn($r) => ($r['rating'] ?? 0) == 4));
    $rating5 = count(array_filter($data ?? [], fn($r) => ($r['rating'] ?? 0) == 5));
    ?>
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['⭐ 1', '⭐ 2', '⭐ 3', '⭐ 4', '⭐ 5'],
            datasets: [{
                label: 'Jumlah Review',
                data: [<?= $rating1 ?>, <?= $rating2 ?>, <?= $rating3 ?>, <?= $rating4 ?>, <?= $rating5 ?>],
                backgroundColor: ['#ef4444','#f97316','#facc15','#a3e635','#4ade80']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });
    <?php elseif ($jenis_laporan == 'pengguna'): ?>
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Pembeli', 'Penjual', 'Admin'],
            datasets: [{
                data: [
                    <?= $total_pembeli ?? 0 ?>,
                    <?= $total_penjual ?? 0 ?>,
                    <?= $total_admin ?? 0 ?>
                ],
                backgroundColor: ['#4ade80','#60a5fa','#ef4444']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
    <?php endif; ?>
}
<?php endif; ?>
</script>

</body>
</html>

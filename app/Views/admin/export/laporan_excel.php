<?php
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="Laporan_' . ucfirst($type ?? 'All') . '_' . date('Y-m-d') . '.xls"');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>

<?php if ($type == 'pesanan'): ?>
    <h2 style="text-align: center;">LAPORAN PESANAN</h2>
    <p style="text-align: center;">Periode: <?= date('d/m/Y', strtotime($start_date)) ?> - <?= date('d/m/Y', strtotime($end_date)) ?></p>
    <br>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pesanan</th>
                <th>Pembeli</th>
                <th>Tanggal</th>
                <th>Total Harga</th>
                <th>Status Pesanan</th>
                <th>Status Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($list_pesanan)): ?>
                <?php foreach ($list_pesanan as $i => $p): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>#<?= $p['id_pesanan'] ?></td>
                        <td><?= $p['nama_pembeli'] ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($p['tanggal_pesan'])) ?></td>
                        <td style="text-align: right;">Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></td>
                        <td><?= $p['status_pesanan'] == 'menunggu_pembayaran' ? 'Menunggu Pembayaran' : ($p['status_pesanan'] == 'siap_diambil' ? 'Siap Diambil' : ucfirst($p['status_pesanan'])) ?></td>
                        <td><?= $p['status_pembayaran'] == 'terbayar' ? 'Terbayar' : 'Menunggu' ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

<?php elseif ($type == 'menu'): ?>
    <h2 style="text-align: center;">LAPORAN MENU TERLARIS</h2>
    <p style="text-align: center;">Periode: <?= date('d/m/Y', strtotime($start_date)) ?> - <?= date('d/m/Y', strtotime($end_date)) ?></p>
    <br>
    
    <table>
        <thead>
            <tr>
                <th>Ranking</th>
                <th>Nama Menu</th>
                <th>Total Terjual</th>
                <th>Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($menu_terlaris)): ?>
                <?php foreach ($menu_terlaris as $i => $menu): ?>
                    <tr>
                        <td style="text-align: center;"><?= $i + 1 ?></td>
                        <td><?= $menu['nama_menu'] ?></td>
                        <td style="text-align: center;"><?= number_format($menu['total_terjual'], 0, ',', '.') ?> porsi</td>
                        <td style="text-align: right;">Rp <?= number_format($menu['total_pendapatan'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

<?php elseif ($type == 'stok'): ?>
    <h2 style="text-align: center;">LAPORAN STOK BAHAN</h2>
    <p style="text-align: center;">Tanggal: <?= date('d/m/Y') ?></p>
    <br>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Bahan</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($bahan_stok)): ?>
                <?php foreach ($bahan_stok as $i => $bahan): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= $bahan['nama_bahan'] ?></td>
                        <td style="text-align: center;"><?= $bahan['stok'] ?></td>
                        <td style="text-align: center;"><?= $bahan['satuan'] ?></td>
                        <td style="text-align: center;">
                            <?= $bahan['stok'] == 0 ? 'HABIS' : ($bahan['stok'] < 5 ? 'KRITIS' : ($bahan['stok'] < 10 ? 'RENDAH' : 'AMAN')) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>

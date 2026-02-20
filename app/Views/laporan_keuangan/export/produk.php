<?php
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="Laporan_Produk_Terlaris_'.date('Y-m-d').'.xls"');
?>
<table border="1">
    <tr>
        <td colspan="7" style="font-size: 18px; font-weight: bold; text-align: center;">LAPORAN PRODUK TERLARIS</td>
    </tr>
    <tr>
        <td colspan="7" style="text-align: center;">Periode: <?= date('d M Y', strtotime($start_date)) ?> - <?= date('d M Y', strtotime($end_date)) ?></td>
    </tr>
    <tr><td colspan="7"></td></tr>
    
    <tr style="background-color: #f0f0f0; font-weight: bold;">
        <td>Ranking</td>
        <td>Nama Produk</td>
        <td>Harga Satuan</td>
        <td>Total Terjual</td>
        <td>Total Pendapatan</td>
        <td>Jumlah Pesanan</td>
        <td>Rata-rata per Order</td>
    </tr>
    
    <?php if (!empty($produk)): ?>
        <?php foreach ($produk as $index => $p): ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td><?= $p['nama_menu'] ?></td>
            <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
            <td><?= $p['total_terjual'] ?></td>
            <td>Rp <?= number_format($p['total_pendapatan'], 0, ',', '.') ?></td>
            <td><?= $p['jumlah_pesanan'] ?></td>
            <td><?= round($p['total_terjual'] / max(1, $p['jumlah_pesanan']), 2) ?></td>
        </tr>
        <?php endforeach; ?>
        
        <tr><td colspan="7"></td></tr>
        <tr style="background-color: #f0f0f0; font-weight: bold;">
            <td colspan="3">TOTAL</td>
            <td><?= array_sum(array_column($produk, 'total_terjual')) ?></td>
            <td>Rp <?= number_format(array_sum(array_column($produk, 'total_pendapatan')), 0, ',', '.') ?></td>
            <td><?= array_sum(array_column($produk, 'jumlah_pesanan')) ?></td>
            <td>-</td>
        </tr>
    <?php else: ?>
        <tr>
            <td colspan="7" style="text-align: center;">Tidak ada data produk untuk periode ini</td>
        </tr>
    <?php endif; ?>
    
    <tr><td colspan="7"></td></tr>
    <tr>
        <td colspan="7" style="font-size: 12px; color: #666;">Generated on: <?= date('d M Y H:i:s') ?></td>
    </tr>
</table>
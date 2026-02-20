<?php
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="Laporan_Detail_Transaksi_'.date('Y-m-d').'.xls"');
?>
<table border="1">
    <tr>
        <td colspan="8" style="font-size: 18px; font-weight: bold; text-align: center;">LAPORAN DETAIL TRANSAKSI</td>
    </tr>
    <tr>
        <td colspan="8" style="text-align: center;">Periode: <?= date('d M Y', strtotime($start_date)) ?> - <?= date('d M Y', strtotime($end_date)) ?></td>
    </tr>
    <tr><td colspan="8"></td></tr>
    
    <tr style="background-color: #f0f0f0; font-weight: bold;">
        <td>ID Pesanan</td>
        <td>Tanggal</td>
        <td>Pembeli</td>
        <td>Email Pembeli</td>
        <td>Penjual</td>
        <td>Jumlah Item</td>
        <td>Total Harga</td>
        <td>Status</td>
    </tr>
    
    <?php if (!empty($transaksi)): ?>
        <?php foreach ($transaksi as $t): ?>
        <tr>
            <td><?= str_pad($t['id_pesanan'], 6, '0', STR_PAD_LEFT) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($t['tanggal_pesan'])) ?></td>
            <td><?= $t['nama_pembeli'] ?></td>
            <td><?= $t['email_pembeli'] ?></td>
            <td><?= $t['nama_penjual'] ?></td>
            <td><?= $t['jumlah_item'] ?></td>
            <td>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
            <td><?= ucfirst($t['status_pesanan']) ?></td>
        </tr>
        <?php endforeach; ?>
        
        <tr><td colspan="8"></td></tr>
        <tr style="background-color: #f0f0f0; font-weight: bold;">
            <td colspan="6">TOTAL</td>
            <td>Rp <?= number_format(array_sum(array_column($transaksi, 'total_harga')), 0, ',', '.') ?></td>
            <td><?= count($transaksi) ?> transaksi</td>
        </tr>
    <?php else: ?>
        <tr>
            <td colspan="8" style="text-align: center;">Tidak ada data transaksi untuk periode ini</td>
        </tr>
    <?php endif; ?>
    
    <tr><td colspan="8"></td></tr>
    <tr>
        <td colspan="8" style="font-size: 12px; color: #666;">Generated on: <?= date('d M Y H:i:s') ?></td>
    </tr>
</table>
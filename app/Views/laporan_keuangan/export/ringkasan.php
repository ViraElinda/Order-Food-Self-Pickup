<?php
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="Laporan_Ringkasan_Keuangan_'.date('Y-m-d').'.xls"');
?>
<table border="1">
    <tr>
        <td colspan="2" style="font-size: 18px; font-weight: bold; text-align: center;">LAPORAN RINGKASAN KEUANGAN</td>
    </tr>
    <tr>
        <td colspan="2" style="text-align: center;">Periode: <?= date('d M Y', strtotime($start_date)) ?> - <?= date('d M Y', strtotime($end_date)) ?></td>
    </tr>
    <tr><td colspan="2"></td></tr>
    
    <tr style="background-color: #f0f0f0; font-weight: bold;">
        <td>METRIK</td>
        <td>NILAI</td>
    </tr>
    
    <tr>
        <td>Total Pendapatan</td>
        <td>Rp <?= number_format($data['total_pendapatan'] ?? 0, 0, ',', '.') ?></td>
    </tr>
    
    <tr>
        <td>Total Transaksi</td>
        <td><?= $data['total_transaksi'] ?? 0 ?></td>
    </tr>
    
    <tr>
        <td>Transaksi Selesai</td>
        <td><?= $data['transaksi_selesai'] ?? 0 ?></td>
    </tr>
    
    <tr>
        <td>Transaksi Pending</td>
        <td><?= $data['transaksi_pending'] ?? 0 ?></td>
    </tr>
    
    <tr>
        <td>Rata-rata per Transaksi</td>
        <td>Rp <?= number_format($data['rata_rata_transaksi'] ?? 0, 0, ',', '.') ?></td>
    </tr>
    
    <?php if (isset($data['pertumbuhan_pendapatan'])): ?>
    <tr>
        <td>Pertumbuhan Pendapatan</td>
        <td><?= $data['pertumbuhan_pendapatan'] ?>%</td>
    </tr>
    <?php endif; ?>
    
    <?php if (isset($data['pertumbuhan_transaksi'])): ?>
    <tr>
        <td>Pertumbuhan Transaksi</td>
        <td><?= $data['pertumbuhan_transaksi'] ?>%</td>
    </tr>
    <?php endif; ?>
    
    <tr><td colspan="2"></td></tr>
    <tr>
        <td colspan="2" style="font-size: 12px; color: #666;">Generated on: <?= date('d M Y H:i:s') ?></td>
    </tr>
</table>
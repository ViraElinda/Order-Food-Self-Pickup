<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice Pesanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .judul {
            font-size: 18px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 8px;
        }
        th {
            background: #f0f0f0;
        }
        .total {
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="judul">INVOICE PEMBELIAN</div>
    <p>Order Makanan</p>
</div>

<p>
    <strong>ID Pesanan:</strong> #<?= $pesanan['id_pesanan'] ?><br>
    <strong>Tanggal:</strong>
    <?= date('d-m-Y H:i', strtotime($pesanan['tanggal_pesan'])) ?><br>
    <strong>Status:</strong>
    <?= str_replace('_', ' ', ucfirst($pesanan['status_pesanan'])) ?>
</p>

<table>
    <thead>
        <tr>
            <th>Menu</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($detail as $d): ?>
        <tr>
            <td><?= $d['nama_menu'] ?></td>
            <td align="center"><?= $d['jumlah'] ?></td>
            <td align="right">
                Rp <?= number_format($d['harga_satuan']) ?>
            </td>
            <td align="right">
                Rp <?= number_format($d['subtotal']) ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <?php
            $calculatedSubtotal = 0;
            foreach ($detail as $d) {
                $calculatedSubtotal += $d['subtotal'];
            }
            $voucherDiscount = floatval($pesanan['potongan_voucher'] ?? 0);
            $finalTotal = floatval($pesanan['total_harga'] ?? ($calculatedSubtotal - $voucherDiscount));
        ?>
        <tr>
            <td colspan="3" class="total">Subtotal</td>
            <td align="right">Rp <?= number_format($calculatedSubtotal) ?></td>
        </tr>
        <tr>
            <td colspan="3" class="total">Potongan Voucher</td>
            <td align="right">- Rp <?= number_format($voucherDiscount) ?>
                <?php if (!empty($pesanan['id_voucher'])): ?>
                    <div style="font-size:10px;color:#555;">(Voucher ID: <?= esc($pesanan['id_voucher']) ?>)</div>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td colspan="3" class="total">TOTAL AKHIR</td>
            <td align="right" class="total">Rp <?= number_format($finalTotal) ?></td>
        </tr>
    </tfoot>
</table>

<p style="margin-top: 30px;">
    Terima kasih telah melakukan pembelian.
</p>

</body>
</html>

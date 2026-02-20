<?php

namespace App\Controllers;

class Debug extends BaseController
{
    public function checkPesanan()
    {
        $db = \Config\Database::connect();
        $query = $db->query("SELECT id_pesanan, tanggal_pesan, total_harga, status_pesanan, status_pembayaran, bukti_pembayaran, metode_pembayaran 
        FROM pesanan 
        WHERE bukti_pembayaran IS NOT NULL AND bukti_pembayaran != '' 
        ORDER BY id_pesanan DESC 
        LIMIT 15");

        echo "<h2>Pesanan dengan Bukti Pembayaran:</h2>";
        echo "<table border='1' cellpadding='5' style='border-collapse:collapse;'>";
        echo "<tr><th>ID</th><th>Tanggal</th><th>Total</th><th>Status Pesanan</th><th>Status Bayar</th><th>Bukti</th><th>Metode</th><th>Form Approve?</th></tr>";

        foreach($query->getResult() as $row) {
            $showApprove = (!empty($row->bukti_pembayaran) && 
                           $row->status_pembayaran === 'menunggu' && 
                           $row->status_pesanan === 'menunggu_pembayaran') ? 
                           '✅ YA' : '❌ TIDAK';
            
            $color = ($showApprove == '✅ YA') ? 'background:#90EE90' : '';
            
            echo "<tr style='$color'>";
            echo "<td>#{$row->id_pesanan}</td>";
            echo "<td>{$row->tanggal_pesan}</td>";
            echo "<td>Rp " . number_format($row->total_harga, 0, ',', '.') . "</td>";
            echo "<td><strong>{$row->status_pesanan}</strong></td>";
            echo "<td><strong>{$row->status_pembayaran}</strong></td>";
            echo "<td>" . substr($row->bukti_pembayaran, 0, 30) . "</td>";
            echo "<td>{$row->metode_pembayaran}</td>";
            echo "<td><strong>$showApprove</strong></td>";
            echo "</tr>";
        }
        echo "</table>";

        echo "<hr>";
        echo "<h2>Kondisi untuk muncul Form Approve:</h2>";
        echo "<ul>";
        echo "<li>✅ <code>bukti_pembayaran</code> tidak kosong</li>";
        echo "<li>✅ <code>status_pembayaran</code> = 'menunggu'</li>";
        echo "<li>✅ <code>status_pesanan</code> = 'menunggu_pembayaran'</li>";
        echo "</ul>";

        // Cek yang harusnya muncul approve
        echo "<hr>";
        echo "<h2>Pesanan yang SEHARUSNYA muncul form APPROVE:</h2>";
        $query2 = $db->query("SELECT id_pesanan, tanggal_pesan, total_harga, status_pesanan, status_pembayaran 
        FROM pesanan 
        WHERE bukti_pembayaran IS NOT NULL 
        AND bukti_pembayaran != '' 
        AND status_pembayaran = 'menunggu'
        AND status_pesanan = 'menunggu_pembayaran'
        ORDER BY id_pesanan DESC");

        $count = 0;
        echo "<table border='1' cellpadding='5' style='border-collapse:collapse; background:#90EE90'>";
        echo "<tr><th>ID</th><th>Tanggal</th><th>Total</th><th>Status Pesanan</th><th>Status Bayar</th></tr>";
        
        foreach($query2->getResult() as $row) {
            echo "<tr>";
            echo "<td><strong>#{$row->id_pesanan}</strong></td>";
            echo "<td>{$row->tanggal_pesan}</td>";
            echo "<td>Rp " . number_format($row->total_harga, 0, ',', '.') . "</td>";
            echo "<td>{$row->status_pesanan}</td>";
            echo "<td>{$row->status_pembayaran}</td>";
            echo "</tr>";
            $count++;
        }
        echo "</table>";

        if ($count == 0) {
            echo "<p style='color:red; font-weight:bold;'>❌ TIDAK ADA! Semua pesanan dengan bukti pembayaran sudah diproses atau statusnya berubah.</p>";
        } else {
            echo "<p style='color:green; font-weight:bold;'>✅ Ada $count pesanan yang akan menampilkan form approve</p>";
        }

        // Analisis
        echo "<hr>";
        echo "<h2>📊 Analisis:</h2>";
        
        $query3 = $db->query("SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status_pesanan = 'menunggu_pembayaran' AND status_pembayaran = 'menunggu' THEN 1 ELSE 0 END) as should_approve,
            SUM(CASE WHEN status_pesanan = 'diproses' THEN 1 ELSE 0 END) as already_processed,
            SUM(CASE WHEN status_pembayaran = 'terbayar' THEN 1 ELSE 0 END) as already_paid
        FROM pesanan 
        WHERE bukti_pembayaran IS NOT NULL AND bukti_pembayaran != ''");
        
        $stats = $query3->getRow();
        
        echo "<ul>";
        echo "<li><strong>Total pesanan dengan bukti:</strong> {$stats->total}</li>";
        echo "<li style='color:green;'><strong>Yang harusnya muncul form approve:</strong> {$stats->should_approve}</li>";
        echo "<li><strong>Yang sudah diproses:</strong> {$stats->already_processed}</li>";
        echo "<li><strong>Yang sudah terbayar:</strong> {$stats->already_paid}</li>";
        echo "</ul>";
    }
}

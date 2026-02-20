<?php
// Bootstrap CodeIgniter
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR);
require __DIR__ . '/vendor/autoload.php';

$app = Config\Services::codeigniter();
$app->initialize();

$db = \Config\Database::connect();
$query = $db->query("SELECT id_pesanan, tanggal_pesan, total_harga, status_pesanan, status_pembayaran, bukti_pembayaran, metode_pembayaran 
FROM pesanan 
WHERE bukti_pembayaran IS NOT NULL AND bukti_pembayaran != '' 
ORDER BY id_pesanan DESC 
LIMIT 15");

echo "Pesanan dengan Bukti Pembayaran:\n";
echo str_repeat("=", 120) . "\n";
printf("%-8s | %-18s | %-12s | %-20s | %-15s | %-20s | %-12s\n", 
    "ID", "Tanggal", "Total", "Status Pesanan", "Status Bayar", "Bukti", "Metode");
echo str_repeat("-", 120) . "\n";

foreach($query->getResult() as $row) {
    printf("#%-7d | %s | Rp %-9s | %-20s | %-15s | %-20s | %-12s\n", 
        $row->id_pesanan, 
        substr($row->tanggal_pesan, 0, 16),
        number_format($row->total_harga, 0, ',', '.'),
        $row->status_pesanan,
        $row->status_pembayaran,
        substr($row->bukti_pembayaran, 0, 20),
        $row->metode_pembayaran ?? '-'
    );
}

echo str_repeat("=", 120) . "\n";

// Cek yang harusnya muncul approve
echo "\nPesanan yang SEHARUSNYA muncul form APPROVE:\n";
echo "(status_pembayaran='menunggu' + bukti_pembayaran ada + status_pesanan='menunggu_pembayaran')\n";
echo str_repeat("-", 120) . "\n";

$query2 = $db->query("SELECT id_pesanan, tanggal_pesan, total_harga, status_pesanan, status_pembayaran, bukti_pembayaran 
FROM pesanan 
WHERE bukti_pembayaran IS NOT NULL 
AND bukti_pembayaran != '' 
AND status_pembayaran = 'menunggu'
AND status_pesanan = 'menunggu_pembayaran'
ORDER BY id_pesanan DESC");

$count = 0;
foreach($query2->getResult() as $row) {
    printf("#%-7d | %s | Rp %-9s | %s | %s\n", 
        $row->id_pesanan, 
        substr($row->tanggal_pesan, 0, 16),
        number_format($row->total_harga, 0, ',', '.'),
        $row->status_pesanan,
        $row->status_pembayaran
    );
    $count++;
}

if ($count == 0) {
    echo "TIDAK ADA! Semua pesanan dengan bukti pembayaran sudah diproses atau statusnya berubah.\n";
}

echo str_repeat("=", 120) . "\n";

// Cek yang punya bukti tapi statusnya sudah diproses
echo "\nPesanan yang PUNYA BUKTI tapi status_pesanan sudah DIPROSES:\n";
echo "(Ini tidak akan muncul form approve karena sudah diproses)\n";
echo str_repeat("-", 120) . "\n";

$query3 = $db->query("SELECT id_pesanan, tanggal_pesan, total_harga, status_pesanan, status_pembayaran, bukti_pembayaran 
FROM pesanan 
WHERE bukti_pembayaran IS NOT NULL 
AND bukti_pembayaran != '' 
AND status_pesanan = 'diproses'
ORDER BY id_pesanan DESC 
LIMIT 10");

foreach($query3->getResult() as $row) {
    printf("#%-7d | %s | Rp %-9s | %s | %s\n", 
        $row->id_pesanan, 
        substr($row->tanggal_pesan, 0, 16),
        number_format($row->total_harga, 0, ',', '.'),
        $row->status_pesanan,
        $row->status_pembayaran
    );
}

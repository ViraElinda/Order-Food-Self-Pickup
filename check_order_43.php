<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$dbname = 'order_makanan';

$mysqli = new mysqli($host, $user, $pass, $dbname);
if ($mysqli->connect_errno) {
    echo "Connect failed: " . $mysqli->connect_error . PHP_EOL;
    exit(1);
}

$id = 43;
$stmt = $mysqli->prepare('SELECT id_pesanan, id_pembeli, id_penjual, tanggal_pesan, total_harga, status_pesanan, status_pembayaran, bukti_pembayaran, metode_pembayaran, qr_terverifikasi FROM pesanan WHERE id_pesanan = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    echo "Pesanan #{$id} tidak ditemukan." . PHP_EOL;
    exit(0);
}

echo "Pesanan #{$row['id_pesanan']}:\n";
echo "  Tanggal: " . $row['tanggal_pesan'] . "\n";
echo "  Total: Rp " . number_format($row['total_harga'], 0, ',', '.') . "\n";
echo "  status_pesanan: " . ($row['status_pesanan'] ?? 'NULL') . "\n";
echo "  status_pembayaran: " . ($row['status_pembayaran'] ?? "NULL") . "\n";
echo "  bukti_pembayaran: " . ($row['bukti_pembayaran'] ? $row['bukti_pembayaran'] : 'NULL') . "\n";
echo "  metode_pembayaran: " . ($row['metode_pembayaran'] ? $row['metode_pembayaran'] : 'NULL') . "\n";
echo "  qr_terverifikasi: " . ($row['qr_terverifikasi'] ?? 'NULL') . "\n";

$shouldShowApprove = (!empty($row['bukti_pembayaran']) && ($row['status_pembayaran'] === 'menunggu')) ? 'YA' : 'TIDAK';
echo "Should show approve form? " . $shouldShowApprove . "\n";

$mysqli->close();

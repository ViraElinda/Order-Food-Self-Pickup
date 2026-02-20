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

$res = $mysqli->query("UPDATE pesanan SET status_pembayaran = 'menunggu' WHERE status_pembayaran = '' OR status_pembayaran IS NULL");
if ($res) {
    echo "Updated rows: " . $mysqli->affected_rows . PHP_EOL;
} else {
    echo "Update failed: " . $mysqli->error . PHP_EOL;
}
$mysqli->close();

<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

// Debug route (remove in production)
$routes->get('/debug/check-pesanan', 'Debug::checkPesanan');

$routes->get('/', 'Auth::login');
$routes->get('/login', 'Auth::login');
$routes->post('/login-proses', 'Auth::loginProses');
$routes->get('/logout', 'Auth::logout');

// Register Routes
$routes->get('/register', 'Auth::register');
$routes->post('/register-proses', 'Auth::registerProses');

// Forgot Password Routes
$routes->get('/forgot-password', 'ForgotPassword::index');
$routes->post('/forgot-password/send', 'ForgotPassword::send');
$routes->get('/reset-password', 'ForgotPassword::reset');
$routes->post('/forgot-password/update', 'ForgotPassword::update');

// Tambahkan di bagian yang sesuai
$routes->get('notification', 'Notification::index');
$routes->get('notification/mark-read/(:num)', 'Notification::markRead/$1');
$routes->get('notification/mark-all-read', 'Notification::markAllRead');
$routes->get('notification/delete/(:num)', 'Notification::delete/$1');
$routes->get('notification/delete-all-read', 'Notification::deleteAllRead');
$routes->get('notification/unread-count', 'Notification::getUnreadCount');

// POST routes untuk AJAX
$routes->post('notification/mark-read/(:num)', 'Notification::markRead/$1');
$routes->post('notification/delete/(:num)', 'Notification::delete/$1');
// dashboard per role
$routes->get('/admin', 'DashboardAdmin::index', ['filter' => 'role:admin']);
$routes->get('/penjual', 'DashboardPenjual::index', ['filter' => 'role:penjual']);
$routes->get('/pembeli', 'DashboardPembeli::index', ['filter' => 'role:pembeli']);

// Routes untuk Admin
$routes->group('admin', ['filter' => 'role:admin'], function($routes) {
    $routes->get('pengguna', 'DashboardAdmin::pengguna');
    $routes->get('pengguna/tambah', 'DashboardAdmin::tambahPengguna');
    $routes->post('pengguna/simpan', 'DashboardAdmin::simpanPengguna');
    $routes->get('pengguna/edit/(:num)', 'DashboardAdmin::editPengguna/$1');
    $routes->post('pengguna/update/(:num)', 'DashboardAdmin::updatePengguna/$1');
    $routes->get('pengguna/hapus/(:num)', 'DashboardAdmin::hapusPengguna/$1');
    $routes->get('pengguna/toggle-status/(:num)', 'DashboardAdmin::toggleUserStatus/$1');
    
    $routes->get('pesanan', 'DashboardAdmin::pesanan');
    $routes->get('pesanan/detail/(:num)', 'DashboardAdmin::detailPesanan/$1');
    
    // Laporan Multifungsi (7 jenis laporan dengan filter & limit)
    $routes->get('laporan', 'Laporan::index');
    
    // Laporan Terpadu (New centralized reporting)
    $routes->get('laporan-terpadu', 'LaporanAdmin::index');
    $routes->get('laporan-terpadu/export-excel', 'LaporanAdmin::exportExcel');
    $routes->get('laporan-terpadu/export-pdf', 'LaporanAdmin::exportPDF');
    
    // gudang (stok masuk) - admin
    $routes->get('gudang', 'GudangController::index');
    $routes->get('gudang/create', 'GudangController::create');
    $routes->post('gudang/store', 'GudangController::store');

    // voucher management
    $routes->get('voucher', 'Voucher::index');
    $routes->get('voucher/create', 'Voucher::create');
    $routes->post('voucher/store', 'Voucher::store');
    $routes->get('voucher/edit/(:num)', 'Voucher::edit/$1');
    $routes->post('voucher/update/(:num)', 'Voucher::update/$1');
    $routes->get('voucher/delete/(:num)', 'Voucher::delete/$1');
    $routes->post('voucher/toggle-status/(:num)', 'Voucher::toggleStatus/$1');
});

// Routes untuk Laporan Keuangan Detail (Admin & Penjual)
$routes->get('laporan-keuangan', 'LaporanKeuangan::index', ['filter' => 'role:admin,penjual']);
$routes->get('laporan-keuangan/transaksi', 'LaporanKeuangan::transaksi', ['filter' => 'role:admin,penjual']);
$routes->get('laporan-keuangan/produk', 'LaporanKeuangan::produk', ['filter' => 'role:admin,penjual']);
$routes->get('laporan-keuangan/export', 'LaporanKeuangan::export', ['filter' => 'role:admin,penjual']);

$routes->group('penjual', ['filter' => 'role:penjual'], function($routes) {
    $routes->get('menu', 'MenuPenjual::index');
    $routes->get('menu/tambah', 'MenuPenjual::tambah');
    $routes->post('menu/simpan', 'MenuPenjual::simpan');
    $routes->get('menu/edit/(:num)', 'MenuPenjual::edit/$1');
    $routes->post('menu/update/(:num)', 'MenuPenjual::update/$1');
    $routes->get('menu/hapus/(:num)', 'MenuPenjual::hapus/$1');
    $routes->get('menu/toggleStatus/(:num)', 'MenuPenjual::toggleStatus/$1');
    
    $routes->get('stok', 'StokController::index');
    $routes->post('stok/update', 'StokController::update');
});

$routes->group('pembeli', ['filter' => 'role:pembeli'], function($routes) {
    $routes->get('keranjang', 'Keranjang::index');
    $routes->post('keranjang/tambah', 'Keranjang::tambah');    $routes->post('keranjang/tambah-ajax', 'Keranjang::tambahAjax');
    $routes->get('keranjang/count', 'Keranjang::getCartCount');    $routes->get('keranjang/items-ajax', 'Keranjang::getCartItemsAjax');    $routes->post('keranjang/update/(:num)', 'Keranjang::update/$1'); 
    $routes->get('keranjang/hapus/(:num)', 'Keranjang::hapus/$1');
    
    $routes->get('checkout', 'Checkout::index');
    $routes->post('checkout', 'Checkout::index');
    $routes->post('checkout/proses', 'Checkout::proses');
}); 

$routes->group('penjual', ['filter' => 'role:penjual'], function($routes) {
    $routes->get('/', 'StokController::index');
    $routes->post('update', 'StokController::update');

    $routes->get('pesanan', 'PesananPenjual::index');
    $routes->get('pesanan/detail/(:num)', 'PesananPenjual::detail/$1');
    $routes->get('pesanan/riwayat', 'PesananPenjual::riwayat');
    $routes->post('pesanan/update-status', 'PesananPenjual::updateStatus');
    $routes->post('pesanan/konfirmasi-pembayaran', 'PesananPenjual::konfirmasiPembayaran');
    $routes->get('review', 'PesananPenjual::review');
       // stok bahan
    $routes->get('stok', 'StokController::index');
    $routes->get('stok/create', 'StokController::create');
    $routes->post('stok/store', 'StokController::store');

    $routes->get('stok/edit/(:num)', 'StokController::edit/$1');
    $routes->post('stok/update/(:num)', 'StokController::update/$1');
    $routes->post('stok/link-menu', 'StokController::linkMenu');
    $routes->get('stok/unlink/(:num)', 'StokController::unlinkMenu/$1');

    // gudang - penjual menerima stok
    $routes->get('gudang', 'GudangController::penjualIndex');
    $routes->post('gudang/accept/(:num)', 'GudangController::accept/$1');
    $routes->post('gudang/reject/(:num)', 'GudangController::reject/$1');

});


$routes->get('/penjual', 'DashboardPenjual::index', ['filter' => 'role:penjual']);

$routes->post('penjual/menu/simpan', 'MenuPenjual::simpan', ['filter' => 'role:penjual']);

$routes->group('pembeli', ['filter' => 'role:pembeli'], function($routes) {
    $routes->get('menu', 'MenuPembeli::index');

    $routes->get('aktivitas', 'PesananPembeli::aktivitas');
    $routes->get('pesanan', 'PesananPembeli::index');
    $routes->get('pesanan/detail/(:num)', 'PesananPembeli::detail/$1');
    $routes->get('pesanan/riwayat', 'PesananPembeli::riwayat');
    $routes->get('pesanan/invoice/(:num)', 'PesananPembeli::invoice/$1');
    $routes->get('pesanan/review/(:num)', 'PesananPembeli::review/$1');
    $routes->post('pesanan/kirimReview/(:num)', 'PesananPembeli::kirimReview/$1');

    $routes->get('pembayaran/(:num)', 'Pembayaran::index/$1'); // halaman pembayaran
    $routes->post('pembayaran/proses', 'Pembayaran::proses');   // submit pembayaran
    $routes->get('pembayaran/success/(:num)', 'Pembayaran::success/$1'); // halaman sukses pembayaran

    
    $routes->post('pesanan/review/submit', 'PesananPembeli::submitReview');
     $routes->post('pesanan/review/(:num)', 'PesananPembeli::kirimReview/$1');
});


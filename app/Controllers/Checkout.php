<?php

namespace App\Controllers;

use App\Models\KeranjangModel;
use App\Models\PesananModel;
use App\Models\DetailPesananModel;
use App\Models\MenuModel;
use App\Models\BahanModel;
use App\Models\MenuBahanModel;
use App\Models\VoucherModel;
use App\Models\VoucherUserModel;


class Checkout extends BaseController
{
    protected $keranjangModel;
    protected $pesananModel;
    protected $detailPesananModel;
    protected $menuModel;
    protected $bahanModel;
    protected $menuBahanModel;

    public function __construct()
    {
        $this->keranjangModel = new KeranjangModel();
        $this->pesananModel = new PesananModel();
        $this->detailPesananModel = new DetailPesananModel();
        $this->menuModel = new MenuModel();
        $this->bahanModel = new BahanModel();
        $this->menuBahanModel = new MenuBahanModel();
    }

    // halaman checkout
  public function index()
{
    $id_pembeli = session()->get('id_pengguna');

    // =========================
    // AMBIL KERANJANG
    // =========================
    $selectedItems = $this->request->getPost('items');

    if ($selectedItems) {
        $itemIds = explode(',', $selectedItems);

        $keranjang = $this->keranjangModel
            ->select('keranjang.*, menu.nama_menu, menu.harga, menu.id_penjual, menu.foto')
            ->join('menu', 'menu.id_menu = keranjang.id_menu')
            ->where('keranjang.id_pembeli', $id_pembeli)
            ->whereIn('keranjang.id_keranjang', $itemIds)
            ->findAll();
    } else {
        $keranjang = $this->keranjangModel
            ->select('keranjang.*, menu.nama_menu, menu.harga, menu.id_penjual, menu.foto')
            ->join('menu', 'menu.id_menu = keranjang.id_menu')
            ->where('keranjang.id_pembeli', $id_pembeli)
            ->findAll();
    }

    if (empty($keranjang)) {
        return redirect()->to('/pembeli')
            ->with('error', 'Keranjang Anda kosong. Silakan pilih menu terlebih dahulu');
    }

    // =========================
    // HITUNG TOTAL BELANJA
    // =========================
    $totalBelanja = 0;
    foreach ($keranjang as $k) {
        $totalBelanja += $k['harga'] * $k['jumlah'];
    }

    // =========================
    // AMBIL SEMUA VOUCHER AKTIF (tampilkan semua, disabled jika belum memenuhi syarat)
    // =========================
    $voucherModel     = new VoucherModel();
    $voucherUserModel = new VoucherUserModel();

    // Ambil semua voucher aktif dalam periode berlaku
    $voucherAktif = $voucherModel
        ->where('status', 'active')
        ->where('start_date <=', date('Y-m-d H:i:s'))
        ->where('end_date >=', date('Y-m-d H:i:s'))
        ->orderBy('min_purchase', 'ASC')
        ->findAll();

    $voucherTersedia = [];

    // Filter hanya voucher yang belum pernah dipakai user
    foreach ($voucherAktif as $v) {
        $sudahPakai = $voucherUserModel
            ->where('id_voucher', $v['id'])
            ->where('id_pembeli', $id_pembeli)
            ->first();

        if (!$sudahPakai) {
            $voucherTersedia[] = $v;
        }
    }

    return view('pembeli/checkout/index', [
        'keranjang' => $keranjang,
        'voucher'   => $voucherTersedia,
        'total'     => $totalBelanja
    ]);
}

    // proses checkout + generate kode QR untuk e-wallet
 public function proses()
{
    $id_pembeli = session()->get('id_pengguna');
    $selectedItems = $this->request->getPost('selected_items');
    $voucherId = $this->request->getPost('voucher_id');

    // Debug logging (hapus setelah testing)
    log_message('debug', 'Selected Items: ' . print_r($selectedItems, true));
    log_message('debug', 'POST Data: ' . print_r($this->request->getPost(), true));

    // Normalize selected items: accept array, comma-separated string, or fallback to all cart items
    if (empty($selectedItems)) {
        $raw = $this->request->getPost('selected_items') ?? $this->request->getPost('items') ?? null;
        if (is_string($raw) && strpos($raw, ',') !== false) {
            $selectedItems = array_filter(array_map('trim', explode(',', $raw)));
        } elseif (is_string($raw) && $raw !== '') {
            $selectedItems = [$raw];
        }
    }

    // If still empty or not an array, try to use all cart items for the user as a last resort
    if (empty($selectedItems) || !is_array($selectedItems)) {
        $cartRows = $this->keranjangModel->where('id_pembeli', $id_pembeli)->findAll();
        if (empty($cartRows)) {
            log_message('error', 'Checkout failed: No items selected and cart is empty for user ' . $id_pembeli);
            return redirect()->to('/pembeli/keranjang')
                ->with('error', 'Tidak ada item yang dipilih untuk checkout');
        }
        $selectedItems = array_column($cartRows, 'id_keranjang');
    }

    // ===============================
    // AMBIL KERANJANG
    // ===============================
    $keranjang = $this->keranjangModel
        ->select('keranjang.*, menu.nama_menu, menu.harga, menu.id_penjual')
        ->join('menu', 'menu.id_menu = keranjang.id_menu')
        ->where('id_pembeli', $id_pembeli)
        ->whereIn('keranjang.id_keranjang', $selectedItems)
        ->findAll();

    log_message('debug', 'Keranjang found: ' . count($keranjang) . ' items');

    if (empty($keranjang)) {
        log_message('error', 'Checkout failed: Keranjang tidak ditemukan dengan IDs: ' . implode(',', $selectedItems));
        return redirect()->to('/pembeli/keranjang')
            ->with('error', 'Item keranjang tidak ditemukan atau sudah dihapus');
    }

    // ===============================
    // VALIDASI STOK
    // ===============================
    foreach ($keranjang as $item) {
        $bahanMenu = $this->menuBahanModel
            ->where('id_menu', $item['id_menu'])
            ->findAll();

        foreach ($bahanMenu as $bm) {
            $bahan = $this->bahanModel->find($bm['id_bahan']);
            $stokDibutuhkan = $bm['jumlah_dibutuhkan'] * $item['jumlah'];

            if (!$bahan || $bahan['stok'] < $stokDibutuhkan) {
                $menuName = $item['nama_menu'] ?? 'Unknown';
                $bahanName = $bahan['nama'] ?? 'Unknown';
                log_message('error', "Checkout failed: Stok tidak cukup. Menu: {$menuName}, Bahan: {$bahanName}, Dibutuhkan: {$stokDibutuhkan}, Tersedia: " . ($bahan['stok'] ?? 0));
                return redirect()->to('/pembeli/keranjang')
                    ->with('error', "Stok bahan untuk menu '{$menuName}' tidak mencukupi. Silakan kurangi jumlah atau hapus dari keranjang.");
            }
        }
    }
    
    log_message('debug', 'Stock validation passed');

    // ===============================
    // HITUNG TOTAL GLOBAL
    // ===============================
    $totalBelanja = 0;
    foreach ($keranjang as $k) {
        $totalBelanja += $k['harga'] * $k['jumlah'];
    }

    // ===============================
    // VALIDASI & HITUNG VOUCHER (BACKEND)
    // ===============================
    $diskonVoucher = 0;
    $voucherValid = null;

    if ($voucherId) {
        try {
            $voucherModel = new \App\Models\VoucherModel();
            $voucherUserModel = new \App\Models\VoucherUserModel();

            $voucher = $voucherModel
                ->where('id', $voucherId)
                ->where('status', 'active')
                ->where('start_date <=', date('Y-m-d H:i:s'))
                ->where('end_date >=', date('Y-m-d H:i:s'))
                ->first();

            if ($voucher && $totalBelanja >= $voucher['min_purchase']) {

                $sudahPakai = $voucherUserModel
                    ->where('id_voucher', $voucherId)
                    ->where('id_pembeli', $id_pembeli)
                    ->first();

                if (!$sudahPakai) {
                    if ($voucher['discount_type'] === 'percent') {
                        $diskonVoucher = ($voucher['discount_value'] / 100) * $totalBelanja;
                        if ($voucher['max_discount']) {
                            $diskonVoucher = min($diskonVoucher, $voucher['max_discount']);
                        }
                    } else {
                        $diskonVoucher = $voucher['discount_value'];
                    }

                    $voucherValid = $voucher;
                }
            }
        } catch (\Throwable $e) {
            log_message('warning', 'Voucher error: ' . $e->getMessage());
        }
    }

    // ===============================
    // KELOMPOKKAN PER PENJUAL
    // ===============================
    $itemsPerPenjual = [];
    foreach ($keranjang as $k) {
        $itemsPerPenjual[$k['id_penjual']][] = $k;
    }

    $db = \Config\Database::connect();
    $db->transStart();

    $voucherSudahDipakai = false;
    $firstOrderId = null; // Store the first order ID for redirect

    foreach ($itemsPerPenjual as $id_penjual => $items) {

        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['harga'] * $item['jumlah'];
        }

        // diskon hanya dipakai SEKALI
        $diskonDipakai = 0;
        if ($voucherValid && !$voucherSudahDipakai) {
            $diskonDipakai = min($diskonVoucher, $subtotal);
            $voucherSudahDipakai = true;
        }

        $totalAkhir = max(0, $subtotal - $diskonDipakai);

        $id_pesanan = $this->pesananModel->insert([
            'id_pembeli'        => $id_pembeli,
            'id_penjual'        => $id_penjual,
            'total_harga'       => $totalAkhir,
            'potongan_voucher'  => $diskonDipakai,
            'id_voucher'        => $voucherValid['id'] ?? null,
            'status_pesanan'    => 'menunggu_pembayaran',
            'status_pembayaran' => 'menunggu',
            'tanggal_pesan'     => date('Y-m-d H:i:s')
        ], true);

        if (!$id_pesanan) {
            log_message('error', 'Failed to create order for seller: ' . $id_penjual);
            $db->transRollback();
            return redirect()->to('/pembeli/checkout')
                ->with('error', 'Gagal membuat pesanan. Silakan coba lagi.');
        }
        
        // Store first order ID
        if ($firstOrderId === null) {
            $firstOrderId = $id_pesanan;
        }
        
        log_message('debug', 'Order created successfully. ID: ' . $id_pesanan);

        // detail pesanan + stok
        foreach ($items as $item) {
            $this->detailPesananModel->insert([
                'id_pesanan'   => $id_pesanan,
                'id_menu'      => $item['id_menu'],
                'jumlah'       => $item['jumlah'],
                'harga_satuan' => $item['harga'],
                'subtotal'     => $item['harga'] * $item['jumlah']
            ]);
        }

        // simpan voucher usage (1x)
        if ($voucherValid && $diskonDipakai > 0) {
            $voucherUserModel->insert([
                'id_voucher'           => $voucherValid['id'],
                'id_pembeli'           => $id_pembeli,
                'id_pesanan'           => $id_pesanan,
                'nilai_diskon_terpakai'=> $diskonDipakai,
                'tanggal_pakai'        => date('Y-m-d H:i:s')
            ]);
        }
    }

    $db->transComplete();

    if ($db->transStatus() === false) {
        log_message('error', 'Database transaction failed during checkout');
        return redirect()->to('/pembeli/checkout')
            ->with('error', 'Transaksi gagal. Silakan coba lagi.');
    }

    // Delete cart items
    $deletedCount = $this->keranjangModel->whereIn('id_keranjang', $selectedItems)->delete();
    log_message('debug', 'Deleted ' . $deletedCount . ' cart items');

    // Redirect to payment page using the first order ID
    log_message('info', 'Checkout successful. Redirecting to payment page for order: ' . $firstOrderId);
    return redirect()->to('/pembeli/pembayaran/' . $firstOrderId)
        ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.');
}

    // endpoint cek status pembayaran (AJAX)
    public function cekStatus($id_pesanan)
    {
        $pesanan = $this->pesananModel
            ->where('id_pesanan', $id_pesanan)
            ->where('id_pembeli', session()->get('id_pengguna'))
            ->first();

        return $this->response->setJSON([
            'status_pembayaran' => $pesanan['status_pembayaran'] ?? 'menunggu'
        ]);
    }

    // ===============================
    // AUTO-UPDATE MENU STATUS BERDASARKAN STOK BAHAN
    // ===============================
    private function updateMenuStatusBerdasarkanStok()
    {
        $menus = $this->menuModel->findAll();

        foreach ($menus as $menu) {
            $bahanMenu = $this->menuBahanModel
                ->where('id_menu', $menu['id_menu'])
                ->findAll();

            $tersedia = true;

            foreach ($bahanMenu as $bm) {
                $bahan = $this->bahanModel->find($bm['id_bahan']);

                if (!$bahan || $bahan['stok'] < $bm['jumlah_dibutuhkan']) {
                    $tersedia = false;
                    break;
                }
            }

            $this->menuModel->update($menu['id_menu'], [
                'status_tersedia' => $tersedia ? 'tersedia' : 'habis'
            ]);
        }
    }
}

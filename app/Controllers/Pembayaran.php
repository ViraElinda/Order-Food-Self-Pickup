<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\PesananModel;

class Pembayaran extends BaseController
{
    protected $pesananModel;

    public function __construct()
    {
        $this->pesananModel = new PesananModel();
    }

    public function index($id_pesanan)
    {
        $pesanan = $this->pesananModel
            ->where('id_pesanan', $id_pesanan)
            ->where('id_pembeli', session()->get('id_pengguna'))
            ->where('status_pesanan', 'menunggu_pembayaran')
            ->first();

        if (!$pesanan) {
            return redirect()->to('/pembeli/pesanan')
                ->with('error', 'Pesanan tidak ditemukan atau sudah dibayar.');
        }

        return view('pembeli/pembayaran/index', [
            'pesanan' => $pesanan
        ]);
    }

public function proses()
{
    $id_pesanan = $this->request->getPost('id_pesanan');
    $metode     = $this->request->getPost('metode_pembayaran');
    $qrPost    = $this->request->getPost('qr_terverifikasi') ?? '0';

    // ambil pesanan
    $pesanan = $this->pesananModel
        ->where('id_pesanan', $id_pesanan)
        ->where('id_pembeli', session()->get('id_pengguna'))
        ->first();

    if (!$pesanan) {
        return redirect()->to('/pembeli/pesanan')->with('error', 'Pesanan tidak ditemukan');
    }

    // simpan bukti jika ada (ambil dulu untuk memperbolehkan bukti sebagai alternatif verifikasi)
    $bukti = $this->request->getFile('bukti_pembayaran');
    $namaBukti = null;
    $hasBukti = false;
    if ($bukti && $bukti->isValid()) {
        $namaBukti = $bukti->getRandomName();
        $bukti->move('uploads/bukti', $namaBukti);
        $hasBukti = true;
    }

    // cek metode: untuk metode non-COD, harus ada bukti pembayaran
    if ($metode !== 'cod' && ! $hasBukti) {
        return redirect()->back()->with('error', 'Silakan upload bukti pembayaran untuk metode pembayaran yang dipilih.');
    }

    // Tentukan status pembayaran dan status pesanan
    // Semua metode pembayaran (kecuali COD) memerlukan konfirmasi penjual
    if ($metode === 'cod') {
        // COD langsung lunas, tidak perlu konfirmasi
        $statusPembayaran = 'lunas';
        $statusPesanan = 'diproses';
    } else {
        // Pembayaran lainnya perlu konfirmasi penjual
        // Gunakan nilai yang distandarkan oleh migration: 'menunggu' untuk pembayaran
        $statusPembayaran = 'menunggu';
        $statusPesanan = 'menunggu_pembayaran'; // menunggu konfirmasi dari penjual
    }

    $this->pesananModel->update($id_pesanan, [
        'metode_pembayaran' => $metode,
        'bukti_pembayaran'  => $namaBukti,
        'waktu_pembayaran'  => date('Y-m-d H:i:s'),
        'status_pesanan'    => $statusPesanan,
        'status_pembayaran' => $statusPembayaran,
        'qr_terverifikasi'  => $qrPost
    ]);

    // Pesan sukses berbeda untuk COD dan non-COD
    $successMessage = ($metode === 'cod') 
        ? 'Pembayaran COD berhasil dicatat. Pesanan sedang diproses.'
        : 'Bukti pembayaran berhasil diupload. Menunggu konfirmasi dari penjual.';

    // arahkan ke halaman sukses dengan notifikasi
    return redirect()->to('/pembeli/pembayaran/success/' . $id_pesanan)
        ->with('success', $successMessage);
}

    public function success($id_pesanan)
    {
        $pesanan = $this->pesananModel
            ->where('id_pesanan', $id_pesanan)
            ->where('id_pembeli', session()->get('id_pengguna'))
            ->first();

        if (! $pesanan) {
            return redirect()->to('/pembeli/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        // ambil rincian pesanan dan nama menu
        $detailModel = new \App\Models\DetailPesananModel();
        $menuModel = new \App\Models\MenuModel();

        $details = $detailModel->where('id_pesanan', $id_pesanan)->findAll();
        $items = [];
        foreach ($details as $d) {
            $m = $menuModel->find($d['id_menu']);
            $items[] = [
                'nama' => $m ? $m['nama_menu'] : 'Item',
                'foto' => $m && ! empty($m['foto']) ? '/uploads/menu/' . $m['foto'] : '/uploads/menu/placeholder.jpg',
                'jumlah' => $d['jumlah'],
                'harga_satuan' => $d['harga_satuan'],
                'subtotal' => $d['subtotal']
            ];
        }

        // estimasi pengiriman (contoh: 30 menit dari sekarang)
        $estimasi = date('Y-m-d H:i', strtotime('+30 minutes'));

        // Hitung subtotal dari detail
        $calculatedSubtotal = 0;
        foreach ($items as $it) {
            $calculatedSubtotal += $it['subtotal'];
        }

        // Ambil data voucher jika ada (untuk menampilkan detail di nota)
        $voucher = null;
        if (!empty($pesanan['id_voucher'])) {
            $voucherModel = new \App\Models\VoucherModel();
            $voucher = $voucherModel->find($pesanan['id_voucher']);
        }

        return view('pembeli/pembayaran/success', [
            'pesanan' => $pesanan,
            'items' => $items,
            'estimasi' => $estimasi,
            'calculatedSubtotal' => $calculatedSubtotal,
            'voucher' => $voucher
        ]);
    }

}

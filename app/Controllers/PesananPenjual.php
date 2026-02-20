<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use App\Models\PenjualModel;
use Config\Database;
use App\Models\NotificationModel;


class PesananPenjual extends BaseController
{
    protected $pesananModel;
    protected $penjualModel;

    public function __construct()
    {
        $this->pesananModel = new PesananModel();
        $this->penjualModel = new PenjualModel();
    }

    // ===========================
    // Daftar Pesanan Masuk
    // ===========================
    public function index()
    {
        // ambil id_penjual dari session id_pengguna
        $penjual = $this->penjualModel
            ->where('id_pengguna', session()->get('id_pengguna'))
            ->first();

        if (!$penjual) {
            return redirect()->to('/penjual')
                ->with('error', 'Data penjual tidak ditemukan');
        }

        $id_penjual = $penjual['id_penjual'];

        $db = Database::connect();
        $data['pesanan'] = $db->table('pesanan')
            ->select('pesanan.*, pengguna.nama AS nama_pembeli')
            ->join('pengguna', 'pengguna.id_pengguna = pesanan.id_pembeli')
            ->where('id_penjual', $id_penjual)
            ->orderBy('tanggal_pesan', 'DESC')
            ->get()
            ->getResultArray();

        return view('penjual/pesanan/index', $data);
    }

    // ===========================
    // Detail Pesanan
    // ===========================
    public function detail($id_pesanan)
    {
        $penjual = $this->penjualModel
            ->where('id_pengguna', session()->get('id_pengguna'))
            ->first();

        if (!$penjual) {
            return redirect()->to('/penjual')
                ->with('error', 'Data penjual tidak ditemukan');
        }

        $id_penjual = $penjual['id_penjual'];
        $db = Database::connect();

        // ambil pesanan utama dengan info lengkap pembeli
        $pesanan = $db->table('pesanan')
            ->select('pesanan.*, pengguna.nama as nama_pembeli, pengguna.telepon as telepon_pembeli, pengguna.alamat as alamat_pembeli, pengguna.email as email_pembeli')
            ->join('pengguna', 'pengguna.id_pengguna = pesanan.id_pembeli', 'left')
            ->where('id_pesanan', $id_pesanan)
            ->where('id_penjual', $id_penjual)
            ->get()
            ->getRowArray();

        if (!$pesanan) {
            return redirect()->to('/penjual/pesanan')
                ->with('error', 'Pesanan tidak ditemukan');
        }

        // ambil detail menu
        $detail = $db->table('detail_pesanan')
            ->select('detail_pesanan.*, menu.nama_menu')
            ->join('menu', 'menu.id_menu = detail_pesanan.id_menu')
            ->where('id_pesanan', $id_pesanan)
            ->get()
            ->getResultArray();

        return view('penjual/pesanan/detail', [
            'pesanan' => $pesanan,
            'detail'  => $detail
        ]);
    }

    // Update Status Pesanan
public function updateStatus()
{
    $id_pesanan    = $this->request->getPost('id_pesanan');
    $status        = $this->request->getPost('status_pesanan');
    $estimasiMenit = $this->request->getPost('estimasi_menit');

    if (!$id_pesanan) {
        return redirect()->back()->with('error', 'ID pesanan tidak valid');
    }

    $pesanan = $this->pesananModel->find($id_pesanan);

    if (!$pesanan) {
        return redirect()->back()->with('error', 'Pesanan tidak ditemukan');
    }

    $dataUpdate = [];

    /**
     * ============================
     * SET ESTIMASI (HANYA DIPROSES)
     * ============================
     */
    if (!empty($estimasiMenit)) {

        // ❌ tidak boleh set estimasi kalau status sudah lanjut
        if (!in_array($pesanan['status_pesanan'], ['menunggu_pembayaran', 'diproses'])) {
            return redirect()->back()
                ->with('error', 'Estimasi hanya bisa diberikan saat pesanan diproses');
        }

        date_default_timezone_set('Asia/Jakarta');

        $dataUpdate['estimasi_menit'] = $estimasiMenit;
        $dataUpdate['estimasi_siap']  = date('Y-m-d H:i:s', strtotime("+{$estimasiMenit} minutes"));
        $dataUpdate['diproses_pada']  = date('Y-m-d H:i:s');

        // 🔥 PAKSA STATUS JADI DIPROSES
        $dataUpdate['status_pesanan'] = 'diproses';
    }

    /**
     * ============================
     * UPDATE STATUS (MANUAL)
     * ============================
     */
    if (!empty($status)) {

        // ❌ tidak boleh mundur
        $urutan = [
            'menunggu_pembayaran' => 1,
            'diproses' => 2,
            'siap_diambil' => 3,
            'selesai' => 4,
        ];

        if ($urutan[$status] < $urutan[$pesanan['status_pesanan']]) {
            return redirect()->back()
                ->with('error', 'Status pesanan tidak bisa dikembalikan');
        }

        // ✅ status selesai = user sudah ambil
        if ($status === 'selesai') {
            $dataUpdate['estimasi_menit'] = null;
            $dataUpdate['estimasi_siap']  = null;
        }

        $dataUpdate['status_pesanan'] = $status;
    }

    if (empty($dataUpdate)) {
        return redirect()->back()->with('error', 'Tidak ada perubahan');
    }

    $this->pesananModel->update($id_pesanan, $dataUpdate);

    // ======================
    // NOTIFIKASI
    // ======================
    $notifModel = new NotificationModel();

    $pesanNotif = "Status pesanan #{$id_pesanan} menjadi " . str_replace('_', ' ', $dataUpdate['status_pesanan']);

    $notifModel->insert([
        'id_pengguna' => $pesanan['id_pembeli'],
        'pesan'       => $pesanNotif,
        'link'        => "/pembeli/pesanan/detail/{$id_pesanan}",
        'status'      => 'unread'
    ]);

    return redirect()->back()->with('success', 'Pesanan berhasil diperbarui');
}


    // ===========================
    // Konfirmasi Pembayaran E-Wallet
    // ===========================
    public function konfirmasiPembayaran()
    {
        $id_pesanan = $this->request->getPost('id_pesanan');
        $action = $this->request->getPost('action'); // 'approve' atau 'reject'

        if (!$id_pesanan || !$action) {
            return redirect()->back()->with('error', 'Data tidak lengkap');
        }

        // Verifikasi pesanan milik penjual ini
        $penjual = $this->penjualModel
            ->where('id_pengguna', session()->get('id_pengguna'))
            ->first();

        if (!$penjual) {
            return redirect()->back()->with('error', 'Data penjual tidak ditemukan');
        }

        $pesanan = $this->pesananModel
            ->where('id_pesanan', $id_pesanan)
            ->where('id_penjual', $penjual['id_penjual'])
            ->first();

        if (!$pesanan) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan');
        }

        $notifModel = new \App\Models\NotificationModel();

        if ($action === 'approve') {
            // Approve pembayaran
            $this->pesananModel->update($id_pesanan, [
                'status_pembayaran' => 'terbayar',
                'qr_terverifikasi' => 1,
                'status_pesanan' => 'diproses'
            ]);

            // Notifikasi ke pembeli
            $notifModel->insert([
                'id_pengguna' => $pesanan['id_pembeli'],
                'pesan'       => "Pembayaran pesanan #{$id_pesanan} telah dikonfirmasi. Pesanan sedang diproses.",
                'link'        => "/pembeli/pesanan/detail/{$id_pesanan}",
                'status'      => 'unread'
            ]);

            return redirect()->back()->with('success', 'Pembayaran berhasil dikonfirmasi');
        } elseif ($action === 'reject') {
            // Tolak pembayaran
            $this->pesananModel->update($id_pesanan, [
                'status_pembayaran' => 'ditolak',
                'status_pesanan' => 'dibatalkan'
            ]);

            // Notifikasi ke pembeli
            $notifModel->insert([
                'id_pengguna' => $pesanan['id_pembeli'],
                'pesan'       => "❌ Pembayaran pesanan #{$id_pesanan} ditolak. Silakan hubungi penjual atau upload bukti pembayaran yang benar.",
                'link'        => "/pembeli/pesanan/detail/{$id_pesanan}",
                'status'      => 'unread'
            ]);
            
            // ✅ Notifikasi ke penjual sendiri untuk tracking
            $notifModel->insert([
                'id_pengguna' => session()->get('id_pengguna'),
                'pesan'       => "📋 Anda menolak pembayaran pesanan #{$id_pesanan}. Pesanan telah dibatalkan.",
                'link'        => "/penjual/pesanan/detail/{$id_pesanan}",
                'status'      => 'unread'
            ]);

            return redirect()->back()->with('success', 'Pembayaran ditolak');
        }

        return redirect()->back()->with('error', 'Aksi tidak valid');
    }

    // ===========================
    // Lihat Review Menu
    // ===========================
    public function review()
    {
        // ambil id_penjual dari session
        $penjual = $this->penjualModel
            ->where('id_pengguna', session()->get('id_pengguna'))
            ->first();

        if (!$penjual) {
            return redirect()->to('/penjual')
                ->with('error', 'Data penjual tidak ditemukan');
        }

        $id_penjual = $penjual['id_penjual'];

        // ambil semua review untuk menu milik penjual ini
        $db = Database::connect();
        $reviews = $db->table('review')
            ->select('review.*, menu.nama_menu, pengguna.nama as nama_pembeli, pesanan.id_pesanan')
            ->join('menu', 'menu.id_menu = review.id_menu')
            ->join('pengguna', 'pengguna.id_pengguna = review.id_pembeli')
            ->join('pesanan', 'pesanan.id_pesanan = review.id_pesanan')
            ->where('menu.id_penjual', $id_penjual)
            ->orderBy('review.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('penjual/review/index', ['reviews' => $reviews]);
    }

    // ===========================
    // Riwayat Pesanan (Selesai & Dibatalkan)
    // ===========================
    public function riwayat()
    {
        $penjual = $this->penjualModel
            ->where('id_pengguna', session()->get('id_pengguna'))
            ->first();

        if (!$penjual) {
            return redirect()->to('/penjual')
                ->with('error', 'Data penjual tidak ditemukan');
        }

        $id_penjual = $penjual['id_penjual'];

        $db = Database::connect();
        $data['pesanan'] = $db->table('pesanan')
            ->select('pesanan.*, pengguna.nama AS nama_pembeli')
            ->join('pengguna', 'pengguna.id_pengguna = pesanan.id_pembeli')
            ->where('id_penjual', $id_penjual)
            ->whereIn('status_pesanan', ['selesai', 'dibatalkan'])
            ->orderBy('tanggal_pesan', 'DESC')
            ->get()
            ->getResultArray();

        return view('penjual/pesanan/riwayat', $data);
    }

}


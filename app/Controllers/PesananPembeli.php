<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use Dompdf\Dompdf;

class PesananPembeli extends BaseController
{
    protected $pesananModel;

    public function __construct()
    {
        $this->pesananModel = new PesananModel();
    }

    // ======================
    // RIWAYAT PESANAN
    // ======================
    public function index()
    {
        // Tandai semua notifikasi pesanan pembeli sebagai 'read'
        $notifModel = new \App\Models\NotificationModel();
        $notifModel->where('id_pengguna', session()->get('id_pengguna'))
                   ->where('link LIKE', '%/pembeli/pesanan%')
                   ->set(['status' => 'read'])
                   ->update();

        $pesanan = $this->pesananModel
            ->where('id_pembeli', session()->get('id_pengguna'))
            ->where('status_pesanan !=', 'selesai')
            ->orderBy('tanggal_pesan', 'DESC')
            ->findAll();

        // Cek status review untuk setiap pesanan
        $reviewModel = new \App\Models\ReviewModel();
        foreach ($pesanan as &$p) {
            $p['sudah_review'] = $reviewModel
                ->where('id_pesanan', $p['id_pesanan'])
                ->countAllResults() > 0;
        }

        $data['pesanan'] = $pesanan;

        return view('pembeli/pesanan/index', $data);
    }

    // ======================
    // AKTIVITAS (UNIFIED VIEW)
    // ======================
    public function aktivitas()
    {
        // Tandai semua notifikasi pesanan pembeli sebagai 'read'
        $notifModel = new \App\Models\NotificationModel();
        $notifModel->where('id_pengguna', session()->get('id_pengguna'))
                   ->where('link LIKE', '%/pembeli/pesanan%')
                   ->set(['status' => 'read'])
                   ->update();

        $tab = $this->request->getGet('tab') ?? 'riwayat';

        $query = $this->pesananModel
            ->where('id_pembeli', session()->get('id_pengguna'));

        // Filter berdasarkan tab
        switch ($tab) {
            case 'dalam_proses':
                $query->where('status_pesanan', 'diproses');
                break;
            case 'terjadwal':
                $query->whereIn('status_pesanan', ['menunggu_pembayaran', 'siap_diambil']);
                break;
            case 'draft':
                $query->where('status_pesanan', 'menunggu_pembayaran');
                break;
            case 'riwayat':
            default:
                // Tampilkan semua
                break;
        }

        $pesanan = $query->orderBy('tanggal_pesan', 'DESC')->findAll();

        // Cek status review untuk setiap pesanan
        $reviewModel = new \App\Models\ReviewModel();
        foreach ($pesanan as &$p) {
            $p['sudah_review'] = $reviewModel
                ->where('id_pesanan', $p['id_pesanan'])
                ->countAllResults() > 0;
        }

        $data = [
            'pesanan' => $pesanan,
            'tab' => $tab
        ];

        return view('pembeli/aktivitas', $data);
    }

    // ======================
    // DETAIL PESANAN
    // ======================
// Controller PesananPembeli.php
public function detail($id_pesanan)
{
    $pesanan = $this->pesananModel
        ->where('id_pesanan', $id_pesanan)
        ->where('id_pembeli', session()->get('id_pengguna'))
        ->first();

    if (!$pesanan) {
        return redirect()->to('/pembeli/pesanan')->with('error', 'Pesanan tidak ditemukan');
    }

    // Tandai semua notifikasi terkait pesanan ini sebagai 'read'
    $notifModel = new \App\Models\NotificationModel();
    $notifModel->where('id_pengguna', session()->get('id_pengguna'))
               ->where('link', '/pembeli/pesanan/detail/' . $id_pesanan)
               ->set(['status' => 'read'])
               ->update();

    // ambil detail pesanan dengan join menu
    $db = \Config\Database::connect();
    $detail = $db->table('detail_pesanan')
        ->select('detail_pesanan.*, menu.nama_menu, menu.foto')
        ->join('menu', 'menu.id_menu = detail_pesanan.id_menu')
        ->where('detail_pesanan.id_pesanan', $id_pesanan)
        ->get()
        ->getResultArray();

    // cek apakah sudah review
    $reviewModel = new \App\Models\ReviewModel();
    $sudahReview = $reviewModel
        ->where('id_pesanan', $id_pesanan)
        ->countAllResults() > 0;

    return view('pembeli/pesanan/detail', [
        'pesanan' => $pesanan,
        'detail' => $detail,
        'sudah_review' => $sudahReview
    ]);
}
public function review($id_pesanan)
{
    $pesananModel = new \App\Models\PesananModel();
    $reviewModel = new \App\Models\ReviewModel();

    // ambil pesanan milik pembeli
    $pesanan = $pesananModel
        ->where('id_pesanan', $id_pesanan)
        ->where('id_pembeli', session()->get('id_pengguna'))
        ->first();

    if (!$pesanan) {
        return redirect()->to('/pembeli/pesanan')->with('error', 'Pesanan tidak ditemukan.');
    }

    if ($pesanan['status_pesanan'] != 'selesai') {
        return redirect()->to('/pembeli/pesanan')->with('error', 'Review hanya dapat diberikan untuk pesanan yang sudah selesai.');
    }

    // Cek apakah sudah pernah review
    $sudahReview = $reviewModel
        ->where('id_pesanan', $id_pesanan)
        ->where('id_pembeli', session()->get('id_pengguna'))
        ->countAllResults() > 0;

    if ($sudahReview) {
        return redirect()->to('/pembeli/pesanan')->with('error', 'Anda sudah memberikan review untuk pesanan ini.');
    }

    // ambil detail pesanan dengan join ke tabel menu untuk mendapatkan nama_menu dan id_penjual
    $db = \Config\Database::connect();
    $detail = $db->table('detail_pesanan')
        ->select('detail_pesanan.*, menu.nama_menu, menu.id_penjual')
        ->join('menu', 'menu.id_menu = detail_pesanan.id_menu')
        ->where('detail_pesanan.id_pesanan', $id_pesanan)
        ->get()
        ->getResultArray();

    return view('pembeli/pesanan/review', [
        'pesanan' => $pesanan,
        'detail' => $detail
    ]);
}

public function kirimReview($id_pesanan)
{
    $detailModel = new \App\Models\DetailPesananModel();
    $reviewModel = new \App\Models\ReviewModel();

    // Validasi pesanan milik pembeli
    $pesananModel = new \App\Models\PesananModel();
    $pesanan = $pesananModel
        ->where('id_pesanan', $id_pesanan)
        ->where('id_pembeli', session()->get('id_pengguna'))
        ->first();

    if (!$pesanan) {
        return redirect()->to('/pembeli/pesanan')->with('error', 'Pesanan tidak ditemukan');
    }

    // ambil semua item dari pesanan
    $details = $detailModel->where('id_pesanan', $id_pesanan)->findAll();

    $reviewCount = 0;
    foreach ($details as $d) {
        $menuId = $d['id_menu'];
        $rating = $this->request->getPost("rating_$menuId");
        $review = $this->request->getPost("review_$menuId");

        if ($rating && $rating > 0) { // hanya simpan yang punya rating
            $reviewModel->insert([
                'id_pesanan' => $id_pesanan,
                'id_pembeli' => session()->get('id_pengguna'),
                'id_menu'    => $menuId,
                'rating'     => $rating,
                'review'     => $review ?? ''
            ]);
            $reviewCount++;
        }
    }

    if ($reviewCount > 0) {
        return redirect()->to('/pembeli/pesanan')->with('success', 'Terima kasih atas review Anda!');
    } else {
        return redirect()->back()->with('error', 'Mohon berikan rating minimal untuk satu menu');
    }
}



    // ======================
    // INVOICE PDF
    // ======================
    public function invoice($id_pesanan)
    {
        $pesanan = $this->pesananModel
            ->where('id_pesanan', $id_pesanan)
            ->where('id_pembeli', session()->get('id_pengguna'))
            ->first();

        if (!$pesanan) {
            return redirect()->to('/pembeli/pesanan')
                ->with('error', 'Pesanan tidak ditemukan');
        }

        $db = \Config\Database::connect();
        $detail = $db->table('detail_pesanan')
            ->select('detail_pesanan.jumlah,
                      detail_pesanan.harga_satuan,
                      detail_pesanan.subtotal,
                      menu.nama_menu')
            ->join('menu', 'menu.id_menu = detail_pesanan.id_menu')
            ->where('detail_pesanan.id_pesanan', $id_pesanan)
            ->get()
            ->getResultArray();

        $html = view('pembeli/pesanan/invoice', [
            'pesanan' => $pesanan,
            'detail'  => $detail
        ]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->stream(
            'invoice_pesanan_' . $id_pesanan . '.pdf',
            ['Attachment' => true]
        );
    }

    // ======================
    // RIWAYAT PESANAN (Selesai & Dibatalkan)
    // ======================
    public function riwayat()
    {
        $pesanan = $this->pesananModel
            ->where('id_pembeli', session()->get('id_pengguna'))
            ->whereIn('status_pesanan', ['selesai', 'dibatalkan'])
            ->orderBy('tanggal_pesan', 'DESC')
            ->findAll();

        // Cek status review untuk setiap pesanan
        $reviewModel = new \App\Models\ReviewModel();
        foreach ($pesanan as &$p) {
            $p['sudah_review'] = $reviewModel
                ->where('id_pesanan', $p['id_pesanan'])
                ->countAllResults() > 0;
        }

        $data['pesanan'] = $pesanan;

        return view('pembeli/pesanan/riwayat', $data);
    }
}

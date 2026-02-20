<?php

namespace App\Controllers;

use App\Models\MenuModel;
use App\Models\PesananModel;
use App\Models\StokMasukModel;

class DashboardPenjual extends BaseController
{
    protected $menuModel;
    protected $pesananModel;

    public function __construct()
    {
        $this->menuModel = new MenuModel();
        $this->pesananModel = new PesananModel();
    }

    public function index()
    {
        $id_penjual = session()->get('id_pengguna');

        // Total pesanan masuk (belum selesai/dibatalkan)
        $pesanan_hari_ini = $this->pesananModel
            ->where('id_penjual', $id_penjual)
            ->whereIn('status_pesanan', ['menunggu_pembayaran', 'diproses', 'siap_diambil'])
            ->countAllResults();
        
        // Total pendapatan dari semua pesanan selesai
        $pendapatan_query = $this->pesananModel
            ->select('SUM(total_harga) as total')
            ->where('id_penjual', $id_penjual)
            ->where('status_pesanan', 'selesai')
            ->first();
        
        $pendapatan = $pendapatan_query['total'] ?? 0;
        
        // Calculate average rating from reviews
        $reviewModel = new \App\Models\ReviewModel();
        $rating_query = $reviewModel
            ->select('AVG(rating) as avg_rating')
            ->join('menu', 'menu.id_menu = review.id_menu')
            ->where('menu.id_penjual', $id_penjual)
            ->first();
        
        $rating = $rating_query['avg_rating'] ? number_format($rating_query['avg_rating'], 1) : '0.0';
        
        // Get recent orders (5 latest orders)
        $detailPesananModel = new \App\Models\DetailPesananModel();
        $recent_orders_raw = $this->pesananModel
            ->select('pesanan.*, pengguna.nama as nama_pembeli')
            ->join('pengguna', 'pengguna.id_pengguna = pesanan.id_pembeli')
            ->where('pesanan.id_penjual', $id_penjual)
            ->orderBy('pesanan.tanggal_pesan', 'DESC')
            ->limit(5)
            ->findAll();
        
        // Attach items to each order
        $recent_orders = [];
        foreach ($recent_orders_raw as $order) {
            $items = $detailPesananModel
                ->select('detail_pesanan.*, menu.nama_menu as nama')
                ->join('menu', 'menu.id_menu = detail_pesanan.id_menu')
                ->where('detail_pesanan.id_pesanan', $order['id_pesanan'])
                ->findAll();
            
            $order['items'] = $items;
            $recent_orders[] = $order;
        }

        $data = [
            'total_menu' => $this->menuModel
                ->where('id_penjual', $id_penjual)
                ->countAllResults(),

            'pesanan_masuk' => $this->pesananModel
                ->where('id_penjual', $id_penjual)
                ->countAllResults(),

            'pesanan_diproses' => $this->pesananModel
                ->where('id_penjual', $id_penjual)
                ->where('status_pesanan', 'diproses')
                ->countAllResults(),

            'pesanan_selesai' => $this->pesananModel
                ->where('id_penjual', $id_penjual)
                ->where('status_pesanan', 'selesai')
                ->countAllResults(),
            // pending stok masuk (untuk ditinjau/approve oleh penjual)
            'pending_stok' => (new StokMasukModel())->where('status', 'pending')->countAllResults(),
            
            // New data for dashboard
            'pesanan_hari_ini' => $pesanan_hari_ini,
            'pendapatan' => $pendapatan,
            'rating' => $rating,
            'recent_orders' => $recent_orders,
        ];

        return view('dashboard/penjual', $data);
    }
    public function lihatReview($id_menu)
{
    $reviewModel = new \App\Models\ReviewModel();
    $reviews = $reviewModel
        ->where('id_menu', $id_menu)
        ->orderBy('created_at', 'DESC')
        ->findAll();

    return view('penjual/menu/review', ['reviews'=>$reviews]);
}

}

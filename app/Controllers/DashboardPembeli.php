<?php

namespace App\Controllers;

// Ganti MenuModel dengan MenuPenjual
use App\Models\MenuPenjual;
use App\Models\PesananModel;
use App\Models\DetailPesananModel;

class DashboardPembeli extends BaseController
{
    public function index()
    {
        $menuModel = new MenuPenjual();
        $pesananModel = new PesananModel();
        $detailPesananModel = new DetailPesananModel();
        
        $id_pembeli = session('id_pengguna');

        // ambil semua menu yang tersedia
        $menu = $menuModel->where('status_tersedia', 'tersedia')->findAll();
        
        // Get pesanan statistics
        $total_pesanan = $pesananModel->where('id_pembeli', $id_pembeli)->countAllResults();
        
        $pesanan_aktif = $pesananModel->where('id_pembeli', $id_pembeli)
            ->whereIn('status_pesanan', ['menunggu_pembayaran', 'diproses', 'siap_diambil'])
            ->countAllResults();
        
        $pesanan_selesai = $pesananModel->where('id_pembeli', $id_pembeli)
            ->where('status_pesanan', 'selesai')
            ->countAllResults();
        
        // Get popular menus based on order count
        $menu_populer = $detailPesananModel
            ->select('menu.*, COUNT(detail_pesanan.id_menu) as jumlah_pesanan')
            ->join('menu', 'menu.id_menu = detail_pesanan.id_menu')
            ->join('pesanan', 'pesanan.id_pesanan = detail_pesanan.id_pesanan')
            ->where('menu.status_tersedia', 'tersedia')
            ->where('pesanan.status_pesanan', 'selesai')
            ->groupBy('detail_pesanan.id_menu')
            ->orderBy('jumlah_pesanan', 'DESC')
            ->limit(6)
            ->findAll();

        // kirim ke view
        return view('dashboard/pembeli', [
            'menu' => $menu,
            'total_pesanan' => $total_pesanan,
            'pesanan_aktif' => $pesanan_aktif,
            'pesanan_selesai' => $pesanan_selesai,
            'menu_populer' => $menu_populer
        ]);
    }
}   
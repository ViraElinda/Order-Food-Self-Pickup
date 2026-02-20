<?php

namespace App\Controllers;

use App\Models\PesananModel;
use App\Models\DetailPesananModel;
use App\Models\PenggunaModel;
use App\Models\PenjualModel;
use App\Models\MenuModel;
use App\Models\BahanModel;
use App\Models\StokMasukModel;

class LaporanAdmin extends BaseController
{
    protected $pesananModel;
    protected $detailPesananModel;
    protected $penggunaModel;
    protected $penjualModel;
    protected $menuModel;
    protected $bahanModel;
    protected $stokMasukModel;

    public function __construct()
    {
        $this->pesananModel = new PesananModel();
        $this->detailPesananModel = new DetailPesananModel();
        $this->penggunaModel = new PenggunaModel();
        $this->penjualModel = new PenjualModel();
        $this->menuModel = new MenuModel();
        $this->bahanModel = new BahanModel();
        $this->stokMasukModel = new StokMasukModel();
    }

    public function index()
    {
        $data['title'] = 'Laporan Terpadu Admin';
        
        // Get date filter
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');
        $limit = $this->request->getGet('limit') ?? 20; // default 20
        
        $data['start_date'] = $startDate;
        $data['end_date'] = $endDate;
        $data['limit'] = $limit;

        // 1. LAPORAN PESANAN
        $data['total_pesanan'] = $this->pesananModel
            ->where('tanggal_pesan >=', $startDate)
            ->where('tanggal_pesan <=', $endDate . ' 23:59:59')
            ->countAllResults();

        $data['pesanan_pending'] = $this->pesananModel
            ->where('status_pesanan', 'menunggu_pembayaran')
            ->where('tanggal_pesan >=', $startDate)
            ->where('tanggal_pesan <=', $endDate . ' 23:59:59')
            ->countAllResults();

        $data['pesanan_diproses'] = $this->pesananModel
            ->where('status_pesanan', 'diproses')
            ->where('tanggal_pesan >=', $startDate)
            ->where('tanggal_pesan <=', $endDate . ' 23:59:59')
            ->countAllResults();

        $data['pesanan_dikirim'] = $this->pesananModel
            ->where('status_pesanan', 'siap_diambil')
            ->where('tanggal_pesan >=', $startDate)
            ->where('tanggal_pesan <=', $endDate . ' 23:59:59')
            ->countAllResults();

        $data['pesanan_selesai'] = $this->pesananModel
            ->where('status_pesanan', 'selesai')
            ->where('tanggal_pesan >=', $startDate)
            ->where('tanggal_pesan <=', $endDate . ' 23:59:59')
            ->countAllResults();

        // 2. LAPORAN KEUANGAN
        $keuangan = $this->pesananModel
            ->selectSum('total_harga')
            ->where('tanggal_pesan >=', $startDate)
            ->where('tanggal_pesan <=', $endDate . ' 23:59:59')
            ->first();
        $data['total_pendapatan'] = $keuangan['total_harga'] ?? 0;

        // Detail per status pembayaran
        $lunas = $this->pesananModel
            ->selectSum('total_harga')
            ->where('status_pembayaran', 'terbayar')
            ->where('tanggal_pesan >=', $startDate)
            ->where('tanggal_pesan <=', $endDate . ' 23:59:59')
            ->first();
        $data['pendapatan_lunas'] = $lunas['total_harga'] ?? 0;

        $belumLunas = $this->pesananModel
            ->selectSum('total_harga')
            ->where('status_pembayaran', 'belum_lunas')
            ->where('tanggal_pesan >=', $startDate)
            ->where('tanggal_pesan <=', $endDate . ' 23:59:59')
            ->first();
        $data['pendapatan_belum_lunas'] = $belumLunas['total_harga'] ?? 0;

        // 3. LAPORAN PENGGUNA
        $data['total_pengguna'] = $this->penggunaModel->countAll();
        $data['total_pembeli'] = $this->penggunaModel->where('role', 'pembeli')->countAllResults();
        $data['total_penjual'] = $this->penggunaModel->where('role', 'penjual')->countAllResults();
        $data['total_admin'] = $this->penggunaModel->where('role', 'admin')->countAllResults();

        // 4. LAPORAN MENU
        $data['total_menu'] = $this->menuModel->countAll();
        $data['menu_tersedia'] = $this->menuModel->where('status_tersedia', 'tersedia')->countAllResults();
        $data['menu_habis'] = $this->menuModel->where('status_tersedia', 'habis')->countAllResults();

        // Menu terlaris
        $data['menu_terlaris'] = $this->detailPesananModel
            ->select('detail_pesanan.id_menu, menu.nama_menu, SUM(detail_pesanan.jumlah) as total_terjual, SUM(detail_pesanan.subtotal) as total_pendapatan')
            ->join('menu', 'menu.id_menu = detail_pesanan.id_menu')
            ->join('pesanan', 'pesanan.id_pesanan = detail_pesanan.id_pesanan')
            ->where('pesanan.tanggal_pesan >=', $startDate)
            ->where('pesanan.tanggal_pesan <=', $endDate . ' 23:59:59')
            ->groupBy('detail_pesanan.id_menu')
            ->orderBy('total_terjual', 'DESC')
            ->limit(10)
            ->findAll();

        // 5. LAPORAN STOK/GUDANG
        $data['total_bahan'] = $this->bahanModel->countAll();
        $data['stok_masuk_pending'] = $this->stokMasukModel->where('status', 'pending')->countAllResults();
        $data['stok_masuk_approved'] = $this->stokMasukModel->where('status', 'approved')->countAllResults();
        $data['stok_masuk_rejected'] = $this->stokMasukModel->where('status', 'rejected')->countAllResults();

        // Bahan dengan stok rendah
        $data['bahan_stok_rendah'] = $this->bahanModel
            ->where('stok <', 10)
            ->orderBy('stok', 'ASC')
            ->findAll();

        // 6. DETAIL PESANAN (for table)
        $builder = $this->pesananModel
            ->select('pesanan.*, pengguna.nama as nama_pembeli')
            ->join('pengguna', 'pengguna.id_pengguna = pesanan.id_pembeli')
            ->where('pesanan.tanggal_pesan >=', $startDate)
            ->where('pesanan.tanggal_pesan <=', $endDate . ' 23:59:59')
            ->orderBy('pesanan.tanggal_pesan', 'DESC');
        
        // Terapkan limit jika bukan 'all'
        if ($limit !== 'all') {
            $builder->limit((int)$limit);
        }
        
        $data['list_pesanan'] = $builder->findAll();

        // 7. LAPORAN PENJUAL
        $data['list_penjual'] = $this->penjualModel
            ->select('penjual.*, pengguna.nama, pengguna.email')
            ->join('pengguna', 'pengguna.id_pengguna = penjual.id_pengguna')
            ->findAll();

        return view('admin/laporan_terpadu', $data);
    }

    public function exportPDF()
    {
        // Implement PDF export
        return redirect()->to('/admin/laporan')->with('info', 'Fitur export PDF dalam pengembangan');
    }

    public function exportExcel()
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');
        $type = $this->request->getGet('type') ?? 'pesanan';

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="Laporan_' . ucfirst($type) . '_' . date('Y-m-d') . '.xls"');

        $data = [];
        $data['start_date'] = $startDate;
        $data['end_date'] = $endDate;
        $data['type'] = $type;

        if ($type == 'pesanan') {
            $data['list_pesanan'] = $this->pesananModel
                ->select('pesanan.*, pengguna.nama as nama_pembeli')
                ->join('pengguna', 'pengguna.id_pengguna = pesanan.id_pembeli')
                ->where('pesanan.tanggal_pesan >=', $startDate)
                ->where('pesanan.tanggal_pesan <=', $endDate . ' 23:59:59')
                ->orderBy('pesanan.tanggal_pesan', 'DESC')
                ->findAll();
        } elseif ($type == 'menu') {
            $data['menu_terlaris'] = $this->detailPesananModel
                ->select('detail_pesanan.id_menu, menu.nama_menu, SUM(detail_pesanan.jumlah) as total_terjual, SUM(detail_pesanan.subtotal) as total_pendapatan')
                ->join('menu', 'menu.id_menu = detail_pesanan.id_menu')
                ->join('pesanan', 'pesanan.id_pesanan = detail_pesanan.id_pesanan')
                ->where('pesanan.tanggal_pesan >=', $startDate)
                ->where('pesanan.tanggal_pesan <=', $endDate . ' 23:59:59')
                ->groupBy('detail_pesanan.id_menu')
                ->orderBy('total_terjual', 'DESC')
                ->findAll();
        } elseif ($type == 'stok') {
            $data['bahan_stok'] = $this->bahanModel->findAll();
        }

        echo view('admin/export/laporan_excel', $data);
    }
}

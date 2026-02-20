<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use App\Models\DetailPesananModel;
use App\Models\MenuModel;
use App\Models\PenggunaModel;

class LaporanKeuangan extends BaseController
{
    protected $pesananModel;
    protected $detailPesananModel;
    protected $menuModel;
    protected $penggunaModel;

    public function __construct()
    {
        $this->pesananModel = new PesananModel();
        $this->detailPesananModel = new DetailPesananModel();
        $this->menuModel = new MenuModel();
        $this->penggunaModel = new PenggunaModel();
    }

    /**
     * Dashboard Laporan Keuangan
     */
    public function index()
    {
        $role = session()->get('role');
        $idPengguna = session()->get('id_pengguna');
        
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-t');
        $status = $this->request->getGet('status') ?? '';

        $data = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $status,
            'ringkasan' => $this->getRingkasanKeuangan($startDate, $endDate, $role, $idPengguna),
            'grafik_harian' => $this->getGrafikHarian($startDate, $endDate, $role, $idPengguna),
            'top_menu' => $this->getTopMenu($startDate, $endDate, $role, $idPengguna),
            'analisis_pelanggan' => $this->getAnalisisPelanggan($startDate, $endDate, $role, $idPengguna),
            'proyeksi' => $this->getProyeksiPendapatan($role, $idPengguna),
            'role' => $role
        ];

        return view('laporan_keuangan/dashboard', $data);
    }

    /**
     * Laporan Detail Transaksi
     */
    public function transaksi()
    {
        $role = session()->get('role');
        $idPengguna = session()->get('id_pengguna');
        
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-t');
        $status = $this->request->getGet('status') ?? '';
        $page = (int)($this->request->getGet('page') ?? 1);
        $limit = 20;

        $transaksi = $this->getDetailTransaksi($startDate, $endDate, $status, $role, $idPengguna, $page, $limit);
        $totalRecords = $this->getTotalTransaksi($startDate, $endDate, $status, $role, $idPengguna);

        $data = [
            'transaksi' => $transaksi,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => ceil($totalRecords / $limit),
                'total_records' => $totalRecords
            ],
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $status,
            'role' => $role
        ];

        return view('laporan_keuangan/transaksi', $data);
    }

    /**
     * Laporan Pendapatan per Produk
     */
    public function produk()
    {
        $role = session()->get('role');
        $idPengguna = session()->get('id_pengguna');
        
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-t');

        $data = [
            'produk_terlaris' => $this->getProdukTerlaris($startDate, $endDate, $role, $idPengguna),
            'analisis_kategori' => $this->getAnalisisKategori($startDate, $endDate, $role, $idPengguna),
            'margin_profit' => $this->getMarginProfit($startDate, $endDate, $role, $idPengguna),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'role' => $role
        ];

        return view('laporan_keuangan/produk', $data);
    }

    /**
     * Export Excel
     */
    public function export()
    {
        $role = session()->get('role');
        $idPengguna = session()->get('id_pengguna');
        $type = $this->request->getGet('type') ?? 'ringkasan';
        
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-t');

        switch($type) {
            case 'transaksi':
                return $this->exportTransaksi($startDate, $endDate, $role, $idPengguna);
            case 'produk':
                return $this->exportProduk($startDate, $endDate, $role, $idPengguna);
            default:
                return $this->exportRingkasan($startDate, $endDate, $role, $idPengguna);
        }
    }

    // PRIVATE METHODS

    private function getRingkasanKeuangan($startDate, $endDate, $role, $idPengguna)
    {
        $builder = $this->pesananModel->builder();
        $builder->select('
            COUNT(*) as total_transaksi,
            SUM(CASE WHEN status_pesanan = "selesai" THEN total_harga ELSE 0 END) as total_pendapatan,
            SUM(CASE WHEN status_pesanan = "selesai" THEN 1 ELSE 0 END) as transaksi_selesai,
            SUM(CASE WHEN status_pesanan = "pending" THEN 1 ELSE 0 END) as transaksi_pending,
            AVG(CASE WHEN status_pesanan = "selesai" THEN total_harga ELSE NULL END) as rata_rata_transaksi
        ')
        ->where('tanggal_pesan >=', $startDate)
        ->where('tanggal_pesan <=', $endDate);

        if ($role === 'penjual') {
            $builder->where('id_penjual', $idPengguna);
        }

        $result = $builder->get()->getRowArray();

        // Hitung persentase pertumbuhan
        $periodSebelumnya = $this->getRingkasanPeriodSebelumnya($startDate, $endDate, $role, $idPengguna);
        
        $result['pertumbuhan_pendapatan'] = $this->hitungPertumbuhan(
            $result['total_pendapatan'], 
            $periodSebelumnya['total_pendapatan']
        );
        $result['pertumbuhan_transaksi'] = $this->hitungPertumbuhan(
            $result['total_transaksi'], 
            $periodSebelumnya['total_transaksi']
        );

        return $result;
    }

    private function getRingkasanPeriodSebelumnya($startDate, $endDate, $role, $idPengguna)
    {
        $diffDays = (strtotime($endDate) - strtotime($startDate)) / 86400;
        $previousStart = date('Y-m-d', strtotime($startDate . ' -' . ($diffDays + 1) . ' days'));
        $previousEnd = date('Y-m-d', strtotime($startDate . ' -1 day'));

        $builder = $this->pesananModel->builder();
        $builder->select('
            COUNT(*) as total_transaksi,
            SUM(CASE WHEN status_pesanan = "selesai" THEN total_harga ELSE 0 END) as total_pendapatan
        ')
        ->where('tanggal_pesan >=', $previousStart)
        ->where('tanggal_pesan <=', $previousEnd);

        if ($role === 'penjual') {
            $builder->where('id_penjual', $idPengguna);
        }

        return $builder->get()->getRowArray();
    }

    private function hitungPertumbuhan($current, $previous)
    {
        if ($previous == 0) return $current > 0 ? 100 : 0;
        return round((($current - $previous) / $previous) * 100, 2);
    }

    private function getGrafikHarian($startDate, $endDate, $role, $idPengguna)
    {
        $builder = $this->pesananModel->builder();
        $builder->select('
            DATE(tanggal_pesan) as tanggal,
            COUNT(*) as jumlah_transaksi,
            SUM(CASE WHEN status_pesanan = "selesai" THEN total_harga ELSE 0 END) as pendapatan_harian
        ')
        ->where('tanggal_pesan >=', $startDate)
        ->where('tanggal_pesan <=', $endDate)
        ->groupBy('DATE(tanggal_pesan)')
        ->orderBy('DATE(tanggal_pesan)', 'ASC');

        if ($role === 'penjual') {
            $builder->where('id_penjual', $idPengguna);
        }

        return $builder->get()->getResultArray();
    }

    private function getTopMenu($startDate, $endDate, $role, $idPengguna)
    {
        $builder = $this->detailPesananModel->builder();
        $builder->select('
            menu.nama_menu,
            menu.foto,
            menu.harga,
            SUM(detail_pesanan.jumlah) as total_terjual,
            SUM(detail_pesanan.subtotal) as total_pendapatan,
            COUNT(DISTINCT detail_pesanan.id_pesanan) as jumlah_pesanan
        ')
        ->join('menu', 'menu.id_menu = detail_pesanan.id_menu')
        ->join('pesanan', 'pesanan.id_pesanan = detail_pesanan.id_pesanan')
        ->where('pesanan.tanggal_pesan >=', $startDate)
        ->where('pesanan.tanggal_pesan <=', $endDate)
        ->where('pesanan.status_pesanan', 'selesai')
        ->groupBy('detail_pesanan.id_menu')
        ->orderBy('total_pendapatan', 'DESC')
        ->limit(10);

        if ($role === 'penjual') {
            $builder->where('pesanan.id_penjual', $idPengguna);
        }

        return $builder->get()->getResultArray();
    }

    private function getAnalisisPelanggan($startDate, $endDate, $role, $idPengguna)
    {
        $builder = $this->pesananModel->builder();
        $builder->select('
            pengguna.nama,
            pengguna.email,
            COUNT(*) as jumlah_pesanan,
            SUM(CASE WHEN status_pesanan = "selesai" THEN total_harga ELSE 0 END) as total_belanja,
            AVG(CASE WHEN status_pesanan = "selesai" THEN total_harga ELSE NULL END) as rata_rata_belanja,
            MAX(tanggal_pesan) as terakhir_belanja
        ')
        ->join('pengguna', 'pengguna.id_pengguna = pesanan.id_pembeli')
        ->where('pesanan.tanggal_pesan >=', $startDate)
        ->where('pesanan.tanggal_pesan <=', $endDate)
        ->groupBy('pesanan.id_pembeli')
        ->orderBy('total_belanja', 'DESC')
        ->limit(10);

        if ($role === 'penjual') {
            $builder->where('pesanan.id_penjual', $idPengguna);
        }

        return $builder->get()->getResultArray();
    }

    private function getProyeksiPendapatan($role, $idPengguna)
    {
        // Ambil data 3 bulan terakhir untuk proyeksi
        $builder = $this->pesananModel->builder();
        $builder->select('
            YEAR(tanggal_pesan) as tahun,
            MONTH(tanggal_pesan) as bulan,
            SUM(CASE WHEN status_pesanan = "selesai" THEN total_harga ELSE 0 END) as pendapatan
        ')
        ->where('tanggal_pesan >=', date('Y-m-01', strtotime('-3 months')))
        ->where('status_pesanan', 'selesai')
        ->groupBy('YEAR(tanggal_pesan), MONTH(tanggal_pesan)')
        ->orderBy('YEAR(tanggal_pesan), MONTH(tanggal_pesan)', 'ASC');

        if ($role === 'penjual') {
            $builder->where('id_penjual', $idPengguna);
        }

        $data = $builder->get()->getResultArray();
        
        // Hitung proyeksi sederhana berdasarkan trend
        if (count($data) >= 2) {
            $lastMonth = end($data)['pendapatan'];
            $secondLastMonth = prev($data)['pendapatan'];
            $trend = $lastMonth - $secondLastMonth;
            $proyeksi = $lastMonth + $trend;
        } else {
            $proyeksi = count($data) > 0 ? $data[0]['pendapatan'] : 0;
        }

        return [
            'data_historis' => $data,
            'proyeksi_bulan_depan' => max(0, $proyeksi)
        ];
    }

    private function getDetailTransaksi($startDate, $endDate, $status, $role, $idPengguna, $page, $limit)
    {
        // First get the basic pesanan data without aggregation
        $builder = $this->pesananModel->builder();
        $builder->select('
            pesanan.*,
            pembeli.nama as nama_pembeli,
            pembeli.email as email_pembeli,
            penjual.nama as nama_penjual
        ')
        ->join('pengguna pembeli', 'pembeli.id_pengguna = pesanan.id_pembeli')
        ->join('pengguna penjual', 'penjual.id_pengguna = pesanan.id_penjual')
        ->where('pesanan.tanggal_pesan >=', $startDate)
        ->where('pesanan.tanggal_pesan <=', $endDate)
        ->orderBy('pesanan.tanggal_pesan', 'DESC')
        ->limit($limit, ($page - 1) * $limit);

        if (!empty($status)) {
            $builder->where('pesanan.status_pesanan', $status);
        }

        if ($role === 'penjual') {
            $builder->where('pesanan.id_penjual', $idPengguna);
        }

        $transaksi = $builder->get()->getResultArray();
        
        // Then get item counts separately
        foreach ($transaksi as &$t) {
            $itemCount = $this->detailPesananModel
                ->where('id_pesanan', $t['id_pesanan'])
                ->countAllResults();
            $t['jumlah_item'] = $itemCount;
        }
        
        return $transaksi;

        
        return $transaksi;
    }

    private function getTotalTransaksi($startDate, $endDate, $status, $role, $idPengguna)
    {
        $builder = $this->pesananModel->builder();
        $builder->where('tanggal_pesan >=', $startDate)
                ->where('tanggal_pesan <=', $endDate);

        if (!empty($status)) {
            $builder->where('status_pesanan', $status);
        }

        if ($role === 'penjual') {
            $builder->where('id_penjual', $idPengguna);
        }

        return $builder->countAllResults();
    }

    private function getProdukTerlaris($startDate, $endDate, $role, $idPengguna)
    {
        return $this->getTopMenu($startDate, $endDate, $role, $idPengguna);
    }

    private function getAnalisisKategori($startDate, $endDate, $role, $idPengguna)
    {
        $builder = $this->detailPesananModel->builder();
        $builder->select('
            kategori.nama_kategori,
            COUNT(DISTINCT detail_pesanan.id_menu) as jumlah_menu,
            SUM(detail_pesanan.jumlah) as total_terjual,
            SUM(detail_pesanan.subtotal) as total_pendapatan,
            AVG(detail_pesanan.harga_satuan) as rata_rata_harga
        ')
        ->join('menu', 'menu.id_menu = detail_pesanan.id_menu')
        ->join('kategori', 'kategori.id_kategori = menu.id_kategori')
        ->join('pesanan', 'pesanan.id_pesanan = detail_pesanan.id_pesanan')
        ->where('pesanan.tanggal_pesan >=', $startDate)
        ->where('pesanan.tanggal_pesan <=', $endDate)
        ->where('pesanan.status_pesanan', 'selesai')
        ->groupBy('kategori.id_kategori')
        ->orderBy('total_pendapatan', 'DESC');

        if ($role === 'penjual') {
            $builder->where('pesanan.id_penjual', $idPengguna);
        }

        return $builder->get()->getResultArray();
    }

    private function getMarginProfit($startDate, $endDate, $role, $idPengguna)
    {
        // Implementasi analisis margin profit
        // Ini memerlukan data harga pokok produksi yang mungkin belum tersedia
        return [
            'note' => 'Fitur analisis margin profit memerlukan data harga pokok produksi'
        ];
    }

    private function exportRingkasan($startDate, $endDate, $role, $idPengguna)
    {
        $data = $this->getRingkasanKeuangan($startDate, $endDate, $role, $idPengguna);
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="Laporan_Keuangan_Ringkasan_' . date('Y-m-d') . '.xls"');
        
        echo view('laporan_keuangan/export/ringkasan', ['data' => $data, 'start_date' => $startDate, 'end_date' => $endDate]);
        exit;
    }

    private function exportTransaksi($startDate, $endDate, $role, $idPengguna)
    {
        $transaksi = $this->getDetailTransaksi($startDate, $endDate, '', $role, $idPengguna, 1, 10000);
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="Laporan_Transaksi_' . date('Y-m-d') . '.xls"');
        
        echo view('laporan_keuangan/export/transaksi', ['transaksi' => $transaksi, 'start_date' => $startDate, 'end_date' => $endDate]);
        exit;
    }

    private function exportProduk($startDate, $endDate, $role, $idPengguna)
    {
        $produk = $this->getProdukTerlaris($startDate, $endDate, $role, $idPengguna);
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="Laporan_Produk_' . date('Y-m-d') . '.xls"');
        
        echo view('laporan_keuangan/export/produk', ['produk' => $produk, 'start_date' => $startDate, 'end_date' => $endDate]);
        exit;
    }
}
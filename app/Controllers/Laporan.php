<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use App\Models\MenuModel;
use App\Models\VoucherModel;
use App\Models\VoucherUserModel;
use App\Models\StokMasukModel;
use App\Models\ReviewModel;

class Laporan extends BaseController
{
    public function index()
    {
        // Ambil jenis laporan dari input (default: pesanan)
        $jenis = $this->request->getGet('jenis') ?? 'pesanan';
        $start = $this->request->getGet('start');
        $end = $this->request->getGet('end');
        $status = $this->request->getGet('status');
        $limit = $this->request->getGet('limit') ?? 20; // default 20

        $data = [
            'jenis_laporan' => $jenis,
            'start_date' => $start,
            'end_date' => $end,
            'status_filter' => $status,
            'limit' => $limit
        ];

        // Generate laporan berdasarkan jenis
        switch ($jenis) {
            case 'pesanan':
                $data = array_merge($data, $this->laporanPesanan($start, $end, $status, $limit));
                break;
            case 'stok':
                $data = array_merge($data, $this->laporanStok($limit));
                break;
            case 'voucher':
                $data = array_merge($data, $this->laporanVoucher($start, $end, $limit));
                break;
            case 'gudang':
                $data = array_merge($data, $this->laporanGudang($start, $end, $limit));
                break;
            case 'review':
                $data = array_merge($data, $this->laporanReview($start, $end, $limit));
                break;
            case 'pengguna':
                $data = array_merge($data, $this->laporanPengguna($limit));
                break;
            case 'keuangan':
                $data = array_merge($data, $this->laporanKeuangan($start, $end, $limit));
                break;
            default:
                $data = array_merge($data, $this->laporanPesanan($start, $end, $status, $limit));
        }

        return view('admin/laporan', $data);
    }

    private function laporanPesanan($start, $end, $status, $limit = 20)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('pesanan')
            ->select('pesanan.*, COALESCE(u_pembeli.nama, u_penjual.nama) as nama_user')
            ->join('users u_pembeli', 'u_pembeli.id = pesanan.id_pembeli', 'left')
            ->join('users u_penjual', 'u_penjual.id = pesanan.id_penjual', 'left');

        if ($start) $builder->where('DATE(pesanan.tanggal_pesan) >=', $start);
        if ($end) $builder->where('DATE(pesanan.tanggal_pesan) <=', $end);
        if ($status) $builder->where('pesanan.status_pesanan', $status);

        $builder->orderBy('pesanan.tanggal_pesan', 'DESC');
        
        // Jika limit bukan 'all', terapkan limit
        if ($limit !== 'all') {
            $builder->limit((int)$limit);
        }
        
        $pesanan = $builder->get()->getResultArray();

        $pending = count(array_filter($pesanan, fn($p) => ($p['status_pesanan'] ?? '') == 'menunggu_pembayaran'));
        $proses = count(array_filter($pesanan, fn($p) => ($p['status_pesanan'] ?? '') == 'diproses'));
        $dikirim = count(array_filter($pesanan, fn($p) => ($p['status_pesanan'] ?? '') == 'siap_diambil'));
        $selesai = count(array_filter($pesanan, fn($p) => ($p['status_pesanan'] ?? '') == 'selesai'));

        return [
            'data' => $pesanan,
            'total_pesanan' => count($pesanan),
            'total_pendapatan' => array_sum(array_column($pesanan, 'total_harga')),
            'pesanan_pending' => $pending,
            'pesanan_proses' => $proses,
            'pesanan_dikirim' => $dikirim,
            'pesanan_selesai' => $selesai,
        ];
    }

    private function laporanStok($limit = 20)
    {
        $menuModel = new MenuModel();
        $builder = $menuModel
            ->select('menu.*, kategori.nama as kategori_nama, penjual.nama_toko')
            ->join('kategori', 'kategori.id = menu.kategori_id', 'left')
            ->join('penjual', 'penjual.id = menu.penjual_id', 'left');
        
        if ($limit !== 'all') {
            $builder->limit((int)$limit);
        }
        
        $menu = $builder->findAll();

        $stokHabis = count(array_filter($menu, fn($m) => ($m['stok'] ?? 0) == 0));
        $stokMenipis = count(array_filter($menu, fn($m) => ($m['stok'] ?? 0) > 0 && ($m['stok'] ?? 0) <= 10));

        return [
            'data' => $menu,
            'total_item' => count($menu),
            'stok_habis' => $stokHabis,
            'stok_menipis' => $stokMenipis,
        ];
    }

    private function laporanVoucher($start, $end, $limit = 20)
    {
        $voucherModel = new VoucherModel();
        $voucherUserModel = new VoucherUserModel();
        
        $builder = $voucherModel;
        if ($limit !== 'all') {
            $builder->limit((int)$limit);
        }
        $vouchers = $builder->findAll();
        
        $voucherData = [];
        foreach ($vouchers as $v) {
            $builder = $voucherUserModel->where('voucher_id', $v['id']);
            if ($start) $builder->where('DATE(created_at) >=', $start);
            if ($end) $builder->where('DATE(created_at) <=', $end);
            $penggunaan = $builder->countAllResults();
            
            $voucherData[] = [
                'kode' => $v['kode'],
                'diskon' => $v['diskon'],
                'penggunaan' => $penggunaan,
                'max_usage' => $v['max_usage'] ?? 0,
                'expired' => $v['expired_date'] ?? '-',
            ];
        }

        return [
            'data' => $voucherData,
            'total_voucher' => count($vouchers),
            'total_penggunaan' => array_sum(array_column($voucherData, 'penggunaan')),
        ];
    }

    private function laporanGudang($start, $end, $limit = 20)
    {
        $stokModel = new StokMasukModel();
        $builder = $stokModel
            ->select('stok_masuk.*, bahan.nama as bahan_nama')
            ->join('bahan', 'bahan.id = stok_masuk.bahan_id', 'left');

        if ($start) $builder->where('DATE(stok_masuk.tanggal) >=', $start);
        if ($end) $builder->where('DATE(stok_masuk.tanggal) <=', $end);

        $builder->orderBy('stok_masuk.tanggal', 'DESC');
        
        if ($limit !== 'all') {
            $builder->limit((int)$limit);
        }
        
        $stok = $builder->findAll();

        return [
            'data' => $stok,
            'total_transaksi' => count($stok),
            'total_qty' => array_sum(array_column($stok, 'jumlah')),
        ];
    }

    private function laporanReview($start, $end, $limit = 20)
    {
        $reviewModel = new ReviewModel();
        $builder = $reviewModel
            ->select('review.*, users.nama as nama_user, menu.nama as menu_nama')
            ->join('users', 'users.id = review.user_id', 'left')
            ->join('menu', 'menu.id = review.menu_id', 'left');

        if ($start) $builder->where('DATE(review.created_at) >=', $start);
        if ($end) $builder->where('DATE(review.created_at) <=', $end);

        $builder->orderBy('review.created_at', 'DESC');
        
        if ($limit !== 'all') {
            $builder->limit((int)$limit);
        }
        
        $reviews = $builder->findAll();

        $ratingSum = array_sum(array_column($reviews, 'rating'));
        $avgRating = count($reviews) > 0 ? round($ratingSum / count($reviews), 2) : 0;

        return [
            'data' => $reviews,
            'total_review' => count($reviews),
            'rata_rating' => $avgRating,
        ];
    }

    private function laporanPengguna($limit = 20)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('users');
        
        if ($limit !== 'all') {
            $builder->limit((int)$limit);
        }
        
        $users = $builder->get()->getResultArray();

        $pembeli = count(array_filter($users, fn($u) => ($u['role'] ?? '') == 'pembeli'));
        $penjual = count(array_filter($users, fn($u) => ($u['role'] ?? '') == 'penjual'));
        $admin = count(array_filter($users, fn($u) => ($u['role'] ?? '') == 'admin'));

        return [
            'data' => $users,
            'total_pengguna' => count($users),
            'total_pembeli' => $pembeli,
            'total_penjual' => $penjual,
            'total_admin' => $admin,
        ];
    }

    private function laporanKeuangan($start, $end, $limit = 20)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('pesanan')
            ->where('status_pesanan', 'selesai');

        if ($start) $builder->where('DATE(tanggal_pesan) >=', $start);
        if ($end) $builder->where('DATE(tanggal_pesan) <=', $end);

        if ($limit !== 'all') {
            $builder->limit((int)$limit);
        }
        
        $pesanan = $builder->get()->getResultArray();

        $totalPendapatan = array_sum(array_column($pesanan, 'total_harga'));
        $totalDiskon = 0; // sesuaikan jika ada kolom diskon
        $totalBersih = $totalPendapatan - $totalDiskon;

        return [
            'data' => $pesanan,
            'total_transaksi' => count($pesanan),
            'total_pendapatan' => $totalPendapatan,
            'total_diskon' => $totalDiskon,
            'pendapatan_bersih' => $totalBersih,
        ];
    }
}

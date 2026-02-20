<?php

namespace App\Controllers;

use App\Models\StokMasukModel;
use App\Models\BahanModel;

class GudangController extends BaseController
{
    // Admin: daftar semua stok masuk
    public function index()
    {
        $model = new StokMasukModel();
        $bahanModel = new BahanModel();

        $rows = $model->orderBy('created_at', 'DESC')->findAll();
        // enrich with bahan info
        foreach ($rows as &$r) {
            $b = $bahanModel->find($r['id_bahan']);
            $r['nama_bahan'] = $b['nama_bahan'] ?? ('#' . $r['id_bahan']);
            $r['bahan_stok'] = $b['stok'] ?? null;
            $r['bahan_satuan'] = $b['satuan'] ?? null;
        }

        $data['stok_masuk'] = $rows;
        return view('admin/gudang/index', $data);
    }

    // Admin: form tambah stok masuk
    public function create()
    {
        $bahanModel = new BahanModel();
        $data['bahan'] = $bahanModel->findAll();
        return view('admin/gudang/create', $data);
    }

    // Admin: simpan stok masuk (status pending)
    public function store()
    {
        $post = $this->request->getPost();
        $model = new StokMasukModel();

        // store jumlah as float (direct quantity, e.g. 1 or 0.5)
        $jumlah = isset($post['jumlah']) ? (float) str_replace(',', '.', $post['jumlah']) : 0;

        $model->insert([
            'id_bahan'   => $post['id_bahan'],
            'jumlah'     => $jumlah,
            'satuan'     => $post['satuan'] ?? null,
            'satuan_detail' => $post['satuan_detail'] ?? null,
            'status'     => 'pending',
            'created_by' => session()->get('id_pengguna') ?? null,
            'note'       => $post['note'] ?? null,
        ]);

        // ✅ Kirim notifikasi ke semua penjual
        $bahanModel = new BahanModel();
        $bahan = $bahanModel->find($post['id_bahan']);
        
        $penjualModel = new \App\Models\PenjualModel();
        $penjuals = $penjualModel->findAll();
        
        $notifModel = new \App\Models\NotificationModel();
        
        foreach ($penjuals as $penjual) {
            if (!empty($penjual['id_pengguna'])) {
                $notifModel->insert([
                    'id_pengguna' => $penjual['id_pengguna'],
                    'pesan' => "📦 Permintaan stok baru: " . ($bahan['nama_bahan'] ?? 'Bahan') . " sebanyak " . $jumlah . " " . ($post['satuan'] ?? ''),
                    'link' => '/penjual/gudang',
                    'status' => 'unread',
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
        }

        return redirect()->to('/admin/gudang')->with('success', 'Permintaan stok disimpan (pending).');
    }

    // Penjual: lihat daftar permintaan yang pending untuk diterima
    public function penjualIndex()
    {
        $model = new StokMasukModel();
        $bahanModel = new BahanModel();

        $rows = $model->where('status', 'pending')->orderBy('created_at', 'DESC')->findAll();
        foreach ($rows as &$r) {
            $b = $bahanModel->find($r['id_bahan']);
            $r['nama_bahan'] = $b['nama_bahan'] ?? ('#' . $r['id_bahan']);
            $r['bahan_satuan'] = $b['satuan'] ?? null;
        }

        $data['stok_masuk'] = $rows;
        return view('penjual/gudang/index', $data);
    }

    // Penjual: terima permintaan stok -> update bahan.stok
    public function accept($id = null)
    {
        $model = new StokMasukModel();
        $sm = $model->find($id);
        if (!$sm) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }
        if ($sm['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Permintaan sudah diproses.');
        }

        $bahanModel = new BahanModel();
        $bahan = $bahanModel->find($sm['id_bahan']);
        if (!$bahan) {
            return redirect()->back()->with('error', 'Bahan tidak ditemukan.');
        }

        // Interpretasi baru: `jumlah` adalah jumlah unit langsung (mis. 1 = 1 kg)
        $added = (float) $sm['jumlah'];

        // Unit conversion (same logic) — convert request unit to bahan unit when needed
        $smUnit = strtolower($sm['satuan'] ?? '');
        $bahanUnit = strtolower($bahan['satuan'] ?? '');

        if ($smUnit === $bahanUnit) {
            // nothing
        } elseif ($smUnit === 'kg' && $bahanUnit === 'gram') {
            $added = $added * 1000;
        } elseif ($smUnit === 'gram' && $bahanUnit === 'kg') {
            $added = $added / 1000;
        } elseif ($smUnit === 'liter' && $bahanUnit === 'ml') {
            $added = $added * 1000;
        } elseif ($smUnit === 'ml' && $bahanUnit === 'liter') {
            $added = $added / 1000;
        }

        $newStok = (int) round((float) $bahan['stok'] + $added);
        $bahanModel->update($bahan['id_bahan'], ['stok' => $newStok]);

        $model->update($id, [
            'status'      => 'accepted',
            'accepted_by' => session()->get('id_pengguna') ?? null,
            'accepted_at' => date('Y-m-d H:i:s')
        ]);

        // ✅ Kirim notifikasi ke admin yang membuat request
        if (!empty($sm['created_by'])) {
            $notifModel = new \App\Models\NotificationModel();
            $notifModel->insert([
                'id_pengguna' => $sm['created_by'],
                'pesan' => "✅ Permintaan stok " . ($bahan['nama_bahan'] ?? 'Bahan') . " sebanyak " . $sm['jumlah'] . " " . $sm['satuan'] . " telah diterima dan ditambahkan ke gudang",
                'link' => '/admin/gudang',
                'status' => 'unread',
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }

        return redirect()->to('/penjual/gudang')->with('success', 'Stok diterima dan bahan diperbarui.');
    }

    // Penjual: tolak permintaan
    public function reject($id = null)
    {
        $model = new StokMasukModel();
        $sm = $model->find($id);
        if (!$sm) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }
        if ($sm['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Permintaan sudah diproses.');
        }

        $model->update($id, [
            'status'      => 'rejected',
            'accepted_by' => session()->get('id_pengguna') ?? null,
            'accepted_at' => date('Y-m-d H:i:s')
        ]);

        // ✅ Kirim notifikasi ke admin yang membuat request
        if (!empty($sm['created_by'])) {
            $notifModel = new \App\Models\NotificationModel();
            $bahanModel = new BahanModel();
            $bahan = $bahanModel->find($sm['id_bahan']);
            
            $notifModel->insert([
                'id_pengguna' => $sm['created_by'],
                'pesan' => "❌ Permintaan stok " . ($bahan['nama_bahan'] ?? 'Bahan') . " sebanyak " . $sm['jumlah'] . " " . $sm['satuan'] . " telah ditolak oleh penjual",
                'link' => '/admin/gudang',
                'status' => 'unread',
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }

        return redirect()->to('/penjual/gudang')->with('success', 'Permintaan ditolak.');
    }
}

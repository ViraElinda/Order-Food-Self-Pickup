<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MenuPenjual;
use App\Models\PenjualModel;
use App\Models\KategoriModel;
use Config\Database;

class MenuAdmin extends BaseController
{
    protected $menuModel;
    protected $penjualModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->menuModel = new MenuPenjual();
        $this->penjualModel = new PenjualModel();
        $this->kategoriModel = new KategoriModel();
    }

    // ========================
    // DAFTAR SEMUA MENU
    // ========================
    public function index()
    {
        $db = Database::connect();
        
        // Ambil semua menu dengan informasi penjual dan kategori
        $data['menu'] = $db->table('menu')
            ->select('menu.*, penjual.nama_toko, pengguna.nama as nama_penjual, kategori_menu.nama_kategori,
                     admin.nama as admin_name')
            ->join('penjual', 'penjual.id_penjual = menu.id_penjual')
            ->join('pengguna', 'pengguna.id_pengguna = penjual.id_pengguna')
            ->join('kategori_menu', 'kategori_menu.id_kategori = menu.id_kategori')
            ->join('pengguna admin', 'admin.id_pengguna = menu.approved_by', 'left')
            ->orderBy('menu.id_menu', 'DESC')
            ->get()
            ->getResultArray();

        // Hitung statistik
        $data['total_menu'] = count($data['menu']);
        $data['menu_tersedia'] = count(array_filter($data['menu'], fn($m) => $m['status_tersedia'] === 'tersedia'));
        $data['menu_habis'] = count(array_filter($data['menu'], fn($m) => $m['status_tersedia'] === 'habis'));
        $data['menu_pending'] = count(array_filter($data['menu'], fn($m) => ($m['status_admin'] ?? 'pending') === 'pending'));
        $data['menu_approved'] = count(array_filter($data['menu'], fn($m) => ($m['status_admin'] ?? 'pending') === 'approved'));
        $data['menu_rejected'] = count(array_filter($data['menu'], fn($m) => ($m['status_admin'] ?? 'pending') === 'rejected'));

        return view('admin/menu/index', $data);
    }

    // ========================
    // DETAIL MENU
    // ========================
    public function detail($id)
    {
        $db = Database::connect();
        
        // Ambil data menu dengan detail lengkap
        $menu = $db->table('menu')
            ->select('menu.*, penjual.nama_toko, pengguna.nama as nama_penjual, kategori_menu.nama_kategori')
            ->join('penjual', 'penjual.id_penjual = menu.id_penjual')
            ->join('pengguna', 'pengguna.id_pengguna = penjual.id_pengguna')
            ->join('kategori_menu', 'kategori_menu.id_kategori = menu.id_kategori')
            ->where('menu.id_menu', $id)
            ->get()
            ->getRowArray();

        if (!$menu) {
            return redirect()->to('/admin/menu')->with('error', 'Menu tidak ditemukan');
        }

        // Ambil bahan yang digunakan
        $bahan = $db->table('menu_bahan')
            ->select('menu_bahan.jumlah_dibutuhkan, bahan.nama_bahan, bahan.satuan, bahan.stok')
            ->join('bahan', 'bahan.id_bahan = menu_bahan.id_bahan')
            ->where('menu_bahan.id_menu', $id)
            ->get()
            ->getResultArray();

        $data['menu'] = $menu;
        $data['bahan'] = $bahan;

        return view('admin/menu/detail', $data);
    }

    // ========================
    // TOGGLE STATUS KETERSEDIAAN
    // ========================
    public function toggleStatus($id)
    {
        $menu = $this->menuModel->find($id);
        
        if (!$menu) {
            return redirect()->back()->with('error', 'Menu tidak ditemukan');
        }

        $newStatus = ($menu['status_tersedia'] === 'tersedia') ? 'habis' : 'tersedia';
        
        // Jika ingin mengubah status menjadi tersedia, cek apakah ada bahan terdaftar
        if ($newStatus === 'tersedia') {
            $menuBahanModel = new \App\Models\MenuBahanModel();
            $bahanTerdaftar = $menuBahanModel->where('id_menu', $id)->countAllResults();
            
            if ($bahanTerdaftar == 0) {
                return redirect()->back()
                    ->with('error', 'Menu tidak bisa dibuat tersedia karena belum ada bahan terdaftar. Silakan tambahkan bahan terlebih dahulu.');
            }
        }
        
        $this->menuModel->update($id, ['status_tersedia' => $newStatus]);
        
        $message = ($newStatus === 'tersedia') ? 
            'Menu berhasil diaktifkan' : 
            'Menu berhasil dinonaktifkan';

        return redirect()->back()->with('success', $message);
    }

    // ========================
    // HAPUS MENU
    // ========================
    public function hapus($id)
    {
        $menu = $this->menuModel->find($id);
        
        if (!$menu) {
            return redirect()->back()->with('error', 'Menu tidak ditemukan');
        }

        // Hapus foto jika ada
        if (!empty($menu['foto']) && file_exists('uploads/menu/' . $menu['foto'])) {
            unlink('uploads/menu/' . $menu['foto']);
        }

        $this->menuModel->delete($id);
        
        return redirect()->to('/admin/menu')->with('success', 'Menu berhasil dihapus');
    }

    // ========================
    // EDIT MENU (ADMIN)
    // ========================
    public function edit($id)
    {
        $db = Database::connect();
        
        $menu = $db->table('menu')
            ->select('menu.*, penjual.nama_toko, pengguna.nama as nama_penjual')
            ->join('penjual', 'penjual.id_penjual = menu.id_penjual')
            ->join('pengguna', 'pengguna.id_pengguna = penjual.id_pengguna')
            ->where('menu.id_menu', $id)
            ->get()
            ->getRowArray();

        if (!$menu) {
            return redirect()->to('/admin/menu')->with('error', 'Menu tidak ditemukan');
        }

        $data['menu'] = $menu;
        $data['kategori'] = $this->kategoriModel->findAll();

        return view('admin/menu/edit', $data);
    }

    // ========================
    // UPDATE MENU (ADMIN)
    // ========================
    public function update($id)
    {
        $menu = $this->menuModel->find($id);
        
        if (!$menu) {
            return redirect()->back()->with('error', 'Menu tidak ditemukan');
        }

        $statusTersedia = $this->request->getPost('status_tersedia');
        
        // Jika status tersedia dipilih, pastikan ada bahan yang terdaftar
        if ($statusTersedia === 'tersedia') {
            $menuBahanModel = new \App\Models\MenuBahanModel();
            $bahanTerdaftar = $menuBahanModel->where('id_menu', $id)->countAllResults();
            
            if ($bahanTerdaftar == 0) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Menu tidak bisa dibuat tersedia karena belum ada bahan terdaftar. Silakan tambahkan bahan terlebih dahulu atau ubah status menjadi habis.');
            }
        }

        $data = [
            'nama_menu' => $this->request->getPost('nama_menu'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'harga' => $this->request->getPost('harga'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'status_tersedia' => $statusTersedia
        ];

        // Handle foto upload jika ada
        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            // Hapus foto lama jika ada
            if (!empty($menu['foto']) && file_exists('uploads/menu/' . $menu['foto'])) {
                unlink('uploads/menu/' . $menu['foto']);
            }
            
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/menu', $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $this->menuModel->update($id, $data);

        return redirect()->to('/admin/menu')->with('success', 'Menu berhasil diperbarui');
    }

    // ========================
    // APPROVE MENU
    // ========================
    public function approve($id)
    {
        $menu = $this->menuModel->find($id);
        
        if (!$menu) {
            return redirect()->back()->with('error', 'Menu tidak ditemukan');
        }

        $this->menuModel->update($id, [
            'status_admin' => 'approved',
            'approved_by' => session('id_pengguna'),
            'approved_at' => date('Y-m-d H:i:s'),
            'admin_note' => $this->request->getPost('note') ?? null
        ]);

        return redirect()->back()->with('success', 'Menu berhasil disetujui');
    }

    // ========================
    // REJECT MENU
    // ======================== 
    public function reject($id)
    {
        $menu = $this->menuModel->find($id);
        
        if (!$menu) {
            return redirect()->back()->with('error', 'Menu tidak ditemukan');
        }

        $note = $this->request->getPost('note');
        if (empty($note)) {
            return redirect()->back()->with('error', 'Catatan penolakan wajib diisi');
        }

        $this->menuModel->update($id, [
            'status_admin' => 'rejected',
            'approved_by' => session('id_pengguna'),
            'approved_at' => date('Y-m-d H:i:s'),
            'admin_note' => $note
        ]);

        return redirect()->back()->with('success', 'Menu berhasil ditolak');
    }

    // ========================
    // BULK ACTIONS
    // ========================
    public function bulkAction()
    {
        $action = $this->request->getPost('bulk_action');
        $menuIds = $this->request->getPost('menu_ids');

        if (empty($menuIds) || !is_array($menuIds)) {
            return redirect()->back()->with('error', 'Pilih menu terlebih dahulu');
        }

        switch ($action) {
            case 'activate':
                // Cek setiap menu apakah memiliki bahan terdaftar
                $menuBahanModel = new \App\Models\MenuBahanModel();
                $validMenus = [];
                $invalidMenus = [];
                
                foreach ($menuIds as $menuId) {
                    $bahanTerdaftar = $menuBahanModel->where('id_menu', $menuId)->countAllResults();
                    if ($bahanTerdaftar > 0) {
                        $validMenus[] = $menuId;
                    } else {
                        $invalidMenus[] = $menuId;
                    }
                }
                
                if (!empty($validMenus)) {
                    $this->menuModel->whereIn('id_menu', $validMenus)->set(['status_tersedia' => 'tersedia'])->update();
                }
                
                $message = '';
                if (!empty($validMenus)) {
                    $message .= count($validMenus) . ' menu berhasil diaktifkan. ';
                }
                if (!empty($invalidMenus)) {
                    $message .= count($invalidMenus) . ' menu tidak bisa diaktifkan karena belum memiliki bahan terdaftar.';
                }
                
                $messageType = !empty($invalidMenus) ? 'warning' : 'success';
                return redirect()->back()->with($messageType, $message);
                
            case 'deactivate':
                $this->menuModel->whereIn('id_menu', $menuIds)->set(['status_tersedia' => 'habis'])->update();
                return redirect()->back()->with('success', count($menuIds) . ' menu berhasil dinonaktifkan');
                
            case 'delete':
                // Hapus foto terlebih dahulu
                $menus = $this->menuModel->whereIn('id_menu', $menuIds)->findAll();
                foreach ($menus as $menu) {
                    if (!empty($menu['foto']) && file_exists('uploads/menu/' . $menu['foto'])) {
                        unlink('uploads/menu/' . $menu['foto']);
                    }
                }
                
                $this->menuModel->whereIn('id_menu', $menuIds)->delete();
                return redirect()->back()->with('success', count($menuIds) . ' menu berhasil dihapus');
                
            default:
                return redirect()->back()->with('error', 'Aksi tidak valid');
        }
    }
}
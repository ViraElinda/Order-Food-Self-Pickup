<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MenuPenjual as MenuPenjualModel;
use App\Models\KategoriModel;
use App\Models\PenjualModel;
use App\Models\BahanModel;
use App\Models\MenuBahanModel;

class MenuPenjual extends BaseController
{
    protected $menuModel;
    protected $kategoriModel;
    protected $penjualModel;
    protected $bahanModel;
    protected $menuBahanModel;

    public function __construct()
    {
        $this->menuModel     = new MenuPenjualModel();
        $this->kategoriModel = new KategoriModel();
        $this->penjualModel  = new PenjualModel();
        $this->bahanModel    = new BahanModel();
        $this->menuBahanModel = new MenuBahanModel();
    }

    /**
     * Ambil id_penjual dari session login
     */
    private function getIdPenjual()
    {
        $penjual = $this->penjualModel
            ->where('id_pengguna', session()->get('id_pengguna'))
            ->first();

        if (!$penjual) {
            throw new \Exception('Data penjual tidak ditemukan');
        }

        return $penjual['id_penjual'];
    }

    // ========================
    // LIST MENU
    // ========================
    public function index()
    {
        $id_penjual = $this->getIdPenjual();

        $menus = $this->menuModel->getMenuByPenjual($id_penjual);
        
        // Tambahkan info bahan untuk setiap menu
        foreach ($menus as &$menu) {
            $menuBahan = $this->menuBahanModel->where('id_menu', $menu['id_menu'])->findAll();
            $bahanInfo = [];
            $allBahanAvailable = true;
            
            foreach ($menuBahan as $mb) {
                $bahan = $this->bahanModel->find($mb['id_bahan']);
                if ($bahan) {
                    $sufficient = $bahan['stok'] >= $mb['jumlah_dibutuhkan'];
                    if (!$sufficient) {
                        $allBahanAvailable = false;
                    }
                    $bahanInfo[] = [
                        'nama' => $bahan['nama_bahan'],
                        'stok' => $bahan['stok'],
                        'dibutuhkan' => $mb['jumlah_dibutuhkan'],
                        'satuan' => $bahan['satuan'],
                        'sufficient' => $sufficient
                    ];
                }
            }
            
            $menu['bahan_info'] = $bahanInfo;
            $menu['all_bahan_available'] = $allBahanAvailable;
        }
        
        $data['menu'] = $menus;

        return view('penjual/menu/index', $data);
    }

    // ========================
    // FORM TAMBAH MENU
    // ========================
    public function tambah()
    {
        $data['kategori'] = $this->kategoriModel->findAll();
        $data['bahan'] = $this->bahanModel->findAll();
        return view('penjual/menu/tambah', $data);
    }

    // ========================
    // SIMPAN MENU
    // ========================
    public function simpan()
    {
        $id_penjual = $this->getIdPenjual();

        if (!$this->request->getPost('id_kategori')) {
            return redirect()->back()
                ->with('error', 'Kategori wajib dipilih')
                ->withInput();
        }

        $fileFoto = $this->request->getFile('foto');
        $namaFoto = null;

        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/menu', $namaFoto);
        }

        $statusTersedia = $this->request->getPost('status_tersedia');
        $bahanIds = $this->request->getPost('bahan_id');
        
        // Jika status tersedia dipilih, pastikan ada bahan yang didaftarkan
        if ($statusTersedia === 'tersedia') {
            $adaBahan = false;
            if ($bahanIds && is_array($bahanIds)) {
                $bahanJumlah = $this->request->getPost('bahan_jumlah');
                foreach ($bahanIds as $index => $id_bahan) {
                    if (!empty($id_bahan) && !empty($bahanJumlah[$index]) && $bahanJumlah[$index] > 0) {
                        $adaBahan = true;
                        break;
                    }
                }
            }
            
            if (!$adaBahan) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Menu tidak bisa dibuat tersedia jika belum ada bahan terdaftar. Silakan tambahkan bahan atau ubah status menjadi habis.');
            }
        }

        $id_menu = $this->menuModel->insert([
            'id_penjual'      => $id_penjual,
            'id_kategori'     => $this->request->getPost('id_kategori'),
            'nama_menu'       => $this->request->getPost('nama_menu'),
            'deskripsi'       => $this->request->getPost('deskripsi'),
            'harga'           => $this->request->getPost('harga'),
            'foto'            => $namaFoto,
            'status_tersedia' => $statusTersedia,
            'stok_hari_ini'   => $this->request->getPost('stok_hari_ini')
        ], true);

        // Simpan relasi menu-bahan
        $bahanJumlah = $this->request->getPost('bahan_jumlah');

        if ($bahanIds && is_array($bahanIds)) {
            foreach ($bahanIds as $index => $id_bahan) {
                if (!empty($id_bahan) && !empty($bahanJumlah[$index]) && $bahanJumlah[$index] > 0) {
                    $this->menuBahanModel->insert([
                        'id_menu' => $id_menu,
                        'id_bahan' => $id_bahan,
                        'jumlah_dibutuhkan' => $bahanJumlah[$index]
                    ]);
                }
            }
        }

        return redirect()->to('/penjual/menu')->with('success', 'Menu berhasil ditambahkan');
    }

    // ========================
    // FORM EDIT MENU
    // ========================
    public function edit($id)
    {
        $id_penjual = $this->getIdPenjual();
        $menu = $this->menuModel->find($id);

        if (!$menu || $menu['id_penjual'] != $id_penjual) {
            return redirect()->to('/penjual/menu')->with('error', 'Akses ditolak');
        }

        $data['menu']     = $menu;
        $data['kategori'] = $this->kategoriModel->findAll();
        $data['bahan']    = $this->bahanModel->findAll();
        
        // Ambil bahan yang dipakai menu ini
        $menuBahan = $this->menuBahanModel->where('id_menu', $id)->findAll();
        $data['menu_bahan'] = $menuBahan;

        return view('penjual/menu/edit', $data);
    }

    // ========================
    // UPDATE MENU
    // ========================
    public function update($id)
    {
        $id_penjual = $this->getIdPenjual();
        $menu = $this->menuModel->find($id);

        if (!$menu || $menu['id_penjual'] != $id_penjual) {
            return redirect()->to('/penjual/menu')->with('error', 'Akses ditolak');
        }

        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $menu['foto'];

        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/menu', $namaFoto);
        }

        $statusTersedia = $this->request->getPost('status_tersedia');
        $bahanIds = $this->request->getPost('bahan_id');
        
        // Jika status tersedia dipilih, pastikan ada bahan yang didaftarkan
        if ($statusTersedia === 'tersedia') {
            $adaBahan = false;
            if ($bahanIds && is_array($bahanIds)) {
                $bahanJumlah = $this->request->getPost('bahan_jumlah');
                foreach ($bahanIds as $index => $id_bahan) {
                    if (!empty($id_bahan) && !empty($bahanJumlah[$index]) && $bahanJumlah[$index] > 0) {
                        $adaBahan = true;
                        break;
                    }
                }
            }
            
            if (!$adaBahan) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Menu tidak bisa dibuat tersedia jika belum ada bahan terdaftar. Silakan tambahkan bahan atau ubah status menjadi habis.');
            }
        }

        $this->menuModel->update($id, [
            'id_kategori'     => $this->request->getPost('id_kategori'),
            'nama_menu'       => $this->request->getPost('nama_menu'),
            'deskripsi'       => $this->request->getPost('deskripsi'),
            'harga'           => $this->request->getPost('harga'),
            'foto'            => $namaFoto,
            'status_tersedia' => $statusTersedia,
            'stok_hari_ini'   => $this->request->getPost('stok_hari_ini')
        ]);

        // Hapus relasi lama dan simpan yang baru
        $this->menuBahanModel->where('id_menu', $id)->delete();
        
        $bahanJumlah = $this->request->getPost('bahan_jumlah');

        if ($bahanIds && is_array($bahanIds)) {
            foreach ($bahanIds as $index => $id_bahan) {
                if (!empty($id_bahan) && !empty($bahanJumlah[$index]) && $bahanJumlah[$index] > 0) {
                    $this->menuBahanModel->insert([
                        'id_menu' => $id,
                        'id_bahan' => $id_bahan,
                        'jumlah_dibutuhkan' => $bahanJumlah[$index]
                    ]);
                }
            }
        }

        return redirect()->to('/penjual/menu')->with('success', 'Menu berhasil diperbarui');
    }

    // ========================
    // HAPUS MENU
    // ========================
    public function hapus($id)
    {
        $id_penjual = $this->getIdPenjual();
        $menu = $this->menuModel->find($id);

        if ($menu && $menu['id_penjual'] == $id_penjual) {
            $this->menuModel->delete($id);
        }

        return redirect()->to('/penjual/menu')->with('success', 'Menu berhasil dihapus');
    }

    // ========================
    // TOGGLE STATUS KETERSEDIAAN
    // ========================
    public function toggleStatus($id)
    {
        $id_penjual = $this->getIdPenjual();
        $menu = $this->menuModel->find($id);

        if (!$menu || $menu['id_penjual'] != $id_penjual) {
            return redirect()->to('/penjual/menu')->with('error', 'Akses ditolak');
        }

        // Toggle status: tersedia <-> habis
        $newStatus = ($menu['status_tersedia'] === 'tersedia') ? 'habis' : 'tersedia';
        
        // Jika ingin mengubah status menjadi tersedia, cek apakah ada bahan terdaftar
        if ($newStatus === 'tersedia') {
            $menuBahanModel = new \App\Models\MenuBahanModel();
            $bahanTerdaftar = $menuBahanModel->where('id_menu', $id)->countAllResults();
            
            if ($bahanTerdaftar == 0) {
                return redirect()->to('/penjual/menu')
                    ->with('error', 'Menu tidak bisa dibuat tersedia karena belum ada bahan terdaftar. Silakan tambahkan bahan terlebih dahulu.');
            }
        }
        
        $this->menuModel->update($id, [
            'status_tersedia' => $newStatus
        ]);

        $statusText = $newStatus === 'tersedia' ? 'tersedia' : 'habis';
        return redirect()->to('/penjual/menu')
            ->with('success', "Status menu berhasil diubah menjadi {$statusText}");
    }
}

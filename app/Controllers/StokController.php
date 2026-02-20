<?php

namespace App\Controllers;

use App\Models\BahanModel;
use App\Models\MenuModel;
use App\Models\MenuBahanModel;
use App\Models\PenjualModel;

class StokController extends BaseController
{
    protected $bahan;
    protected $menu;
    protected $menuBahan;
    protected $penjual;

    public function __construct()
    {
        $this->bahan = new BahanModel();
        $this->menu = new MenuModel();
        $this->menuBahan = new MenuBahanModel();
        $this->penjual = new PenjualModel();
    }

    public function index()
    {
        // Get penjual ID from session
        $penjual = $this->penjual->where('id_pengguna', session()->get('id_pengguna'))->first();
        
        if (!$penjual) {
            return view('penjual/stok/index', [
                'grouped_bahan' => [],
                'ungrouped_bahan' => []
            ]);
        }

        // Get all menus for this penjual
        $menus = $this->menu->where('id_penjual', $penjual['id_penjual'])->findAll();
        
        $grouped_bahan = [];
        $bahan_ids_used = [];

        // Group bahan by menu
        foreach ($menus as $menu) {
            $menuBahan = $this->menuBahan
                ->select('menu_bahan.*, bahan.*')
                ->join('bahan', 'bahan.id_bahan = menu_bahan.id_bahan')
                ->where('menu_bahan.id_menu', $menu['id_menu'])
                ->findAll();
            
            if (!empty($menuBahan)) {
                $grouped_bahan[] = [
                    'menu' => $menu,
                    'bahan_list' => $menuBahan
                ];
                
                // Track which bahan are used
                foreach ($menuBahan as $mb) {
                    $bahan_ids_used[] = $mb['id_bahan'];
                }
            }
        }

        // Get ungrouped bahan (bahan without menu assignment)
        $ungrouped_bahan = [];
        if (!empty($bahan_ids_used)) {
            $ungrouped_bahan = $this->bahan
                ->whereNotIn('id_bahan', array_unique($bahan_ids_used))
                ->findAll();
        } else {
            $ungrouped_bahan = $this->bahan->findAll();
        }

        return view('penjual/stok/index', [
            'grouped_bahan' => $grouped_bahan,
            'ungrouped_bahan' => $ungrouped_bahan
        ]);
    }

    public function create()
    {
        // ambil id_penjual dari mapping penjual (session -> penjual)
        $penjual = $this->penjual->where('id_pengguna', session()->get('id_pengguna'))->first();
        $menusAvailable = [];
        if ($penjual) {
            $availableMenus = $this->menu->where('id_penjual', $penjual['id_penjual'])->findAll();
            foreach ($availableMenus as $am) {
                $menusAvailable[] = [
                    'id_menu' => $am['id_menu'],
                    'nama_menu' => $am['nama_menu']
                ];
            }
        }

        return view('penjual/stok/form', [
            'menus_using_bahan' => [],
            'available_menus' => $menusAvailable
        ]);
    }

    public function store()
    {
        // Ambil hanya data bahan yang diperbolehkan
        $post = $this->request->getPost();
        $bahanData = [
            'nama_bahan' => $post['nama_bahan'] ?? null,
            'stok' => isset($post['stok']) ? (int)$post['stok'] : 0,
            'satuan' => $post['satuan'] ?? 'pcs'
        ];

        $this->bahan->insert($bahanData);
        $id_bahan = $this->bahan->getInsertID();

        // Jika user memilih menu ketika menambahkan bahan, buat relasi menu_bahan
        $menus = $this->request->getPost('menus'); // array of id_menu
        $jumlahArr = $this->request->getPost('jumlah') ?? [];
        if (!empty($menus) && $id_bahan) {
            foreach ($menus as $id_menu) {
                $jumlah = isset($jumlahArr[$id_menu]) ? (int)$jumlahArr[$id_menu] : 1;
                if ($jumlah <= 0) $jumlah = 1;

                // hindari duplikat jika ada
                $exists = $this->menuBahan->where('id_menu', $id_menu)->where('id_bahan', $id_bahan)->first();
                if (!$exists) {
                    $this->menuBahan->insert([
                        'id_menu' => $id_menu,
                        'id_bahan' => $id_bahan,
                        'jumlah_dibutuhkan' => $jumlah
                    ]);
                }
            }
        }

        // Update menu status after adding new ingredient
        $this->updateMenuStatusBerdasarkanStok();

        return redirect()->to('/penjual/stok')->with('success', 'Stok ditambahkan');
    }

    public function edit($id)
    {
        $bahan = $this->bahan->find($id);

        // ambil daftar menu yang memakai bahan ini
        $menuBahan = $this->menuBahan->where('id_bahan', $id)->findAll();
        $menusUsing = [];
        foreach ($menuBahan as $mb) {
            $menu = $this->menu->find($mb['id_menu']);
            if ($menu) {
                $menusUsing[] = [
                        'id_menu_bahan' => $mb['id_menu_bahan'] ?? null,
                    'id_menu' => $menu['id_menu'],
                    'nama_menu' => $menu['nama_menu'],
                    'jumlah_dibutuhkan' => $mb['jumlah_dibutuhkan'] ?? ($mb['jumlah'] ?? 1)
                ];
            }
        }

        // ambil id_penjual dari mapping penjual (session -> penjual)
        $penjual = $this->penjual->where('id_pengguna', session()->get('id_pengguna'))->first();
        $menusAvailable = [];
        if ($penjual) {
            $availableMenus = $this->menu->where('id_penjual', $penjual['id_penjual'])->findAll();
            foreach ($availableMenus as $am) {
                $menusAvailable[] = [
                    'id_menu' => $am['id_menu'],
                    'nama_menu' => $am['nama_menu']
                ];
            }
        }

        return view('penjual/stok/edit', [
            'bahan' => $bahan,
            'menus_using_bahan' => $menusUsing,
            'available_menus' => $menusAvailable
        ]);
    }

    public function linkMenu()
    {
        $id_bahan = $this->request->getPost('id_bahan');
        $id_menu = $this->request->getPost('id_menu');
        $jumlah = (int) $this->request->getPost('jumlah_dibutuhkan');

        if (empty($id_bahan) || empty($id_menu) || $jumlah <= 0) {
            return redirect()->back()->with('error', 'Data tidak lengkap untuk menautkan menu.');
        }

        // hindari duplikat
        $exists = $this->menuBahan
            ->where('id_menu', $id_menu)
            ->where('id_bahan', $id_bahan)
            ->first();

        if ($exists) {
            return redirect()->to(site_url('penjual/stok/edit/'.$id_bahan))->with('error', 'Menu sudah menautkan bahan ini.');
        }

        $this->menuBahan->insert([
            'id_menu' => $id_menu,
            'id_bahan' => $id_bahan,
            'jumlah_dibutuhkan' => $jumlah
        ]);

        // update status menu
        $this->updateMenuStatusBerdasarkanStok();

        return redirect()->to(site_url('penjual/stok/edit/'.$id_bahan))->with('success', 'Bahan berhasil ditautkan ke menu.');
    }

    public function unlinkMenu($id_menu_bahan)
    {
        $record = $this->menuBahan->find($id_menu_bahan);
        if (!$record) {
            return redirect()->back()->with('error', 'Relasi tidak ditemukan.');
        }

        $id_bahan = $record['id_bahan'];
        $this->menuBahan->delete($id_menu_bahan);

        // update status menu
        $this->updateMenuStatusBerdasarkanStok();

        return redirect()->to(site_url('penjual/stok/edit/'.$id_bahan))->with('success', 'Relasi menu-bahan dihapus.');
    }

    public function update($id)
    {
        $this->bahan->update($id, $this->request->getPost());
        
        // Update menu status after stock change
        $this->updateMenuStatusBerdasarkanStok();
        
        return redirect()->to('/penjual/stok')->with('success', 'Stok diperbarui');
    }

    // ===============================
    // AUTO-UPDATE MENU STATUS BERDASARKAN STOK BAHAN
    // ===============================
    private function updateMenuStatusBerdasarkanStok()
    {
        $menus = $this->menu->findAll();

        foreach ($menus as $menu) {
            $bahanMenu = $this->menuBahan
                ->where('id_menu', $menu['id_menu'])
                ->findAll();

            $tersedia = true;

            foreach ($bahanMenu as $bm) {
                $bahan = $this->bahan->find($bm['id_bahan']);

                if (!$bahan || $bahan['stok'] < $bm['jumlah_dibutuhkan']) {
                    $tersedia = false;
                    break;
                }
            }

            $this->menu->update($menu['id_menu'], [
                'status_tersedia' => $tersedia ? 'tersedia' : 'habis'
            ]);
        }
    }
}

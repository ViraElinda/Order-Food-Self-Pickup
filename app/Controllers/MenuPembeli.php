<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MenuPenjual;

class MenuPembeli extends BaseController
{
    protected $menuModel;

    public function __construct()
    {
        $this->menuModel = new MenuPenjual();
    }

    public function index()
    {
        // Get kategori dari query string jika ada
        $kategori = $this->request->getGet('kategori') ?? 'all';
        
        // Build query menggunakan method default Model
        $query = $this->menuModel->where('status_tersedia', 'tersedia');
        
        // Filter by kategori jika bukan 'all'
        if ($kategori !== 'all') {
            $query->where('kategori', $kategori);
        }
        
        // Execute query
        $data['menu'] = $query->orderBy('id_menu', 'DESC')->findAll();
        $data['selected_kategori'] = $kategori;

        return view('pembeli/menu/index', $data);
    }
}
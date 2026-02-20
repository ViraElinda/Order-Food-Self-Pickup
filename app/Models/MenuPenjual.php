<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuPenjual extends Model
{
    protected $table      = 'menu';
    protected $primaryKey = 'id_menu';

    protected $allowedFields = [
        'id_penjual',
        'id_kategori',
        'nama_menu',
        'deskripsi',
        'harga',
        'foto',
        'status_tersedia'
    ];

    // optional tapi disarankan
    protected $useTimestamps = false;

    /**
     * Ambil semua menu milik penjual tertentu
     */
    public function getMenuByPenjual($id_penjual)
    {
        return $this->where('id_penjual', $id_penjual)->findAll();
    }

    /**
     * Ambil menu + kategori (untuk list)
     */
    public function getMenuDenganKategori($id_penjual)
    {
        return $this->select('menu.*, kategori_menu.nama_kategori')
                    ->join('kategori_menu', 'kategori_menu.id_kategori = menu.id_kategori')
                    ->where('menu.id_penjual', $id_penjual)
                    ->findAll();
    }
}

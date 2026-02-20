<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuPenjual extends Model
{
    protected $table = 'menu';
    protected $primaryKey = 'id_menu';

    protected $allowedFields = [
        'id_penjual',
        'id_kategori',
        'nama_menu',
        'deskripsi',
        'harga',
        'foto',
        'status_tersedia',
        'stok_hari_ini',
        'kategori' // Pastikan ini sudah ada di database
    ];

    // Tidak perlu method custom, gunakan method default Model
}

// Backwards compatibility: some controllers expect `MenuModel`.
class MenuModel extends MenuPenjual {}
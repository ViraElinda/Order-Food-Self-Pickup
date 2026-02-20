<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuBahanModel extends Model
{
    protected $table            = 'menu_bahan';
    protected $primaryKey       = 'id_menu_bahan';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'id_menu',
        'id_bahan',
        'jumlah_dibutuhkan'
    ];

    protected $useTimestamps = false;
}

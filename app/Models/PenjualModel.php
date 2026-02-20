<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualModel extends Model
{
    protected $table = 'penjual';
    protected $primaryKey = 'id_penjual';
    protected $allowedFields = ['id_pengguna','nama_toko','alamat','no_telepon','status_buka'];
}

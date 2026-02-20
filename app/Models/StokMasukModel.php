<?php

namespace App\Models;

use CodeIgniter\Model;

class StokMasukModel extends Model
{
    protected $table      = 'stok_masuk';
    protected $primaryKey = 'id_stok_masuk';

    protected $allowedFields = [
        'id_bahan',
        'jumlah',
        'satuan',
        'satuan_detail',
        'status',
        'created_by',
        'accepted_by',
        'accepted_at',
        'note'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}

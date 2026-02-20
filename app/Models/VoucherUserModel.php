<?php

namespace App\Models;

use CodeIgniter\Model;

class VoucherUserModel extends Model
{
    protected $table = 'voucher_user';
    protected $primaryKey = 'id';
    protected $useTimestamps = false;
    
    protected $allowedFields = [
        'id_voucher',
        'id_pembeli',
        'id_pesanan',
        'nilai_diskon_terpakai',
        'tanggal_pakai'
    ];
}

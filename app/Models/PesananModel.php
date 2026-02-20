<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    protected $allowedFields = [
        'id_pembeli',
        'id_penjual',
        'total_harga',
        'potongan_voucher',
        'id_voucher',
        'status_pesanan',
        'status_pembayaran',
        'tanggal_pesan',
        'metode_pembayaran',
        'waktu_pembayaran',
        'bukti_pembayaran',
        'qr_terverifikasi',
        'estimasi_menit',
        'diproses_pada',
        'estimasi_siap',

    ];
    protected $returnType = 'array';
}

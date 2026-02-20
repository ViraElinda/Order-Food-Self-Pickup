<?php

namespace App\Models;

use CodeIgniter\Model;

class VoucherModel extends Model
{
    protected $table = 'vouchers';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $allowedFields = [
        'name',
        'code',
        'description',
        'discount_type',
        'discount_value',
        'max_discount',
        'min_purchase',
        'start_date',
        'end_date',
        'status',
        'usage_limit',
        'used_count'
    ];

    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[100]',
        'code' => 'required|alpha_numeric|min_length[4]|max_length[20]',
        'discount_type' => 'required|in_list[percent,fixed]',
        'discount_value' => 'required|numeric|greater_than[0]',
        'min_purchase' => 'required|numeric|greater_than_equal_to[0]',
        'start_date' => 'required|valid_date',
        'end_date' => 'required|valid_date',
        'status' => 'required|in_list[active,inactive]'
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Nama voucher harus diisi',
            'min_length' => 'Nama voucher minimal 3 karakter',
            'max_length' => 'Nama voucher maksimal 100 karakter'
        ],
        'code' => [
            'required' => 'Kode voucher harus diisi',
            'alpha_numeric' => 'Kode voucher hanya boleh mengandung huruf dan angka',
            'min_length' => 'Kode voucher minimal 4 karakter',
            'max_length' => 'Kode voucher maksimal 20 karakter'
        ],
        'discount_type' => [
            'required' => 'Tipe diskon harus dipilih',
            'in_list' => 'Tipe diskon tidak valid'
        ],
        'discount_value' => [
            'required' => 'Nilai diskon harus diisi',
            'numeric' => 'Nilai diskon harus berupa angka',
            'greater_than' => 'Nilai diskon harus lebih dari 0'
        ],
        'min_purchase' => [
            'required' => 'Minimum pembelian harus diisi',
            'numeric' => 'Minimum pembelian harus berupa angka',
            'greater_than_equal_to' => 'Minimum pembelian tidak boleh negatif'
        ],
        'start_date' => [
            'required' => 'Tanggal mulai harus diisi',
            'valid_date' => 'Format tanggal mulai tidak valid'
        ],
        'end_date' => [
            'required' => 'Tanggal berakhir harus diisi',
            'valid_date' => 'Format tanggal berakhir tidak valid'
        ],
        'status' => [
            'required' => 'Status harus dipilih',
            'in_list' => 'Status tidak valid'
        ]
    ];

    /**
     * Ambil voucher yang masih aktif dan valid
     */
    public function getActiveVouchers()
    {
        return $this->where('status', 'active')
                    ->where('start_date <=', date('Y-m-d H:i:s'))
                    ->where('end_date >=', date('Y-m-d H:i:s'))
                    ->findAll();
    }

    /**
     * Cek apakah voucher masih bisa digunakan
     */
    public function isVoucherUsable($voucherId, $totalBelanja = 0)
    {
        $voucher = $this->find($voucherId);

        if (!$voucher) {
            return false;
        }

        // Cek status
        if ($voucher['status'] !== 'active') {
            return false;
        }

        // Cek tanggal
        $now = date('Y-m-d H:i:s');
        if ($now < $voucher['start_date'] || $now > $voucher['end_date']) {
            return false;
        }

        // Cek minimum pembelian
        if ($totalBelanja < $voucher['min_purchase']) {
            return false;
        }

        // Cek usage limit
        if ($voucher['usage_limit'] && $voucher['used_count'] >= $voucher['usage_limit']) {
            return false;
        }

        return true;
    }

    /**
     * Hitung diskon dari voucher
     */
    public function calculateDiscount($voucherId, $totalBelanja)
    {
        $voucher = $this->find($voucherId);

        if (!$voucher || !$this->isVoucherUsable($voucherId, $totalBelanja)) {
            return 0;
        }

        $discount = 0;

        if ($voucher['discount_type'] === 'percent') {
            $discount = ($voucher['discount_value'] / 100) * $totalBelanja;
            
            // Batasi dengan max discount jika ada
            if ($voucher['max_discount'] && $discount > $voucher['max_discount']) {
                $discount = $voucher['max_discount'];
            }
        } else {
            // Fixed discount
            $discount = $voucher['discount_value'];
        }

        return $discount;
    }

    /**
     * Increment used count voucher
     */
    public function incrementUsedCount($voucherId)
    {
        $voucher = $this->find($voucherId);
        
        if ($voucher) {
            $this->update($voucherId, [
                'used_count' => $voucher['used_count'] + 1
            ]);
        }
    }
}

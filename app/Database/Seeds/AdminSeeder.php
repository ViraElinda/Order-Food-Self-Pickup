<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Data admin default
        $data = [
            'nama' => 'Administrator',
            'email' => 'admin@fleetlogistic.com',
            'password' => md5('admin123'), // Password: admin123
            'role' => 'admin',
            'status_aktif' => 1
        ];

        // Cek apakah admin sudah ada
        $builder = $this->db->table('pengguna');
        $existing = $builder->where('email', $data['email'])->get()->getRow();

        if (!$existing) {
            // Insert admin baru
            $builder->insert($data);
            echo "Admin berhasil dibuat!\n";
            echo "Email: admin@fleetlogistic.com\n";
            echo "Password: admin123\n";
        } else {
            echo "Admin sudah ada di database.\n";
        }
    }
}

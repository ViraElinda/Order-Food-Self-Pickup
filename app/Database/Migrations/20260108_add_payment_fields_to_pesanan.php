<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPaymentFieldsToPesanan extends Migration
{
    public function up()
    {
        $fields = [
            'metode_pembayaran' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'bukti_pembayaran' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'waktu_pembayaran' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ];

        $this->forge->addColumn('pesanan', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('pesanan', ['metode_pembayaran', 'bukti_pembayaran', 'waktu_pembayaran']);
    }
}

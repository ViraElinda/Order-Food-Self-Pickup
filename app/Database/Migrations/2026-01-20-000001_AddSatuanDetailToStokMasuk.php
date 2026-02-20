<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSatuanDetailToStokMasuk extends Migration
{
    public function up()
    {
        $fields = [
            'satuan_detail' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
        ];
        $this->forge->addColumn('stok_masuk', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('stok_masuk', 'satuan_detail');
    }
}

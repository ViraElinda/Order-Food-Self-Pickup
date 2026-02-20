<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStokHariIniToMenu extends Migration
{
    public function up()
    {
        $this->forge->addColumn('menu', [
            'stok_hari_ini' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'null'       => false,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('menu', 'stok_hari_ini');
    }
}

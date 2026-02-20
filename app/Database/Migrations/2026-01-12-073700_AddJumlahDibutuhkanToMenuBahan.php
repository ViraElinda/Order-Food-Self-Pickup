<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddJumlahDibutuhkanToMenuBahan extends Migration
{
    public function up()
    {
        $fields = [
            'jumlah_dibutuhkan' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
                'default' => 1,
                'after' => 'id_bahan'
            ]
        ];
        
        $this->forge->addColumn('menu_bahan', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('menu_bahan', 'jumlah_dibutuhkan');
    }
}

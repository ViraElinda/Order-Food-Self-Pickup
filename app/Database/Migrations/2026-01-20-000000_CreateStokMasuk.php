<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStokMasuk extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_stok_masuk' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true
            ],
            'id_bahan' => [
                'type' => 'INT',
                'null' => false
            ],
            'jumlah' => [
                'type' => 'INT',
                'null' => false
            ],
            'satuan' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true
            ],
            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'default' => 'pending'
            ],
            'created_by' => [
                'type' => 'INT',
                'null' => true
            ],
            'accepted_by' => [
                'type' => 'INT',
                'null' => true
            ],
            'accepted_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],
            'note' => [
                'type' => 'TEXT',
                'null' => true
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true
            ]
        ]);

        $this->forge->addKey('id_stok_masuk', true);
        $this->forge->createTable('stok_masuk');
    }

    public function down()
    {
        $this->forge->dropTable('stok_masuk');
    }
}

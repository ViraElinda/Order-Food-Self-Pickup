<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusAdminToMenu extends Migration
{
    public function up()
    {
        $fields = [
            'status_admin' => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'approved', 'rejected'],
                'default'    => 'pending',
                'null'       => false,
                'after'      => 'status_tersedia'
            ],
            'admin_note' => [
                'type'       => 'TEXT',
                'null'       => true,
                'after'      => 'status_admin'
            ],
            'approved_by' => [
                'type'       => 'INT',
                'null'       => true,
                'after'      => 'admin_note'
            ],
            'approved_at' => [
                'type'       => 'DATETIME',
                'null'       => true,
                'after'      => 'approved_by'
            ]
        ];
        
        $this->forge->addColumn('menu', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('menu', ['status_admin', 'admin_note', 'approved_by', 'approved_at']);
    }
}
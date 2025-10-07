<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Admins extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
            ],
            'login'      => [
                'type'           => 'VARCHAR',
                'constraint'     => '50'
            ],
            'password'       => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'role'       => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
                'default' => 'user'
            ],
            'status' => [
                'type'       => 'INT',
                'constraint' => 1,
                'default' => 1
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('admins');
    }

    public function down(): void
    {
        $this->forge->dropTable('admins');
    }
}

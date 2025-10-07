<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Constants extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'name'          => [
                'type'           => 'VARCHAR',
                'constraint'     => '255',
            ],
            'type'          => [
                'type'           => 'INT',
                'constraint'     => 11,
            ],

        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('constants');

        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'parent_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'locale' => [
                'type' => 'VARCHAR',
                'constraint' => 2,
            ],
            'value' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['parent_id', 'locale']);
        $this->forge->addForeignKey('parent_id', 'constants', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('constant_translations');
    }

    public function down(): void
    {
        $this->forge->dropTable('constants');
        $this->forge->dropTable('constant_translations');
    }
}

<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Menu extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
                'unsigned'       => true,
            ],
            'onTop'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'default'         => 0,
            ],
            'onBottom'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'default'         => 0,
            ],
            'isShown'          => [
                'type'           => 'TINYINT',
                'constraint'     => 1,
                'default'         => 1,
            ],
            'parentID'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'default'         => 0,
            ],
            'img'          => [
                'type'           => 'VARCHAR',
                'constraint'     => '255',
                'null' => true,
            ],
            'system'          => [
                'type'           => 'TINYINT',
                'constraint'     => 1,
                'default'         => 0,
            ],
            'order'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'default'         => 999,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('menu');

        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'menu_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'locale' => [
                'type' => 'VARCHAR',
                'constraint' => 2,
            ],
            'uri' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'text' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],
            'seoTitle' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'seoKeywords' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'seoDesc' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['menu_id', 'locale']);
        $this->forge->addForeignKey('menu_id', 'menu', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('menu_translations');
    }

    public function down(): void
    {
        $this->forge->dropTable('menu');
        $this->forge->dropTable('menu_translations');
    }
}

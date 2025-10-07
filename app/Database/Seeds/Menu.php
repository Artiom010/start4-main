<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class Menu extends Seeder
{
    public function run(): void
    {
        $data = [
            'system'  => 1,
            'order'   => 1,
        ];

        $this->db->table('menu')->insert($data);
        $id = $this->db->insertID();

        foreach (LANGUAGES as $key=>$name) {

            switch ($key) {
                default:
                case 'ro':
                    $uri = 'acasa';
                    $title = 'Acasa';
                    break;
                case 'ru':
                    $uri = 'glavnaya';
                    $title = 'Главная';
                    break;
            }

            $translations = [
                'menu_id' => $id,
                'locale' => $key,
                'uri' => $uri,
                'title' => $title,
                'description' => '',
                'text' => '',
                'seoTitle' => '',
                'seoKeywords' => '',
                'seoDesc' => '',
            ];

            $this->db->table('menu_translations')->insert($translations);
        }
    }
}

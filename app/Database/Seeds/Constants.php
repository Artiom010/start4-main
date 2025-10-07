<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class Constants extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' 		=> 'CONTACT_EMAIL',
                'type'    		=>  1
            ]
        ];
        $this->db->table('constants')->insertBatch($data);
        $id = $this->db->insertID();

        foreach (LANGUAGES as $key=>$name) {

            switch ($key) {
                default:
                case 'ro':
                    $value = 'info@site.ro';
                    break;
                case 'ru':
                    $value = 'info@site.com';
                    break;
            }

            $translations = [
                'parent_id' => $id,
                'locale' => $key,
                'value' => $value,
            ];

            $this->db->table('constant_translations')->insert($translations);
        }
    }
}

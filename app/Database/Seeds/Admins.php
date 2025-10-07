<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class Admins extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'login' 		    => 'ilab',
                'password'    	    =>  md5(getenv('admin.password')),
                'role'    	        =>  'admin',
                'status'    		=>  1
            ],
        ];
        $this->db->table('admins')->insertBatch($data);
    }
}

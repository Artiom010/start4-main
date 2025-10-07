<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table = 'admins';
    protected $allowedFields = [
        'login', 'password',
    ];
    public function getAdmin($login = false, $password = false): ?array
    {

        return $this->db->table($this->table)
            ->where(['login' => $login])
            ->where(['password' => $password])
            ->get()->getRowArray();
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class ConstantsModel extends Model
{
    protected $table = 'constants';

    protected $allowedFields = [
        'ro', 'ru','en',
    ];
}

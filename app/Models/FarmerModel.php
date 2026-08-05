<?php

namespace App\Models;

use CodeIgniter\Model;

class FarmerModel extends Model
{
    protected $table = 'farmers';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'full_name',
        'email',
        'mobile',
        'password',
        'village',
        'district',
        'state'
    ];
}
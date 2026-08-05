<?php

namespace App\Models;

use CodeIgniter\Model;

class RecommendationModel extends Model
{
    protected $table = 'recommendations';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'soil_type',
        'season',
        'recommended_crop',
        'fertilizer',
        'irrigation'
    ];
}
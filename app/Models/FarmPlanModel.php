<?php

namespace App\Models;

use CodeIgniter\Model;

class FarmPlanModel extends Model
{
    protected $table            = 'farm_plans';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'farm_id',
        'created_by',
        'commodity',
        'planned_area',
        'start_date',
        'expected_harvest_date',
        'status',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}

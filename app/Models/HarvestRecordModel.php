<?php

namespace App\Models;

use CodeIgniter\Model;

class HarvestRecordModel extends Model
{
    protected $table            = 'harvest_records';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'farm_plan_id',
        'farmer_id',
        'commodity',
        'harvest_date',
        'quantity',
        'quantity_sold',
        'unit',
        'quality_notes',
        'storage_location',
        'status',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}

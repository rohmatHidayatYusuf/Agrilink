<?php

namespace App\Models;

use CodeIgniter\Model;

class HarvestListingModel extends Model
{
    protected $table            = 'harvest_listings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'harvest_record_id',
        'seller_id',
        'title',
        'description',
        'image_path',
        'price_per_unit',
        'quantity_available',
        'unit',
        'min_order',
        'location',
        'status',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}

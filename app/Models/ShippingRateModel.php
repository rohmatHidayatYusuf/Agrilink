<?php

namespace App\Models;

use CodeIgniter\Model;

class ShippingRateModel extends Model
{
    protected $table            = 'shipping_rates';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'courier_name', 'service_name', 'estimated_days', 'base_cost', 'is_active',
    ];
}

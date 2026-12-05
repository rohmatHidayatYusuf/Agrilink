<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplyOrderItemModel extends Model
{
    protected $table            = 'supply_order_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'supply_order_id',
        'product_id',
        'product_name',
        'unit',
        'unit_price',
        'quantity',
        'subtotal',
    ];
    protected $useTimestamps    = false;
}

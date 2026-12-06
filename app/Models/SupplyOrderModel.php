<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplyOrderModel extends Model
{
    protected $table            = 'supply_orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'order_number',
        'buyer_id',
        'supplier_id',
        'estimate_id',
        'subtotal',
        'shipping_cost',
        'total_amount',
        'shipping_address',
        'notes',
        'status',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class SalesOrderItemModel extends Model
{
    protected $table            = 'sales_order_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'sales_order_id',
        'harvest_listing_id',
        'harvest_record_id',
        'title',
        'unit',
        'unit_price',
        'quantity',
        'subtotal',
    ];
    protected $useTimestamps    = false;
}

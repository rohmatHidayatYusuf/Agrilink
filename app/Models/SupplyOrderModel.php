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
        'recipient_name',
        'recipient_phone',
        'province',
        'city',
        'district',
        'village',
        'postal_code',
        'shipping_method',
        'courier_name',
        'courier_service',
        'shipping_etd',
        'tracking_number',
        'shipped_at',
        'pickup_schedule',
        'pickup_notes',
        'additional_fee',
        'discount_amount',
        'payment_method',
        'payment_status',
        'notes',
        'status',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}

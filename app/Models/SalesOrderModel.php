<?php

namespace App\Models;

use CodeIgniter\Model;

class SalesOrderModel extends Model
{
    protected $table            = 'sales_orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'order_number',
        'buyer_id',
        'seller_id',
        'subtotal',
        'shipping_cost',
        'total_amount',
        'recipient_name',
        'recipient_phone',
        'delivery_method',
        'delivery_address',
        'notes',
        'payment_method',
        'payment_status',
        'midtrans_order_id',
        'snap_token',
        'redirect_url',
        'transaction_id',
        'payment_type',
        'transaction_status',
        'fraud_status',
        'paid_at',
        'expires_at',
        'raw_response',
        'status',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}

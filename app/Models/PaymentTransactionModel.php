<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentTransactionModel extends Model
{
    protected $table            = 'payment_transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'supply_order_id', 'transaction_type', 'reference_id', 'transaction_code',
        'payment_method', 'bank_account_id', 'gateway_name', 'gateway_transaction_id',
        'midtrans_order_id', 'snap_token', 'redirect_url', 'transaction_id',
        'payment_type', 'transaction_status', 'fraud_status',
        'qris_string', 'qris_url', 'amount', 'unique_code', 'total_payable',
        'status', 'expires_at', 'expired_at', 'paid_at', 'raw_response',
    ];
}

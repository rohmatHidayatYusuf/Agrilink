<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentProofModel extends Model
{
    protected $table            = 'payment_proofs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'payment_transaction_id', 'supply_order_id', 'file_path', 'sender_name',
        'bank_origin', 'transfer_amount', 'transfer_date', 'notes',
        'verification_status', 'verified_by', 'verified_at', 'rejection_reason',
    ];
}

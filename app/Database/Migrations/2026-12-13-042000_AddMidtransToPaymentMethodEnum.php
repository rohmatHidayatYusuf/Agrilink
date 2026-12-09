<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMidtransToPaymentMethodEnum extends Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE supply_orders MODIFY COLUMN payment_method ENUM('bank_transfer', 'qris', 'midtrans') DEFAULT 'bank_transfer'");
        $this->db->query("ALTER TABLE payment_transactions MODIFY COLUMN payment_method ENUM('bank_transfer', 'qris', 'midtrans') NOT NULL");
    }

    public function down()
    {
        $this->db->query("ALTER TABLE supply_orders MODIFY COLUMN payment_method ENUM('bank_transfer', 'qris') DEFAULT 'bank_transfer'");
        $this->db->query("ALTER TABLE payment_transactions MODIFY COLUMN payment_method ENUM('bank_transfer', 'qris') NOT NULL");
    }
}

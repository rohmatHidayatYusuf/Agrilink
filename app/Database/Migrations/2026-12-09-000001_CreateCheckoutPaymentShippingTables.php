<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCheckoutPaymentShippingTables extends Migration
{
    public function up()
    {
        // 1. Extend supply_orders table
        $fields = [
            'recipient_name'  => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'shipping_address'],
            'recipient_phone' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true, 'after' => 'recipient_name'],
            'province'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'recipient_phone'],
            'city'            => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'province'],
            'district'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'city'],
            'village'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'district'],
            'postal_code'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'village'],
            'shipping_method' => ['type' => 'ENUM', 'constraint' => ['courier', 'pickup'], 'default' => 'courier', 'after' => 'postal_code'],
            'courier_name'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'shipping_method'],
            'courier_service' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'courier_name'],
            'shipping_etd'    => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'courier_service'],
            'pickup_schedule' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'shipping_etd'],
            'pickup_notes'    => ['type' => 'TEXT', 'null' => true, 'after' => 'pickup_schedule'],
            'additional_fee'  => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00, 'after' => 'shipping_cost'],
            'discount_amount' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00, 'after' => 'additional_fee'],
            'payment_method'  => ['type' => 'ENUM', 'constraint' => ['bank_transfer', 'qris'], 'default' => 'bank_transfer', 'after' => 'total_amount'],
            'payment_status'  => ['type' => 'ENUM', 'constraint' => ['menunggu_pembayaran', 'menunggu_verifikasi', 'dibayar', 'ditolak', 'kedaluwarsa', 'dikembalikan'], 'default' => 'menunggu_pembayaran', 'after' => 'payment_method'],
        ];
        $this->forge->addColumn('supply_orders', $fields);

        // Update status enum on supply_orders to include siap_diambil & dalam_pengiriman
        $this->db->query("ALTER TABLE supply_orders MODIFY COLUMN status ENUM('menunggu_konfirmasi','dikonfirmasi','diproses','siap_diambil','dalam_pengiriman','selesai','dibatalkan','ditolak') NOT NULL DEFAULT 'menunggu_konfirmasi'");

        // 2. shipping_rates
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'auto_increment' => true],
            'courier_name'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'service_name'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'estimated_days' => ['type' => 'VARCHAR', 'constraint' => 50],
            'base_cost'      => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'is_active'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('shipping_rates', true);

        // 3. bank_accounts
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'auto_increment' => true],
            'bank_name'      => ['type' => 'VARCHAR', 'constraint' => 50],
            'account_number' => ['type' => 'VARCHAR', 'constraint' => 50],
            'account_holder' => ['type' => 'VARCHAR', 'constraint' => 150],
            'instructions'   => ['type' => 'TEXT', 'null' => true],
            'is_active'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('bank_accounts', true);

        // 4. payment_transactions
        $this->forge->addField([
            'id'                     => ['type' => 'INT', 'auto_increment' => true],
            'supply_order_id'        => ['type' => 'INT'],
            'transaction_code'       => ['type' => 'VARCHAR', 'constraint' => 80, 'unique' => true],
            'payment_method'         => ['type' => 'ENUM', 'constraint' => ['bank_transfer', 'qris']],
            'bank_account_id'        => ['type' => 'INT', 'null' => true],
            'gateway_name'           => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'gateway_transaction_id' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'qris_string'            => ['type' => 'TEXT', 'null' => true],
            'qris_url'               => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'amount'                 => ['type' => 'DECIMAL', 'constraint' => '14,2'],
            'unique_code'            => ['type' => 'INT', 'default' => 0],
            'total_payable'          => ['type' => 'DECIMAL', 'constraint' => '14,2'],
            'status'                 => ['type' => 'ENUM', 'constraint' => ['menunggu_pembayaran', 'menunggu_verifikasi', 'dibayar', 'ditolak', 'kedaluwarsa', 'dikembalikan'], 'default' => 'menunggu_pembayaran'],
            'expires_at'             => ['type' => 'DATETIME', 'null' => true],
            'paid_at'                => ['type' => 'DATETIME', 'null' => true],
            'raw_response'           => ['type' => 'TEXT', 'null' => true],
            'created_at'             => ['type' => 'DATETIME', 'null' => true],
            'updated_at'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('supply_order_id', 'supply_orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payment_transactions', true);

        // 5. payment_proofs
        $this->forge->addField([
            'id'                     => ['type' => 'INT', 'auto_increment' => true],
            'payment_transaction_id' => ['type' => 'INT'],
            'supply_order_id'        => ['type' => 'INT'],
            'file_path'              => ['type' => 'VARCHAR', 'constraint' => 255],
            'sender_name'            => ['type' => 'VARCHAR', 'constraint' => 150],
            'bank_origin'            => ['type' => 'VARCHAR', 'constraint' => 80],
            'transfer_amount'        => ['type' => 'DECIMAL', 'constraint' => '14,2'],
            'transfer_date'          => ['type' => 'DATETIME', 'null' => true],
            'notes'                  => ['type' => 'TEXT', 'null' => true],
            'verification_status'    => ['type' => 'ENUM', 'constraint' => ['pending', 'approved', 'rejected'], 'default' => 'pending'],
            'verified_by'            => ['type' => 'INT', 'null' => true],
            'verified_at'            => ['type' => 'DATETIME', 'null' => true],
            'rejection_reason'       => ['type' => 'TEXT', 'null' => true],
            'created_at'             => ['type' => 'DATETIME', 'null' => true],
            'updated_at'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('payment_transaction_id', 'payment_transactions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('supply_order_id', 'supply_orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payment_proofs', true);

        // 6. payment_configs
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'auto_increment' => true],
            'config_key'   => ['type' => 'VARCHAR', 'constraint' => 80, 'unique' => true],
            'config_value' => ['type' => 'TEXT', 'null' => true],
            'description'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('payment_configs', true);
    }

    public function down()
    {
        $this->forge->dropTable('payment_proofs', true);
        $this->forge->dropTable('payment_transactions', true);
        $this->forge->dropTable('bank_accounts', true);
        $this->forge->dropTable('shipping_rates', true);
        $this->forge->dropTable('payment_configs', true);

        $this->forge->dropColumn('supply_orders', [
            'recipient_name', 'recipient_phone', 'province', 'city', 'district', 'village', 'postal_code',
            'shipping_method', 'courier_name', 'courier_service', 'shipping_etd', 'pickup_schedule', 'pickup_notes',
            'additional_fee', 'discount_amount', 'payment_method', 'payment_status',
        ]);
    }
}

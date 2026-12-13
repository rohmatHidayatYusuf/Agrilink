<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPaymentAndShippingFieldsToSalesOrders extends Migration
{
    public function up()
    {
        $this->db->query(
            "ALTER TABLE sales_orders MODIFY COLUMN status ENUM('menunggu_pembayaran', 'menunggu_konfirmasi', 'dikonfirmasi', 'diproses', 'dikirim', 'selesai', 'dibatalkan', 'ditolak') DEFAULT 'menunggu_pembayaran'"
        );

        $this->forge->addColumn('sales_orders', [
            'recipient_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
                'after'      => 'total_amount',
            ],
            'recipient_phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
                'after'      => 'recipient_name',
            ],
            'delivery_method' => [
                'type'       => 'ENUM',
                'constraint' => ['delivery', 'pickup'],
                'default'    => 'delivery',
                'after'      => 'recipient_phone',
            ],
            'payment_method' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'midtrans',
                'after'      => 'delivery_method',
            ],
            'payment_status' => [
                'type'       => 'ENUM',
                'constraint' => ['menunggu_pembayaran', 'dibayar', 'ditolak', 'kedaluwarsa', 'dikembalikan'],
                'default'    => 'menunggu_pembayaran',
                'after'      => 'payment_method',
            ],
            'midtrans_order_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'payment_status',
            ],
            'snap_token' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'midtrans_order_id',
            ],
            'redirect_url' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'snap_token',
            ],
            'transaction_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'redirect_url',
            ],
            'payment_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'after'      => 'transaction_id',
            ],
            'transaction_status' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
                'after'      => 'payment_type',
            ],
            'fraud_status' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
                'after'      => 'transaction_status',
            ],
            'paid_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'fraud_status',
            ],
            'expires_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'paid_at',
            ],
            'raw_response' => [
                'type' => 'LONGTEXT',
                'null' => true,
                'after' => 'expires_at',
            ],
        ]);

        $this->db->query(
            'ALTER TABLE sales_orders ADD UNIQUE INDEX uq_sales_midtrans_order_id (midtrans_order_id)'
        );

        $this->forge->addColumn('payment_webhook_logs', [
            'sales_order_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
                'after'    => 'payment_transaction_id',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('payment_webhook_logs', ['sales_order_id']);
        $this->db->query('ALTER TABLE sales_orders DROP INDEX uq_sales_midtrans_order_id');
        $this->forge->dropColumn('sales_orders', [
            'recipient_name', 'recipient_phone', 'delivery_method',
            'payment_method', 'payment_status', 'midtrans_order_id',
            'snap_token', 'redirect_url', 'transaction_id', 'payment_type',
            'transaction_status', 'fraud_status', 'paid_at', 'expires_at', 'raw_response',
        ]);
        $this->db->query(
            "ALTER TABLE sales_orders MODIFY COLUMN status ENUM('menunggu_konfirmasi', 'dikonfirmasi', 'diproses', 'selesai', 'dibatalkan', 'ditolak') DEFAULT 'menunggu_konfirmasi'"
        );
    }
}

<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMidtransFieldsToPaymentTransactions extends Migration
{
    public function up()
    {
        $fields = [
            'transaction_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
                'after'      => 'supply_order_id',
            ],
            'reference_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'midtrans_order_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'snap_token' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'redirect_url' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'transaction_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'payment_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'transaction_status' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
            ],
            'fraud_status' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
            ],
            'expired_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ];

        $this->forge->addColumn('payment_transactions', $fields);

        // Unique index untuk ID transaksi Midtrans
        $this->db->query(
            'ALTER TABLE payment_transactions
             ADD UNIQUE INDEX uq_midtrans_order_id (midtrans_order_id)'
        );
    }

    public function down()
    {
        // Hapus unique index
        $this->db->query(
            'ALTER TABLE payment_transactions
             DROP INDEX uq_midtrans_order_id'
        );

        // Hapus kolom yang ditambahkan
        $this->forge->dropColumn('payment_transactions', [
            'transaction_type',
            'reference_id',
            'midtrans_order_id',
            'snap_token',
            'redirect_url',
            'transaction_id',
            'payment_type',
            'transaction_status',
            'fraud_status',
            'paid_at',
            'expired_at',
        ]);
    }
}

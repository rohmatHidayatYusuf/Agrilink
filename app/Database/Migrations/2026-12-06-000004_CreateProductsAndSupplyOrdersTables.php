<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductsAndSupplyOrdersTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'auto_increment' => true],
            'supplier_id' => ['type' => 'INT'],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'category'    => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'Benih'],
            'description' => ['type' => 'TEXT', 'null' => true],
            'price'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'unit'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'kg'],
            'stock'       => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'image'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'      => ['type' => 'ENUM', 'constraint' => ['active', 'inactive', 'moderated'], 'default' => 'active'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('supplier_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('products', true);

        $this->forge->addField([
            'id'               => ['type' => 'INT', 'auto_increment' => true],
            'order_number'     => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'buyer_id'         => ['type' => 'INT'],
            'supplier_id'      => ['type' => 'INT'],
            'subtotal'         => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0.00],
            'shipping_cost'    => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'total_amount'     => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0.00],
            'shipping_address' => ['type' => 'TEXT', 'null' => true],
            'notes'            => ['type' => 'TEXT', 'null' => true],
            'status'           => ['type' => 'ENUM', 'constraint' => ['menunggu_konfirmasi', 'dikonfirmasi', 'diproses', 'selesai', 'dibatalkan', 'ditolak'], 'default' => 'menunggu_konfirmasi'],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('buyer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('supplier_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('supply_orders', true);

        $this->forge->addField([
            'id'              => ['type' => 'INT', 'auto_increment' => true],
            'supply_order_id' => ['type' => 'INT'],
            'product_id'      => ['type' => 'INT'],
            'product_name'    => ['type' => 'VARCHAR', 'constraint' => 150],
            'unit'            => ['type' => 'VARCHAR', 'constraint' => 20],
            'unit_price'      => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'quantity'        => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'subtotal'        => ['type' => 'DECIMAL', 'constraint' => '14,2'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('supply_order_id', 'supply_orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('supply_order_items', true);
    }

    public function down()
    {
        $this->forge->dropTable('supply_order_items', true);
        $this->forge->dropTable('supply_orders', true);
        $this->forge->dropTable('products', true);
    }
}

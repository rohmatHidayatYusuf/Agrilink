<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHarvestAndSalesOrdersTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'auto_increment' => true],
            'farm_plan_id'     => ['type' => 'INT'],
            'farmer_id'        => ['type' => 'INT'],
            'commodity'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'harvest_date'     => ['type' => 'DATE'],
            'quantity'         => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'quantity_sold'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'unit'             => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'kg'],
            'quality_notes'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'storage_location' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'status'           => ['type' => 'ENUM', 'constraint' => ['stored', 'listed', 'archived'], 'default' => 'stored'],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('farm_plan_id', 'farm_plans', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('farmer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('harvest_records', true);

        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'auto_increment' => true],
            'harvest_record_id'  => ['type' => 'INT'],
            'seller_id'          => ['type' => 'INT'],
            'title'              => ['type' => 'VARCHAR', 'constraint' => 150],
            'description'        => ['type' => 'TEXT', 'null' => true],
            'price_per_unit'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'quantity_available' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'unit'               => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'kg'],
            'min_order'          => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 1.00],
            'status'             => ['type' => 'ENUM', 'constraint' => ['active', 'inactive', 'sold_out', 'moderated'], 'default' => 'active'],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('harvest_record_id', 'harvest_records', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('seller_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('harvest_listings', true);

        $this->forge->addField([
            'id'               => ['type' => 'INT', 'auto_increment' => true],
            'order_number'     => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'buyer_id'         => ['type' => 'INT'],
            'seller_id'        => ['type' => 'INT'],
            'subtotal'         => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0.00],
            'shipping_cost'    => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'total_amount'     => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0.00],
            'delivery_address' => ['type' => 'TEXT', 'null' => true],
            'notes'            => ['type' => 'TEXT', 'null' => true],
            'status'           => ['type' => 'ENUM', 'constraint' => ['menunggu_konfirmasi', 'dikonfirmasi', 'diproses', 'selesai', 'dibatalkan', 'ditolak'], 'default' => 'menunggu_konfirmasi'],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('buyer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('seller_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('sales_orders', true);

        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'auto_increment' => true],
            'sales_order_id'     => ['type' => 'INT'],
            'harvest_listing_id' => ['type' => 'INT'],
            'harvest_record_id'  => ['type' => 'INT'],
            'title'              => ['type' => 'VARCHAR', 'constraint' => 150],
            'unit'               => ['type' => 'VARCHAR', 'constraint' => 20],
            'unit_price'         => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'quantity'           => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'subtotal'           => ['type' => 'DECIMAL', 'constraint' => '14,2'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('sales_order_id', 'sales_orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('sales_order_items', true);
    }

    public function down()
    {
        $this->forge->dropTable('sales_order_items', true);
        $this->forge->dropTable('sales_orders', true);
        $this->forge->dropTable('harvest_listings', true);
        $this->forge->dropTable('harvest_records', true);
    }
}

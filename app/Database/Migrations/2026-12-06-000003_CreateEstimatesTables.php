<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEstimatesTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'auto_increment' => true],
            'farm_plan_id'         => ['type' => 'INT'],
            'created_by'           => ['type' => 'INT'],
            'total_estimated_cost' => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0.00],
            'status'               => ['type' => 'ENUM', 'constraint' => ['draft', 'final', 'archived'], 'default' => 'final'],
            'notes'                => ['type' => 'TEXT', 'null' => true],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('farm_plan_id', 'farm_plans', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('estimates', true);

        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'auto_increment' => true],
            'estimate_id'          => ['type' => 'INT'],
            'product_id'           => ['type' => 'INT', 'null' => true],
            'item_name'            => ['type' => 'VARCHAR', 'constraint' => 150],
            'category'             => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'Benih'],
            'quantity'             => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 1.00],
            'unit'                 => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'kg'],
            'estimated_unit_price' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'subtotal'             => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0.00],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('estimate_id', 'estimates', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('estimate_items', true);
    }

    public function down()
    {
        $this->forge->dropTable('estimate_items', true);
        $this->forge->dropTable('estimates', true);
    }
}

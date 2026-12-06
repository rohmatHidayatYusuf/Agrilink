<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFarmsAndPlansTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'auto_increment' => true],
            'owner_id'   => ['type' => 'INT'],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'location'   => ['type' => 'TEXT'],
            'area_size'  => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'area_unit'  => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Ha'],
            'status'     => ['type' => 'ENUM', 'constraint' => ['active', 'archived'], 'default' => 'active'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('owner_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('farms', true);

        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'auto_increment' => true],
            'farm_id'               => ['type' => 'INT'],
            'created_by'            => ['type' => 'INT'],
            'commodity'             => ['type' => 'VARCHAR', 'constraint' => 100],
            'planned_area'          => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'start_date'            => ['type' => 'DATE'],
            'expected_harvest_date' => ['type' => 'DATE'],
            'status'                => ['type' => 'ENUM', 'constraint' => ['draft', 'active', 'harvested', 'archived'], 'default' => 'active'],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('farm_id', 'farms', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('farm_plans', true);
    }

    public function down()
    {
        $this->forge->dropTable('farm_plans', true);
        $this->forge->dropTable('farms', true);
    }
}

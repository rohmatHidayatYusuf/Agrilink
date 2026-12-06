<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSubscriptionsAndLogsTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'auto_increment' => true],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 100],
            'price'          => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'billing_period' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'bulanan'],
            'features'       => ['type' => 'TEXT', 'null' => true],
            'status'         => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('subscription_plans', true);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'auto_increment' => true],
            'user_id'    => ['type' => 'INT'],
            'plan_id'    => ['type' => 'INT'],
            'status'     => ['type' => 'ENUM', 'constraint' => ['active', 'expired', 'cancelled'], 'default' => 'active'],
            'start_at'   => ['type' => 'DATETIME', 'null' => true],
            'end_at'     => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('plan_id', 'subscription_plans', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('subscriptions', true);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'auto_increment' => true],
            'order_type' => ['type' => 'VARCHAR', 'constraint' => 20],
            'order_id'   => ['type' => 'INT'],
            'old_status' => ['type' => 'VARCHAR', 'constraint' => 50],
            'new_status' => ['type' => 'VARCHAR', 'constraint' => 50],
            'changed_by' => ['type' => 'INT'],
            'notes'      => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('order_status_histories', true);

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'auto_increment' => true],
            'admin_id'    => ['type' => 'INT'],
            'action'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'target_type' => ['type' => 'VARCHAR', 'constraint' => 50],
            'target_id'   => ['type' => 'INT'],
            'details'     => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('admin_audit_logs', true);
    }

    public function down()
    {
        $this->forge->dropTable('admin_audit_logs', true);
        $this->forge->dropTable('order_status_histories', true);
        $this->forge->dropTable('subscriptions', true);
        $this->forge->dropTable('subscription_plans', true);
    }
}

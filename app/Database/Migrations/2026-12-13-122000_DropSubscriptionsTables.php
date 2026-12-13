<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropSubscriptionsTables extends Migration
{
    public function up()
    {
        $this->forge->dropTable('subscriptions', true);
        $this->forge->dropTable('subscription_plans', true);
    }

    public function down()
    {
        // No-op
    }
}

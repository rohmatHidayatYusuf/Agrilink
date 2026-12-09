<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('UserSeeder');
        $this->call('SubscriptionPlanSeeder');
        $this->call('ProductSeeder');
        $this->call('FarmSeeder');
        $this->call('PaymentSeeder');
    }
}

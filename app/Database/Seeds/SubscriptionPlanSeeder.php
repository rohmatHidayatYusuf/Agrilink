<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run()
    {
        $plans = [
            [
                'name'           => 'Paket Dasar (Gratis)',
                'price'          => 0.00,
                'billing_period' => 'bulanan',
                'features'       => 'Manajemen hingga 2 lahan, estimasi modal dasar, akses marketplace saprotan dan hasil tani.',
                'status'         => 'active',
            ],
            [
                'name'           => 'Paket Petani Premium',
                'price'          => 49000.00,
                'billing_period' => 'bulanan',
                'features'       => 'Lahan & rencana tanam tanpa batas, riwayat estimasi lengkap, prioritas penawaran di Pasar Hasil Tani.',
                'status'         => 'active',
            ],
        ];

        $builder = $this->db->table('subscription_plans');
        foreach ($plans as $plan) {
            if (! $builder->where('name', $plan['name'])->get()->getRowArray()) {
                $builder->insert($plan);
            }
        }
    }
}

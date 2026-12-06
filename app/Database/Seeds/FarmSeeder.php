<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FarmSeeder extends Seeder
{
    public function run()
    {
        $petani = $this->db->table('users')->where('role', 'petani')->get()->getRowArray();
        if (! $petani) {
            return;
        }

        $farmBuilder = $this->db->table('farms');
        if ($farmBuilder->where('owner_id', $petani['id'])->countAllResults() > 0) {
            return;
        }

        $farmBuilder->insert([
            'owner_id'  => $petani['id'],
            'name'      => 'Sawah Blok A Sukamaju',
            'location'  => 'Desa Sukamaju, Sukabumi',
            'area_size' => 1.50,
            'area_unit' => 'Ha',
            'status'    => 'active',
        ]);
        $farmId = $this->db->insertID();

        $this->db->table('farm_plans')->insert([
            'farm_id'               => $farmId,
            'created_by'            => $petani['id'],
            'commodity'             => 'Padi Ciherang',
            'planned_area'          => 1.50,
            'start_date'            => date('Y-m-d'),
            'expected_harvest_date' => date('Y-m-d', strtotime('+100 days')),
            'status'                => 'active',
        ]);
        $planId = $this->db->insertID();

        $this->db->table('harvest_records')->insert([
            'farm_plan_id'     => $planId,
            'farmer_id'        => $petani['id'],
            'commodity'        => 'Beras Ciherang',
            'harvest_date'     => date('Y-m-d', strtotime('-3 days')),
            'quantity'         => 850.00,
            'quantity_sold'    => 0.00,
            'unit'             => 'kg',
            'quality_notes'    => 'Grade A, kadar air 14%',
            'storage_location' => 'Gudang Sukamaju',
            'status'           => 'listed',
        ]);
        $harvestId = $this->db->insertID();

        $this->db->table('harvest_listings')->insert([
            'harvest_record_id'  => $harvestId,
            'seller_id'          => $petani['id'],
            'title'              => 'Beras Ciherang Segar Panen Baru',
            'description'        => 'Beras hasil panen langsung dari petani, kualitas Grade A.',
            'price_per_unit'     => 13500.00,
            'quantity_available' => 850.00,
            'unit'               => 'kg',
            'min_order'          => 25.00,
            'status'             => 'active',
        ]);
    }
}

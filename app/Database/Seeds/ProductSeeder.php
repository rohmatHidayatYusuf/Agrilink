<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $supplier = $this->db->table('users')->where('role', 'supplier')->get()->getRowArray();
        if (! $supplier) {
            return;
        }

        $products = [
            [
                'supplier_id' => $supplier['id'],
                'name'        => 'Benih Padi Ciherang Unggul',
                'category'    => 'Benih',
                'description' => 'Benih padi bersertifikat, tahan hama wereng.',
                'price'       => 15000.00,
                'unit'        => 'kg',
                'stock'       => 500.00,
                'status'      => 'active',
            ],
            [
                'supplier_id' => $supplier['id'],
                'name'        => 'Pupuk NPK Phonska 50kg',
                'category'    => 'Pupuk',
                'description' => 'Pupuk majemuk seimbang untuk fase vegetatif dan generatif.',
                'price'       => 145000.00,
                'unit'        => 'karung',
                'stock'       => 120.00,
                'status'      => 'active',
            ],
            [
                'supplier_id' => $supplier['id'],
                'name'        => 'Pestisida Organik Nabati 1L',
                'category'    => 'Pestisida',
                'description' => 'Ramah lingkungan untuk pengendalian hama daun.',
                'price'       => 65000.00,
                'unit'        => 'botol',
                'stock'       => 80.00,
                'status'      => 'active',
            ],
        ];

        $builder = $this->db->table('products');
        foreach ($products as $prod) {
            if (! $builder->where('name', $prod['name'])->where('supplier_id', $prod['supplier_id'])->get()->getRowArray()) {
                $builder->insert($prod);
            }
        }
    }
}

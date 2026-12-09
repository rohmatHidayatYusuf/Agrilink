<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run()
    {
        // 1. Default Bank Accounts
        $banks = [
            [
                'bank_name'      => 'BRI',
                'account_number' => '0341-01-000789-30-5',
                'account_holder' => 'PT AgriLink Nusantara',
                'instructions'   => 'Transfer tepat hingga 3 digit terakhir melalui ATM, BRImo, atau Internet Banking BRI.',
                'is_active'      => 1,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'bank_name'      => 'BNI',
                'account_number' => '8801-2345-6789-01',
                'account_holder' => 'PT AgriLink Nusantara',
                'instructions'   => 'Transfer melalui BNI Mobile Banking atau ATM BNI sesuai nominal tagihan.',
                'is_active'      => 1,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'bank_name'      => 'Mandiri',
                'account_number' => '130-00-1234567-8',
                'account_holder' => 'PT AgriLink Nusantara',
                'instructions'   => 'Transfer melalui Livin by Mandiri atau ATM Mandiri sesuai nominal tagihan.',
                'is_active'      => 1,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'bank_name'      => 'BCA',
                'account_number' => '543-098-7654',
                'account_holder' => 'PT AgriLink Nusantara',
                'instructions'   => 'Transfer melalui myBCA, BCA Mobile, atau KlikBCA sesuai nominal tagihan.',
                'is_active'      => 1,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
        ];

        $bankTable = $this->db->table('bank_accounts');
        if ($bankTable->countAllResults() === 0) {
            $bankTable->insertBatch($banks);
        }

        // 2. Default Shipping Rates
        $rates = [
            [
                'courier_name'   => 'Kurir Lokal AgriLink',
                'service_name'   => 'Reguler',
                'estimated_days' => '1-2 Hari',
                'base_cost'      => 15000,
                'is_active'      => 1,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'courier_name'   => 'Kurir Lokal AgriLink',
                'service_name'   => 'Kargo Tani (Muatan Besar)',
                'estimated_days' => '2-4 Hari',
                'base_cost'      => 30000,
                'is_active'      => 1,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'courier_name'   => 'JNE',
                'service_name'   => 'REG',
                'estimated_days' => '2-3 Hari',
                'base_cost'      => 22000,
                'is_active'      => 1,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'courier_name'   => 'J&T Express',
                'service_name'   => 'EZ',
                'estimated_days' => '2-3 Hari',
                'base_cost'      => 20000,
                'is_active'      => 1,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
        ];

        $rateTable = $this->db->table('shipping_rates');
        if ($rateTable->countAllResults() === 0) {
            $rateTable->insertBatch($rates);
        }

        // 3. Default Payment Configs
        $configs = [
            [
                'config_key'   => 'payment_expiry_minutes',
                'config_value' => '1440',
                'description'  => 'Batas waktu pembayaran dalam menit (default 1440 = 24 jam)',
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'config_key'   => 'qris_expiry_minutes',
                'config_value' => '15',
                'description'  => 'Batas waktu pembayaran QRIS dalam menit (default 15 menit)',
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'config_key'   => 'qris_mode',
                'config_value' => 'simulation',
                'description'  => 'Mode QRIS: simulation atau midtrans',
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'config_key'   => 'use_unique_code',
                'config_value' => '1',
                'description'  => 'Aktifkan kode unik 3 digit untuk transfer bank manual (1=Ya, 0=Tidak)',
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];

        $cfgTable = $this->db->table('payment_configs');
        foreach ($configs as $cfg) {
            if (! $cfgTable->where('config_key', $cfg['config_key'])->get()->getRowArray()) {
                $cfgTable->insert($cfg);
            }
        }
    }
}

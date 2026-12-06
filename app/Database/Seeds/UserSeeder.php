<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'nama_lengkap' => 'Pak Budi Santoso',
                'username'     => 'pakbudi',
                'email'        => 'petani@agrilink.id',
                'password'     => password_hash('password123', PASSWORD_DEFAULT),
                'role'         => 'petani',
                'telepon'      => '081234567890',
                'alamat'       => 'Desa Sukamaju, Sukabumi',
                'status'       => 'active',
            ],
            [
                'nama_lengkap' => 'CV Tani Makmur',
                'username'     => 'tanimakmur',
                'email'        => 'supplier@agrilink.id',
                'password'     => password_hash('password123', PASSWORD_DEFAULT),
                'role'         => 'supplier',
                'telepon'      => '081298765432',
                'alamat'       => 'Jl. Raya Pertanian No. 12, Bandung',
                'status'       => 'active',
            ],
            [
                'nama_lengkap' => 'Resto Segar Nusantara',
                'username'     => 'restosegar',
                'email'        => 'buyer@agrilink.id',
                'password'     => password_hash('password123', PASSWORD_DEFAULT),
                'role'         => 'buyer',
                'telepon'      => '081345678901',
                'alamat'       => 'Jl. Sudirman No. 45, Jakarta',
                'status'       => 'active',
            ],
            [
                'nama_lengkap' => 'Admin Pengawas Sistem',
                'username'     => 'admin',
                'email'        => 'admin@agrilink.id',
                'password'     => password_hash('password123', PASSWORD_DEFAULT),
                'role'         => 'admin',
                'telepon'      => '081100001111',
                'alamat'       => 'Kantor Pusat AgriLink',
                'status'       => 'active',
            ],
        ];

        $builder = $this->db->table('users');
        foreach ($users as $user) {
            if (! $builder->where('email', $user['email'])->get()->getRowArray()) {
                $builder->insert($user);
            }
        }
    }
}
